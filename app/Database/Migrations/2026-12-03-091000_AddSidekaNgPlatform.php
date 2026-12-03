<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSidekaNgPlatform extends Migration
{
    public function up()
    {
        $existing = $this->db->table('platforms')
            ->where('nama_platform', 'SIDEKA-NG')
            ->get()
            ->getRowArray();

        if (!$existing) {
            $now = date('Y-m-d H:i:s');
            $this->db->table('platforms')->insert([
                'nama_platform' => 'SIDEKA-NG',
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
            $sidekaId = $this->db->insertID();
        } else {
            $sidekaId = $existing['id'];
        }

        // Petakan website desa yang di-host di server SIDEKA-NG (103.225.242.176 / domain.layanan.go.id)
        if ($sidekaId) {
            $this->db->table('web_desa_kelurahan')
                ->where('ip_address', '103.225.242.176')
                ->update(['platform_id' => $sidekaId]);
        }
    }

    public function down()
    {
        $sideka = $this->db->table('platforms')
            ->where('nama_platform', 'SIDEKA-NG')
            ->get()
            ->getRowArray();

        if ($sideka) {
            $mandiri = $this->db->table('platforms')
                ->where('nama_platform', 'MANDIRI')
                ->get()
                ->getRowArray();

            $this->db->table('web_desa_kelurahan')
                ->where('platform_id', $sideka['id'])
                ->update(['platform_id' => $mandiri['id'] ?? null]);

            $this->db->table('platforms')
                ->where('id', $sideka['id'])
                ->delete();
        }
    }
}
