<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MapKomdigiParkingDomainsToSidekaNg extends Migration
{
    /**
     * Daftar 9 domain desa dengan nameserver ns1.komdigi.desa.id yang mengarah ke 45.126.56.83
     * (mengecualikan barania.desa.id yang tetap pada platform MANDIRI).
     *
     * @var array<int, string>
     */
    private array $domains = [
        'pulauharapan.desa.id',
        'bontosalama.desa.id',
        'gunungperak.desa.id',
        'kompang.desa.id',
        'saohiring.desa.id',
        'bongkilengkese-sinjai.desa.id',
        'kaloling.desa.id',
        'kalobba.desa.id',
        'lembanglohe-tellulimpoe.desa.id',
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
