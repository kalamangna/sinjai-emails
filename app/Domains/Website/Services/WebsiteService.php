<?php

namespace App\Domains\Website\Services;

use App\Domains\Website\Models\WebDesaKelurahanModel;
use Config\Services;

class WebsiteService
{
    protected $webDesaModel;

    public function __construct()
    {
        $this->webDesaModel = new WebDesaKelurahanModel();
        require_once APPPATH . 'Shared/Helpers/TanggalHelper.php';
    }

    public function determineExpirationDate($desaKelurahan, $domain, $manualDate)
    {
        // Rule for Kelurahan: Expire in 2/1/2027
        if (stripos($desaKelurahan, 'KELURAHAN') !== false) {
            return '2027-02-01';
        }

        // Rule for Desa: Check PANDI RDAP
        if (!empty($domain)) {
            $cleanDomain = preg_replace('#^https?://#', '', $domain);
            $cleanDomain = rtrim($cleanDomain, '/');

            $fetchedDate = $this->fetchPandiExpiration($cleanDomain);
            if ($fetchedDate) {
                return $fetchedDate;
            }
        }

        return $manualDate ?: null;
    }

    public function fetchPandiExpiration($domain)
    {
        try {
            $client = Services::curlrequest();
            $baseUrl = env('PANDI_BASE_URL') ?: 'https://rdap.pandi.id';
            $url = rtrim($baseUrl, '/') . '/rdap/domain/' . $domain;
            
            $response = $client->request('GET', $url, [
                'timeout' => 5,
                'http_errors' => false
            ]);

            if ($response->getStatusCode() === 200) {
                $body = json_decode($response->getBody(), true);
                if (isset($body['events']) && is_array($body['events'])) {
                    foreach ($body['events'] as $event) {
                        if (isset($event['eventAction']) && $event['eventAction'] === 'expiration') {
                            if (isset($event['eventDate'])) {
                                return formatIsiInput($event['eventDate']);
                            }
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'PANDI RDAP Error: ' . $e->getMessage());
        }

        return null;
    }

    public function calculateDaysRemaining($date)
    {
        if (!$date) return null;
        
        $end = new \DateTime(date('Y-m-d', strtotime($date)));
        $now = new \DateTime(date('Y-m-d'));
        $diff = $now->diff($end);
        return (int)$diff->format('%r%a');
    }

    public function getDesaKelurahanStats()
    {
        $statsRaw = $this->webDesaModel->select("COUNT(id) as total, SUM(CASE WHEN status = 'AKTIF' THEN 1 ELSE 0 END) as aktif, SUM(CASE WHEN status = 'NONAKTIF' THEN 1 ELSE 0 END) as nonaktif")->asArray()->first();
        $total = (int)($statsRaw['total'] ?? 0);
        $aktif = (int)($statsRaw['aktif'] ?? 0);
        $nonaktif = (int)($statsRaw['nonaktif'] ?? 0);

        return [
            'total' => $total,
            'aktif' => $aktif,
            'nonaktif' => $nonaktif,
            'aktif_percentage' => $total > 0 ? (int)(($aktif / $total) * 100) : 0,
            'nonaktif_percentage' => $total > 0 ? (int)(($nonaktif / $total) * 100) : 0,
        ];
    }

    public function getDesaKelurahanPlatformStats()
    {
        $platform_stats_raw = $this->webDesaModel->select('platforms.nama_platform, COUNT(web_desa_kelurahan.id) as count')
            ->join('platforms', 'platforms.id = web_desa_kelurahan.platform_id', 'left')
            ->groupBy('platforms.nama_platform')
            ->orderBy('count', 'DESC')
            ->asArray()
            ->findAll();

        $platform_stats = [];
        foreach ($platform_stats_raw as $row) {
            $platform_stats[] = [
                'nama_platform' => $row['nama_platform'] ?: 'TIDAK TERDAFTAR',
                'count' => (int)$row['count']
            ];
        }

        // Custom sort order: Kominfo, Sideka, OpenSID, Pihak Ketiga, Tidak Terdaftar
        usort($platform_stats, function ($a, $b) {
            $order = [
                'KOMINFO'        => 1,
                'MANDIRI'        => 2,
                'TIDAK TERDAFTAR' => 3,
            ];
            
            $nameA = strtoupper($a['nama_platform']);
            $nameB = strtoupper($b['nama_platform']);
            
            $posA = $order[$nameA] ?? 99;
            $posB = $order[$nameB] ?? 99;
            
            if ($posA === $posB) {
                return $b['count'] <=> $a['count'];
            }
            
            return $posA <=> $posB;
        });

        return $platform_stats;
    }

    public function getOpdStats()
    {
        $webOpdModel = new \App\Domains\Website\Models\WebOpdModel();
        $statsRaw = $webOpdModel->select("COUNT(id) as total, SUM(CASE WHEN status = 'AKTIF' THEN 1 ELSE 0 END) as aktif, SUM(CASE WHEN status = 'NONAKTIF' THEN 1 ELSE 0 END) as nonaktif")->asArray()->first();
        $total = (int)($statsRaw['total'] ?? 0);
        $aktif = (int)($statsRaw['aktif'] ?? 0);
        $nonaktif = (int)($statsRaw['nonaktif'] ?? 0);

        return [
            'total' => $total,
            'aktif' => $aktif,
            'nonaktif' => $nonaktif,
            'aktif_percentage' => $total > 0 ? (int)(($aktif / $total) * 100) : 0,
            'nonaktif_percentage' => $total > 0 ? (int)(($nonaktif / $total) * 100) : 0,
        ];
    }

    public function getHostingInfo($domain, $existingIp = null, $existingProvider = null)
    {
        if (empty($domain)) {
            return null;
        }

        $cleanDomain = preg_replace('#^https?://#', '', $domain);
        $cleanDomain = rtrim($cleanDomain, '/');

        // 1. Resolve IP (gunakan dns_get_record jika gethostbyname mengembalikan IP lokal dari /etc/hosts)
        $ip = @gethostbyname($cleanDomain);
        if ($ip === $cleanDomain || filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            $dnsRecords = @dns_get_record($cleanDomain, DNS_A);
            if (!empty($dnsRecords[0]['ip']) && filter_var($dnsRecords[0]['ip'], FILTER_VALIDATE_IP) !== false) {
                $ip = $dnsRecords[0]['ip'];
            }
        }
        if ($ip === $cleanDomain || filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return [
                'ip'       => null,
                'provider' => 'TIDAK TERRESOLUSI',
                'status'   => 'NONAKTIF'
            ];
        }

        // 2. Determine Provider
        // Skip IP lookup jika IP tidak berubah dan provider sudah terisi & valid
        $provider = $existingProvider ?: 'UNKNOWN';
        $needsLookup = empty($existingIp)
            || $ip !== $existingIp
            || empty($existingProvider)
            || $existingProvider === 'UNKNOWN';

        if ($needsLookup) {
            $provider = $this->resolveIspProvider($ip, $domain) ?? 'UNKNOWN';
        }

        // 3. Check connectivity
        // Jika IP domain sama dengan IP publik server ini, website pasti aktif karena di-host di server yang sama.
        // fsockopen ke IP publik server sendiri akan selalu ditolak (Connection refused) oleh firewall loopback.
        // gethostbyname(gethostname()) mengembalikan IP internal, sehingga IP publik diambil dari variabel env SERVER_IP
        // atau dari file konfigurasi sebagai fallback.
        $serverPublicIp = env('SERVER_PUBLIC_IP') ?: '';
        if (empty($serverPublicIp)) {
            // Fallback: ambil semua interface IP dari hostname dan cek apakah salah satunya adalah IP publik yang diketahui
            $serverIps = gethostbynamel(gethostname()) ?: [];
            // Tambahkan juga IP dari DNS record hostname server
            $hostDns = @dns_get_record(gethostname(), DNS_A);
            if (!empty($hostDns)) {
                foreach ($hostDns as $rec) {
                    if (!empty($rec['ip'])) $serverIps[] = $rec['ip'];
                }
            }
            $serverPublicIp = implode(',', array_unique($serverIps));
        }
        $serverIpList = array_filter(array_map('trim', explode(',', $serverPublicIp)));

        $status = 'NONAKTIF';
        if (!empty($ip) && in_array($ip, $serverIpList, true)) {
            $status = 'AKTIF';
        } else {
            $connection = @fsockopen($cleanDomain, 443, $errno, $errstr, 1.0);
            if (is_resource($connection)) {
                fclose($connection);
                $status = 'AKTIF';
            } else {
                $connection = @fsockopen($cleanDomain, 80, $errno, $errstr, 1.0);
                if (is_resource($connection)) {
                    fclose($connection);
                    $status = 'AKTIF';
                }
            }
        }

        return [
            'ip'       => $ip,
            'provider' => $provider,
            'status'   => $status
        ];
    }

    /**
     * Coba resolve ISP/provider dari IP menggunakan beberapa endpoint secara berurutan.
     * Setiap endpoint dicoba dengan mekanisme retry (exponential backoff) sebelum pindah ke fallback.
     *
     * @param  string $ip     Alamat IP yang ingin di-lookup.
     * @param  string $domain Domain asal (untuk keperluan logging).
     * @return string|null    Nama ISP/provider, atau null jika semua endpoint gagal.
     */
    protected function resolveIspProvider(string $ip, string $domain): ?string
    {
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return null;
        }

        $endpoints = [
            [
                'name'    => 'ipwho.is',
                'url'     => 'https://ipwho.is/' . $ip,
                'extract' => static fn (array $body): ?string => $body['connection']['isp']
                    ?? $body['connection']['org']
                    ?? $body['isp']
                    ?? $body['org']
                    ?? null,
            ],
            [
                'name'    => 'api.ipapi.is',
                'url'     => 'https://api.ipapi.is/?q=' . $ip,
                'extract' => static fn (array $body): ?string => $body['company']['name']
                    ?? $body['asn']['org']
                    ?? null,
            ],
        ];

        $client   = Services::curlrequest();
        $timeout  = 5;
        $maxRetry = 2;

        foreach ($endpoints as $endpoint) {
            for ($attempt = 1; $attempt <= $maxRetry; $attempt++) {
                try {
                    $response = $client->request('GET', $endpoint['url'], [
                        'timeout'     => $timeout,
                        'http_errors' => false,
                    ]);

                    if ($response->getStatusCode() === 200) {
                        $body = json_decode($response->getBody(), true);
                        if (is_array($body)) {
                            $result = $endpoint['extract']($body);
                            if (!empty($result)) {
                                return $result;
                            }
                        }

                        log_message('warning', sprintf(
                            'IP-API Error for %s [%s]: ISP kosong di respons (percobaan %d/%d)',
                            $domain, $endpoint['name'], $attempt, $maxRetry
                        ));
                        break;
                    }

                    log_message('warning', sprintf(
                        'IP-API Error for %s [%s]: HTTP %d (percobaan %d/%d)',
                        $domain, $endpoint['name'], $response->getStatusCode(), $attempt, $maxRetry
                    ));
                } catch (\Throwable $e) {
                    log_message('warning', sprintf(
                        'IP-API Error for %s [%s]: %s (percobaan %d/%d)',
                        $domain, $endpoint['name'], $e->getMessage(), $attempt, $maxRetry
                    ));
                }

                if ($attempt < $maxRetry) {
                    sleep((int) pow(2, $attempt));
                }
            }
        }

        log_message('warning', 'IP lookup gagal untuk ' . $domain . ' (IP: ' . $ip . ') pada semua endpoint');
        return null;
    }
}
