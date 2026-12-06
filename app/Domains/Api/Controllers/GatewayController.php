<?php

namespace App\Domains\Api\Controllers;

use App\Shared\BaseController;
use App\Domains\Email\Models\EmailModel;
use App\Shared\Models\StatusAsnModel;
use App\Shared\Services\SystemHealthService;
use CodeIgniter\API\ResponseTrait;

class GatewayController extends BaseController
{
    use ResponseTrait;

    protected $emailModel;

    public function __construct()
    {
        $this->emailModel = new EmailModel();
    }

    /**
     * Internal Health Check for Dashboard
     */
    public function healthCheck()
    {
        // Tutup penulisan session agar proses ini tidak nge-block request lain (Session Lock)
        session_write_close();
        
        $healthService = new SystemHealthService();
        $results = $healthService->getHealthStatus();
        return $this->respond($results);
    }

    /**
     * Display API Documentation page for administrators
     */
    public function index()
    {
        $appSettingModel = new \App\Shared\Models\AppSettingModel();
        $token = $appSettingModel->where('key', 'api_gateway_token')->first();
        
        // Fallback to env if not in database yet (though sync:all should handle it)
        $displayToken = $token['value'] ?? env('API_GATEWAY_TOKEN') ?? 'BELUM_DIATUR';

        $unitModel = new \App\Domains\UnitKerja\Models\UnitKerjaModel();
        $units = $unitModel->orderBy('nama_unit_kerja', 'ASC')->findAll();

        $data = [
            'title' => 'Panduan API',
            'token' => $displayToken,
            'base_url' => base_url('api/v1'),
            'units' => $units
        ];

        return view('api/index', $data);
    }

    /**
     * List all active emails with basic profile info
     */
    public function listEmails()
    {
        $builder = $this->emailModel->select('emails.email, emails.name, emails.nik, emails.nip, emails.jabatan, emails.bsre_status, u1.nama_unit_kerja as unit_kerja, u2.nama_unit_kerja as parent_unit_kerja, COALESCE(u1.api_unit_id, u2.api_unit_id) as api_unit_id')
            ->join('unit_kerja u1', 'u1.id = emails.unit_kerja_id', 'left')
            ->join('unit_kerja u2', 'u2.id = u1.parent_id', 'left');

        $builder = $this->applyQueryFilters($builder);
        $emails = $builder->orderBy('emails.email', 'ASC')->findAll();

        return $this->respond([
            'status' => 'success',
            'count'  => count($emails),
            'data'   => $emails
        ]);
    }

    /**
     * List PPPK Penuh Waktu employees
     */
    public function listPppkPenuh()
    {
        $statusAsnModel = new StatusAsnModel();
        $status = $statusAsnModel->where('nama_status_asn', 'PPPK')->first();

        if (!$status) {
            return $this->respond(['status' => 'success', 'count' => 0, 'data' => []]);
        }

        $builder = $this->emailModel->select('emails.email, emails.name, emails.nik, emails.nip, emails.jabatan, emails.bsre_status, u1.nama_unit_kerja as unit_kerja, u2.nama_unit_kerja as parent_unit_kerja, COALESCE(u1.api_unit_id, u2.api_unit_id) as api_unit_id')
            ->join('unit_kerja u1', 'u1.id = emails.unit_kerja_id', 'left')
            ->join('unit_kerja u2', 'u2.id = u1.parent_id', 'left')
            ->where('emails.status_asn_id', $status['id']);

        $builder = $this->applyQueryFilters($builder);
        $data = $builder->orderBy('emails.name', 'ASC')->findAll();

        return $this->respond([
            'status' => 'success',
            'count'  => count($data),
            'data'   => $data
        ]);
    }

    /**
     * List PPPK Paruh Waktu employees
     */
    public function listPppkParuh()
    {
        $statusAsnModel = new StatusAsnModel();
        $status = $statusAsnModel->where('nama_status_asn', 'PPPK PARUH WAKTU')->first();

        if (!$status) {
            return $this->respond(['status' => 'success', 'count' => 0, 'data' => []]);
        }

        $builder = $this->emailModel->select('emails.email, emails.name, emails.nik, emails.nip, emails.jabatan, emails.bsre_status, u1.nama_unit_kerja as unit_kerja, u2.nama_unit_kerja as parent_unit_kerja, COALESCE(u1.api_unit_id, u2.api_unit_id) as api_unit_id')
            ->join('unit_kerja u1', 'u1.id = emails.unit_kerja_id', 'left')
            ->join('unit_kerja u2', 'u2.id = u1.parent_id', 'left')
            ->where('emails.status_asn_id', $status['id']);

        $builder = $this->applyQueryFilters($builder);
        $data = $builder->orderBy('emails.name', 'ASC')->findAll();

        return $this->respond([
            'status' => 'success',
            'count'  => count($data),
            'data'   => $data
        ]);
    }

