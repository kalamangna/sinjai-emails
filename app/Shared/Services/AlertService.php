<?php

namespace App\Shared\Services;

use App\Domains\Email\Models\EmailModel;
use App\Domains\Website\Models\WebDesaKelurahanModel;
use App\Shared\Libraries\TelegramLibrary;
use CodeIgniter\CLI\CLI;

class AlertService
{
    protected $telegram;

    public function __construct()
    {
        $this->telegram = new TelegramLibrary();
    }

    /**
     * Nama objek sinkronisasi baku dan konsisten untuk semua mode
     */
    public static function getSyncObjectName(string $mode): string
    {
        switch (strtoupper(trim($mode))) {
            case 'HARIAN':
                return 'TTE Pimpinan';
            case 'MINGGUAN':
                return 'Email & Website';
            case 'BULANAN':
                return 'Data & TTE Pegawai';
            case 'DATA PEGAWAI':
                return 'Data Pegawai';
            case 'STATUS TTE':
                return 'TTE Pegawai';
            case 'PENUH':
            default:
                return 'Semua Data';
        }
    }

    public function getHighQuotaAccounts(float $threshold = 90.0)
    {
        $emailModel = new EmailModel();
        return $emailModel->select('emails.*, unit_kerja.nama_unit_kerja as unit_name')
                          ->join('unit_kerja', 'unit_kerja.id = emails.unit_kerja_id', 'left')
                          ->where('emails.diskusedpercent_float >=', $threshold)
                          ->orderBy('emails.diskusedpercent_float', 'DESC')
                          ->findAll();
    }

    public function getExpiredTtePimpinan()
    {
        $emailModel = new EmailModel();
        return $emailModel->select('emails.email, emails.name, emails.nip, emails.nik, emails.jabatan, unit_kerja.nama_unit_kerja as unit_name')
                          ->join('unit_kerja', 'unit_kerja.id = emails.unit_kerja_id', 'inner')
                          ->where('emails.bsre_status', 'EXPIRED')
                          ->where('emails.deleted_at IS NULL')
                          ->where('emails.unit_kerja_id IS NOT NULL')
                          ->groupStart()
                              ->where('emails.pimpinan', 1)
                              ->orWhere('emails.pimpinan_desa', 1)
                          ->groupEnd()
                          ->orderBy('emails.pimpinan', 'DESC')
                          ->orderBy('unit_kerja.nama_unit_kerja', 'ASC')
                          ->orderBy('emails.name', 'ASC')
                          ->findAll();
    }

