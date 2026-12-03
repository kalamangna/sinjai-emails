<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIsAutoRenewToWebDesaKelurahan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('web_desa_kelurahan', [
            'is_auto_renew' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'null'       => false,
                'after'      => 'tanggal_berakhir',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('web_desa_kelurahan', 'is_auto_renew');
    }
}
