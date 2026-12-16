<?php

namespace App\Domains\Email\Services;

use App\Domains\Email\Models\EmailModel;
use App\Domains\UnitKerja\Models\UnitKerjaModel;
use App\Shared\Models\StatusAsnModel;
use App\Domains\Email\Models\PkModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use Dompdf\Dompdf;
use Dompdf\Options;
use ZipArchive;
use Exception;

class EmailExportService
{
    protected $emailModel;
    protected $unitKerjaModel;
    protected $statusAsnModel;
    protected $pkModel;

    public function __construct()
    {
        $this->emailModel = new EmailModel();
        $this->unitKerjaModel = new UnitKerjaModel();
        $this->statusAsnModel = new StatusAsnModel();
        $this->pkModel = new PkModel();
        require_once APPPATH . 'Shared/Helpers/TanggalHelper.php';
    }

    private function getDompdf()
    {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        return new Dompdf($options);
    }

    private function getLogoSrc()
    {
        $basePath = defined('FCPATH') ? FCPATH : (ROOTPATH . 'public' . DIRECTORY_SEPARATOR);
        $logoPath = $basePath . 'logo.png';
        if (file_exists($logoPath)) {
            $logoData = base64_encode(file_get_contents($logoPath));
            return 'data:image/png;base64,' . $logoData;
        }
        return '';
    }

    private function getGarudaLogoSrc()
    {
        $basePath = defined('FCPATH') ? FCPATH : (ROOTPATH . 'public' . DIRECTORY_SEPARATOR);
        $logoPath = $basePath . 'garuda.png';
        if (file_exists($logoPath)) {
            $logoData = base64_encode(file_get_contents($logoPath));
            return 'data:image/png;base64,' . $logoData;
        }
        return '';
    }

    private function getAsnSuffix($statusAsn): string
    {
        if ($statusAsn === null || $statusAsn === '') {
            return '';
        }

        if (is_numeric($statusAsn)) {
            $asn = $this->statusAsnModel->find((int) $statusAsn);
            $name = $asn['nama_status_asn'] ?? '';
        } else {
            $name = (string) $statusAsn;
        }

        return !empty($name) ? ' ' . trim($name) : '';
    }

    public function generatePimpinanPdf($search = null, $bsre_status = null)
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $builder = $this->emailModel->getPimpinanBuilder();
        if ($search) {
            $builder->groupStart();
            $cleanSearch = str_replace([' ', '.', '-', '\''], '', $search);
            $builder->like('email', $search)
                ->orLike('name', $search);

            if (is_numeric($cleanSearch) && strlen($cleanSearch) >= 10) {
                $hash = $cleanSearch;
                $builder->orWhere('nik', $hash)
                    ->orWhere('nip', $hash);
            }
            $builder->groupEnd();
        }

        if ($bsre_status) {
            if ($bsre_status === 'not_synced') {
                $builder->groupStart()
                    ->where('emails.bsre_status', null)
                    ->orWhere('emails.bsre_status', '')
                    ->groupEnd();
            } else {
                $builder->where('emails.bsre_status', $bsre_status);
            }
        }

        $emails = $builder
            ->orderBy('emails.eselon_id', 'ASC')
            ->orderBy('COALESCE(parent_unit_kerja.nama_unit_kerja, unit_kerja.nama_unit_kerja)', 'ASC', false)
            ->orderBy('unit_kerja.parent_id IS NOT NULL', 'ASC', false)
            ->orderBy('unit_kerja.nama_unit_kerja', 'ASC')
            ->orderBy('emails.jabatan', 'ASC')
            ->orderBy('emails.name', 'ASC')
            ->findAll();

        $data = [
            'title' => 'DAFTAR EMAIL & TTE PIMPINAN',
            'subtitle' => 'PEMERINTAH KABUPATEN SINJAI',
            'emails' => $emails,
            'showUnitKerjaColumn' => true,
            'logoSrc' => $this->getLogoSrc(),
            'current_date' => formatTanggal('now'),
        ];