    public function getExpiredTtePegawaiGroupedByUnitKerja()
    {
        $db = \Config\Database::connect();
        return $db->query("
            SELECT 
                COALESCE(p.nama_unit_kerja, u.nama_unit_kerja) as unit_name,
                COUNT(e.id) as total
            FROM emails e
            INNER JOIN unit_kerja u ON u.id = e.unit_kerja_id
            LEFT JOIN unit_kerja p ON p.id = COALESCE(u.parent_id, u.id)
            WHERE e.bsre_status = 'EXPIRED'
              AND e.deleted_at IS NULL
              AND e.unit_kerja_id IS NOT NULL
              AND (e.pimpinan = 0 OR e.pimpinan IS NULL)
              AND (e.pimpinan_desa = 0 OR e.pimpinan_desa IS NULL)
              AND e.nip IS NOT NULL
              AND e.nip != ''
            GROUP BY unit_name
            ORDER BY total DESC, unit_name ASC
        ")->getResultArray();
    }

    public function getExpiringWebsites(int $days = 30)
    {
        $webDesaModel = new WebDesaKelurahanModel();
        return $webDesaModel->where('sisa_hari <=', $days)
                            ->orderBy('sisa_hari', 'ASC')
                            ->findAll();
    }

    public function appendTteReport(\App\Shared\Libraries\TelegramMessageBuilder $builder, string $mode = 'HARIAN', bool $isSummary = false): array
    {
        $extraMessages = [];
        $isHarian = strtoupper($mode) === 'HARIAN';

        if ($isHarian) {
            $expired = $this->getExpiredTtePimpinan();
            $count = count($expired);

            if ($count === 0) {
                return [];
            }

            $perPage = 9;
            $chunks = array_chunk($expired, $perPage);
            $totalParts = count($chunks);

            $sectionTitle = $totalParts > 1 
                ? "TTE Expired: {$count} Akun (Bagian 1/{$totalParts})" 
                : "TTE Expired: {$count} Akun";

            $builder->addSection($sectionTitle, '⚠️');
            $this->addExpiredAccountsToBuilder($builder, $chunks[0]);

            for ($i = 1; $i < $totalParts; $i++) {
                $partNum = $i + 1;
                $extraBuilder = new \App\Shared\Libraries\TelegramMessageBuilder();
                $extraBuilder->setTitle("TTE PIMPINAN EXPIRED ({$partNum}/{$totalParts})", '⚠️')
                             ->addKeyValue('Total', "{$count} akun", '📊');

                $this->addExpiredAccountsToBuilder($extraBuilder, $chunks[$i]);
                $extraMessages[] = $extraBuilder->build();
            }

            return $extraMessages;
        } else {
            // Mode Bulanan / Penuh: Tampilkan rekap semua OPD/unit kerja (split aman dari batas 4096 karakter Telegram)
            $grouped = $this->getExpiredTtePegawaiGroupedByUnitKerja();
            if (empty($grouped)) {
                return [];
            }

            $totalExpired = array_sum(array_column($grouped, 'total'));
            $totalUnits = count($grouped);
            $chunks = array_chunk($grouped, 40);
            $totalParts = count($chunks);

            $sectionTitle = $totalParts > 1
                ? "TTE Pegawai Expired: {$totalExpired} Akun ({$totalUnits} OPD, Bagian 1/{$totalParts})"
                : "TTE Pegawai Expired: {$totalExpired} Akun ({$totalUnits} OPD)";

            $builder->addSection($sectionTitle, '⚠️');
            $builder->addText($this->formatExpiredUnitLines($chunks[0]));

            for ($i = 1; $i < $totalParts; $i++) {
                $partNum = $i + 1;
                $extraBuilder = new \App\Shared\Libraries\TelegramMessageBuilder();
                $extraBuilder->setTitle("TTE PEGAWAI EXPIRED ({$partNum}/{$totalParts})", '⚠️')
                             ->addKeyValue('Total', "{$totalExpired} akun ({$totalUnits} OPD)", '📊')
                             ->addText($this->formatExpiredUnitLines($chunks[$i]));
                $extraMessages[] = $extraBuilder->build();
            }

            return $extraMessages;
        }
    }

    private function formatExpiredUnitLines(array $rows): string
    {
        $unitLines = [];
        foreach ($rows as $row) {
            $unitName = htmlspecialchars(mb_strtoupper(trim($row['unit_name'])), ENT_NOQUOTES, 'UTF-8');
            $total = (int)$row['total'];
            $unitLines[] = "🏛️ <b>{$unitName}</b>: {$total} akun";
        }

        return implode("\n", $unitLines);
    }

    private function addExpiredAccountsToBuilder(\App\Shared\Libraries\TelegramMessageBuilder $builder, array $accounts): void
    {
        foreach ($accounts as $acc) {
            $name = htmlspecialchars(mb_strtoupper(trim($acc['name'] ?? $acc['email'])), ENT_NOQUOTES, 'UTF-8');
            $unit = trim($acc['unit_name'] ?? '');
            $jabatan = trim($acc['jabatan'] ?? '');

            if (!empty($unit) && !empty($jabatan)) {
                if (mb_stripos($jabatan, $unit) !== false) {
                    $instansi = $jabatan;
                } elseif (mb_stripos($unit, 'DESA') === 0 && mb_stripos($jabatan, 'KEPALA DESA') !== false) {
                    $instansi = $unit;
                } else {
                    $instansi = $unit;
                }
            } else {
                $instansi = $unit ?: $jabatan;
            }

            $instansiText = !empty($instansi) ? htmlspecialchars(mb_strtoupper($instansi), ENT_NOQUOTES, 'UTF-8') : '';
            $email = htmlspecialchars($acc['email'] ?? '', ENT_NOQUOTES, 'UTF-8');

            $lines = ["👤 <b>{$name}</b>"];
            if ($instansiText !== '') {
                $lines[] = "🏛️ {$instansiText}";
            }
            if ($email !== '') {
                $lines[] = "📧 {$email}";
            }

            $builder->addText(implode("\n", $lines));
        }
    }

    public function appendQuotaReport(\App\Shared\Libraries\TelegramMessageBuilder $builder, bool $isSummary = false): array
    {
        $highUsage = $this->getHighQuotaAccounts(90.0);
        $count = count($highUsage);

        if ($count === 0) {
            return [];
        }

        // Split per 10 akun agar tetap rapi dan aman di bawah batas 4096 karakter Telegram
        $chunks = array_chunk($highUsage, 10);
        $totalParts = count($chunks);
        $sectionTitle = $totalParts > 1
            ? "Kuota Kritis ($count Akun, Bagian 1/{$totalParts})"
            : "Kuota Kritis ($count Akun)";

        $builder->addSection($sectionTitle, "⚠️");
        $this->addQuotaAccountsToBuilder($builder, $chunks[0]);

        $extraMessages = [];
        for ($i = 1; $i < $totalParts; $i++) {
            $partNum = $i + 1;
            $extraBuilder = new \App\Shared\Libraries\TelegramMessageBuilder();
            $extraBuilder->setTitle("KUOTA EMAIL (&gt;90%) ({$partNum}/{$totalParts})", '⚠️')
                         ->addKeyValue('Total', "{$count} akun", '📊');
            $this->addQuotaAccountsToBuilder($extraBuilder, $chunks[$i]);
            $extraMessages[] = $extraBuilder->build();
        }

        return $extraMessages;
    }

    private function addQuotaAccountsToBuilder(\App\Shared\Libraries\TelegramMessageBuilder $builder, array $accounts): void
    {
        foreach ($accounts as $acc) {
            $name = htmlspecialchars(mb_strtoupper(trim($acc['name'] ?? $acc['email'])), ENT_NOQUOTES, 'UTF-8');
            $percent = round($acc['diskusedpercent_float'], 1);
            $used = htmlspecialchars($acc['humandiskused'] ?? '', ENT_NOQUOTES, 'UTF-8');
            $email = htmlspecialchars($acc['email'] ?? '', ENT_NOQUOTES, 'UTF-8');

            $lines = ["👤 <b>{$name}</b>"];
            $lines[] = "📊 {$percent}% ({$used})";
            if ($email !== '') {
                $lines[] = "📧 {$email}";
            }

            $builder->addText(implode("\n", $lines));
        }
    }

    public function appendWebExpirationReport(\App\Shared\Libraries\TelegramMessageBuilder $builder, bool $isSummary = false): array
    {
        $expiring = $this->getExpiringWebsites(30);
        $count = count($expiring);

        if ($count === 0) {
            return [];
        }

        // Split per 15 website agar tetap rapi dan aman di bawah batas 4096 karakter Telegram
        $chunks = array_chunk($expiring, 15);
        $totalParts = count($chunks);
        $sectionTitle = $totalParts > 1
            ? "Domain Expired &lt;30 Hari ($count Web, Bagian 1/{$totalParts})"
            : "Domain Expired &lt;30 Hari ($count Web)";

        $builder->addSection($sectionTitle, "🌐");
        $this->addWebExpirationsToBuilder($builder, $chunks[0]);

        $extraMessages = [];
        for ($i = 1; $i < $totalParts; $i++) {
            $partNum = $i + 1;
            $extraBuilder = new \App\Shared\Libraries\TelegramMessageBuilder();
            $extraBuilder->setTitle("DOMAIN EXPIRED (&lt;30 HARI) ({$partNum}/{$totalParts})", '🌐')
                         ->addKeyValue('Total', "{$count} website", '📊');
            $this->addWebExpirationsToBuilder($extraBuilder, $chunks[$i]);
            $extraMessages[] = $extraBuilder->build();
        }

        return $extraMessages;
    }

    private function addWebExpirationsToBuilder(\App\Shared\Libraries\TelegramMessageBuilder $builder, array $websites): void
    {
        foreach ($websites as $web) {
            $domain = htmlspecialchars($web['domain'] ?? '', ENT_NOQUOTES, 'UTF-8');
            $sisa = (int)$web['sisa_hari'];
            $sisaText = $sisa <= 0 ? 'Expired' : "Sisa {$sisa} hari";

            $lines = ["🌐 <b>{$domain}</b>"];
            $lines[] = "⏳ {$sisaText}";

            $builder->addText(implode("\n", $lines));
        }
    }

    private function sendExtraMessages(array $extraMessages): void
    {
        foreach ($extraMessages as $extraMsg) {
            sleep(1);
            $this->telegram->sendMessage($extraMsg);
        }
    }

    public function checkQuotaAlerts()
    {
        if (is_cli()) CLI::write('Checking for High Quota Usage Alerts...', 'yellow');
        try {
            $highUsageAccounts = $this->getHighQuotaAccounts(90.0);
            if (!empty($highUsageAccounts)) {
                $count = count($highUsageAccounts);
                if (is_cli()) CLI::write("Found $count accounts with high usage (>90%)", 'red');
                
                $builder = new \App\Shared\Libraries\TelegramMessageBuilder();
                $builder->setTitle('KUOTA EMAIL (&gt;90%)', '⚠️')
                        ->addDivider();
                $extraMessages = $this->appendQuotaReport($builder);
                $this->telegram->sendMessage($builder->build());
                $this->sendExtraMessages($extraMessages);
            } else {
                if (is_cli()) CLI::write('No high usage accounts found.', 'green');
            }
        } catch (\Throwable $e) {
            if (is_cli()) CLI::error('Error checking quota alerts: ' . $e->getMessage());
        }
    }

    public function checkTteExpiredAlerts($sendIfSafe = true)
    {
        if (is_cli()) CLI::write('Checking for Expired TTE Alerts...', 'yellow');
        try {
            $expiredPimpinan = $this->getExpiredTtePimpinan();
            $count = count($expiredPimpinan);

            if ($count === 0) {
                if (is_cli()) CLI::write('No expired TTE accounts found.', 'green');
                if ($sendIfSafe) {
                    $builder = new \App\Shared\Libraries\TelegramMessageBuilder();
                    $builder->setTitle('TTE PIMPINAN EXPIRED', '🔏')
                            ->addDivider()
                            ->addText("✅ Tidak ada TTE pimpinan expired.");
                    $this->telegram->sendMessage($builder->build());
                }
                return;
            }

            if (is_cli()) CLI::write("Total Pimpinan Expired: $count", 'cyan');
            $builder = new \App\Shared\Libraries\TelegramMessageBuilder();
            $builder->setTitle('TTE PIMPINAN EXPIRED', '🔏')
                    ->addDivider();
            $extraMessages = $this->appendTteReport($builder);
            $this->telegram->sendMessage($builder->build());
            $this->sendExtraMessages($extraMessages);

        } catch (\Throwable $e) {
            if (is_cli()) CLI::error('Error checking TTE expired alerts: ' . $e->getMessage());
        }
    }

    public function checkWebExpirationAlerts()
    {
        if (is_cli()) CLI::write('Checking for Expiring Website Domains...', 'yellow');
        try {
            $expiringWebs = $this->getExpiringWebsites(30);
            if (!empty($expiringWebs)) {
                $count = count($expiringWebs);
                if (is_cli()) CLI::write("Found $count website domains expiring soon", 'red');
                
                $builder = new \App\Shared\Libraries\TelegramMessageBuilder();
                $builder->setTitle('DOMAIN EXPIRED (&lt;30 HARI)', '🌐')
                        ->addDivider();
                $extraMessages = $this->appendWebExpirationReport($builder);
                $this->telegram->sendMessage($builder->build());
                $this->sendExtraMessages($extraMessages);
            } else {
                if (is_cli()) CLI::write('No expiring website domains found.', 'green');
            }
        } catch (\Throwable $e) {
            if (is_cli()) CLI::error('Error checking website expiration alerts: ' . $e->getMessage());
        }
    }
}
