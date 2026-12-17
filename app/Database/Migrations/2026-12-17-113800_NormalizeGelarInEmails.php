<?php

namespace App\Database\Migrations;

use App\Domains\Email\Services\EmailService;
use CodeIgniter\Database\Migration;

class NormalizeGelarInEmails extends Migration
{
    public function up()
    {
        $emailService = new EmailService();

        $rows = $this->db->table('emails')
            ->select('id, gelar_depan, gelar_belakang')
            ->groupStart()
                ->where("gelar_depan IS NOT NULL AND gelar_depan != ''", null, false)
                ->orWhere("gelar_belakang IS NOT NULL AND gelar_belakang != ''", null, false)
            ->groupEnd()
            ->get()
            ->getResultArray();

        foreach ($rows as $row) {
            $normDepan = $emailService->normalizeGelar($row['gelar_depan'] ?? null, true);
            $normBelakang = $emailService->normalizeGelar($row['gelar_belakang'] ?? null, false);

            $update = [];
            if ($normDepan !== ($row['gelar_depan'] ?? null)) {
                $update['gelar_depan'] = $normDepan;
            }
            if ($normBelakang !== ($row['gelar_belakang'] ?? null)) {
                $update['gelar_belakang'] = $normBelakang;
            }

            if (!empty($update)) {
                $this->db->table('emails')->where('id', $row['id'])->update($update);
            }
        }
    }

    public function down()
    {
        // Normalisasi data tidak perlu dibatalkan secara destruktif
    }
}