        $html = view('email/exports/pimpinan_pdf', $data);
        $dompdf = $this->getDompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf;
    }

    public function generatePimpinanDesaPdf($search = null, $bsre_status = null)
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $builder = $this->emailModel->getPimpinanDesaBuilder();
        if ($search) {
            $builder->groupStart();
            $cleanSearch = str_replace([' ', '.', '-', '\''], '', $search);
            $builder->like('email', $search)
                ->orLike('name', $search);

            if (is_numeric($cleanSearch) && strlen($cleanSearch) >= 10) {
                $hash = $cleanSearch;
                $builder->orWhere('nik', $hash)
                    ->orWhere('nip', $hash);
            }
            $builder->groupEnd();
        }

        if ($bsre_status) {
            if ($bsre_status === 'not_synced') {
                $builder->groupStart()
                    ->where('emails.bsre_status', null)
                    ->orWhere('emails.bsre_status', '')
                    ->groupEnd();
            } else {
                $builder->where('emails.bsre_status', $bsre_status);
            }
        }

        $emails = $builder
            ->orderBy('emails.eselon_id', 'ASC')
            ->orderBy('COALESCE(parent_unit_kerja.nama_unit_kerja, unit_kerja.nama_unit_kerja)', 'ASC', false)
            ->orderBy('unit_kerja.parent_id IS NOT NULL', 'ASC', false)
            ->orderBy('unit_kerja.nama_unit_kerja', 'ASC')
            ->orderBy('emails.jabatan', 'ASC')
            ->orderBy('emails.name', 'ASC')
            ->findAll();

        $data = [
            'title' => 'DAFTAR EMAIL & TTE KEPALA DESA',
            'subtitle' => 'PEMERINTAH KABUPATEN SINJAI',
            'emails' => $emails,
            'showUnitKerjaColumn' => true,
            'logoSrc' => $this->getLogoSrc(),
            'current_date' => formatTanggal('now'),
        ];

        $html = view('email/exports/pimpinan_desa_pdf', $data);
        $dompdf = $this->getDompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf;
    }

    public function generateUnitKerjaPdf($unitKerjaId, $search = null, $status_asn = null, $bsre_status = null, $pimpinan_desa = 1, $sub_unit = 'with')
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $unitKerja = $this->unitKerjaModel->find($unitKerjaId);
        if (!$unitKerja) throw new Exception('Unit Kerja not found.');

        $children = $this->unitKerjaModel->where('parent_id', $unitKerjaId)->findAll();
        $childrenIds = array_column($children, 'id');
        $allUnitIds = array_merge([$unitKerjaId], $childrenIds);

        $targetUnitIds = (!empty($childrenIds) && $sub_unit === 'without') ? [$unitKerjaId] : $allUnitIds;
        $targetIdsString = implode(',', array_map('intval', $targetUnitIds));

        $isKecamatan = stripos($unitKerja['nama_unit_kerja'], 'Kecamatan') !== false;

        $builder = $this->emailModel->withDetails()
            ->select("(CASE WHEN emails.unit_kerja_plt_id IN ({$targetIdsString}) AND (emails.unit_kerja_id NOT IN ({$targetIdsString}) OR emails.unit_kerja_id IS NULL) THEN 1 ELSE 0 END) as is_plt_in_this_unit", false)
            ->groupStart()
                ->whereIn('emails.unit_kerja_id', $targetUnitIds)
                ->orWhereIn('emails.unit_kerja_plt_id', $targetUnitIds)
            ->groupEnd();

        if ($isKecamatan && $pimpinan_desa == 0) $builder->where('pimpinan_desa', 0);
        if ($search) {
            $builder->groupStart();
            $cleanSearch = str_replace([' ', '.', '-', '\''], '', $search);
            $builder->like('email', $search)
                ->orLike('name', $search)
                ->orLike('jabatan', $search)
                ->orLike('jabatan_plt', $search);

            if (is_numeric($cleanSearch) && strlen($cleanSearch) >= 10) {
                $hash = $cleanSearch;
                $builder->orWhere('nik', $hash)
                    ->orWhere('nip', $hash);
            }
            $builder->groupEnd();
        }
        if ($status_asn) $builder->where('emails.status_asn_id', $status_asn);
        if ($bsre_status) {
            if ($bsre_status === 'not_synced') {
                $builder->groupStart()->where('emails.bsre_status', null)->orWhere('emails.bsre_status', '')->groupEnd();
            } else {
                $builder->where('emails.bsre_status', $bsre_status);
            }
        }

        $emails = $builder->findAll();
        $uniqueUnitKerjaIds = array_unique(array_filter(array_column($emails, 'unit_kerja_id')));
        $showUnitKerjaColumn = count($uniqueUnitKerjaIds) > 1;

        $getJabatanRank = function($email) {
            $jab = strtoupper($email['jabatan'] ?? '');
            $plt = strtoupper($email['jabatan_plt'] ?? '');
            if (strpos($jab, 'SEKRETARIS DAERAH') !== false) return 1;
            if (strpos($jab, 'ASISTEN PEMERINTAHAN') !== false) return 2;
            if (strpos($jab, 'ASISTEN PEREKONOMIAN') !== false) return 3;
            if (strpos($jab, 'ASISTEN ADMINISTRASI') !== false) return 4;
            if (strpos($jab, 'ASISTEN') !== false) return 5;
            if (strpos($jab, 'STAF AHLI BIDANG HUKUM') !== false) return 6;
            if (strpos($jab, 'STAF AHLI BIDANG EKONOMI') !== false) return 7;
            if (strpos($jab, 'STAF AHLI BIDANG SOSIAL') !== false) return 8;
            if (strpos($jab, 'STAF AHLI') !== false) return 9;
            if (strpos($jab, 'KEPALA BAGIAN') !== false || strpos($plt, 'KEPALA BAGIAN') !== false) return 10;
            if (strpos($jab, 'KEPALA SUB BAGIAN') !== false || strpos($plt, 'KEPALA SUB BAGIAN') !== false) return 11;
            return 12;
        };

        usort($emails, function($a, $b) use ($unitKerjaId, $showUnitKerjaColumn, $getJabatanRank) {
            $eselonA = $a['eselon_id'] ? (int)$a['eselon_id'] : 999;
            $eselonB = $b['eselon_id'] ? (int)$b['eselon_id'] : 999;
            if ($eselonA !== $eselonB) return $eselonA <=> $eselonB;

            $rankA = $getJabatanRank($a);
            $rankB = $getJabatanRank($b);
            if ($rankA !== $rankB) return $rankA <=> $rankB;

            if ($showUnitKerjaColumn) {
                $aUnitId = !empty($a['is_plt_in_this_unit']) ? ($a['unit_kerja_plt_id'] ?? 0) : ($a['unit_kerja_id'] ?? 0);
                $bUnitId = !empty($b['is_plt_in_this_unit']) ? ($b['unit_kerja_plt_id'] ?? 0) : ($b['unit_kerja_id'] ?? 0);

                $aIsParent = ($aUnitId == $unitKerjaId) ? 0 : 1;
                $bIsParent = ($bUnitId == $unitKerjaId) ? 0 : 1;

                if ($aIsParent !== $bIsParent) return $aIsParent <=> $bIsParent;

                $aUnitName = !empty($a['is_plt_in_this_unit']) ? ($a['unit_kerja_plt_name'] ?? '') : ($a['unit_kerja_name'] ?? '');
                $bUnitName = !empty($b['is_plt_in_this_unit']) ? ($b['unit_kerja_plt_name'] ?? '') : ($b['unit_kerja_name'] ?? '');

                $cmpUnit = strnatcasecmp($aUnitName, $bUnitName);
                if ($cmpUnit !== 0) return $cmpUnit;
            }

            $asnA = $a['status_asn_id'] ? (int)$a['status_asn_id'] : 999;
            $asnB = $b['status_asn_id'] ? (int)$b['status_asn_id'] : 999;
            if ($asnA !== $asnB) return $asnA <=> $asnB;

            return strnatcasecmp($a['name'] ?? '', $b['name'] ?? '');
        });

        $data = [
            'unit_kerja' => $unitKerja,
            'target_unit_ids' => $targetUnitIds,
            'emails' => $emails,
            'showUnitKerjaColumn' => $showUnitKerjaColumn,
            'logoSrc' => $this->getLogoSrc(),
            'current_date' => formatTanggal('now'),
        ];

        $html = view('email/exports/unit_kerja_pdf', $data);
        $dompdf = $this->getDompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $asnSuffix = $this->getAsnSuffix($status_asn);

        return [
            'dompdf' => $dompdf,
            'filename' => url_title($unitKerja['nama_unit_kerja'] . $asnSuffix . ' ' . formatBulanTahun('now'), '_', true) . '.pdf'
        ];
    }

    public function generateAccountDetailPdf($unitKerjaId, $search = null, $status_asn = null, $bsre_status = null, $pimpinan_desa = 1, $sub_unit = 'with')
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $unitKerja = $this->unitKerjaModel->find($unitKerjaId);
        if (!$unitKerja) throw new Exception('Unit Kerja not found.');

        $children = $this->unitKerjaModel->where('parent_id', $unitKerjaId)->findAll();
        $childrenIds = array_column($children, 'id');
        $allUnitIds = array_merge([$unitKerjaId], $childrenIds);

        $targetUnitIds = (!empty($childrenIds) && $sub_unit === 'without') ? [$unitKerjaId] : $allUnitIds;
        $targetIdsString = implode(',', array_map('intval', $targetUnitIds));

        $isKecamatan = stripos($unitKerja['nama_unit_kerja'], 'Kecamatan') !== false;

        $builder = $this->emailModel->withDetails()
            ->select("(CASE WHEN emails.unit_kerja_plt_id IN ({$targetIdsString}) AND (emails.unit_kerja_id NOT IN ({$targetIdsString}) OR emails.unit_kerja_id IS NULL) THEN 1 ELSE 0 END) as is_plt_in_this_unit", false)
            ->groupStart()
                ->whereIn('emails.unit_kerja_id', $targetUnitIds)
                ->orWhereIn('emails.unit_kerja_plt_id', $targetUnitIds)
            ->groupEnd();

        if ($isKecamatan && $pimpinan_desa == 0) $builder->where('pimpinan_desa', 0);
        if ($search) {
            $builder->groupStart();
            $cleanSearch = str_replace([' ', '.', '-', '\''], '', $search);
            $builder->like('email', $search)
                ->orLike('name', $search)
                ->orLike('jabatan', $search)
                ->orLike('jabatan_plt', $search);

            if (is_numeric($cleanSearch) && strlen($cleanSearch) >= 10) {
                $hash = $cleanSearch;
                $builder->orWhere('nik', $hash)
                    ->orWhere('nip', $hash);
            }
            $builder->groupEnd();
        }
        if ($status_asn) $builder->where('emails.status_asn_id', $status_asn);
        if ($bsre_status) {
            if ($bsre_status === 'not_synced') {
                $builder->groupStart()->where('emails.bsre_status', null)->orWhere('emails.bsre_status', '')->groupEnd();
            } else {
                $builder->where('emails.bsre_status', $bsre_status);
            }
        }

        $emails = $builder->findAll();
        $uniqueUnitKerjaIds = array_unique(array_filter(array_column($emails, 'unit_kerja_id')));
        $showUnitKerjaColumn = count($uniqueUnitKerjaIds) > 1;

        $getJabatanRank = function($email) {
            $jab = strtoupper($email['jabatan'] ?? '');
            $plt = strtoupper($email['jabatan_plt'] ?? '');
            if (strpos($jab, 'SEKRETARIS DAERAH') !== false) return 1;
            if (strpos($jab, 'ASISTEN PEMERINTAHAN') !== false) return 2;
            if (strpos($jab, 'ASISTEN PEREKONOMIAN') !== false) return 3;
            if (strpos($jab, 'ASISTEN ADMINISTRASI') !== false) return 4;
            if (strpos($jab, 'ASISTEN') !== false) return 5;
            if (strpos($jab, 'STAF AHLI BIDANG HUKUM') !== false) return 6;
            if (strpos($jab, 'STAF AHLI BIDANG EKONOMI') !== false) return 7;
            if (strpos($jab, 'STAF AHLI BIDANG SOSIAL') !== false) return 8;
            if (strpos($jab, 'STAF AHLI') !== false) return 9;
            if (strpos($jab, 'KEPALA BAGIAN') !== false || strpos($plt, 'KEPALA BAGIAN') !== false) return 10;
            if (strpos($jab, 'KEPALA SUB BAGIAN') !== false || strpos($plt, 'KEPALA SUB BAGIAN') !== false) return 11;
            return 12;
        };

        usort($emails, function($a, $b) use ($unitKerjaId, $showUnitKerjaColumn, $getJabatanRank) {
            $eselonA = $a['eselon_id'] ? (int)$a['eselon_id'] : 999;
            $eselonB = $b['eselon_id'] ? (int)$b['eselon_id'] : 999;
            if ($eselonA !== $eselonB) return $eselonA <=> $eselonB;

            $rankA = $getJabatanRank($a);
            $rankB = $getJabatanRank($b);
            if ($rankA !== $rankB) return $rankA <=> $rankB;

            if ($showUnitKerjaColumn) {
                $aUnitId = !empty($a['is_plt_in_this_unit']) ? ($a['unit_kerja_plt_id'] ?? 0) : ($a['unit_kerja_id'] ?? 0);
                $bUnitId = !empty($b['is_plt_in_this_unit']) ? ($b['unit_kerja_plt_id'] ?? 0) : ($b['unit_kerja_id'] ?? 0);

                $aIsParent = ($aUnitId == $unitKerjaId) ? 0 : 1;
                $bIsParent = ($bUnitId == $unitKerjaId) ? 0 : 1;

                if ($aIsParent !== $bIsParent) return $aIsParent <=> $bIsParent;

                $aUnitName = !empty($a['is_plt_in_this_unit']) ? ($a['unit_kerja_plt_name'] ?? '') : ($a['unit_kerja_name'] ?? '');
                $bUnitName = !empty($b['is_plt_in_this_unit']) ? ($b['unit_kerja_plt_name'] ?? '') : ($b['unit_kerja_name'] ?? '');

                $cmpUnit = strnatcasecmp($aUnitName, $bUnitName);
                if ($cmpUnit !== 0) return $cmpUnit;
            }

            $asnA = $a['status_asn_id'] ? (int)$a['status_asn_id'] : 999;
            $asnB = $b['status_asn_id'] ? (int)$b['status_asn_id'] : 999;
            if ($asnA !== $asnB) return $asnA <=> $asnB;

            return strnatcasecmp($a['name'] ?? '', $b['name'] ?? '');
        });

        $data = [
            'unit_kerja' => $unitKerja,
            'target_unit_ids' => $targetUnitIds,
            'emails' => $emails,
            'showUnitKerjaColumn' => $showUnitKerjaColumn,
            'logoSrc' => $this->getLogoSrc(),
            'current_date' => formatTanggal('now'),
        ];

        $html = view('email/exports/account_detail_pdf', $data);
        $dompdf = $this->getDompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $asnSuffix = $this->getAsnSuffix($status_asn);

        return [
            'dompdf' => $dompdf,
            'filename' => url_title($unitKerja['nama_unit_kerja'] . ' Detail Akun' . $asnSuffix . ' ' . formatBulanTahun('now'), '_', true) . '.pdf'
        ];
    }

    public function generatePerjanjianKerjaPdf($username, ?int $historyId = null, array $options = [])
    {
        $email = $this->emailModel->withDetails()->where('emails.user', $username)->asArray()->first();
        if (!$email) throw new Exception('Email account not found.');

        $statusPppk = $this->statusAsnModel->where('nama_status_asn', 'PPPK')->first();
        $statusPppkPw = $this->statusAsnModel->where('nama_status_asn', 'PPPK PARUH WAKTU')->first();

        $isPppk = $statusPppk && $email['status_asn_id'] == $statusPppk['id'];
        $isPppkPw = $statusPppkPw && $email['status_asn_id'] == $statusPppkPw['id'];

        if (!$isPppk && !$isPppkPw) {
            throw new Exception('Perjanjian Kerja hanya tersedia untuk PPPK atau PPPK PARUH WAKTU.');
        }

        $template = $isPppk ? 'email/exports/perjanjian_kerja_pppk_template' : 'email/exports/perjanjian_kerja_template';
        $prefix = $isPppk ? 'pppk_' : 'pppk_paruh_waktu_';

        // Fallback to raw unit_kerja column if joined name is missing
        $name = $email['unit_kerja_name'] ?? $email['unit_kerja'] ?? 'N/A';
        
        $unitKerja = [
            'nama_unit_kerja' => $name
        ];
        
        if (!empty($email['parent_unit_kerja_name'])) {
            $unitKerja['nama_unit_kerja'] = $unitKerja['nama_unit_kerja'] . ' - ' . $email['parent_unit_kerja_name'];
        }

        if ($historyId) {
            $pkHistoryModel = new \App\Domains\Email\Models\PkHistoryModel();
            $pk_data = $pkHistoryModel->find($historyId);
        } else {
            $pk_data = $this->pkModel->where('email', $email['email'])->first();
        }

        $data = [
            'email' => $email,
            'unit_kerja' => $unitKerja,
            'logoSrc' => $this->getGarudaLogoSrc(),
            'pk_data' => $pk_data,
            'qr_pppk' => $options['qr_pppk'] ?? null,
            'qr_bupati' => $options['qr_bupati'] ?? null,
            'verify_url' => $options['verify_url'] ?? site_url('verifikasi/' . ($email['verification_token'] ?? $email['user'] ?? '')),
        ];

        $html = view($template, $data);
        $dompdf = $this->getDompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return [
            'dompdf' => $dompdf,
            'filename' => 'pk_' . $prefix . url_title($email['name'], '_', true) . '_' . ($email['nip'] ?? 'NIP_NONE') . '.pdf'
        ];
    }

    public function generatePerjanjianKerjaZip($unitKerjaId, $pkType = null)
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $unitKerja = $this->unitKerjaModel->find($unitKerjaId);
        if ($unitKerja && !empty($unitKerja['parent_id'])) {
            $parentUnit = $this->unitKerjaModel->find($unitKerja['parent_id']);
            if ($parentUnit) $unitKerja['nama_unit_kerja'] = $unitKerja['nama_unit_kerja'] . ', ' . $parentUnit['nama_unit_kerja'];
        }
        if (!$unitKerja) throw new Exception('Unit Kerja not found.');

        $children = $this->unitKerjaModel->where('parent_id', $unitKerjaId)->findAll();
        $childrenIds = array_column($children, 'id');
        
        $statusPppk = $this->statusAsnModel->where('nama_status_asn', 'PPPK')->first();
        $statusPppkPw = $this->statusAsnModel->where('nama_status_asn', 'PPPK PARUH WAKTU')->first();
        
        if (!$statusPppk && !$statusPppkPw) throw new Exception('PPPK status not configured.');

        $allowedStatusIds = [];
        if ($pkType === 'pppk') {
            if ($statusPppk) $allowedStatusIds[] = $statusPppk['id'];
        } elseif ($pkType === 'pppk_pw') {
            if ($statusPppkPw) $allowedStatusIds[] = $statusPppkPw['id'];
        } else {
            if ($statusPppk) $allowedStatusIds[] = $statusPppk['id'];
            if ($statusPppkPw) $allowedStatusIds[] = $statusPppkPw['id'];
        }

        if (empty($allowedStatusIds)) throw new Exception('No matching PPPK status found for this export type.');

        $allUnitIds = array_merge([$unitKerjaId], $childrenIds);
        $emails = $this->emailModel->withDetails()
            ->whereIn('unit_kerja_id', $allUnitIds)
            ->whereIn('emails.status_asn_id', $allowedStatusIds)
            ->orderBy('name', 'ASC')
            ->asArray()
            ->findAll();

        if (empty($emails)) throw new Exception('No email accounts found for this Unit Kerja.');

        // Pre-fetch all PK data to avoid N+1 queries
        $emailList = array_column($emails, 'email');
        $pkRaw = $this->pkModel->whereIn('email', $emailList)->asArray()->findAll();
        $pkMap = [];
        foreach ($pkRaw as $pk) {
            $pkMap[$pk['email']] = $pk;
        }

        $typeLabel = '';
        if ($pkType === 'pppk') $typeLabel = 'pppk_';
        elseif ($pkType === 'pppk_pw') $typeLabel = 'pppk_paruh_waktu_';

        $zip = new ZipArchive();
        $zipFileName = 'pk_' . $typeLabel . url_title($unitKerja['nama_unit_kerja'], '_', true) . '.zip';
        $tempZipPath = WRITEPATH . 'uploads/' . $zipFileName;
        
        if ($zip->open($tempZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            throw new Exception('Cannot create ZIP archive.');
        }

        $logoSrc = $this->getGarudaLogoSrc();
        $addedFiles = [];
        
        foreach ($emails as $email) {
            $uniqueKey = $email['user'];
            if (in_array($uniqueKey, $addedFiles)) continue;
            
            $isPppk = $statusPppk && $email['status_asn_id'] == $statusPppk['id'];
            $template = $isPppk ? 'email/exports/perjanjian_kerja_pppk_template' : 'email/exports/perjanjian_kerja_template';
            $filePrefix = $isPppk ? 'pppk_' : 'pppk_paruh_waktu_';

            $name = $email['unit_kerja_name'] ?? $email['unit_kerja'] ?? 'N/A';
            $itemUnitKerja = [
                'nama_unit_kerja' => $name
            ];
            if (!empty($email['parent_unit_kerja_name'])) {
                $itemUnitKerja['nama_unit_kerja'] = $itemUnitKerja['nama_unit_kerja'] . ' - ' . $email['parent_unit_kerja_name'];
            }

            $dompdf = $this->getDompdf();
            $pk_data = $pkMap[$email['email']] ?? null;
            $data = [
                'email' => $email,
                'unit_kerja' => $itemUnitKerja,
                'logoSrc' => $logoSrc,
                'pk_data' => $pk_data,
            ];
            
            $html = view($template, $data);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            
            $pdfOutput = $dompdf->output();
            $pdfFileName = 'pk_' . $filePrefix . url_title($email['name'], '_', true) . '_' . ($email['nip'] ?? 'NIP_NONE') . '.pdf';
            $zip->addFromString($pdfFileName, $pdfOutput);
            $addedFiles[] = $uniqueKey;
        }
        $zip->close();

        return [
            'path' => $tempZipPath,
            'filename' => $zipFileName
        ];
    }

    public function generatePerjanjianKerjaZipQueue($unitKerjaId, $pkType = null, $chunkLimit = 250)
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $unitKerja = $this->unitKerjaModel->find($unitKerjaId);
        if (!$unitKerja) {
            throw new Exception('Unit Kerja tidak ditemukan.');
        }

        $children = $this->unitKerjaModel->where('parent_id', $unitKerjaId)->findAll();
        $childrenIds = array_column($children, 'id');
        
        $statusPppk = $this->statusAsnModel->where('nama_status_asn', 'PPPK')->first();
        $statusPppkPw = $this->statusAsnModel->where('nama_status_asn', 'PPPK PARUH WAKTU')->first();
        
        if (!$statusPppk && !$statusPppkPw) {
            throw new Exception('Status PPPK belum dikonfigurasi.');
        }

        $allowedStatusIds = [];
        if ($pkType === 'pppk') {
            if ($statusPppk) $allowedStatusIds[] = $statusPppk['id'];
        } elseif ($pkType === 'pppk_pw') {
            if ($statusPppkPw) $allowedStatusIds[] = $statusPppkPw['id'];
        } else {
            if ($statusPppk) $allowedStatusIds[] = $statusPppk['id'];
            if ($statusPppkPw) $allowedStatusIds[] = $statusPppkPw['id'];
        }

        if (empty($allowedStatusIds)) {
            throw new Exception('Tidak ada status PPPK yang sesuai.');
        }

        $allUnitIds = array_merge([$unitKerjaId], $childrenIds);
        $emails = $this->emailModel->withDetails()
            ->whereIn('unit_kerja_id', $allUnitIds)
            ->whereIn('emails.status_asn_id', $allowedStatusIds)
            ->where('emails.deleted_at', null)
            ->orderBy('emails.name', 'ASC')
            ->asArray()
            ->findAll();

        if (empty($emails)) {
            throw new Exception('Tidak ada data PPPK pada unit kerja ini.');
        }

        // Pre-fetch all PK data to avoid N+1 queries
        $emailList = array_column($emails, 'email');
        $pkRaw = $this->pkModel->whereIn('email', $emailList)->asArray()->findAll();
        $pkMap = [];
        foreach ($pkRaw as $pk) {
            $pkMap[$pk['email']] = $pk;
        }

        $saveDir = WRITEPATH . 'uploads/exports/';
        if (!is_dir($saveDir)) {
            mkdir($saveDir, 0755, true);
        }

        $typeLabel = '';
        if ($pkType === 'pppk') $typeLabel = 'pppk_';
        elseif ($pkType === 'pppk_pw') $typeLabel = 'pppk_paruh_waktu_';

        $baseName = url_title($unitKerja['nama_unit_kerja'], '_', true);

        // Deduplicate emails by user account to prevent duplicate files
        $uniqueEmails = [];
        $seenUsers = [];
        foreach ($emails as $email) {
            $key = $email['user'] ?? $email['email'];
            if (isset($seenUsers[$key])) continue;
            $seenUsers[$key] = true;
            $uniqueEmails[] = $email;
        }

        $chunks = array_chunk($uniqueEmails, $chunkLimit);
        $totalParts = count($chunks);
        $results = [];
        $logoSrc = $this->getGarudaLogoSrc();

        foreach ($chunks as $chunkIdx => $chunkEmails) {
            $partNumber = $chunkIdx + 1;
            $partSuffix = ($totalParts > 1) ? '_part_' . $partNumber : '';
            $zipFileName = 'pk_' . $typeLabel . $baseName . $partSuffix . '.zip';
            $zipFilePath = $saveDir . $zipFileName;

            $zip = new \ZipArchive();
            if ($zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== TRUE) {
                throw new Exception("Gagal membuat arsip ZIP: $zipFileName");
            }

            $addedInZip = [];
            $counter = 0;

            foreach ($chunkEmails as $email) {
                $counter++;
                $isPppk = $statusPppk && $email['status_asn_id'] == $statusPppk['id'];
                $template = $isPppk ? 'email/exports/perjanjian_kerja_pppk_template' : 'email/exports/perjanjian_kerja_template';
                $filePrefix = $isPppk ? 'pppk_' : 'pppk_paruh_waktu_';

                $cleanName = url_title($email['name'], '_', true);
                $nip = $email['nip'] ?? 'NIP_NONE';
                $pdfFileName = 'pk_' . $filePrefix . $cleanName . '_' . $nip . '.pdf';

                if (isset($addedInZip[$pdfFileName])) {
                    $pdfFileName = 'pk_' . $filePrefix . $cleanName . '_' . ($email['user'] ?? uniqid()) . '.pdf';
                }
                $addedInZip[$pdfFileName] = true;

                $pk_data = $pkMap[$email['email']] ?? null;

                // Priority: physically signed TTE files if present
                $signedBupati = (!empty($pk_data['tte_bupati_file'])) ? WRITEPATH . 'uploads/signed_pk/' . $pk_data['tte_bupati_file'] : null;
                $signedPegawai = (!empty($pk_data['tte_pegawai_file'])) ? WRITEPATH . 'uploads/signed_pk/' . $pk_data['tte_pegawai_file'] : null;

                $pdfOutput = null;
                if ($signedBupati && file_exists($signedBupati)) {
                    $pdfOutput = file_get_contents($signedBupati);
                } elseif ($signedPegawai && file_exists($signedPegawai)) {
                    $pdfOutput = file_get_contents($signedPegawai);
                } else {
                    $name = $email['unit_kerja_name'] ?? $email['unit_kerja'] ?? 'N/A';
                    $itemUnitKerja = ['nama_unit_kerja' => $name];
                    if (!empty($email['parent_unit_kerja_name'])) {
                        $itemUnitKerja['nama_unit_kerja'] .= ' - ' . $email['parent_unit_kerja_name'];
                    }

                    $dompdf = $this->getDompdf();
                    $data = [
                        'email' => $email,
                        'unit_kerja' => $itemUnitKerja,
                        'logoSrc' => $logoSrc,
                        'pk_data' => $pk_data,
                    ];

                    $html = view($template, $data);
                    $dompdf->loadHtml($html);
                    $dompdf->setPaper('A4', 'portrait');
                    $dompdf->render();
                    $pdfOutput = $dompdf->output();

                    unset($dompdf);
                    unset($html);
                }

                if ($pdfOutput !== null) {
                    $zip->addFromString($pdfFileName, $pdfOutput);
                    unset($pdfOutput);
                }

                if ($counter % 50 === 0) {
                    gc_collect_cycles();
                }
            }

            $zip->close();

            $results[] = [
                'filename' => $zipFileName,
                'file_path' => 'uploads/exports/' . $zipFileName,
                'part' => $partNumber,
                'total_parts' => $totalParts,
                'count' => count($chunkEmails),
            ];
        }

        return $results;
    }


    public function generateUnitKerjaExcel($unitKerjaId, $params = [])
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $unitKerja = $this->unitKerjaModel->find($unitKerjaId);
        if (!$unitKerja) throw new Exception('Unit Kerja not found.');

        $children = $this->unitKerjaModel->where('parent_id', $unitKerjaId)->findAll();
        $childrenIds = array_column($children, 'id');
        $allUnitIds = array_merge([$unitKerjaId], $childrenIds);

        $sub_unit = $params['sub_unit'] ?? 'with';
        $targetUnitIds = (!empty($childrenIds) && $sub_unit === 'without') ? [$unitKerjaId] : $allUnitIds;

        $builder = $this->emailModel->withDetails()->whereIn('unit_kerja_id', $targetUnitIds);
        if (!empty($params['search'])) {
            $search = $params['search'];
            $builder->groupStart();
            $cleanSearch = str_replace([' ', '.', '-', '\''], '', $search);
            $builder->like('emails.email', $search)
                ->orLike('emails.name', $search)
                ->orLike('emails.jabatan', $search);

            if (is_numeric($cleanSearch) && strlen($cleanSearch) >= 10) {
                $hash = $cleanSearch;
                $builder->orWhere('emails.nik', $hash)
                    ->orWhere('emails.nip', $hash);
            }
            $builder->groupEnd();
        }
        if (!empty($params['status_asn'])) $builder->where('emails.status_asn_id', $params['status_asn']);
        if (!empty($params['bsre_status'])) {
            if ($params['bsre_status'] === 'not_synced') {
                $builder->groupStart()->where('emails.bsre_status', null)->orWhere('emails.bsre_status', '')->groupEnd();
            } else {
                $builder->where('emails.bsre_status', $params['bsre_status']);
            }
        }

        $emails = $builder->orderBy('emails.name', 'ASC')->findAll();
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Header
        $header = ['NO', 'NAMA', 'NIP', 'NIK', 'EMAIL', 'PASSWORD', 'UNIT KERJA'];
        $sheet->fromArray($header, NULL, 'A1');
        
        // Styling Header
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);
        
        // Data
        $data = [];
        $no = 1;
        foreach ($emails as $email) {
            $unitKerjaName = $email['unit_kerja_name'] ?? '';
            
            $data[] = [
                $no++,
                strtoupper($email['name'] ?? ''),
                $email['nip'] ?? '',
                $email['nik'] ?? '',
                $email['email'] ?? '',
                $email['password'] ?? '',
                strtoupper($unitKerjaName)
            ];
        }
        
        if (!empty($data)) {
            $sheet->fromArray($data, NULL, 'A2');
        }
        
        // Auto size columns
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $asnSuffix = $this->getAsnSuffix($params['status_asn'] ?? null);
        $filename = 'Detail Akun - ' . $unitKerja['nama_unit_kerja'] . ($asnSuffix ? ' -' . $asnSuffix : '') . '.xlsx';
        $path = WRITEPATH . 'uploads/' . url_title($filename, '_', true);
        
        $writer = new XlsxWriter($spreadsheet);
        $writer->save($path);
        
        return ['type' => 'excel', 'path' => $path, 'filename' => $filename];
    }

    public function generateUnitKerjaCsv($unitKerjaId, $params = [])
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $unitKerja = $this->unitKerjaModel->find($unitKerjaId);
        if (!$unitKerja) throw new Exception('Unit Kerja not found.');

        $children = $this->unitKerjaModel->where('parent_id', $unitKerjaId)->findAll();
        $childrenIds = array_column($children, 'id');
        $allUnitIds = array_merge([$unitKerjaId], $childrenIds);

        $sub_unit = $params['sub_unit'] ?? 'with';
        $targetUnitIds = (!empty($childrenIds) && $sub_unit === 'without') ? [$unitKerjaId] : $allUnitIds;

        $builder = $this->emailModel->whereIn('unit_kerja_id', $targetUnitIds);
        if (!empty($params['search'])) {
            $search = $params['search'];
            $builder->groupStart();
            $cleanSearch = str_replace([' ', '.', '-', '\''], '', $search);
            $builder->like('email', $search)
                ->orLike('name', $search)
                ->orLike('jabatan', $search);

            if (is_numeric($cleanSearch) && strlen($cleanSearch) >= 10) {
                $hash = $cleanSearch;
                $builder->orWhere('nik', $hash)
                    ->orWhere('nip', $hash);
            }
            $builder->groupEnd();
        }
        if (!empty($params['status_asn'])) $builder->where('emails.status_asn_id', $params['status_asn']);
        if (!empty($params['bsre_status'])) {
            if ($params['bsre_status'] === 'not_synced') {
                $builder->groupStart()->where('emails.bsre_status', null)->orWhere('emails.bsre_status', '')->groupEnd();
            } else {
                $builder->where('emails.bsre_status', $params['bsre_status']);
            }
        }

        $emails = $builder->findAll();
        $totalEmails = count($emails);
        $limit = 50;
        $unitKerjaName = $unitKerja['nama_unit_kerja'];
        $asnSuffix = $this->getAsnSuffix($params['status_asn'] ?? null);

        if ($totalEmails <= $limit) {
            $filename = url_title($unitKerjaName . $asnSuffix, '_', true) . '.csv';
            $path = WRITEPATH . 'uploads/' . $filename;
            $output = fopen($path, 'w');
            fputcsv($output, ['nama', 'emailAddress'], ',');
            foreach ($emails as $email) {
                fputcsv($output, [strtoupper($email['name']), $email['email']], ',');
            }
            fclose($output);
            return ['path' => $path, 'filename' => $filename, 'type' => 'csv'];
        } else {
            $zip = new ZipArchive();
            $zipFileName = url_title($unitKerjaName . $asnSuffix, '_', true) . '.zip';
            $tempZipPath = WRITEPATH . 'uploads/' . $zipFileName;
            if ($zip->open($tempZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
                throw new Exception('Cannot create ZIP archive.');
            }

            $chunks = array_chunk($emails, $limit);
            $fileCount = 1;
            foreach ($chunks as $chunk) {
                $csvFileName = url_title($unitKerjaName . $asnSuffix, '_', true) . '_part_' . $fileCount . '.csv';
                $stream = fopen('php://memory', 'w+');
                fputcsv($stream, ['nama', 'emailAddress'], ',');
                foreach ($chunk as $email) {
                    fputcsv($stream, [strtoupper($email['name']), $email['email']], ',');
                }
                rewind($stream);
                $csvContent = stream_get_contents($stream);
                fclose($stream);
                $zip->addFromString($csvFileName, $csvContent);
                $fileCount++;
            }
            $zip->close();
            return ['path' => $tempZipPath, 'filename' => $zipFileName, 'type' => 'zip'];
        }
    }

    public function generateAndSavePerjanjianKerja($emailId, $unitId)
    {
        $email = $this->emailModel->withDetails()->asArray()->find($emailId);
        if (!$email) throw new Exception('Email not found');

        $statusPppk = $this->statusAsnModel->where('nama_status_asn', 'PPPK')->first();
        $isPppk = $statusPppk && $email['status_asn_id'] == $statusPppk['id'];
        $template = $isPppk ? 'email/exports/perjanjian_kerja_pppk_template' : 'email/exports/perjanjian_kerja_template';
        $name = $email['unit_kerja_name'] ?? $email['unit_kerja'] ?? 'N/A';
        $unitKerja = [
            'nama_unit_kerja' => $name
        ];
        if (!empty($email['parent_unit_kerja_name'])) {
            $unitKerja['nama_unit_kerja'] = $unitKerja['nama_unit_kerja'] . ' - ' . $email['parent_unit_kerja_name'];
        }

        $logoSrc = $this->getGarudaLogoSrc();
        $pk_data = $this->pkModel->where('email', $email['email'])->first();

        $data = [
            'email' => $email,
            'unit_kerja' => $unitKerja,
            'logoSrc' => $logoSrc,
            'pk_data' => $pk_data,
        ];

        $html = view($template, $data);
        $dompdf = $this->getDompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $output = $dompdf->output();
        $baseTempDir = WRITEPATH . 'uploads/temp_export_' . $unitId;
        if (!is_dir($baseTempDir)) {
            mkdir($baseTempDir, 0775, true);
        }

        $filePrefix = $isPppk ? 'pppk_' : 'pppk_paruh_waktu_';
        $filename = 'pk_' . $filePrefix . url_title($email['name'], '_', true) . '_' . ($email['nip'] ?? 'NIP_NONE') . '.pdf';
        file_put_contents($baseTempDir . '/' . $filename, $output);
        
        return true;
    }
}
