<?php

namespace App\Domains\Website\Models;

use CodeIgniter\Model;

class WebDesaKelurahanModel extends Model
{
    protected $table            = 'web_desa_kelurahan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kecamatan',
        'desa_kelurahan',
        'domain',
        'ip_address',
        'hosting_provider',
        'hosting_status',
        'status',
        'tanggal_berakhir',
        'is_auto_renew',
        'sisa_hari',
        'platform_id',
        'dikelola_kominfo',
        'keterangan'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
