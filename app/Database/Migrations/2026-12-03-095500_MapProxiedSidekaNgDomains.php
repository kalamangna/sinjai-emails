<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MapProxiedSidekaNgDomains extends Migration
{
    /**
     * Daftar 22 domain desa yang di-reverse-proxy Apache server1 ke 103.8.238.19 (SIDEKA-NG).
     *
     * @var array<int, string>
     */
    private array $domains = [
        'bijinangka.desa.id',
        'biroro.desa.id',
        'bontosinala-sinjai.desa.id',
        'bontotengnga.desa.id',
        'buhungpitue.desa.id',
        'bulutellue.desa.id',
        'erabaru-sinjai.desa.id',
        'kampala-sinjaitimur.desa.id',
        'lasiai.desa.id',
        'pattongko-tellulimpoe.desa.id',
        'polewali-sinjai.desa.id',
        'pulaupadaelo.desa.id',
        'salohe.desa.id',
        'sanjai.desa.id',
        'saotanre.desa.id',
        'saotengah.desa.id',
        'saotengnga.desa.id',
        'saukang-sinjai.desa.id',
        'songing.desa.id',
        'talle-sinjai.desa.id',
        'tellulimpoe-sinjai.desa.id',
        'turunganbaji.desa.id',
    ];

    public function up()
    {
        $sideka = $this->db->table('platforms')
            ->where('nama_platform', 'SIDEKA-NG')
            ->get()
            ->getRowArray();

        if ($sideka) {
            $this->db->table('web_desa_kelurahan')
                ->whereIn('domain', $this->domains)
                ->update(['platform_id' => $sideka['id']]);
        }
    }

    public function down()
    {
        $kominfo = $this->db->table('platforms')
            ->where('nama_platform', 'KOMINFO')
            ->get()
            ->getRowArray();

        if ($kominfo) {
            $this->db->table('web_desa_kelurahan')
                ->whereIn('domain', $this->domains)
                ->update(['platform_id' => $kominfo['id']]);
        }
    }
}