    /**
     * List PNS employees
     */
    public function listPns()
    {
        $statusAsnModel = new StatusAsnModel();
        $pnsStatus = $statusAsnModel->where('nama_status_asn', 'PNS')->first();

        if (!$pnsStatus) {
            return $this->respond(['status' => 'success', 'count' => 0, 'data' => []]);
        }

        $builder = $this->emailModel->select('emails.email, emails.name, emails.nik, emails.nip, emails.jabatan, emails.bsre_status, u1.nama_unit_kerja as unit_kerja, u2.nama_unit_kerja as parent_unit_kerja, COALESCE(u1.api_unit_id, u2.api_unit_id) as api_unit_id')
            ->join('unit_kerja u1', 'u1.id = emails.unit_kerja_id', 'left')
            ->join('unit_kerja u2', 'u2.id = u1.parent_id', 'left')
            ->where('emails.status_asn_id', $pnsStatus['id']);

        $builder = $this->applyQueryFilters($builder);
        $pns = $builder->orderBy('emails.name', 'ASC')->findAll();

        return $this->respond([
            'status' => 'success',
            'count'  => count($pns),
            'data'   => $pns
        ]);
    }

    /**
     * List emails by Unit Kerja ID or External API Unit ID (Including Descendants)
     */
    public function listByUnit($unitId)
    {
        $unitModel = new \App\Domains\UnitKerja\Models\UnitKerjaModel();
        
        // 1. Try to find the unit by api_unit_id (External)
        $unit = $unitModel->where('api_unit_id', $unitId)->first();
        
        // 2. Fallback to local ID if not found by api_unit_id
        if (!$unit) {
            $unit = $unitModel->find($unitId);
        }

        if (!$unit) {
            return $this->failNotFound('Unit kerja tidak ditemukan.');
        }

        // 3. Find all child units
        $childIds = $unitModel->where('parent_id', $unit['id'])->select('id')->findAll();
        $targetIds = array_column($childIds, 'id');
        $targetIds[] = $unit['id']; // Include the main unit itself

        $builder = $this->emailModel->select('emails.email, emails.name, emails.nik, emails.nip, emails.jabatan, emails.bsre_status, u1.nama_unit_kerja as unit_kerja, u2.nama_unit_kerja as parent_unit_kerja, COALESCE(u1.api_unit_id, u2.api_unit_id) as api_unit_id')
            ->join('unit_kerja u1', 'u1.id = emails.unit_kerja_id', 'left')
            ->join('unit_kerja u2', 'u2.id = u1.parent_id', 'left')
            ->whereIn('emails.unit_kerja_id', $targetIds);

        $builder = $this->applyQueryFilters($builder);
        $emails = $builder->orderBy('emails.name', 'ASC')->findAll();

        return $this->respond([
            'status' => 'success',
            'count'  => count($emails),
            'unit_id' => $unit['id'],
            'api_unit_id' => $unit['api_unit_id'],
            'nama_unit_kerja' => $unit['nama_unit_kerja'],
            'data'   => $emails
        ]);
    }

    /**
     * Apply URL query filters to the builder
     */
    private function applyQueryFilters($builder)
    {
        $request = \Config\Services::request();
        
        if ($name = $request->getGet('name')) {
            $builder->like('emails.name', $name);
        }
        if ($email = $request->getGet('email')) {
            $builder->like('emails.email', $email);
        }
        if ($nip = $request->getGet('nip')) {
            $builder->where('emails.nip', $nip);
        }
        if ($nik = $request->getGet('nik')) {
            $builder->where('emails.nik', $nik);
        }
        if ($jabatan = $request->getGet('jabatan')) {
            $builder->like('emails.jabatan', $jabatan);
        }
        if ($status = $request->getGet('bsre_status')) {
            $builder->where('emails.bsre_status', $status);
        }
        if ($apiUnitId = $request->getGet('api_unit_id')) {
            $builder->groupStart()
                    ->where('u1.api_unit_id', $apiUnitId)
                    ->orWhere('u2.api_unit_id', $apiUnitId)
                    ->groupEnd();
        }
        if ($unitKerja = $request->getGet('unit_kerja')) {
            $builder->like('u1.nama_unit_kerja', $unitKerja);
        }
        if ($parentUnitKerja = $request->getGet('parent_unit_kerja')) {
            $builder->like('u2.nama_unit_kerja', $parentUnitKerja);
        }

        return $builder;
    }

