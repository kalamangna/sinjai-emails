<?php

namespace App\Domains\Website\Controllers;

use App\Shared\BaseController;
use App\Domains\Website\Models\WebDesaKelurahanModel;
use App\Shared\Models\PlatformModel;
use CodeIgniter\Files\File;
use Config\Services;

class WebDesaKelurahanController extends BaseController
{
    protected $exportService;
    protected $websiteService;

    public function __construct()
    {
        $this->exportService = new \App\Domains\Website\Services\WebMonitoringExportService();
        $this->websiteService = new \App\Domains\Website\Services\WebsiteService();
    }

    public function index()
    {
        $model = new WebDesaKelurahanModel();
        $platformModel = new PlatformModel();

        $search = trim($this->request->getGet('search') ?? '');
        $filterKecamatan = trim($this->request->getGet('kecamatan') ?? '');
        $filterStatus = trim($this->request->getGet('status') ?? '');
        $filterPlatform = trim($this->request->getGet('filter_platform') ?? '');
        $filterType = trim($this->request->getGet('type') ?? '');

        // Use service for stats and platform distribution
        $stats = $this->websiteService->getDesaKelurahanStats();
        $platform_stats = $this->websiteService->getDesaKelurahanPlatformStats();

        // Build Query with Join for the table
        $model->select('web_desa_kelurahan.id, web_desa_kelurahan.desa_kelurahan, web_desa_kelurahan.kecamatan, web_desa_kelurahan.domain, web_desa_kelurahan.ip_address, web_desa_kelurahan.hosting_provider, web_desa_kelurahan.hosting_status, web_desa_kelurahan.status, web_desa_kelurahan.tanggal_berakhir, web_desa_kelurahan.is_auto_renew, web_desa_kelurahan.sisa_hari, web_desa_kelurahan.dikelola_kominfo, web_desa_kelurahan.keterangan, platforms.nama_platform as platform_name')
            ->join('platforms', 'platforms.id = web_desa_kelurahan.platform_id', 'left');

        if ($search !== '') {
            $model->groupStart()
                ->like('web_desa_kelurahan.desa_kelurahan', $search)
                ->orLike('web_desa_kelurahan.kecamatan', $search)
                ->orLike('web_desa_kelurahan.domain', $search)
                ->groupEnd();
        }

        if ($filterKecamatan !== '') {
            $model->where('web_desa_kelurahan.kecamatan', $filterKecamatan);
        }

        if ($filterStatus !== '') {
            $model->where('web_desa_kelurahan.status', $filterStatus);
        }

        if ($filterPlatform !== '') {
            if ($filterPlatform === 'NULL') {
                $model->where('web_desa_kelurahan.platform_id', null);
            } else {
                $model->where('platforms.nama_platform', $filterPlatform);
            }
        }

        if ($filterType !== '') {
            $model->like('web_desa_kelurahan.desa_kelurahan', $filterType, 'after');
        }

        $perPage = 200;
        $websites = $model->orderBy('web_desa_kelurahan.kecamatan', 'ASC')
            ->orderBy('web_desa_kelurahan.desa_kelurahan', 'ASC')
            ->asArray()
            ->paginate($perPage);
        $pager = $model->pager;

        $db = \Config\Database::connect();
        $kecamatan_list = $db->table('web_desa_kelurahan')
            ->select('kecamatan')
            ->distinct()
            ->orderBy('kecamatan', 'ASC')
            ->get()
            ->getResultArray();

        $appSettingModel = new \App\Shared\Models\AppSettingModel();
        $last_sync_website = $appSettingModel->where('key', 'last_sync_website')->first();

        $data = [
            'websites' => $websites,
            'pager' => $pager,
            'stats' => $stats,
            'platform_stats' => $platform_stats,
            'kecamatan_list' => $kecamatan_list,
            'platforms' => $platformModel->orderBy("FIELD(nama_platform, 'KOMINFO', 'SIDEKA-NG', 'MANDIRI')")->asArray()->findAll(),
            'title' => 'Website Desa dan Kelurahan',
            'search' => $search,
            'filterKecamatan' => $filterKecamatan,
            'filterStatus' => $filterStatus,
            'filterPlatform' => $filterPlatform,
            'filterType' => $filterType,
            'last_sync_website' => $last_sync_website['value'] ?? null,
        ];

        return view('web_desa_kelurahan/index', $data);
    }

