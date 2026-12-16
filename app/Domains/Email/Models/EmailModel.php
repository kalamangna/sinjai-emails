<?php

namespace App\Domains\Email\Models;

use CodeIgniter\Model;

class EmailModel extends Model
{
    protected $table = 'emails';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'email',
        'domain',
        'unit_kerja_id',
        'unit_kerja_plt_id',
        'mtime',
        'suspended_login',
        'diskquota',
        'humandiskquota',
        '_diskquota',
        'diskused',
        'humandiskused',
        '_diskused',
        'diskusedpercent',
        'diskusedpercent_float',
        'user',
        'verification_token',
        'password',
        'nik',
        'name',
        'gelar_depan',
        'gelar_belakang',
        'nip',
        'tempat_lahir',
        'tanggal_lahir',
        'pendidikan',
        'jabatan',
        'jabatan_plt',
        'golongan',
        'pangkat_golruang',
        'pangkat_nama',
        'status_asn_id',
        'eselon_id',
        'bsre_status',
        'pimpinan',
        'pimpinan_desa',
        'pensiun_at',
    ];
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';
    protected $returnType = 'array';
    
    protected $beforeInsert = ['normalizeData', 'ensureVerificationToken'];
    protected $beforeUpdate = ['normalizeData'];

    protected function normalize($value)
    {
        if (empty($value)) return $value;
        return str_replace([' ', '.', '-', '\''], '', $value);
    }

    protected function normalizeData(array $data)
    {
        if (isset($data['data'])) {
            if (isset($data['data']['nik'])) {
                $data['data']['nik'] = $this->normalize($data['data']['nik']);
            }
            
            if (isset($data['data']['nip'])) {
                $data['data']['nip'] = $this->normalize($data['data']['nip']);
            }
        }
        return $data;
    }

    /**
     * Hasilkan token acak 32 karakter heksadesimal untuk URL verifikasi publik.
     */
    public static function generateVerificationToken(): string
    {
        return bin2hex(random_bytes(16));
    }

    /**
     * Pastikan setiap akun baru memiliki verification_token sebelum disimpan.
     */
    protected function ensureVerificationToken(array $data)
    {
        if (isset($data['data']) && empty($data['data']['verification_token'])) {
            $data['data']['verification_token'] = self::generateVerificationToken();
        }
        return $data;
    }

    /**
     * Ambil token verifikasi akun, atau buat dan simpan jika belum tersedia.
     */
    public function resolveVerificationToken(array $email): ?string
    {
        if (!empty($email['verification_token'])) {
            return $email['verification_token'];
        }

        if (empty($email['id'])) {
            return null;
        }

        $token = self::generateVerificationToken();
        $this->update($email['id'], ['verification_token' => $token]);

        return $token;
    }
    
    // Default columns to fetch for the email dashboard/detail
    protected $standardColumns = 'emails.*';

    public function __construct()
    {
        parent::__construct();
    }

    public function withDetails()
    {
        return $this->select($this->standardColumns . ', unit_kerja.nama_unit_kerja as unit_kerja_name, unit_kerja.parent_id as parent_unit_kerja_id, parent_unit_kerja.nama_unit_kerja as parent_unit_kerja_name, unit_kerja_plt.nama_unit_kerja as unit_kerja_plt_name, unit_kerja_plt.parent_id as parent_unit_kerja_plt_id, parent_unit_kerja_plt.nama_unit_kerja as parent_unit_kerja_plt_name, status_asn.nama_status_asn as status_asn, eselon.nama_eselon as eselon_name')
            ->join('unit_kerja', 'unit_kerja.id = emails.unit_kerja_id', 'left')
            ->join('unit_kerja as parent_unit_kerja', 'parent_unit_kerja.id = unit_kerja.parent_id', 'left')
            ->join('unit_kerja as unit_kerja_plt', 'unit_kerja_plt.id = emails.unit_kerja_plt_id', 'left')
            ->join('unit_kerja as parent_unit_kerja_plt', 'parent_unit_kerja_plt.id = unit_kerja_plt.parent_id', 'left')
            ->join('status_asn', 'status_asn.id = emails.status_asn_id', 'left')
            ->join('eselon', 'eselon.id = emails.eselon_id', 'left');
    }

    public function getPimpinanDesaBuilder()
    {
        return $this->withDetails()
            ->where('pimpinan_desa', 1)
            ->where('unit_kerja.nama_unit_kerja NOT LIKE', '%Kelurahan%');
    }

    public function getPimpinanBuilder()
    {
        return $this->withDetails()
            ->where('pimpinan', 1);
    }

    public function email_exists($email)
    {
        return $this->where('email', $email)->countAllResults() > 0;
    }

    /**
     * Upserts an array of email data.
     *
     * @param array $emails
     * @return void
     */
    public function upsertBatch(array $emails)
    {
        if (empty($emails)) {
            return;
        }

        // Process in chunks to avoid extremely large SQL queries
        foreach (array_chunk($emails, 500) as $chunk) {
            $email_addresses = array_column($chunk, 'email');
            $existing_emails = $this->withDeleted()->whereIn('email', $email_addresses)->findColumn('email') ?? [];
            $existing_emails_map = array_flip($existing_emails);

            $to_insert = [];
            $to_update = [];

            foreach ($chunk as $emailData) {
                $data = [
                    'email' => $emailData['email'],
                    'domain' => $emailData['domain'] ?? null,
                    'mtime' => $emailData['mtime'] ?? null,
                    'suspended_login' => $emailData['suspended_login'] ?? ($emailData['suspended'] ?? 0),
                    'diskquota' => $emailData['diskquota'] ?? null,
                    'humandiskquota' => $emailData['humandiskquota'] ?? null,
                    '_diskquota' => $emailData['_diskquota'] ?? null,
                    'diskused' => $emailData['diskused'] ?? null,
                    'humandiskused' => $emailData['humandiskused'] ?? null,
                    '_diskused' => $emailData['_diskused'] ?? null,
                    'diskusedpercent' => $emailData['diskusedpercent'] ?? null,
                    'diskusedpercent_float' => $emailData['diskusedpercent_float'] ?? null,
                    'user' => explode('@', $emailData['email'])[0] ?? null,
                ];

                if (isset($existing_emails_map[$emailData['email']])) {
                    // Don't update unit_kerja, identity, and password during sync
                    unset($data['unit_kerja_id']);
                    unset($data['password']);
                    unset($data['nik']);
                    unset($data['nip']);
                    unset($data['name']);
                    $to_update[] = $data;
                } else {
                    $to_insert[] = $data;
                }
            }

            if (!empty($to_insert)) {
                $this->insertBatch($to_insert);
            }

            if (!empty($to_update)) {
                $this->updateBatch($to_update, 'email');
            }
        }
    }
}
