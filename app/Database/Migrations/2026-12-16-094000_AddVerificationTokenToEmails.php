<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVerificationTokenToEmails extends Migration
{
    public function up()
    {
        $fields = [
            'verification_token' => [
                'type'       => 'VARCHAR',
                'constraint' => 64,
                'null'       => true,
                'after'      => 'user',
            ],
        ];

        $this->forge->addColumn('emails', $fields);
        $this->db->query('ALTER TABLE emails ADD UNIQUE INDEX uniq_emails_verification_token (verification_token)');

        // Isi token acak untuk seluruh data akun yang sudah ada
        $rows = $this->db->table('emails')
            ->select('id')
            ->where('verification_token IS NULL', null, false)
            ->get()
            ->getResultArray();

        foreach ($rows as $row) {
            $token = bin2hex(random_bytes(16));
            $this->db->table('emails')
                ->where('id', $row['id'])
                ->update(['verification_token' => $token]);
        }
    }

    public function down()
    {
        $this->db->query('ALTER TABLE emails DROP INDEX uniq_emails_verification_token');
        $this->forge->dropColumn('emails', 'verification_token');
    }
}