    public function exportPdf()
    {
        $search = trim($this->request->getGet('search') ?? '');
        $filterPlatform = trim($this->request->getGet('filter_platform') ?? '');
        $filterStatus = trim($this->request->getGet('status') ?? '');
        $filterType = trim($this->request->getGet('type') ?? '');

        $result = $this->exportService->generateWebDesaPdf(
            $search,
            $filterPlatform,
            $filterStatus,
            $filterType
        );

        log_audit('EXPORT', 'WebDesaKelurahan', null, 'Ekspor PDF Website Desa dan Kelurahan');
        $pdfContent = $result['dompdf']->output();
        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $result['filename'] . '"')
            ->setBody($pdfContent);
    }

    public function edit($id)
    {
        $model = new WebDesaKelurahanModel();
        $platformModel = new PlatformModel();
        $data['website'] = $model->find($id);

        if (!$data['website']) {
            return redirect()->to('web_desa_kelurahan')->with('error', 'Data desa tidak ditemukan.');
        }

        $data['platforms'] = $platformModel->orderBy("FIELD(nama_platform, 'KOMINFO', 'SIDEKA-NG', 'MANDIRI')")->findAll();
        $data['title'] = 'Edit Website Desa & Kelurahan';
        return view('web_desa_kelurahan/form', $data);
    }

    public function update($id)
    {
        $model = new WebDesaKelurahanModel();
        $website = $model->find($id);

        if (!$website) {
            return redirect()->to('web_desa_kelurahan')->with('error', 'Data desa tidak ditemukan.');
        }

        $domain = $this->request->getPost('domain');

        $domainSync = $this->websiteService->determineDomainSyncData($website['desa_kelurahan'], $domain, null);
        $expirationDate = $domainSync['expiration_date'];
        $hostingInfo = $this->websiteService->getHostingInfo($domain, $website['ip_address'] ?? null, $website['hosting_provider'] ?? null);

        $isHostingNonaktif = $hostingInfo && ($hostingInfo['status'] ?? '') === 'NONAKTIF';
        $isExpired = $domainSync['is_auto_renew'] || !empty($hostingInfo['is_hosting_expired']);

        $data = [
            'domain'           => $domain,
            'status'           => ($domainSync['is_auto_renew'] || $isHostingNonaktif) ? 'NONAKTIF' : $this->request->getPost('status'),
            'tanggal_berakhir' => $expirationDate,
            'is_auto_renew'    => $domainSync['is_auto_renew'] ? 1 : 0,
            'platform_id'      => $this->request->getPost('platform_id') ?: null,
            'dikelola_kominfo' => $this->request->getPost('dikelola_kominfo'),
            'keterangan'       => $isExpired ? 'Domain / hosting expired' : $this->request->getPost('keterangan'),
        ];

        if ($hostingInfo) {
            $data['ip_address'] = $hostingInfo['ip'];
            $data['hosting_provider'] = $hostingInfo['provider'];
            $data['hosting_status'] = $hostingInfo['status'];
        }

        if ($data['tanggal_berakhir']) {
            $data['sisa_hari'] = $this->websiteService->calculateDaysRemaining($data['tanggal_berakhir']);
        }

        $model->update($id, $data);
        return redirect()->to('web_desa_kelurahan')->with('message', 'Data updated successfully.');
    }

    public function syncExpiration($id)
    {
        $model = new WebDesaKelurahanModel();
        $website = $model->find($id);

        if (!$website) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data desa tidak ditemukan.']);
        }

        // 1. Sync Domain Expiration & RDAP Status
        $domainSync = $this->websiteService->determineDomainSyncData($website['desa_kelurahan'], $website['domain'], null);
        $newDate = $domainSync['expiration_date'];
        
        // 2. Sync Hosting Info
        $hostingInfo = $this->websiteService->getHostingInfo($website['domain'], $website['ip_address'] ?? null, $website['hosting_provider'] ?? null);

        $updateData = [
            'is_auto_renew' => $domainSync['is_auto_renew'] ? 1 : 0,
        ];
        if ($newDate) {
            $updateData['tanggal_berakhir'] = $newDate;
            $updateData['sisa_hari'] = $this->websiteService->calculateDaysRemaining($newDate);
        }
        if ($domainSync['is_auto_renew'] || ($hostingInfo && ($hostingInfo['status'] ?? '') === 'NONAKTIF')) {
            $updateData['status'] = 'NONAKTIF';
        }
        if ($domainSync['is_auto_renew'] || !empty($hostingInfo['is_hosting_expired'])) {
            $updateData['keterangan'] = 'Domain / hosting expired';
        }
        
        if ($hostingInfo) {
            $updateData['ip_address'] = $hostingInfo['ip'];
            $updateData['hosting_provider'] = $hostingInfo['provider'];
            $updateData['hosting_status'] = $hostingInfo['status'];
        }

        if (!empty($updateData)) {
            $model->update($id, $updateData);
        }

        $updatedWebsite = $model->find($id);

        return $this->response->setJSON([
            'status' => 'success',
            'date' => $newDate ? formatSingkat($newDate) : ($updatedWebsite['tanggal_berakhir'] ? formatSingkat($updatedWebsite['tanggal_berakhir']) : '-'),
            'ip_address' => $updatedWebsite['ip_address'] ?: '-',
            'hosting_provider' => $updatedWebsite['hosting_provider'] ?: '-',
            'hosting_status' => $updatedWebsite['hosting_status'] ?: 'UNKNOWN',
            'web_status' => $updatedWebsite['status'] ?: 'NONAKTIF',
            'is_auto_renew' => (bool) ($updatedWebsite['is_auto_renew'] ?? false),
            'keterangan' => $updatedWebsite['keterangan'] ?: '',
            'message' => 'Data website dan hosting berhasil disinkronkan'
        ]);
    }

    private function fetchPandiExpiration($domain)
    {
        return $this->websiteService->fetchPandiExpiration($domain);
    }
}
