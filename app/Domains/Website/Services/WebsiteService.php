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

    /**
     * Periksa apakah daftar status RDAP menandakan domain berada dalam masa auto renew period.
     *
     * @param array<int, string> $statuses
     */
    public function isAutoRenewStatus(array $statuses): bool
    {
        foreach ($statuses as $status) {
            if (str_contains(strtolower(trim((string) $status)), 'auto renew')) {
                return true;
            }
        }

        return false;
    }

    /**
     * Tentukan data sinkronisasi domain (tanggal berakhir, status RDAP, dan penanda auto renew).
     *
     * @return array{expiration_date: ?string, statuses: array<int, string>, is_auto_renew: bool}
     */
    public function determineDomainSyncData($desaKelurahan, $domain, $manualDate = null): array
    {
        // Rule for Kelurahan: Expire in 2/1/2027
        if (stripos((string) $desaKelurahan, 'KELURAHAN') !== false) {
            return [
                'expiration_date' => '2027-02-01',
                'statuses'        => [],
                'is_auto_renew'   => false,
            ];
        }

        // Rule for Desa: Check PANDI RDAP
        if (!empty($domain)) {
            $cleanDomain = preg_replace('#^https?://#', '', (string) $domain);
            $cleanDomain = rtrim($cleanDomain, '/');

            $domainInfo = $this->fetchPandiDomainInfo($cleanDomain);
            if ($domainInfo !== null) {
                return [
                    'expiration_date' => $domainInfo['expiration_date'] ?: ($manualDate ?: null),
                    'statuses'        => $domainInfo['statuses'],
                    'is_auto_renew'   => $domainInfo['is_auto_renew'],
                ];
            }
        }

        return [
            'expiration_date' => $manualDate ?: null,
            'statuses'        => [],
            'is_auto_renew'   => false,
        ];
    }

    public function determineExpirationDate($desaKelurahan, $domain, $manualDate)
    {
        return $this->determineDomainSyncData($desaKelurahan, $domain, $manualDate)['expiration_date'];
    }

    /**
     * Ambil tanggal berakhir dan daftar status domain dari PANDI RDAP.
     *
     * @return array{expiration_date: ?string, statuses: array<int, string>, is_auto_renew: bool}|null
     */
    public function fetchPandiDomainInfo(string $domain): ?array
    {
        try {
            $client = Services::curlrequest();
            $baseUrl = env('PANDI_BASE_URL') ?: 'https://rdap.pandi.id';
            $url = rtrim($baseUrl, '/') . '/rdap/domain/' . $domain;

            $response = $client->request('GET', $url, [
                'timeout'     => 5,
                'http_errors' => false,
            ]);

            if ($response->getStatusCode() === 200) {
                $body = json_decode($response->getBody(), true);
                if (!is_array($body)) {
                    return null;
                }

                $expirationDate = null;
                if (isset($body['events']) && is_array($body['events'])) {
                    foreach ($body['events'] as $event) {
                        if (isset($event['eventAction']) && $event['eventAction'] === 'expiration' && isset($event['eventDate'])) {
                            $expirationDate = formatIsiInput($event['eventDate']);
                            break;
                        }
                    }
                }

                $statuses = [];
                if (isset($body['status']) && is_array($body['status'])) {
                    $statuses = array_values(array_map('strval', $body['status']));
                }

                return [
                    'expiration_date' => $expirationDate,
                    'statuses'        => $statuses,
                    'is_auto_renew'   => $this->isAutoRenewStatus($statuses),
                ];
            }
        } catch (\Throwable $e) {
            log_message('error', 'PANDI RDAP Error: ' . $e->getMessage());
        }

        return null;
    }

    public function fetchPandiExpiration($domain)
    {
        $info = $this->fetchPandiDomainInfo((string) $domain);

        return $info['expiration_date'] ?? null;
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
                'KOMINFO'         => 1,
                'SIDEKA-NG'       => 2,
                'MANDIRI'         => 3,
                'TIDAK TERDAFTAR' => 4,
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
                'ip'                 => null,
                'provider'           => 'TIDAK TERRESOLUSI',
                'status'             => 'NONAKTIF',
                'is_hosting_expired' => false,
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
        $isHostingExpired = false;
        if (!empty($ip) && in_array($ip, $serverIpList, true)) {
            $status = 'AKTIF';
        } else {
            $health = $this->checkWebsiteHttpHealth($cleanDomain);
            $status = $health['status'];
            $isHostingExpired = $health['is_hosting_expired'];
        }

        return [
            'ip'                 => $ip,
            'provider'           => $provider,
            'status'             => $status,
            'is_hosting_expired' => $isHostingExpired,
        ];
    }

    /**
     * Periksa kesehatan HTTP website eksternal untuk mendeteksi hosting expired,
     * akun ditangguhkan, atau server error meskipun port 80/443 terbuka.
     *
     * @return array{status: string, is_hosting_expired: bool}
     */
    protected function checkWebsiteHttpHealth(string $cleanDomain): array
    {
        $fetchUrl = static function (string $url): array {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS      => 5,
                CURLOPT_TIMEOUT        => 5,
                CURLOPT_CONNECTTIMEOUT => 4,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_USERAGENT      => 'Mozilla/5.0 (compatible; SinjaiMonitor/1.0)',
            ]);
            $body = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $finalUrl = (string) curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
            curl_close($ch);

            return [
                'code'     => $code,
                'finalUrl' => $finalUrl,
                'body'     => is_string($body) ? $body : '',
            ];
        };

        $res = $fetchUrl('https://' . $cleanDomain);
        if ($res['code'] === 0) {
            $res = $fetchUrl('http://' . $cleanDomain);
        }

        $haystack = strtolower($res['finalUrl'] . ' ' . substr($res['body'], 0, 4096));
        $expiredPatterns = [
            'landing.domain.go.id',
            'domain.go.id/expired',
            '/cgi-sys/suspendedpage.cgi',
            '/cgi-sys/defaultwebpage.cgi',
            'situs dalam pengawasan',
            'account suspended',
            'this account has been suspended',
            'hosting expired',
            'website expired',
            'domain has expired',
            'akun ditangguhkan',
        ];

        foreach ($expiredPatterns as $pattern) {
            if (str_contains($haystack, $pattern)) {
                return ['status' => 'NONAKTIF', 'is_hosting_expired' => true];
            }
        }

        if (in_array($res['code'], [403, 503, 521, 522, 523, 525, 526, 530], true)) {
            return ['status' => 'NONAKTIF', 'is_hosting_expired' => true];
        }

        if ($res['code'] === 0 || $res['code'] >= 400) {
            return ['status' => 'NONAKTIF', 'is_hosting_expired' => false];
        }

        return ['status' => 'AKTIF', 'is_hosting_expired' => false];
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