    /**
     * Daftar website OPD, Kecamatan, Kelurahan, dan Desa untuk sinkronisasi WebMon.
     */
    public function listWebsites()
    {
        $db = \Config\Database::connect();

        $desaKelurahan = $db->table('web_desa_kelurahan w')
            ->select('w.kecamatan, w.desa_kelurahan, w.domain, w.status, w.keterangan, p.nama_platform as platform')
            ->join('platforms p', 'p.id = w.platform_id', 'left')
            ->where('w.domain IS NOT NULL')
            ->where('w.domain !=', '')
            ->get()
            ->getResultArray();

        $opdRows = $db->table('web_opd w')
            ->select('uk.nama_unit_kerja, w.domain, w.status, w.keterangan, p.nama_platform as platform')
            ->join('unit_kerja uk', 'uk.id = w.unit_kerja_id', 'inner')
            ->join('platforms p', 'p.id = w.platform_id', 'left')
            ->where('w.domain IS NOT NULL')
            ->where('w.domain !=', '')
            ->get()
            ->getResultArray();

        $websites = [];

        foreach ($desaKelurahan as $row) {
            $domain = strtolower(trim((string) preg_replace('#^https?://#i', '', (string) $row['domain']), "/ \t\r\n"));
            if ($domain === '') {
                continue;
            }

            $isKelurahan = stripos((string) $row['desa_kelurahan'], 'KELURAHAN') !== false;
            $category = $isKelurahan ? 'kelurahan' : 'desa';
            $kecamatan = ucwords(strtolower(trim((string) $row['kecamatan'])));
            $parentRegion = str_starts_with(strtolower($kecamatan), 'kecamatan') ? $kecamatan : "Kecamatan {$kecamatan}";

            $platform = $row['platform'] ?: null;
            if ($platform === 'KOMINFO') {
                $platform = $isKelurahan ? 'CMS Kelurahan' : 'CMS Desa';
            }

            $websites[] = [
                'name' => $this->formatTitleName((string) $row['desa_kelurahan']),
                'domain' => $domain,
                'category' => $category,
                'parent_region' => $parentRegion,
                'platform' => $platform,
                'status' => strtoupper(trim((string) $row['status'])),
                'keterangan' => $row['keterangan'] ?: null,
            ];
        }

        foreach ($opdRows as $row) {
            $domain = strtolower(trim((string) preg_replace('#^https?://#i', '', (string) $row['domain']), "/ \t\r\n"));
            if ($domain === '') {
                continue;
            }

            $rawName = (string) $row['nama_unit_kerja'];
            $isKecamatan = preg_match('/^(kantor\s+)?kecamatan\b/i', trim($rawName)) === 1;

            $websites[] = [
                'name' => $this->formatTitleName($rawName),
                'domain' => $domain,
                'category' => $isKecamatan ? 'kecamatan' : 'opd',
                'parent_region' => $isKecamatan ? 'Kabupaten Sinjai' : 'Pemerintah Kabupaten Sinjai',
                'platform' => $row['platform'] ?: ($isKecamatan ? 'CMS Kecamatan' : 'CMS OPD'),
                'status' => strtoupper(trim((string) $row['status'])),
                'keterangan' => $row['keterangan'] ?: null,
            ];
        }

        return $this->respond([
            'status' => 'success',
            'count' => count($websites),
            'data' => $websites,
        ]);
    }

    /**
     * Merapikan kapitalisasi nama instansi atau wilayah dengan menjaga kata hubung dan akronim.
     */
    private function formatTitleName(string $raw): string
    {
        $title = ucwords(mb_strtolower(trim($raw)));
        $title = str_replace(' Dan ', ' dan ', $title);

        return (string) preg_replace_callback(
            '/\b(Rsud|Dprd|Bpbd|Bappeda|Bpkad|Bkpsdma|Dukcapil|Ppid|Ukm|Sdm|Sda)\b/i',
            static fn (array $matches): string => strtoupper($matches[1]),
            $title
        );
    }
}
