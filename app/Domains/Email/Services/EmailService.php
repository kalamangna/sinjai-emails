<?php

namespace App\Domains\Email\Services;

use App\Domains\Email\Models\EmailModel;
use App\Domains\Email\Models\PkModel;
use App\Domains\Email\Models\PkHistoryModel;
use App\Domains\UnitKerja\Models\UnitKerjaModel;
use App\Shared\Models\StatusAsnModel;
use App\Shared\Models\EselonModel;
use Exception;

class EmailService
{
    protected $emailModel;
    protected $unitKerjaModel;
    protected $statusAsnModel;
    protected $eselonModel;
    protected $pkModel;
    protected $pkHistoryModel;

    public function __construct()
    {
        $this->emailModel = new EmailModel();
        $this->unitKerjaModel = new UnitKerjaModel();
        $this->statusAsnModel = new StatusAsnModel();
        $this->eselonModel = new EselonModel();
        $this->pkModel = new PkModel();
        $this->pkHistoryModel = new PkHistoryModel();
    }

    public function getGlobalNavigationData()
    {
        $parentUnitKerjaList = $this->unitKerjaModel->where('parent_id IS NULL')->orderBy('nama_unit_kerja', 'ASC')->asArray()->findAll();

        // Aggregate all unit_kerja emails count (including children) in one go
        $allUnits = $this->unitKerjaModel->select('id, parent_id')->asArray()->findAll();
        $unitMap = [];
        foreach ($allUnits as $u) {
            $parentId = $u['parent_id'] ?: $u['id'];
            if (!isset($unitMap[$parentId])) $unitMap[$parentId] = [];
            $unitMap[$parentId][] = $u['id'];
            if ($u['parent_id']) $unitMap[$u['id']][] = $u['id'];
        }

        $emailCountsByUnit = $this->emailModel->allowCallbacks(false)->select('unit_kerja_id, COUNT(id) as count')->groupBy('unit_kerja_id')->asArray()->findAll();
        $countMap = [];
        foreach ($emailCountsByUnit as $row) {
            $countMap[$row['unit_kerja_id']] = (int)$row['count'];
        }

        $unitKerjaList = [];
        foreach ($parentUnitKerjaList as $parentUnit) {
            $parentId = $parentUnit['id'];
            $childrenIds = $unitMap[$parentId] ?? [$parentId];
            $allUnitIds = array_unique($childrenIds);

            $emailCount = 0;
            foreach ($allUnitIds as $uid) {
                $emailCount += $countMap[$uid] ?? 0;
            }

            $parentUnit['email_count'] = $emailCount;
            $unitKerjaList[] = $parentUnit;
        }

        $allEselonOptions = $this->eselonModel->orderBy('nama_eselon', 'ASC')->asArray()->findAll();

        // Aggregate all eselon counts in one go
        $eselonCountsRaw = $this->emailModel->allowCallbacks(false)->select('eselon_id, COUNT(id) as count')->where('eselon_id IS NOT NULL')->groupBy('eselon_id')->asArray()->findAll();
        $eselonCountMap = [];
        foreach ($eselonCountsRaw as $row) {
            $eselonCountMap[$row['eselon_id']] = (int)$row['count'];
        }

        $eselonCounts = [];
        foreach ($allEselonOptions as $option) {
            $eselonCounts[] = [
                'id' => $option['id'],
                'name' => $option['nama_eselon'],
                'count' => $eselonCountMap[$option['id']] ?? 0
            ];
        }

        return [
            'unit_kerja_nav' => $unitKerjaList,
            'eselon_nav' => $eselonCounts
        ];
    }

    public function getEmailDashboardData($search = null, $bsre_status = null, $perPage = 100, $disk_usage = null)
    {
        $builder = $this->emailModel->withDetails();

        if (!empty($search)) {
            $builder->groupStart();
            
            // Normalize query for numeric search (NIP/NIK often have spaces or dots)
            $cleanSearch = str_replace([' ', '.', '-', '\''], '', $search);

            // Always allow searching by name and email
            $builder->like('email', $search)
                    ->orLike('name', $search);

            // If numeric and looks like NIK/NIP, use exact match on hash
            if (is_numeric($cleanSearch) && (strlen($cleanSearch) >= 10)) {
                $hash = $cleanSearch;
                $builder->orWhere('nik', $hash)
                        ->orWhere('nip', $hash);
            }
            
            $builder->groupEnd();
        }

        if ($bsre_status) {
            $builder->groupStart();
            
            if ($bsre_status === 'non_tte') {
                // Criteria for accounts that DO NOT need TTE
                $builder->groupStart()
                            ->where('nip IS NULL')
                            ->orWhere('nip', '')
                        ->groupEnd()
                        ->where('pimpinan', 0)
                        ->where('pimpinan_desa', 0)
                        ->groupStart()
                            ->where('unit_kerja_id IS NULL')
                            ->orWhere('unit_kerja_id', 0)
                        ->groupEnd();
            } else {
                // Criteria for accounts that NEED TTE
                $builder->groupStart()
                            ->groupStart()
                                ->where('nip IS NOT NULL')
                                ->where('nip !=', '')
                            ->groupEnd()
                            ->orWhere('pimpinan', 1)
                            ->orWhere('pimpinan_desa', 1)
                            ->orGroupStart()
                                ->where('unit_kerja_id IS NOT NULL')
                                ->where('unit_kerja_id !=', 0)
                            ->groupEnd()
                        ->groupEnd();

                if ($bsre_status === 'not_synced') {
                    $builder->groupStart()
                                ->where('bsre_status IS NULL')
                                ->orWhere('bsre_status', '')
                            ->groupEnd();
                } else {
                    $builder->where('bsre_status', $bsre_status);
                }
            }
            
            $builder->groupEnd();
        }

        // Filter berdasarkan penggunaan disk
        if (!empty($disk_usage)) {
            if ($disk_usage === 'critical') {
                $builder->where('emails.diskusedpercent_float >=', 85);
            } elseif ($disk_usage === 'full') {
                $builder->where('emails.diskusedpercent_float >=', 95);
            }
        }

        // Get filtered count BEFORE pagination
        $filtered_count = $builder->countAllResults(false);

        $builder->orderBy('mtime', 'DESC');

        $emails = $builder->paginate($perPage);
        $pager = $this->emailModel->pager;

        $counts = $this->emailModel->allowCallbacks(false)->select('COUNT(id) as total_emails, SUM(CASE WHEN suspended_login = 0 THEN 1 ELSE 0 END) as active_count, SUM(CASE WHEN suspended_login = 1 THEN 1 ELSE 0 END) as suspended_count, SUM(CASE WHEN bsre_status = "ISSUE" THEN 1 ELSE 0 END) as active_bsre_count')->asArray()->first();

        // Use cache for dashboard summaries
        $cache = \Config\Services::cache();
        $cacheKey = 'email_dashboard_summary';
        if (!$summaryData = $cache->get($cacheKey)) {
            $parentUnitKerjaList = $this->unitKerjaModel->where('parent_id IS NULL')->orderBy('nama_unit_kerja', 'ASC')->asArray()->findAll();

            $allUnits = $this->unitKerjaModel->select('id, parent_id')->asArray()->findAll();
            $unitMap = [];
            foreach ($allUnits as $u) {
                $parentId = $u['parent_id'] ?: $u['id'];
                if (!isset($unitMap[$parentId])) $unitMap[$parentId] = [];
                $unitMap[$parentId][] = $u['id'];
                if ($u['parent_id']) $unitMap[$u['id']][] = $u['id'];
            }

            $emailCountsByUnit = $this->emailModel->allowCallbacks(false)->select('unit_kerja_id, COUNT(id) as count')->groupBy('unit_kerja_id')->asArray()->findAll();
            $countMap = [];
            foreach ($emailCountsByUnit as $row) {
                $countMap[$row['unit_kerja_id']] = (int)$row['count'];
            }

            $unitKerjaList = [];
            foreach ($parentUnitKerjaList as $parentUnit) {
                $parentId = $parentUnit['id'];
                $childrenIds = $unitMap[$parentId] ?? [$parentId];
                $allUnitIds = array_unique($childrenIds);

                $emailCount = 0;
                foreach ($allUnitIds as $uid) {
                    $emailCount += $countMap[$uid] ?? 0;
                }

                $parentUnit['email_count'] = $emailCount;
                $unitKerjaList[] = $parentUnit;
            }

            // Optimize Status ASN Counts
            $allStatusAsnOptions = $this->statusAsnModel->orderBy('nama_status_asn', 'ASC')->asArray()->findAll();
            $asnCountsRaw = $this->emailModel->allowCallbacks(false)->select('status_asn_id, COUNT(id) as count')->where('status_asn_id IS NOT NULL')->groupBy('status_asn_id')->asArray()->findAll();
            $asnCountMap = [];
            foreach ($asnCountsRaw as $row) {
                $asnCountMap[$row['status_asn_id']] = (int)$row['count'];
            }
            $statusAsnCounts = [];
            foreach ($allStatusAsnOptions as $option) {
                $statusAsnCounts[] = [
                    'id' => $option['id'],
                    'name' => $option['nama_status_asn'],
                    'count' => $asnCountMap[$option['id']] ?? 0
                ];
            }

            // Custom sort for Status ASN
            $asnOrder = ['PNS', 'PPPK', 'PPPK PARUH WAKTU'];
            usort($statusAsnCounts, function ($a, $b) use ($asnOrder) {
                $posA = array_search(strtoupper($a['name']), $asnOrder);
                $posB = array_search(strtoupper($b['name']), $asnOrder);

                if ($posA === false) $posA = 999;
                if ($posB === false) $posB = 999;

                if ($posA === $posB) return strcmp($a['name'], $b['name']);
                return $posA - $posB;
            });

            // Optimize Eselon Counts
            $allEselonOptions = $this->eselonModel->orderBy('nama_eselon', 'ASC')->asArray()->findAll();
            $eselonCountsRaw = $this->emailModel->allowCallbacks(false)->select('eselon_id, COUNT(id) as count')->where('eselon_id IS NOT NULL')->groupBy('eselon_id')->asArray()->findAll();
            $eselonCountMap = [];
            foreach ($eselonCountsRaw as $row) {
                $eselonCountMap[$row['eselon_id']] = (int)$row['count'];
            }
            $eselonCounts = [];
            foreach ($allEselonOptions as $option) {
                $eselonCounts[] = [
                    'id' => $option['id'],
                    'name' => $option['nama_eselon'],
                    'count' => $eselonCountMap[$option['id']] ?? 0
                ];
            }

            $rawBsreCounts = $this->emailModel->allowCallbacks(false)
                ->select('bsre_status, pimpinan, pimpinan_desa, nip, COUNT(id) as count')
                ->groupBy('bsre_status')
                ->groupBy('pimpinan')
                ->groupBy('pimpinan_desa')
                ->groupBy('nip')
                ->asArray()
                ->findAll();

            $bsre_status_labels = [
                'ISSUE' => 'ISSUE',
                'EXPIRED' => 'EXPIRED',
                'NO_CERTIFICATE' => 'NO_CERTIFICATE',
                'NOT_REGISTERED' => 'NOT_REGISTERED',
                'not_synced' => 'NOT_SYNCED',
                'non_tte' => 'NON_TTE'
            ];

            $bsreStatusCounts = [];
            $notSyncedCount = 0;
            $nonTteCount = 0;
            
            foreach ($rawBsreCounts as $row) {
                $isNeedTte = !empty($row['nip']) || ($row['pimpinan'] == 1) || ($row['pimpinan_desa'] == 1) || !empty($row['unit_kerja_id']);
                
                if (!$isNeedTte) {
                    $nonTteCount += $row['count'];
                } elseif (empty($row['bsre_status'])) {
                    $notSyncedCount += $row['count'];
                } else {
                    $status = $row['bsre_status'];
                    if (!isset($bsreStatusCounts[$status])) {
                        $bsreStatusCounts[$status] = [
                            'status' => $status,
                            'label' => $bsre_status_labels[$status] ?? $status,
                            'count' => 0
                        ];
                    }
                    $bsreStatusCounts[$status]['count'] += (int)$row['count'];
                }
            }
            
            // Convert to indexed array
            $bsreStatusCounts = array_values($bsreStatusCounts);

            if ($notSyncedCount > 0) {
                $bsreStatusCounts[] = [
                    'status' => 'not_synced',
                    'label' => 'NOT_SYNCED',
                    'count' => $notSyncedCount
                ];
            }
            
            if ($nonTteCount > 0) {
                $bsreStatusCounts[] = [
                    'status' => 'non_tte',
                    'label' => 'NON_TTE',
                    'count' => $nonTteCount
                ];
            }

            // Custom sort for BSrE Status
            $tteOrder = ['ISSUE', 'EXPIRED', 'NO_CERTIFICATE', 'NOT_REGISTERED', 'not_synced', 'non_tte'];
            usort($bsreStatusCounts, function ($a, $b) use ($tteOrder) {
                $posA = array_search($a['status'], $tteOrder);
                $posB = array_search($b['status'], $tteOrder);

                if ($posA === false) $posA = 999;
                if ($posB === false) $posB = 999;

                if ($posA === $posB) return strcmp($a['label'], $b['label']);
                return $posA - $posB;
            });

            $summaryData = [
                'unitKerjaList' => $unitKerjaList,
                'status_asn_counts' => $statusAsnCounts,
                'eselon_counts' => $eselonCounts,
                'bsre_status_counts' => $bsreStatusCounts,
                'bsre_status_labels' => $bsre_status_labels
            ];

            $cache->save($cacheKey, $summaryData, 600); // 10 mins cache
        }

        return [
            'emails' => $emails,
            'pager' => $pager,
            'total_emails' => $counts['total_emails'] ?? 0,
            'filtered_count' => $filtered_count,
            'active_count' => $counts['active_count'] ?? 0,
            'active_bsre_count' => $counts['active_bsre_count'] ?? 0,
            'unitKerjaList' => $summaryData['unitKerjaList'],
            'status_asn_counts' => $summaryData['status_asn_counts'],
            'eselon_counts' => $summaryData['eselon_counts'],
            'bsre_status_counts' => $summaryData['bsre_status_counts'],
            'bsre_status_labels' => $summaryData['bsre_status_labels']
        ];
    }

    public function getEmailDetail($username)
    {
        $email_detail = $this->emailModel->withDetails()->where('user', $username)->first();
        if (!$email_detail) {
            throw new Exception('Email tidak ditemukan di database lokal.');
        }

        $unit_kerja = null;
        if (!empty($email_detail['unit_kerja_id'])) {
            $unit_kerja = $this->unitKerjaModel->find($email_detail['unit_kerja_id']);
        }

        $parent_unit_kerja = null;
        if (!empty($unit_kerja['parent_id'])) {
            $parent_unit_kerja = $this->unitKerjaModel->find($unit_kerja['parent_id']);
        }

        $unit_kerja_plt = null;
        if (!empty($email_detail['unit_kerja_plt_id'])) {
            $unit_kerja_plt = $this->unitKerjaModel->find($email_detail['unit_kerja_plt_id']);
        }

        $parent_unit_kerja_plt = null;
        if (!empty($unit_kerja_plt['parent_id'])) {
            $parent_unit_kerja_plt = $this->unitKerjaModel->find($unit_kerja_plt['parent_id']);
        }

        $pk_data = $this->pkModel->where('email', $email_detail['email'])->first();
        $pk_histories = $this->pkHistoryModel->getHistoryByEmail($email_detail['email']);

        return [
            'email' => $email_detail,
            'unit_kerja' => $unit_kerja,
            'parent_unit_kerja' => $parent_unit_kerja,
            'unit_kerja_plt' => $unit_kerja_plt,
            'parent_unit_kerja_plt' => $parent_unit_kerja_plt,
            'pk_data' => $pk_data,
            'pk_histories' => $pk_histories,
            'unit_kerja_options' => $this->unitKerjaModel->orderBy('nama_unit_kerja', 'ASC')->asArray()->findAll(),
            'status_asn_options' => $this->statusAsnModel->orderBy('nama_status_asn', 'ASC')->asArray()->findAll(),
            'eselon_options' => $this->eselonModel->orderBy('nama_eselon', 'ASC')->asArray()->findAll(),
        ];
    }

    public function getUnitKerjaDetail($unitKerjaId, $params = [])
    {
        $unitKerja = $this->unitKerjaModel->find($unitKerjaId);
        if (!$unitKerja) {
            throw new Exception('Unit Kerja not found.');
        }

        $children = $this->unitKerjaModel->where('parent_id', $unitKerjaId)->asArray()->findAll();
        usort($children, function ($a, $b) {
            return strnatcasecmp($a['nama_unit_kerja'] ?? '', $b['nama_unit_kerja'] ?? '');
        });

        $childrenIds = array_column($children, 'id');
        $allUnitIds = array_merge([$unitKerjaId], $childrenIds);

        $perPage = $params['per_page'] ?? 100;
        $search = $params['search'] ?? null;
        $status_asn = $params['status_asn'] ?? null;
        $bsre_status = $params['bsre_status'] ?? null;
        $pimpinan_desa = $params['pimpinan_desa'] ?? 1;
        $password_status = $params['password_status'] ?? null;
        $sub_unit = $params['sub_unit'] ?? 'with';

        $targetUnitIds = (!empty($childrenIds) && $sub_unit === 'without') ? [$unitKerjaId] : $allUnitIds;
        $targetIdsString = implode(',', array_map('intval', $targetUnitIds));

        $isKecamatan = stripos($unitKerja['nama_unit_kerja'], 'Kecamatan') !== false;

        // Start building the query for the emails list (including Plt accounts in this unit)
        $emailBuilder = $this->emailModel->withDetails()
            ->select("(CASE WHEN emails.unit_kerja_plt_id IN ({$targetIdsString}) AND (emails.unit_kerja_id NOT IN ({$targetIdsString}) OR emails.unit_kerja_id IS NULL) THEN 1 ELSE 0 END) as is_plt_in_this_unit", false)
            ->groupStart()
                ->whereIn('emails.unit_kerja_id', $targetUnitIds)
                ->orWhereIn('emails.unit_kerja_plt_id', $targetUnitIds)
            ->groupEnd();
        if ($isKecamatan && $pimpinan_desa == 0) {
            $emailBuilder->where('emails.pimpinan_desa', 0);
        }

        $applyFilters = function($builder) use ($search, $status_asn, $bsre_status, $password_status) {
            if ($search) {
                $builder->groupStart();
                $cleanSearch = str_replace([' ', '.', '-', '\''], '', $search);
                $builder->like('emails.email', $search)
                             ->orLike('emails.name', $search)
                             ->orLike('emails.jabatan', $search)
                             ->orLike('emails.jabatan_plt', $search);
                if (is_numeric($cleanSearch) && (strlen($cleanSearch) >= 10)) {
                    $hash = $cleanSearch;
                    $builder->orWhere('emails.nik', $hash)
                                 ->orWhere('emails.nip', $hash);
                }
                $builder->groupEnd();
            }

            if ($status_asn) {
                $builder->where('emails.status_asn_id', $status_asn);
            }

            if ($bsre_status) {
                $builder->groupStart();
                if ($bsre_status === 'non_tte') {
                    $builder->groupStart()
                                    ->where('emails.nip IS NULL')
                                    ->orWhere('emails.nip', '')
                                ->groupEnd()
                                ->where('emails.pimpinan', 0)
                                ->where('emails.pimpinan_desa', 0)
                                ->groupStart()
                                    ->where('emails.unit_kerja_id IS NULL')
                                    ->orWhere('emails.unit_kerja_id', 0)
                                ->groupEnd();
                } else {
                    $builder->groupStart()
                                    ->groupStart()
                                        ->where('emails.nip IS NOT NULL')
                                        ->where('emails.nip !=', '')
                                    ->groupEnd()
                                    ->orWhere('emails.pimpinan', 1)
                                    ->orWhere('emails.pimpinan_desa', 1)
                                    ->orGroupStart()
                                        ->where('emails.unit_kerja_id IS NOT NULL')
                                        ->where('emails.unit_kerja_id !=', 0)
                                    ->groupEnd()
                                ->groupEnd();

                    if ($bsre_status === 'not_synced') {
                        $builder->groupStart()
                                        ->where('emails.bsre_status IS NULL')
                                        ->orWhere('emails.bsre_status', '')
                                    ->groupEnd();
                    } else {
                        $builder->where('emails.bsre_status', $bsre_status);
                    }
                }
                $builder->groupEnd();
            }

            if ($password_status === 'empty') {
                $builder->groupStart()
                    ->where('emails.password IS NULL')
                    ->orWhere('emails.password', '')
                ->groupEnd();
            } elseif ($password_status === 'filled') {
                $builder->where('emails.password IS NOT NULL')
                        ->where('emails.password !=', '');
            }
        };

        // Apply filters to the list query
        $applyFilters($emailBuilder);

        // Get filtered count BEFORE pagination
        $filtered_count = $emailBuilder->countAllResults(false);

        // Determine if we should show the Unit Kerja column (if there's more than one unit involved)
        $showUnitKerjaColumn = !empty($childrenIds) && $sub_unit !== 'without';

        // Sorting logic
        if ($showUnitKerjaColumn) {
            $emailBuilder->orderBy('emails.eselon_id IS NULL', 'ASC', false)
                        ->orderBy('emails.eselon_id', 'ASC')
                        ->orderBy("(CASE 
                            WHEN emails.jabatan LIKE '%SEKRETARIS DAERAH%' THEN 1 
                            WHEN emails.jabatan LIKE '%ASISTEN PEMERINTAHAN%' THEN 2 
                            WHEN emails.jabatan LIKE '%ASISTEN PEREKONOMIAN%' THEN 3 
                            WHEN emails.jabatan LIKE '%ASISTEN ADMINISTRASI%' THEN 4 
                            WHEN emails.jabatan LIKE '%ASISTEN%' THEN 5
                            WHEN emails.jabatan LIKE '%STAF AHLI BIDANG HUKUM%' THEN 6
                            WHEN emails.jabatan LIKE '%STAF AHLI BIDANG EKONOMI%' THEN 7
                            WHEN emails.jabatan LIKE '%STAF AHLI BIDANG SOSIAL%' THEN 8
                            WHEN emails.jabatan LIKE '%STAF AHLI%' THEN 9
                            WHEN (emails.jabatan LIKE '%KEPALA BAGIAN%' OR emails.jabatan_plt LIKE '%KEPALA BAGIAN%') THEN 10
                            WHEN (emails.jabatan LIKE '%KEPALA SUB BAGIAN%' OR emails.jabatan_plt LIKE '%KEPALA SUB BAGIAN%') THEN 11
                            ELSE 12 END)", "ASC", false)
                        ->orderBy("(CASE WHEN (CASE WHEN emails.unit_kerja_plt_id IN ({$targetIdsString}) AND (emails.unit_kerja_id NOT IN ({$targetIdsString}) OR emails.unit_kerja_id IS NULL) THEN emails.unit_kerja_plt_id ELSE emails.unit_kerja_id END) = {$unitKerjaId} THEN 0 ELSE 1 END)", "ASC", false)
                        ->orderBy("(CASE WHEN emails.unit_kerja_plt_id IN ({$targetIdsString}) AND (emails.unit_kerja_id NOT IN ({$targetIdsString}) OR emails.unit_kerja_id IS NULL) THEN unit_kerja_plt.nama_unit_kerja ELSE unit_kerja.nama_unit_kerja END)", "ASC", false)
                        ->orderBy('emails.status_asn_id IS NULL', 'ASC', false)
                        ->orderBy('emails.status_asn_id', 'ASC')
                        ->orderBy('emails.name', 'ASC');
        } else {
            $emailBuilder->orderBy('emails.eselon_id IS NULL', 'ASC', false)
                        ->orderBy('emails.eselon_id', 'ASC')
                        ->orderBy('emails.status_asn_id IS NULL', 'ASC', false)
                        ->orderBy('emails.status_asn_id', 'ASC')
                        ->orderBy('emails.name', 'ASC');
        }

        $emails = $emailBuilder->paginate($perPage);

        $pager = $this->emailModel->pager;

        $bsre_status_options = [
            'ISSUE' => 'ISSUE',
            'EXPIRED' => 'EXPIRED',
            'NO_CERTIFICATE' => 'NO_CERTIFICATE',
            'NOT_REGISTERED' => 'NOT_REGISTERED',
            'not_synced' => 'NOT_SYNCED',
            'non_tte' => 'NON_TTE'
        ];

        $bsre_status_counts = [];

        // Calculate stats for the unit (affected by filters)
        $statsBuilder = $this->emailModel
            ->groupStart()
                ->whereIn('emails.unit_kerja_id', $targetUnitIds)
                ->orWhereIn('emails.unit_kerja_plt_id', $targetUnitIds)
            ->groupEnd();
        if ($isKecamatan && $pimpinan_desa == 0) {
            $statsBuilder->where('emails.pimpinan_desa', 0);
        }
        $applyFilters($statsBuilder);

        $rawCounts = $statsBuilder->allowCallbacks(false)
            ->select('
                CASE 
                    WHEN (nip IS NULL OR nip = "") AND pimpinan = 0 AND pimpinan_desa = 0 AND (unit_kerja_id IS NULL OR unit_kerja_id = 0) THEN "non_tte"
                    WHEN (bsre_status IS NULL OR bsre_status = "") THEN "not_synced"
                    ELSE bsre_status 
                END as derived_status,
                COUNT(id) as count
            ')
            ->groupBy('derived_status')
            ->findAll();

        foreach ($rawCounts as $row) {
            $statusKey = $row['derived_status'];

            if (!isset($bsre_status_counts[$statusKey])) {
                $bsre_status_counts[$statusKey] = [
                    'label' => $bsre_status_options[$statusKey] ?? $statusKey,
                    'count' => 0
                ];
            }
            $bsre_status_counts[$statusKey]['count'] += (int)$row['count'];
        }

        $tteOrder = ['ISSUE', 'EXPIRED', 'NO_CERTIFICATE', 'NOT_REGISTERED', 'not_synced', 'non_tte'];
        uksort($bsre_status_counts, function ($a, $b) use ($tteOrder) {
            $posA = array_search($a, $tteOrder);
            $posB = array_search($b, $tteOrder);

            if ($posA === false) $posA = 999;
            if ($posB === false) $posB = 999;

            if ($posA === $posB) return strcmp($a, $b);
            return $posA - $posB;
        });

        $active_bsre_count = $bsre_status_counts['ISSUE']['count'] ?? 0;
        $total_emails_in_unit = array_sum(array_column($bsre_status_counts, 'count'));

        // Calculate ASN Status stats for the unit
        $asnStatsBuilder = $this->emailModel->whereIn('emails.unit_kerja_id', $targetUnitIds);
        if ($isKecamatan && $pimpinan_desa == 0) {
            $asnStatsBuilder->where('emails.pimpinan_desa', 0);
        }
        $applyFilters($asnStatsBuilder);
        $rawAsnStats = $asnStatsBuilder->allowCallbacks(false)
            ->select('status_asn.nama_status_asn as label, COUNT(emails.id) as count')
            ->join('status_asn', 'status_asn.id = emails.status_asn_id', 'left')
            ->groupBy('status_asn.nama_status_asn')
            ->findAll();

        $status_asn_stats = [];
        foreach ($rawAsnStats as $stat) {
            $status_asn_stats[] = [
                'label' => $stat['label'] ?: 'LAINNYA',
                'count' => (int)$stat['count']
            ];
        }

        // Custom sort for Status ASN
        $asnOrder = ['PNS', 'PPPK', 'PPPK PARUH WAKTU'];
        usort($status_asn_stats, function ($a, $b) use ($asnOrder) {
            $posA = array_search(strtoupper($a['label']), $asnOrder);
            $posB = array_search(strtoupper($b['label']), $asnOrder);

            if ($posA === false) $posA = 999;
            if ($posB === false) $posB = 999;

            if ($posA === $posB) return strcmp($a['label'], $b['label']);
            return $posA - $posB;
        });

        // Calculate actual active count (suspended_login = 0)
        $activeStatsBuilder = $this->emailModel->whereIn('emails.unit_kerja_id', $targetUnitIds);
        if ($isKecamatan && $pimpinan_desa == 0) {
            $activeStatsBuilder->where('emails.pimpinan_desa', 0);
        }
        $applyFilters($activeStatsBuilder);
        $active_count = $activeStatsBuilder->where('emails.suspended_login', 0)->countAllResults();

        return [
            'unit_kerja' => $unitKerja,
            'parent_unit' => !empty($unitKerja['parent_id']) ? $this->unitKerjaModel->find($unitKerja['parent_id']) : null,
            'child_units' => $children,
            'target_unit_ids' => $targetUnitIds,
            'emails' => $emails,
            'total_emails' => $total_emails_in_unit,
            'filtered_count' => $filtered_count,
            'active_count' => $active_count,
            'active_bsre_count' => $active_bsre_count,
            'status_asn_stats' => $status_asn_stats,
            'showUnitKerjaColumn' => $showUnitKerjaColumn,
            'pager' => $pager,
            'status_asn_options' => $this->statusAsnModel->orderBy('nama_status_asn', 'ASC')->findAll(),
            'bsre_status_options' => $bsre_status_options,
            'bsre_status_counts' => $bsre_status_counts,
            'sub_unit' => $sub_unit,
        ];
    }

    public function createSingleEmail(array $data)
    {
        $cpanelApi = new \App\Shared\Libraries\CpanelApi();

        $existing_email = $this->emailModel->where('email', $data['email'])->first();
        if ($existing_email) throw new Exception('Email already exists in local database.');

        if (!empty($data['nik'])) {
            $cleanNik = str_replace([' ', '.', '-', '\''], '', $data['nik']);
            if (!preg_match('/^\d{16}$/', $cleanNik)) {
                throw new Exception('NIK harus berupa 16 digit angka.');
            }
            $existing_nik = $this->emailModel->where('nik', $cleanNik)->first();
            if ($existing_nik) {
                throw new Exception('NIK already exists in local database.');
            }
            $data['nik'] = $cleanNik;
        }

        if (!empty($data['nip'])) {
            $cleanNip = str_replace([' ', '.', '-', '\''], '', $data['nip']);
            if (!preg_match('/^\d{18}$/', $cleanNip)) {
                throw new Exception('NIP harus berupa 18 digit angka.');
            }
            $existing_nip = $this->emailModel->where('nip', $cleanNip)->first();
            if ($existing_nip) {
                throw new Exception('NIP sudah digunakan oleh akun lain (' . $existing_nip['email'] . ').');
            }
            $data['nip'] = $cleanNip;
        }

        try {
            $cpanelApi->create_email_account($data['email'], $data['password'], $data['quota'] ?? 1024);
        } catch (\Throwable $e) {
            if (strpos($e->getMessage(), 'already exists') !== false) {
                throw new Exception('Email already exists on cPanel.');
            }
            throw $e;
        }

        $unitKerjaId = null;
        if (!empty($data['unitKerja'])) {
            $unit = $this->unitKerjaModel->where('nama_unit_kerja', $data['unitKerja'])->first();
            if ($unit) $unitKerjaId = $unit['id'];
        }

        try {
            $insertId = $this->emailModel->insert([
                'email'      => $data['email'],
                'user'       => explode('@', $data['email'])[0],
                'domain'     => explode('@', $data['email'])[1],
                'unit_kerja_id' => $unitKerjaId,
                'password'   => $data['password'] ?? null,
                'nik'        => $data['nik'] ?? null,
                'nip'        => $data['nip'] ?? null,
                'name'       => !empty($data['name']) ? mb_strtoupper($data['name'], 'UTF-8') : null,
                'jabatan'    => !empty($data['jabatan']) ? mb_strtoupper($data['jabatan'], 'UTF-8') : null,
                'status_asn_id' => $data['jenisFormasi'] ?? null,
                'gelar_depan' => $data['gelar_depan'] ?? null,
                'gelar_belakang' => $data['gelar_belakang'] ?? null,
                'tempat_lahir' => $data['tempat_lahir'] ?? null,
                'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
                'pendidikan' => $data['pendidikan'] ?? null,
                'golongan' => $data['golongan'] ?? null,
            ]);

            if (!$insertId) {
                // If local insert fails, we should try to remove the cPanel account to keep them in sync
                try {
                    $cpanelApi->delete_email_account($data['email']);
                } catch (\Throwable $e2) {
                    log_message('error', 'Cleanup failed after local insert failure for ' . $data['email'] . ': ' . $e2->getMessage());
                }
                throw new Exception('Gagal menyimpan data ke database lokal.');
            }

            // Send Telegram Notification
            try {
                $unitKerjaName = '';
                if ($unitKerjaId) {
                    $unit = $this->unitKerjaModel->find($unitKerjaId);
                    $unitKerjaName = $unit['nama_unit_kerja'] ?? '';
                }

                $builder = new \App\Shared\Libraries\TelegramMessageBuilder();
                $builder->setTitle('AKUN BARU DIBUAT', '✅')
                        ->addDivider()
                        ->addUserProfile(
                            $data['name'] ?? '',
                            !empty($data['nip']) ? 'NIP: ' . $data['nip'] : '',
                            $data['jabatan'] ?? '',
                            $unitKerjaName,
                            $data['email']
                        );

                $telegram = new \App\Shared\Libraries\TelegramLibrary();
                $telegram->sendMessage($builder->build());
            } catch (\Throwable $te) {
                log_message('error', 'Failed to send Telegram notification for new account: ' . $te->getMessage());
            }

            return $insertId;
        } catch (\Throwable $e) {
            // If it's a DB error (like duplicate NIK), also try to cleanup cPanel
            if (strpos($e->getMessage(), 'Duplicate entry') !== false || strpos($e->getMessage(), 'database') !== false) {
                try {
                    $cpanelApi->delete_email_account($data['email']);
                } catch (\Throwable $e2) {
                    log_message('error', 'Cleanup failed after DB exception for ' . $data['email'] . ': ' . $e2->getMessage());
                }
            }
            throw $e;
        }
    }

    public function updateProfileDetails(string $username, array $profileData)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $sourceRecord = $this->emailModel->where('user', $username)->first();
        if (!$sourceRecord) throw new Exception('Akun asal tidak ditemukan.');

        $newEmail = trim($profileData['email'] ?? '');
        if (empty($newEmail)) {
            $newEmail = $sourceRecord['email'];
            $profileData['email'] = $newEmail;
        }

        $newUser = explode('@', $newEmail)[0];
        $profileData['user'] = $newUser;

        // Bersihkan dan validasi format NIK (16 digit) & NIP (18 digit)
        if (!empty($profileData['nik'])) {
            $cleanNik = str_replace([' ', '.', '-', '\''], '', $profileData['nik']);
            if (!preg_match('/^\d{16}$/', $cleanNik)) {
                throw new Exception('NIK harus berupa 16 digit angka.');
            }
            $profileData['nik'] = $cleanNik;
        }
        if (!empty($profileData['nip'])) {
            $cleanNip = str_replace([' ', '.', '-', '\''], '', $profileData['nip']);
            if (!preg_match('/^\d{18}$/', $cleanNip)) {
                throw new Exception('NIP harus berupa 18 digit angka.');
            }
            $profileData['nip'] = $cleanNip;
        }

        $isChangingEmail = ($newEmail !== $sourceRecord['email']);
        $targetRecordId = $sourceRecord['id'];

        if ($isChangingEmail) {
            // Cari akun email tujuan yang dipilih dari daftar
            $targetRecord = $this->emailModel->where('email', $newEmail)->first();
            if (!$targetRecord) {
                throw new Exception('Alamat email ' . $newEmail . ' tidak ditemukan di database. Silakan pilih dari daftar email yang tersedia.');
            }
            $targetRecordId = $targetRecord['id'];

            // Kosongkan data profil pada akun lama agar data terlepas dan tidak bentrok NIK/NIP
            $clearData = [
                'name'              => null,
                'gelar_depan'       => null,
                'gelar_belakang'    => null,
                'nik'               => null,
                'nip'               => null,
                'tempat_lahir'      => null,
                'tanggal_lahir'     => null,
                'pendidikan'        => null,
                'jabatan'           => null,
                'jabatan_plt'       => null,
                'golongan'          => null,
                'pangkat_golruang'  => null,
                'pangkat_nama'      => null,
                'status_asn_id'     => null,
                'eselon_id'         => null,
                'unit_kerja_id'     => null,
                'unit_kerja_plt_id' => null,
                'pimpinan'          => 0,
                'pimpinan_desa'     => 0,
                'bsre_status'       => null,
            ];
            $this->emailModel->update($sourceRecord['id'], $clearData);

            // Perbarui referensi email pada tabel pk dan pk_histories jika ada
            $targetPk = $db->table('pk')->where('email', $newEmail)->get()->getRowArray();
            $sourcePk = $db->table('pk')->where('email', $sourceRecord['email'])->get()->getRowArray();
            if ($sourcePk) {
                if ($targetPk) {
                    $db->table('pk')->where('id', $targetPk['id'])->delete();
                }
                $db->table('pk')->where('id', $sourcePk['id'])->update(['email' => $newEmail]);
            }
            $db->table('pk_histories')->where('email', $sourceRecord['email'])->update(['email' => $newEmail]);
        }

        // Validasi keunikan NIK terhadap akun lain di luar target
        if (!empty($profileData['nik'])) {
            $existingNik = $this->emailModel->where('nik', $profileData['nik'])->where('id !=', $targetRecordId)->first();
            if ($existingNik) {
                throw new Exception('NIK sudah digunakan oleh akun lain (' . $existingNik['email'] . ').');
            }
        }

        // Validasi keunikan NIP terhadap akun lain di luar target
        if (!empty($profileData['nip'])) {
            $existingNip = $this->emailModel->where('nip', $profileData['nip'])->where('id !=', $targetRecordId)->first();
            if ($existingNip) {
                throw new Exception('NIP sudah digunakan oleh akun lain (' . $existingNip['email'] . ').');
            }
        }

        // 2. Perbarui data utama pada akun target
        if ($this->emailModel->update($targetRecordId, $profileData) === false) {
            $errors = $this->emailModel->errors();
            throw new Exception('Gagal menyimpan data utama. ' . implode(', ', $errors));
        }

        // 3. Sync personal data to other records sharing the same NIP
        if (!empty($profileData['nip'])) {
            $syncData = $profileData;
            unset($syncData['email'], $syncData['user'], $syncData['jabatan']);
            unset($syncData['unit_kerja_id'], $syncData['eselon_id']);
            unset($syncData['pimpinan'], $syncData['pimpinan_desa']);

            $cleanNip = str_replace([' ', '.', '-', "'"], '', $profileData['nip']);
            $this->emailModel->where('nip', $cleanNip)
                             ->where('id !=', $sourceRecord['id'])
                             ->set($syncData)
                             ->update();
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            $error = $db->error();
            throw new Exception('Gagal menyimpan data ke database. Detail: ' . ($error['message'] ?? 'Unknown SQL error'));
        }

        return $newUser;
    }

    public function updateEmailDetails($username, array $updateData)
    {
        $email = $this->emailModel->where('user', $username)->first();
        if (!$email) throw new Exception('Akun email tidak ditemukan.');

        return $this->emailModel->update($email['id'], $updateData);
    }

    public function updatePassword($username, $newPassword, bool $cleanStorage = false)
    {
        $cpanelApi = new \App\Shared\Libraries\CpanelApi();
        $email = $this->emailModel->where('user', $username)->first();
        if (!$email) throw new Exception('Akun email tidak ditemukan.');

        // 1. Update on cPanel first (locks out attacker)
        $cpanelApi->change_password($email['email'], $newPassword);

        // 2. Update password locally
        $this->emailModel->update($email['id'], ['password' => $newPassword]);

        $cleanupStats = null;

        // 3. If cleanup requested (compromised account incident recovery)
        if ($cleanStorage) {
            // Delete outgoing held spam queue in cPanel
            $cpanelApi->delete_held_messages($email['email']);

            // Purge and expunge all mailboxes via IMAP
            $imapCleaner = new \App\Shared\Libraries\ImapMailboxCleaner();
            $cleanupStats = $imapCleaner->cleanAllMailboxes($email['email'], $newPassword);

            // Update disk usage locally
            $updateDisk = [
                '_diskused' => 0,
                'humandiskused' => '0 KB',
                'diskusedpercent_float' => 0.0
            ];

            if (!$cpanelApi->isLocalEnvironment()) {
                try {
                    $detail = $cpanelApi->get_email_account_detail($email['email']);
                    if ($detail) {
                        $updateDisk['_diskused'] = $detail['_diskused'] ?? 0;
                        $updateDisk['humandiskused'] = $detail['humandiskused'] ?? '0 KB';
                        $updateDisk['diskusedpercent_float'] = (float)($detail['diskusedpercent_float'] ?? 0.0);
                    }
                } catch (\Throwable $e) {
                    log_message('warning', "Could not refresh disk usage for {$email['email']}: " . $e->getMessage());
                }
            }

            $this->emailModel->update($email['id'], $updateDisk);
        }

        return [
            'success'       => true,
            'clean_storage' => $cleanStorage,
            'stats'         => $cleanupStats
        ];
    }

    public function getEselonDetail($eselonId, $params)
    {
        $eselon = $this->eselonModel->find($eselonId);
        if (!$eselon) {
            throw new Exception('Data eselon tidak ditemukan.');
        }

        $perPage = $params['per_page'] ?? 100;
        $search = $params['search'] ?? null;
        $bsre_status = $params['bsre_status'] ?? null;

        $builder = $this->emailModel->withDetails()->where('emails.eselon_id', $eselonId);

        if ($search) {
            $builder->groupStart();
            $cleanSearch = str_replace([' ', '.', '-', '\''], '', $search);
            $builder->like('emails.email', $search)
                ->orLike('emails.name', $search);

            if (is_numeric($cleanSearch) && strlen($cleanSearch) >= 10) {
                $hash = $cleanSearch;
                $builder->orWhere('emails.nik', $hash)
                    ->orWhere('emails.nip', $hash);
            }
            $builder->groupEnd();
        }

        if ($bsre_status) {
            if ($bsre_status === 'not_synced') {
                $builder->groupStart()
                    ->where('emails.bsre_status', null)
                    ->orWhere('emails.bsre_status', '')
                    ->groupEnd();
            } else {
                $builder->where('emails.bsre_status', $bsre_status);
            }
        }

        $total_emails = $builder->countAllResults(false);
        
        $tempBuilder = clone $builder;
        $active_bsre_count = $tempBuilder->where('emails.bsre_status', 'ISSUE')->countAllResults(false);

        $emails = $builder->orderBy('unit_kerja.nama_unit_kerja', 'ASC')
            ->orderBy('emails.jabatan', 'ASC')
            ->orderBy('emails.name', 'ASC')
            ->paginate($perPage);

        return [
            'eselon' => $eselon,
            'emails' => $emails,
            'total_emails' => $total_emails,
            'active_bsre_count' => $active_bsre_count,
            'pager' => $this->emailModel->pager,
        ];
    }

    public function getAsnList($asnStatusName, $params)
    {
        $statusAsn = $this->statusAsnModel->where('nama_status_asn', $asnStatusName)->asArray()->first();
        if (!$statusAsn) {
            throw new Exception("Status {$asnStatusName} belum dikonfigurasi di sistem.");
        }

        $search = $params['search'] ?? null;
        $bupStatus = $params['bup_status'] ?? null;
        $hasNip = $params['has_nip'] ?? null;
        $parentUnitKerjaId = $params['parent_unit_kerja_id'] ?? null;
        $usePkJoin = $params['use_pk_join'] ?? false;
        $perPage = $params['per_page'] ?? 100;

        $builder = $this->emailModel->withDetails()->where('emails.status_asn_id', $statusAsn['id']);
        
        $countModel = new EmailModel();
        $countModel->where('emails.status_asn_id', $statusAsn['id']);

        if (!empty($search)) {
            $cleanSearch = str_replace([' ', '.', '-', "'"], '', $search);
            $builder->groupStart()
                ->like('emails.name', $search)
                ->orLike('emails.email', $search)
                ->orLike('emails.jabatan', $search);
            if (is_numeric($cleanSearch) && strlen($cleanSearch) >= 6) {
                $builder->orLike('emails.nip', $cleanSearch)
                        ->orLike('emails.nik', $cleanSearch);
            }
            $builder->groupEnd();

            $countModel->groupStart()
                ->like('emails.name', $search)
                ->orLike('emails.email', $search)
                ->orLike('emails.jabatan', $search);
            if (is_numeric($cleanSearch) && strlen($cleanSearch) >= 6) {
                $countModel->orLike('emails.nip', $cleanSearch)
                           ->orLike('emails.nik', $cleanSearch);
            }
            $countModel->groupEnd();
        }

        if (!empty($bupStatus)) {
            $bupAgeSql = "(CASE 
                WHEN UPPER(emails.jabatan) LIKE '%AHLI UTAMA%' THEN 65
                WHEN UPPER(emails.jabatan) LIKE '%AHLI MADYA%' 
                  OR UPPER(emails.jabatan) LIKE '%GURU%' 
                  OR UPPER(emails.jabatan) LIKE '%KEPALA SEKOLAH%'
                  OR UPPER(emails.jabatan) LIKE '%PENGAWAS SEKOLAH%'
                  OR UPPER(emails.jabatan) LIKE '%PENILIK%'
                  OR UPPER(emails.jabatan) LIKE '%DOKTER%' 
                  OR UPPER(emails.jabatan) LIKE 'KEPALA DINAS%' 
                  OR UPPER(emails.jabatan) LIKE 'KEPALA BADAN%' 
                  OR UPPER(emails.jabatan) LIKE 'INSPEKTUR%' 
                  OR UPPER(emails.jabatan) LIKE 'SEKRETARIS DAERAH%' 
                  OR UPPER(emails.jabatan) LIKE 'SEKRETARIS DPRD%' 
                  OR UPPER(emails.jabatan) LIKE 'STAF AHLI%' 
                  OR UPPER(emails.jabatan) LIKE 'ASISTEN%' 
                  OR emails.eselon_id = 2 THEN 60
                ELSE 58
            END)";

            $tmtPensiunSql = "DATE_ADD(
                STR_TO_DATE(CONCAT(SUBSTRING(emails.nip, 1, 4), '-', SUBSTRING(emails.nip, 5, 2), '-01'), '%Y-%m-%d'), 
                INTERVAL ({$bupAgeSql} * 12 + 1) MONTH
            )";

            if ($bupStatus === 'approaching') {
                $builder->where("emails.nip REGEXP '^[0-9]{18}$'")
                        ->where("{$tmtPensiunSql} > CURDATE()")
                        ->where("{$tmtPensiunSql} <= DATE_ADD(CURDATE(), INTERVAL 1 YEAR)");
                $countModel->where("emails.nip REGEXP '^[0-9]{18}$'")
                           ->where("{$tmtPensiunSql} > CURDATE()")
                           ->where("{$tmtPensiunSql} <= DATE_ADD(CURDATE(), INTERVAL 1 YEAR)");
            } elseif ($bupStatus === 'pensiun') {
                $builder->where("emails.nip REGEXP '^[0-9]{18}$'")
                        ->where("{$tmtPensiunSql} <= CURDATE()");
                $countModel->where("emails.nip REGEXP '^[0-9]{18}$'")
                           ->where("{$tmtPensiunSql} <= CURDATE()");
            }
        }

        if ($hasNip === 'yes') {
            $builder->where('emails.nip !=', '')->where('emails.nip IS NOT NULL');
            $countModel->where('emails.nip !=', '')->where('emails.nip IS NOT NULL');
        } elseif ($hasNip === 'no') {
            $builder->groupStart()->where('emails.nip', '')->orWhere('emails.nip', null)->groupEnd();
            $countModel->groupStart()->where('emails.nip', '')->orWhere('emails.nip', null)->groupEnd();
        }

        if (!empty($parentUnitKerjaId)) {
            $db = \Config\Database::connect();
            $builder->where('(unit_kerja.parent_id = ' . $db->escape($parentUnitKerjaId) . ' OR emails.unit_kerja_id = ' . $db->escape($parentUnitKerjaId) . ')');
            
            $countModel->join('unit_kerja', 'unit_kerja.id = emails.unit_kerja_id', 'left');
            $countModel->where('(unit_kerja.parent_id = ' . $db->escape($parentUnitKerjaId) . ' OR emails.unit_kerja_id = ' . $db->escape($parentUnitKerjaId) . ')');
        }

        $bsreStatus = $params['bsre_status'] ?? null;
        if (!empty($bsreStatus)) {
            if ($bsreStatus === 'not_synced') {
                $builder->groupStart()->where('emails.bsre_status', null)->orWhere('emails.bsre_status', '')->groupEnd();
                $countModel->groupStart()->where('emails.bsre_status', null)->orWhere('emails.bsre_status', '')->groupEnd();
            } elseif ($bsreStatus === 'non_tte') {
                $builder->groupStart()
                            ->where('emails.nip IS NULL')
                            ->orWhere('emails.nip', '')
                        ->groupEnd()
                        ->where('emails.pimpinan', 0)
                        ->where('emails.pimpinan_desa', 0)
                        ->groupStart()
                            ->where('emails.unit_kerja_id IS NULL')
                            ->orWhere('emails.unit_kerja_id', 0)
                        ->groupEnd();
                $countModel->groupStart()
                            ->where('emails.nip IS NULL')
                            ->orWhere('emails.nip', '')
                        ->groupEnd()
                        ->where('emails.pimpinan', 0)
                        ->where('emails.pimpinan_desa', 0)
                        ->groupStart()
                            ->where('emails.unit_kerja_id IS NULL')
                            ->orWhere('emails.unit_kerja_id', 0)
                        ->groupEnd();
            } else {
                $builder->where('emails.bsre_status', $bsreStatus);
                $countModel->where('emails.bsre_status', $bsreStatus);
            }
        }

        $tteStatus = $params['tte_status'] ?? null;
        if (!empty($tteStatus) && $usePkJoin) {
            if ($tteStatus === 'unsigned') {
                $builder->groupStart()->where('pk.tte_status', 'unsigned')->orWhere('pk.tte_status', null)->orWhere('pk.tte_status', '')->groupEnd();
                $countModel->join('pk', 'pk.email = emails.email', 'left');
                $countModel->groupStart()->where('pk.tte_status', 'unsigned')->orWhere('pk.tte_status', null)->orWhere('pk.tte_status', '')->groupEnd();
            } else {
                $builder->where('pk.tte_status', $tteStatus);
                $countModel->join('pk', 'pk.email = emails.email', 'left');
                $countModel->where('pk.tte_status', $tteStatus);
            }
        }

        if ($usePkJoin) {
            $builder->select('MIN(pk.nomor) as nomor_pk, MIN(pk.tte_status) as pk_tte_status')
                    ->join('pk', 'pk.email = emails.email', 'left')
                    ->groupBy('emails.id, emails.name, emails.nip, emails.jabatan, emails.user, emails.email, emails.bsre_status, unit_kerja.nama_unit_kerja, parent_unit_kerja.nama_unit_kerja, status_asn.nama_status_asn, eselon.nama_eselon')
                    ->orderBy('CAST(MIN(pk.nomor) AS UNSIGNED)', 'ASC');
        } else {
            $builder->orderBy('emails.name', 'ASC');
        }

        $total_count = $countModel->countAllResults();
        $emails = $builder->paginate($perPage, 'default');

        return [
            'emails'      => $emails,
            'total_count' => $total_count,
            'pager'       => $this->emailModel->pager,
        ];
    }

    public function searchEmails(string $q): array
    {
        $cleanQ = str_replace([' ', '.', '-', "'"], '', $q);

        $builder = $this->emailModel
            ->select('emails.email, emails.name, emails.user, emails.nik, emails.nip, unit_kerja.nama_unit_kerja as unit_kerja_name')
            ->join('unit_kerja', 'unit_kerja.id = emails.unit_kerja_id', 'left');

        $builder->groupStart()
                ->like('emails.email', $q)
                ->orLike('emails.name', $q);

        if (is_numeric($cleanQ) && strlen($cleanQ) >= 10) {
            $builder->orWhere('emails.nik', $cleanQ)
                    ->orWhere('emails.nip', $cleanQ);
        }

        $builder->groupEnd();

        return $builder->limit(10)->findAll();
    }

    public function getUnitEmails(int $unitKerjaId, array $params): array
    {
        $pkType = $params['pk_type'] ?? null;

        $statusPppk   = $this->statusAsnModel->where('nama_status_asn', 'PPPK')->asArray()->first();
        $statusPppkPw = $this->statusAsnModel->where('nama_status_asn', 'PPPK PARUH WAKTU')->asArray()->first();

        $allowedStatusIds = [];
        if ($pkType === 'pppk') {
            if ($statusPppk) $allowedStatusIds[] = $statusPppk['id'];
        } elseif ($pkType === 'pppk_pw') {
            if ($statusPppkPw) $allowedStatusIds[] = $statusPppkPw['id'];
        } else {
            if ($statusPppk)   $allowedStatusIds[] = $statusPppk['id'];
            if ($statusPppkPw) $allowedStatusIds[] = $statusPppkPw['id'];
        }

        if (empty($allowedStatusIds)) {
            throw new Exception('Status PPPK belum dikonfigurasi di sistem.');
        }

        $children   = $this->unitKerjaModel->where('parent_id', $unitKerjaId)->asArray()->findAll();
        $allUnitIds = array_merge([$unitKerjaId], array_column($children, 'id'));

        $builder = $this->emailModel->withDetails()->whereIn('unit_kerja_id', $allUnitIds);
        $builder->whereIn('emails.status_asn_id', $allowedStatusIds);

        if (!empty($params['search'])) {
            $search = $params['search'];
            $builder->groupStart();
            if (is_numeric($search) && strlen($search) >= 10) {
                $builder->where('nik', $search)->orWhere('nip', $search);
            } else {
                $builder->like('email', $search)->orLike('name', $search);
            }
            $builder->groupEnd();
        }

        if (!empty($params['bsre_status'])) {
            $bsreStatus = $params['bsre_status'];
            if ($bsreStatus === 'not_synced') {
                $builder->groupStart()
                        ->where('emails.bsre_status', null)
                        ->orWhere('emails.bsre_status', '')
                        ->groupEnd();
            } else {
                $builder->where('emails.bsre_status', $bsreStatus);
            }
        }

        return $builder
            ->orderBy('emails.eselon_id IS NULL', 'ASC', false)
            ->orderBy('emails.eselon_id', 'ASC')
            ->orderBy('emails.status_asn_id IS NULL', 'ASC', false)
            ->orderBy('emails.status_asn_id', 'ASC')
            ->orderBy('emails.jabatan IS NULL', 'ASC', false)
            ->orderBy('emails.jabatan', 'ASC')
            ->orderBy('emails.name', 'ASC')
            ->findAll();
    }

    /**
     * Mencocokkan sub-unit kerja (anak unit) di bawah $targetUnit berdasarkan jabatan dan jabatan_grup dari SIMPEG.
     * Digunakan secara seragam untuk unit kerja definitif maupun unit kerja Plt.
     */
    private function resolveSubUnitKerja(array $targetUnit, string $rawJabatan, string $rawJabatanGrup = ''): array
    {
        $resolvedUnitId = $targetUnit['id'];
        $resolvedUnitName = $targetUnit['nama_unit_kerja'];

        $normalizeForMatching = function ($str) {
            $s = mb_strtoupper((string)$str, 'UTF-8');
            $s = preg_replace('/\b(KAB\.\s*SINJAI|KABUPATEN\s*SINJAI|KAB\s*SINJAI)\b/i', '', $s);
            $s = preg_replace('/\b((UPTD\s+)?(SD\s*NEG\.?\s*NO\.?|SD\s*NEGERI\s*NO\.?|SD\s*NEGERI|SD\s*NEG\.?|SDN\s*NO\.?|SDN))\b/i', 'SDN ', $s);
            $s = preg_replace('/\b((UPTD\s+)?(SMP\s*NEGERI|SMPN))\b/i', 'SMPN ', $s);
            $s = preg_replace('/\b((UPTD\s+)?(SMA\s*NEGERI|SMAN))\b/i', 'SMAN ', $s);
            $s = preg_replace('/\b((UPTD\s+)?(TK\s*NEGERI|TK\s*PERTIWI|TK\s*PGRI|TK\s*DHARMA\s*WANITA|TK\s*AISYIYAH|TKN|TK\s*NEG\.?))\b/i', 'TKN ', $s);
            $s = preg_replace('/\b(UPTD\s*PUSKESMAS|PUSKESMAS)\b/i', 'PUSKESMAS ', $s);
            $s = preg_replace('/\b(UPTD\s*RSUD|RSUD)\b/i', 'RSUD ', $s);
            $s = preg_replace('/\b(UPTD\s*LABKESDA|LABORATORIUM\s*KESEHATAN\s*DAERAH|LABKESDA)\b/i', 'LABKESDA ', $s);
            $s = preg_replace('/\b(UPTD\s*IFK|INSTALASI\s*FARMASI\s*KABUPATEN|INSTALASI\s*FARMASI|IFK|GFK)\b/i', 'IFK ', $s);
            $s = preg_replace('/\b(KANTOR\s*KELURAHAN|KELURAHAN|LURAH)\b/i', 'KELURAHAN ', $s);
            $s = preg_replace('/\b(BAGIAN)\b/i', 'BAGIAN ', $s);
            $s = preg_replace('/\b(KEC\.|KECAMATAN|KEC)\b/i', '', $s);
            $s = preg_replace('/\bTK\.?\s*(?=[IVXLCDM\d])/i', 'TINGKAT ', $s);
            $s = str_replace(['/', '-', '.', ',', 'NO.'], ' ', $s);

            $spellingFix = [
                'SANGIASERRI'    => 'SANGIASSERI',
                'SAOTENGAH'      => 'SATENGAH',
                '253 TARANGKEKE' => '235 TARANGKEKE',
                'PAOLOTONGE'     => 'PALOTTONGNGENG',
                'PAALOTONNGE'    => 'PALOTTONGNGENG',
                'MACCONGGI'      => 'MACCONGI',
                'CONGOE'         => 'CONGKOE',
                'BATULEPPA'      => 'BATU LAPPA',
                'PUSSANTI'       => 'PUSANTI',
                '277 BALANG'     => '227 BALANG',
                'BULUPACCING'    => 'BULUPANCING',
            ];
            foreach ($spellingFix as $wrong => $correct) {
                $s = str_ireplace($wrong, $correct, $s);
            }

            $romanMap = [
                '/\bXII\b/' => '12', '/\bXI\b/' => '11', '/\bX\b/' => '10',
                '/\bIX\b/'  => '9',  '/\bVIII\b/' => '8', '/\bVII\b/' => '7',
                '/\bVI\b/'  => '6',  '/\bV\b/' => '5',   '/\bIV\b/' => '4',
                '/\bIII\b/' => '3',  '/\bII\b/' => '2',  '/\bI\b/' => '1',
            ];
            $s = preg_replace(array_keys($romanMap), array_values($romanMap), $s);
            $s = preg_replace('/\s+/', ' ', $s);
            return trim($s);
        };

        $normSearch = $normalizeForMatching($rawJabatan . ' ' . $rawJabatanGrup);
        $normGrup = $normalizeForMatching($rawJabatanGrup);
        $cleanGrupStripped = trim(preg_replace('/^(SDN|SMPN|SMAN|TKN|PUSKESMAS|RSUD|LABKESDA|IFK|KELURAHAN|BAGIAN)\s+/i', '', $normGrup));

        $childUnits = $this->unitKerjaModel->where('parent_id', $targetUnit['id'])->findAll();
        if (empty($childUnits) || empty($normSearch)) {
            return ['id' => $resolvedUnitId, 'nama_unit_kerja' => $resolvedUnitName];
        }

        foreach ($childUnits as $child) {
            $childName = strtoupper($child['nama_unit_kerja']);
            $normChild = $normalizeForMatching($childName);

            $searchIsTk = (strpos($normSearch, 'TKN') !== false || preg_match('/\bTK\s+(?!TINGKAT)/i', $normSearch));
            $searchIsSmp = (strpos($normSearch, 'SMPN') !== false || strpos($normSearch, 'SMP ') !== false);
            $searchIsSd = (strpos($normSearch, 'SDN') !== false || strpos($normSearch, 'SD ') !== false);

            $childIsTk = (strpos($normChild, 'TKN') !== false || strpos($childName, 'TK ') !== false);
            $childIsSmp = (strpos($normChild, 'SMPN') !== false || strpos($childName, 'SMP') !== false);
            $childIsSd = (strpos($normChild, 'SDN') !== false || strpos($childName, 'SD') !== false);

            if ($searchIsTk && !$childIsTk) continue;
            if ($searchIsSmp && !$childIsSmp) continue;
            if ($searchIsSd && !$childIsSd) continue;

            $cleanChildStripped = trim(preg_replace('/^(SDN|SMPN|SMAN|TKN|PUSKESMAS|RSUD|LABKESDA|IFK|KELURAHAN|BAGIAN)\s+/i', '', $normChild));

            if (stripos($normSearch, $normChild) !== false
                || (!empty($cleanChildStripped) && preg_match('/\b' . preg_quote($cleanChildStripped, '/') . '\b/i', $normSearch))
                || (!empty($cleanChildStripped) && strlen($cleanChildStripped) >= 5 && stripos($normSearch, $cleanChildStripped) !== false)) {
                return ['id' => $child['id'], 'nama_unit_kerja' => $child['nama_unit_kerja']];
            }

            if ($searchIsSd && $childIsSd) {
                if (preg_match('/\bSDN\s*(?:NO\s*)?(\d+)\b/i', $normSearch, $mSearch)
                    && preg_match('/\bSDN\s*(?:NO\s*)?(\d+)\b/i', $normChild, $mChild)) {
                    if ((int)$mSearch[1] === (int)$mChild[1]) {
                        return ['id' => $child['id'], 'nama_unit_kerja' => $child['nama_unit_kerja']];
                    }
                }
            }

            if (!empty($normGrup) && strlen($normGrup) >= 5 && stripos($normChild, $normGrup) !== false) {
                return ['id' => $child['id'], 'nama_unit_kerja' => $child['nama_unit_kerja']];
            }
            if (!empty($cleanGrupStripped) && strlen($cleanGrupStripped) >= 4 && stripos($cleanChildStripped, $cleanGrupStripped) !== false) {
                return ['id' => $child['id'], 'nama_unit_kerja' => $child['nama_unit_kerja']];
            }

            if ((int)$targetUnit['id'] === 600) {
                $setdaBagianMap = [
                    'PROTOKOL'     => '/\b(PROTOKOL|KOMUNIKASI PIMPINAN|DOKUMENTASI PIMPINAN|PRANATA HUMAS|HUMAS)\b/i',
                    'PENGADAAN'    => '/\b(PENGADAAN|BARANG\s*(?:DAN\s*)?JASA|BARANG\/JASA|PBJ|LPSE)\b/i',
                    'UMUM'         => '/\b(RUMAH TANGGA|PERLENGKAPAN|TU PIMPINAN|TATA USAHA PIMPINAN|TATA USAHA DAN KEPEGAWAIAN|KEPEGAWAIAN SETDA|BAGIAN UMUM)\b/i',
                    'ORGANISASI'   => '/\b(ORGANISASI|KELEMBAGAAN|TATA LAKSANA|REFORMASI BIROKRASI|ANJAB)\b/i',
                    'KESRA'        => '/\b(KESRA|KEMASYARAKATAN|KESEJAHTERAAN|BINA MENTAL|SPIRITUAL|SOSIAL KEMASYARAKATAN)\b/i',
                    'PEREKONOMIAN' => '/\b(PEREKONOMIAN|BUMD|BLUD|BADAN USAHA MILIK DAERAH|BADAN LAYANAN UMUM|SDA|SUMBER DAYA ALAM)\b/i',
                    'PEMERINTAHAN' => '/\b(PEMERINTAHAN|KEWILAYAHAN|OTONOMI DAERAH)\b/i',
                    'PEMBANGUNAN'  => '/\b(PEMBANGUNAN|PENYUSUNAN PROGRAM|PENYUSUN PROGRAM|PENGENDALIAN PROGRAM|EVALUASI PROGRAM|EVALUASI DAN PELAPORAN)\b/i',
                    'HUKUM'        => '/\b(HUKUM|PERUNDANG-UNDANGAN|BANTUAN HUKUM|DOKUMENTASI HUKUM|PENYULUH HUKUM|ANALIS HUKUM)\b/i',
                    'PERENCANAAN'  => '/\b(PERENCANAAN|KEUANGAN|PERBENDAHARAAN|AKUNTANSI|PERENCANA)\b/i',
                ];
                foreach ($setdaBagianMap as $bagianKey => $pattern) {
                    if (strpos($childName, $bagianKey) !== false && preg_match($pattern, $normSearch)) {
                        return ['id' => $child['id'], 'nama_unit_kerja' => $child['nama_unit_kerja']];
                    }
                }
            }

            if ($searchIsSmp && $childIsSmp) {
                $smpDistrictMap = [
                    'TELLULIMPOE'    => ['1' => 'UPTD SMP NEGERI 10 SINJAI', '2' => 'UPTD SMP NEGERI 19 SINJAI', '3' => 'UPTD SMP NEGERI 20 SINJAI', '4' => 'UPTD SMP NEGERI 33 SINJAI'],
                    'BULUPODDO'      => ['1' => 'UPTD SMP NEGERI 9 SINJAI', '2' => 'UPTD SMP NEGERI 13 SINJAI', '3' => 'UPTD SMP NEGERI 21 SINJAI', '4' => 'UPTD SMP NEGERI 36 SINJAI'],
                    'PULAU SEMBILAN' => ['1' => 'UPTD SMP NEGERI 14 SINJAI'],
                    'SINJAI BARAT'   => ['1' => 'UPTD SMP NEGERI 8 SINJAI', '2' => 'UPTD SMP NEGERI 12 SINJAI', '3' => 'UPTD SMP NEGERI 17 SINJAI', '4' => 'UPTD SMP NEGERI 26 SINJAI'],
                    'SINJAI BORONG'  => ['1' => 'UPTD SMP NEGERI 11 SINJAI', '2' => 'UPTD SMP NEGERI 18 SINJAI', '3' => 'UPTD SMP NEGERI 23 SINJAI'],
                    'SINJAI SELATAN' => ['1' => 'UPTD SMP NEGERI 3 SINJAI', '2' => 'UPTD SMP NEGERI 7 SINJAI', '3' => 'UPTD SMP NEGERI 15 SINJAI', '4' => 'UPTD SMP NEGERI 22 SINJAI', '5' => 'UPTD SMP NEGERI 24 SINJAI', '6' => 'UPTD SMP NEGERI 29 SINJAI', '7' => 'UPTD SMP NEGERI 30 SINJAI'],
                    'SINJAI TENGAH'  => ['1' => 'UPTD SMP NEGERI 5 SINJAI', '2' => 'UPTD SMP NEGERI 16 SINJAI', '3' => 'UPTD SMP NEGERI 34 SINJAI'],
                    'SINJAI TIMUR'   => ['1' => 'UPTD SMP NEGERI 4 SINJAI', '2' => 'UPTD SMP NEGERI 6 SINJAI', '3' => 'UPTD SMP NEGERI 27 SINJAI', '4' => 'UPTD SMP NEGERI 32 SINJAI'],
                    'SINJAI UTARA'   => ['1' => 'UPTD SMP NEGERI 1 SINJAI', '2' => 'UPTD SMP NEGERI 2 SINJAI', '3' => 'UPTD SMP NEGERI 3 SINJAI'],
                ];
                foreach ($smpDistrictMap as $kecKeyword => $numMap) {
                    if (strpos($normSearch, $kecKeyword) !== false) {
                        foreach ($numMap as $num => $targetName) {
                            if (preg_match('/\b(SMPN|SMP)\s*' . $num . '\b/i', $normSearch) && $childName === $targetName) {
                                return ['id' => $child['id'], 'nama_unit_kerja' => $child['nama_unit_kerja']];
                            }
                        }
                    }
                }

                $satapMap = [
                    'KARANGKO'      => 'UPTD SMP NEGERI 28 SINJAI',
                    'KANRUNG'       => 'UPTD SMP NEGERI 28 SINJAI',
                    'SINJAI TENGAH' => 'UPTD SMP NEGERI 28 SINJAI',
                    'PATTONGKO'     => 'UPTD SMP NEGERI 33 SINJAI',
                    'BURUNG LOE'    => 'UPTD SMP NEGERI 38 SINJAI',
                    'BURUNG LOE I'  => 'UPTD SMP NEGERI 38 SINJAI',
                    'BURUNGLOE'     => 'UPTD SMP NEGERI 38 SINJAI',
                    'KANALO'        => 'UPTD SMP NEGERI 35 SINJAI',
                    'KANALO I'      => 'UPTD SMP NEGERI 35 SINJAI',
                    'KANALO II'     => 'UPTD SMP NEGERI 35 SINJAI',
                    'BALAPPANGI'    => 'UPTD SMP NEGERI 36 SINJAI',
                    'PALANGKA'      => 'UPTD SMP NEGERI 37 SINJAI',
                    'BIKERU'        => 'UPTD SMP NEGERI 37 SINJAI',
                    'BARAMBANG'     => 'UPTD SMP NEGERI 39 SINJAI',
                    'TASOSSO'       => 'UPTD SMP NEGERI 39 SINJAI',
                    'TASSOSO'       => 'UPTD SMP NEGERI 39 SINJAI',
                    'TERASA'        => 'UPTD SMP NEGERI 40 SINJAI',
                    'PUNCAK'        => 'UPTD SMP NEGERI 40 SINJAI',
                ];
                foreach ($satapMap as $keyword => $targetName) {
                    if (strpos($normSearch, $keyword) !== false && $childName === $targetName) {
                        return ['id' => $child['id'], 'nama_unit_kerja' => $child['nama_unit_kerja']];
                    }
                }
            }

            if ($searchIsTk && $childIsTk && strpos($normSearch, 'MANGARABOMBANG') !== false && $childName === 'TK NEGERI V SINJAI TIMUR') {
                return ['id' => $child['id'], 'nama_unit_kerja' => $child['nama_unit_kerja']];
            }

            if (strpos($childName, 'PRATAMA') !== false && (strpos($normSearch, 'BULUPANCING') !== false || strpos($normSearch, 'BULUPACCING') !== false || strpos($normSearch, 'PRATAMA') !== false || strpos($normSearch, 'KELAS D') !== false)) {
                return ['id' => $child['id'], 'nama_unit_kerja' => $child['nama_unit_kerja']];
            }

            if ((strpos($childName, 'LABKESDA') !== false || strpos($childName, 'LABORATORIUM') !== false)
                && (strpos($normSearch, 'LABORATORIUM') !== false || strpos($normSearch, 'LABKESDA') !== false)) {
                return ['id' => $child['id'], 'nama_unit_kerja' => $child['nama_unit_kerja']];
            }
        }

        return ['id' => $resolvedUnitId, 'nama_unit_kerja' => $resolvedUnitName];
    }

    public function syncPegawaiFromApi(string $nip, ?string $fallbackEmail = null): array
    {
        $builder = $this->emailModel
            ->select('emails.*, unit_kerja.nama_unit_kerja, unit_kerja.parent_id as unit_kerja_parent_id')
            ->join('unit_kerja', 'unit_kerja.id = emails.unit_kerja_id', 'left');

        if (!empty($nip) && !empty($fallbackEmail)) {
            $builder->groupStart()
                ->where('emails.nip', $nip)
                ->orWhere('emails.email', $fallbackEmail)
            ->groupEnd();
        } elseif (!empty($nip)) {
            $builder->where('emails.nip', $nip);
        } elseif (!empty($fallbackEmail)) {
            $builder->where('emails.email', $fallbackEmail);
        }

        $currentEmail = $builder->first();

        if (!$currentEmail) {
            return [
                'success' => false,
                'message' => 'Akun tidak ditemukan di database lokal.'
            ];
        }

        // Guard: Pastikan hanya pegawai berstatus PNS (status_asn_id = 1) yang disinkronkan. Lewati hit API jika bukan PNS.
        if (!empty($currentEmail['status_asn_id']) && (int)$currentEmail['status_asn_id'] !== 1) {
            return [
                'success' => true,
                'skipped' => true,
                'reason'  => 'non_pns',
                'message' => 'Hanya pegawai berstatus PNS yang dapat disinkronkan dari SIMPEG (API dilewati).',
                'current' => $currentEmail,
                'data'    => [
                    'jabatan'          => $currentEmail['jabatan'] ?? '-',
                    'pangkat_nama'     => $currentEmail['pangkat_nama'] ?? '-',
                    'pangkat_golruang' => $currentEmail['pangkat_golruang'] ?? '-',
                    'eselon_name'      => null,
                ]
            ];
        }

        // Identifikasi pegawai PNS di Satuan Pendidikan Dinas Pendidikan (TK, SD, SMP)
        // Unit kerja dan jabatan tidak disinkronkan dari SIMPEG karena data di SIMPEG belum terbarui
        $isDisdikSatuanPendidikan = false;
        $currentUnitId = (int)($currentEmail['unit_kerja_id'] ?? 0);
        if ($currentUnitId > 0 && $currentUnitId !== 348) {
            $currentParentId = isset($currentEmail['unit_kerja_parent_id']) ? (int)$currentEmail['unit_kerja_parent_id'] : null;
            if ($currentParentId === null) {
                $uCheck = $this->unitKerjaModel->find($currentUnitId);
                $currentParentId = isset($uCheck['parent_id']) ? (int)$uCheck['parent_id'] : null;
            }
            if ($currentParentId === 348) {
                $isDisdikSatuanPendidikan = true;
            } elseif ($currentParentId !== null && $currentParentId > 0) {
                $parentUnit = $this->unitKerjaModel->find($currentParentId);
                if ($parentUnit && stripos($parentUnit['nama_unit_kerja'], 'DINAS PENDIDIKAN') !== false) {
                    $isDisdikSatuanPendidikan = true;
                }
            }
        }

        $preferredApiUnitId = null;
        if ($currentUnitId > 0) {
            $uLocal = $this->unitKerjaModel->find($currentUnitId);
            if (!empty($uLocal['api_unit_id'])) {
                $preferredApiUnitId = (string)$uLocal['api_unit_id'];
            } elseif (!empty($uLocal['parent_id'])) {
                $uParent = $this->unitKerjaModel->find($uLocal['parent_id']);
                if (!empty($uParent['api_unit_id'])) {
                    $preferredApiUnitId = (string)$uParent['api_unit_id'];
                }
            }
        }

        $pegawaiApi = new \App\Shared\Libraries\PegawaiApi();
        $result     = $pegawaiApi->getPegawaiData($nip, $preferredApiUnitId);

        if (!$result['success']) {
            $isRateLimit = ($result['code'] ?? 0) === 429 
                || !empty($result['is_rate_limit'])
                || stripos($result['message'] ?? '', 'Rate Limit') !== false
                || stripos($result['message'] ?? '', 'Too Many Requests') !== false;

            return [
                'success'       => false,
                'code'          => $isRateLimit ? 429 : ($result['code'] ?? 500),
                'is_rate_limit' => $isRateLimit,
                'message'       => $result['message'] ?? 'Gagal menghubungi API pegawai'
            ];
        }

        $data   = $result['data'];
        $source = $data;
        if (is_array($data) && isset($data[0])) {
            $definitif = null;
            foreach ($data as $item) {
                if (isset($item['jabatan_status_id']) && (int)$item['jabatan_status_id'] === 1) {
                    $definitif = $item;
                    break;
                }
            }
            $source = $definitif ?: $data[0];
        }

        $hasActualData = isset($source['jabatan_nama']) || isset($source['jabatan'])
                      || isset($source['pangkat_nama']) || isset($source['pangkat_golruang']);

        if (empty($data) || !$hasActualData) {
            $apiMessage = 'Data tidak ditemukan di API';
            if (is_array($data)) {
                $apiMessage = $data['message'] ?? $data['error'] ?? $data['msg'] ?? $apiMessage;
            }

            if (stripos($apiMessage, 'Too Many Requests') !== false || stripos($apiMessage, 'Rate Limit') !== false) {
                return [
                    'success'       => false,
                    'code'          => 429,
                    'is_rate_limit' => true,
                    'message'       => 'Batas permintaan API SIMPEG terlampaui (Rate Limit: 60 req/menit). Harap tunggu beberapa saat.'
                ];
            }

            return [
                'success' => true,
                'no_data' => true,
                'updated' => false,
                'message' => $apiMessage,
                'data'    => [
                    'jabatan'          => $currentEmail['jabatan'] ?? '-',
                    'pangkat_nama'     => $currentEmail['pangkat_nama'] ?? '-',
                    'pangkat_golruang' => $currentEmail['pangkat_golruang'] ?? '-',
                    'pimpinan'         => (int)($currentEmail['pimpinan'] ?? 0),
                ]
            ];
        }

        $isPimpinan = ($currentEmail['pimpinan'] ?? 0) == 1;
        $updateData = [];

        // 1. Sync Pangkat & Golongan
        if (isset($source['pangkat_nama']))    $updateData['pangkat_nama']    = trim($source['pangkat_nama']);
        if (isset($source['pangkat_golruang'])) $updateData['pangkat_golruang'] = trim($source['pangkat_golruang']);
        if (!empty($source['nip'])) {
            $simpegNip = str_replace([' ', '.', '-', '\''], '', trim((string)$source['nip']));
            if (preg_match('/^\d{18}$/', $simpegNip)) {
                $dupNip = $this->emailModel->where('nip', $simpegNip)->where('id !=', $currentEmail['id'])->first();
                if (!$dupNip) {
                    $updateData['nip'] = $simpegNip;
                }
            }
        }
        if (!empty($source['nik']) && empty($currentEmail['nik'])) {
            $simpegNik = str_replace([' ', '.', '-', '\''], '', trim((string)$source['nik']));
            // Abaikan NIK rusak atau duplikat dari SIMPEG agar tidak mengotori database lokal
            if (preg_match('/^\d{16}$/', $simpegNik)) {
                $dupNik = $this->emailModel->where('nik', $simpegNik)->where('id !=', $currentEmail['id'])->first();
                if (!$dupNik) {
                    $updateData['nik'] = $simpegNik;
                }
            }
        }
        if (empty($currentEmail['status_asn_id'])) {
            $updateData['status_asn_id'] = 1;
        }

        // 1b. Sync & normalisasi gelar depan/belakang dari field nama SIMPEG hanya jika di lokal masih kosong (agar edit manual tidak tertimpa)
        if (!empty($source['nama'])) {
            $parsedName = $this->parseAndNormalizeGelar($source['nama']);
            if ($parsedName['gelar_depan'] !== null && empty($currentEmail['gelar_depan'])) {
                $updateData['gelar_depan'] = $parsedName['gelar_depan'];
            }
            if ($parsedName['gelar_belakang'] !== null && empty($currentEmail['gelar_belakang'])) {
                $updateData['gelar_belakang'] = $parsedName['gelar_belakang'];
            }
        }

        // 2. Sync Unit Kerja jika terjadi mutasi / pindah tugas di SIMPEG
        // Dilewati untuk PNS di Satuan Pendidikan Dinas Pendidikan karena data mutasi sekolah di SIMPEG belum terbarui
        // Dilewati juga jika API hanya mengembalikan data Plt tanpa jabatan definitif sementara DB lokal sudah punya data definitif
        $preserveLocalDefinitif = !empty($source['_plt_only_no_definitif'])
            && !empty($currentEmail['jabatan'])
            && !empty($currentEmail['unit_kerja_id']);

        $rawJabatan = $source['jabatan_nama'] ?? $source['jabatan'] ?? ($currentEmail['jabatan'] ?? null);
        $resolvedUnitName = $currentEmail['nama_unit_kerja'] ?? '';

        if (!$isDisdikSatuanPendidikan && !$preserveLocalDefinitif && !empty($source['unit_id'])) {
            $targetUnit = $this->unitKerjaModel->where('api_unit_id', $source['unit_id'])->first();
            if ($targetUnit) {
                $resolvedUnitId = $targetUnit['id'];
                $resolvedUnitName = $targetUnit['nama_unit_kerja'];

                // Pimpinan Utama Setda (Sekda, Asisten, Staf Ahli, Bupati, Wabup) selalu berada langsung di SEKRETARIAT DAERAH (bukan sub-unit Bagian)
                $isTopSetdaLeader = false;
                $upperRawJab = strtoupper($rawJabatan ?? '');
                if ((preg_match('/\b(SEKRETARIS DAERAH|SEKDA)\b/i', $upperRawJab) && stripos($upperRawJab, 'TATA USAHA PIMPINAN') === false && stripos($upperRawJab, 'TU PIMPINAN') === false)
                    || (preg_match('/\bASISTEN\s+(?:PEMERINTAHAN|PEREKONOMIAN|ADMINISTRASI|BIDANG|SEKRETARIAT)\b/i', $upperRawJab) || (stripos($upperRawJab, 'ASISTEN') === 0 && stripos($upperRawJab, 'ASISTEN APOTEKER') === false && stripos($upperRawJab, 'ASISTEN PENATA ANESTESI') === false))
                    || (preg_match('/\bSTAF\s+AHLI\s+BUPATI\b/i', $upperRawJab) || (stripos($upperRawJab, 'STAF AHLI') === 0))
                    || (stripos($upperRawJab, 'BUPATI') === 0 && stripos($upperRawJab, 'WAKIL BUPATI') === false)
                    || (stripos($upperRawJab, 'WAKIL BUPATI') === 0)) {
                    $isTopSetdaLeader = true;
                }

                $rawJabatanGrup = $source['jabatan_grup'] ?? '';
                if (!$isTopSetdaLeader) {
                    $resolvedSub = $this->resolveSubUnitKerja($targetUnit, (string)($rawJabatan ?? ''), (string)$rawJabatanGrup);
                    $resolvedUnitId = $resolvedSub['id'];
                    $resolvedUnitName = $resolvedSub['nama_unit_kerja'];
                }

                // Cek apakah jabatan atau jabatan_grup merupakan divisi internal OPD (Sub Bagian, Bidang, Seksi, Sekretariat)
                $isOpdInternalDivision = preg_match('/\b(SUB\s*BAGIAN|BIDANG|SEKSI|SEKRETARIAT|KEPALA\s*DINAS|KEPALA\s*BADAN|INSPEKTUR|KASUBAG|KABID|KASI|SEKRETARIS\s*DINAS|SEKRETARIS\s*BADAN|SEKRETARIS\s*INSPEKTORAT)\b/i', ($rawJabatan ?? '') . ' ' . $rawJabatanGrup);

                // Hanya pertahankan sub-unit yang ada jika BUKAN divisi internal OPD dan BUKAN Top Leader Setda
                if (!$isTopSetdaLeader && !$isOpdInternalDivision && $resolvedUnitId == $targetUnit['id'] && !empty($currentEmail['unit_kerja_id'])) {
                    $currentUnit = $this->unitKerjaModel->find($currentEmail['unit_kerja_id']);
                    if ($currentUnit && $currentUnit['parent_id'] == $targetUnit['id']) {
                        $resolvedUnitId = $currentUnit['id'];
                        $resolvedUnitName = $currentUnit['nama_unit_kerja'];
                    }
                }

                if ($resolvedUnitId != ($currentEmail['unit_kerja_id'] ?? null)) {
                    $updateData['unit_kerja_id'] = $resolvedUnitId;
                }
            }
        }

        // 3. Sync Jabatan & Normalisasi Berdasarkan Unit yang Sudah Ter-resolve
        if (!$preserveLocalDefinitif && $rawJabatan) {
            $cleanJab = $this->normalizeJabatanName($rawJabatan, $resolvedUnitName, $isPimpinan);
            if ($cleanJab) {
                $updateData['jabatan'] = $cleanJab;

                if (!empty($source['jabatan_jenis_eselon'])) {
                    $eselonStr   = str_replace(['.', ' ', '-'], '', $source['jabatan_jenis_eselon']);
                    $eselonModel = new \App\Shared\Models\EselonModel();
                    $eselon      = $eselonModel->where('nama_eselon', $eselonStr)->first();
                    $updateData['eselon_id'] = $eselon ? $eselon['id'] : null;
                } else {
                    $updateData['eselon_id'] = null;
                }

                // Otomatis sinkronkan status peran pimpinan berdasarkan jabatan hasil normalisasi
                // (Menjaga integritas data saat terjadi mutasi / promosi / rotasi pelantikan)
                $isLeader = $this->isPimpinanJabatan($cleanJab, $resolvedUnitName);
                $updateData['pimpinan'] = $isLeader ? 1 : 0;
                if ($cleanJab === 'KEPALA DESA') {
                    $updateData['pimpinan_desa'] = 1;
                } elseif (!empty($currentEmail['status_asn_id']) && (int)$currentEmail['status_asn_id'] === 1) {
                    $updateData['pimpinan_desa'] = 0;
                }
            }
        }

        // 4. Sync Jabatan Plt & Unit Kerja Plt jika ada
        // Dilewati untuk PNS di Satuan Pendidikan Dinas Pendidikan agar penugasan kepala sekolah / plt lokal tidak tertimpa
        if (!$isDisdikSatuanPendidikan) {
            if (!empty($source['jabatan_plt'])) {
                $targetPltUnitName = null;
                if (!empty($source['unit_id_plt'])) {
                    $targetPltUnit = $this->unitKerjaModel->where('api_unit_id', $source['unit_id_plt'])->first();
                    $resolvedPltUnitId = $targetPltUnit ? $targetPltUnit['id'] : null;
                    $targetPltUnitName = $targetPltUnit['nama_unit_kerja'] ?? null;

                    // Check if jabatan_plt matches a specific sub-unit (child of targetPltUnit)
                    // Hanya cari sub-unit anak jika jabatan Plt BUKAN divisi internal OPD/Kecamatan (misal bukan Sub Bagian, Bidang, Seksi, Sekretariat)
                    $isOpdInternalPlt = preg_match('/\b(SUB\s*BAGIAN|BIDANG|SEKSI|SEKRETARIAT|KASUBAG|KABID|KASI|SEKRETARIS|BENDAHARA)\b/i', $source['jabatan_plt']);
                    if ($targetPltUnit && !$isOpdInternalPlt) {
                        $resolvedPltSub = $this->resolveSubUnitKerja($targetPltUnit, (string)$source['jabatan_plt']);
                        $resolvedPltUnitId = $resolvedPltSub['id'];
                        $targetPltUnitName = $resolvedPltSub['nama_unit_kerja'];
                    }
                    $updateData['unit_kerja_plt_id'] = $resolvedPltUnitId;
                } else {
                    $updateData['unit_kerja_plt_id'] = null;
                }

                $cleanPlt = $this->normalizeJabatanName($source['jabatan_plt'], $targetPltUnitName, true);
                $strippedPlt = !empty($cleanPlt)
                    ? trim((string)preg_replace('/^(PLT|PLH|PJ|PJS)\.?\s+/i', '', (string)$cleanPlt))
                    : '';
                if (!empty($strippedPlt)) {
                    $updateData['jabatan_plt'] = 'PLT. ' . $strippedPlt;
                } else {
                    $updateData['jabatan_plt'] = null;
                    $updateData['unit_kerja_plt_id'] = null;
                }
            } else {
                $updateData['jabatan_plt'] = null;
                $updateData['unit_kerja_plt_id'] = null;
            }
        }

        if (!empty($updateData)) {
            $this->emailModel->update($currentEmail['id'], $updateData);

            \App\Shared\Services\CacheService::invalidateDashboard();

            $unitKerjaId = $updateData['unit_kerja_id'] ?? ($currentEmail['unit_kerja_id'] ?? null);
            $unitKerjaName = $currentEmail['nama_unit_kerja'] ?? ($currentEmail['unit_kerja_name'] ?? '');
            $unitKerjaId = array_key_exists('unit_kerja_id', $updateData) ? $updateData['unit_kerja_id'] : ($currentEmail['unit_kerja_id'] ?? null);
            $unitKerjaName = '';
            $parentUnitKerjaName = '';
            $parentUnitKerjaId = null;

            if (!empty($unitKerjaId)) {
                $u = $this->unitKerjaModel->find($unitKerjaId);
                if ($u) {
                    $unitKerjaName = $u['nama_unit_kerja'];
                    if (!empty($u['parent_id'])) {
                        $p = $this->unitKerjaModel->find($u['parent_id']);
                        $parentUnitKerjaName = $p['nama_unit_kerja'] ?? '';
                        $parentUnitKerjaId = $p['id'] ?? null;
                    }
                }
            }

            $eselonId = array_key_exists('eselon_id', $updateData) ? $updateData['eselon_id'] : ($currentEmail['eselon_id'] ?? null);
            $eselonName = null;
            if (!empty($eselonId)) {
                $eselonModel = new \App\Shared\Models\EselonModel();
                $es = $eselonModel->find($eselonId);
                $eselonName = $es ? $es['nama_eselon'] : null;
            }

            $unitKerjaPltId = array_key_exists('unit_kerja_plt_id', $updateData) ? $updateData['unit_kerja_plt_id'] : ($currentEmail['unit_kerja_plt_id'] ?? null);
            $unitKerjaPltName = '';
            $parentUnitKerjaPltName = '';
            $parentUnitKerjaPltId = null;

            if (!empty($unitKerjaPltId)) {
                $uPlt = $this->unitKerjaModel->find($unitKerjaPltId);
                if ($uPlt) {
                    $unitKerjaPltName = $uPlt['nama_unit_kerja'];
                    if (!empty($uPlt['parent_id'])) {
                        $pPlt = $this->unitKerjaModel->find($uPlt['parent_id']);
                        $parentUnitKerjaPltName = $pPlt['nama_unit_kerja'] ?? '';
                        $parentUnitKerjaPltId = $pPlt['id'] ?? null;
                    }
                }
            }

            $updateData['unit_kerja_name'] = $unitKerjaName;
            $updateData['parent_unit_kerja_name'] = $parentUnitKerjaName;
            $updateData['parent_unit_kerja_id'] = $parentUnitKerjaId;
            $updateData['parent_id'] = $parentUnitKerjaId;
            $updateData['unit_kerja_plt_name'] = $unitKerjaPltName;
            $updateData['parent_unit_kerja_plt_name'] = $parentUnitKerjaPltName;
            $updateData['parent_unit_kerja_plt_id'] = $parentUnitKerjaPltId;
            $updateData['eselon_name'] = $eselonName;

            $responseData = array_merge($currentEmail ?: [], $updateData);

            $syncMsg = 'Data pegawai dan jabatan berhasil disinkronkan & dinormalkan';
            if ($isDisdikSatuanPendidikan) {
                $syncMsg = 'Data pegawai & jabatan berhasil disinkronkan (unit kerja dilewati: satuan pendidikan Disdik)';
            }

            return [
                'success' => true,
                'updated' => true,
                'message' => $syncMsg,
                'data'    => $responseData,
            ];
        }

        $unitKerjaId = $currentEmail['unit_kerja_id'] ?? null;
        $unitKerjaName = '';
        $parentUnitKerjaName = '';
        $parentUnitKerjaId = null;

        if (!empty($unitKerjaId)) {
            $u = $this->unitKerjaModel->find($unitKerjaId);
            if ($u) {
                $unitKerjaName = $u['nama_unit_kerja'];
                if (!empty($u['parent_id'])) {
                    $p = $this->unitKerjaModel->find($u['parent_id']);
                    $parentUnitKerjaName = $p['nama_unit_kerja'] ?? '';
                    $parentUnitKerjaId = $p['id'] ?? null;
                }
            }
        }

        $unitKerjaPltId = $currentEmail['unit_kerja_plt_id'] ?? null;
        $unitKerjaPltName = '';
        $parentUnitKerjaPltName = '';
        $parentUnitKerjaPltId = null;

        if (!empty($unitKerjaPltId)) {
            $uPlt = $this->unitKerjaModel->find($unitKerjaPltId);
            if ($uPlt) {
                $unitKerjaPltName = $uPlt['nama_unit_kerja'];
                if (!empty($uPlt['parent_id'])) {
                    $pPlt = $this->unitKerjaModel->find($uPlt['parent_id']);
                    $parentUnitKerjaPltName = $pPlt['nama_unit_kerja'] ?? '';
                    $parentUnitKerjaPltId = $pPlt['id'] ?? null;
                }
            }
        }

        $eselonId = $currentEmail['eselon_id'] ?? null;
        $eselonName = null;
        if (!empty($eselonId)) {
            $eselonModel = new \App\Shared\Models\EselonModel();
            $es = $eselonModel->find($eselonId);
            $eselonName = $es ? $es['nama_eselon'] : null;
        }

        $noUpdateMsg = 'Data sudah terbaru';
        if ($isDisdikSatuanPendidikan) {
            $noUpdateMsg = 'Data sudah terbaru (unit kerja dilewati: satuan pendidikan Disdik)';
        } elseif ($isPimpinan) {
            $noUpdateMsg = 'Akun Pimpinan - Data jabatan tetap dipertahankan';
        }

        return [
            'success' => true,
            'updated' => false,
            'message' => $noUpdateMsg,
            'data'    => [
                'jabatan'                   => $currentEmail['jabatan'] ?? '-',
                'jabatan_plt'               => $currentEmail['jabatan_plt'] ?? null,
                'pangkat_nama'              => $currentEmail['pangkat_nama'] ?? '-',
                'pangkat_golruang'          => $currentEmail['pangkat_golruang'] ?? '-',
                'unit_kerja_id'             => $unitKerjaId,
                'unit_kerja_name'           => $unitKerjaName,
                'parent_unit_kerja_name'    => $parentUnitKerjaName,
                'parent_unit_kerja_id'      => $parentUnitKerjaId,
                'parent_id'                 => $parentUnitKerjaId,
                'unit_kerja_plt_id'         => $unitKerjaPltId,
                'unit_kerja_plt_name'       => $unitKerjaPltName,
                'parent_unit_kerja_plt_name'=> $parentUnitKerjaPltName,
                'parent_unit_kerja_plt_id'  => $parentUnitKerjaPltId,
                'eselon_name'               => $eselonName,
                'pimpinan'                  => (int)($currentEmail['pimpinan'] ?? 0),
            ],
        ];
    }

    public function swapAccountData(string $email1, string $email2)
    {
        if ($email1 === $email2) {
            throw new Exception('Alamat email pertama dan kedua tidak boleh sama.');
        }

        $record1 = $this->emailModel->where('email', $email1)->first();
        $record2 = $this->emailModel->where('email', $email2)->first();

        if (!$record1) throw new Exception("Akun $email1 tidak ditemukan di database.");
        if (!$record2) throw new Exception("Akun $email2 tidak ditemukan di database.");

        // Define which fields to swap (excluding email, password, domain, user, bsre_status, etc.)
        $fields = [
            'nik', 'nip', 'name', 'gelar_depan', 'gelar_belakang', 'tempat_lahir', 'tanggal_lahir', 'pendidikan',
            'jabatan', 'golongan', 'pangkat_nama', 'pangkat_golruang',
            'unit_kerja_id', 'eselon_id', 'status_asn_id', 'pimpinan', 'pimpinan_desa', 'pensiun_at'
        ];

        $data1 = [];
        $data2 = [];

        foreach ($fields as $field) {
            $data1[$field] = array_key_exists($field, $record2) ? $record2[$field] : null;
            $data2[$field] = array_key_exists($field, $record1) ? $record1[$field] : null;
        }

        log_message('info', "Swap Data 1 (to be saved to {$email1}): " . json_encode($data1));
        log_message('info', "Swap Data 2 (to be saved to {$email2}): " . json_encode($data2));

        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Kosongkan sementara field unik (nik/nip) di record 1 agar tidak bentrok (Duplicate Entry)
        $db->table('emails')->where('id', $record1['id'])->update(['nik' => 'temp_' . $record1['id'], 'nip' => 'temp_' . $record1['id']]);

        // 2. Sekarang record 2 bisa aman mengambil data record 1
        $status2 = $db->table('emails')->where('id', $record2['id'])->update($data2);

        // 3. Terakhir, record 1 bisa aman mengambil data record 2
        $status1 = $db->table('emails')->where('id', $record1['id'])->update($data1);

        $db->transComplete();

        if ($db->transStatus() === false || !$status1 || !$status2) {
            throw new Exception("Terjadi kesalahan pada database saat menukar data. Proses dibatalkan.");
        }

        // Clear dashboard caches
        \App\Shared\Services\CacheService::invalidateDashboard();
    }

    /**
     * Memeriksa apakah suatu nama jabatan tergolong sebagai Pimpinan (Eselon II, Pimpinan Wilayah/Unit Utama)
     */
    public function isPimpinanJabatan(?string $jabatan, ?string $unitKerjaName = null): bool
    {
        if (empty($jabatan)) {
            return false;
        }

        $jab = strtoupper(trim($jabatan));

        $topTitles = [
            'BUPATI',
            'WAKIL BUPATI',
            'SEKRETARIS DAERAH',
            'INSPEKTUR',
            'KEPALA DINAS',
            'KEPALA BADAN',
            'KEPALA SATUAN',
            'CAMAT',
            'LURAH',
        ];

        if (in_array($jab, $topTitles, true)) {
            return true;
        }

        // Direktur RSUD (Kecualikan RSUD Pratama Bulupancing)
        if ($jab === 'DIREKTUR') {
            if (!empty($unitKerjaName)) {
                $unitUpper = strtoupper($unitKerjaName);
                if (stripos($unitUpper, 'PRATAMA') !== false || stripos($unitUpper, 'BULUPANCING') !== false || stripos($unitUpper, 'BULUPACCING') !== false) {
                    return false;
                }
            }
            return true;
        }

        if (stripos($jab, 'ASISTEN ') === 0 && stripos($jab, 'ASISTEN APOTEKER') === false && stripos($jab, 'ASISTEN PENATA ANESTESI') === false) {
            return true;
        }

        if (stripos($jab, 'STAF AHLI ') === 0) {
            return true;
        }

        if (stripos($jab, 'KEPALA BAGIAN') === 0 && !empty($unitKerjaName)) {
            $unitUpper = strtoupper($unitKerjaName);
            if (stripos($unitUpper, 'BAGIAN ') === 0 || stripos($unitUpper, 'SEKRETARIAT DAERAH') !== false || stripos($unitUpper, 'SETDA') !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Memisahkan dan menormalkan gelar depan serta gelar belakang dari nama lengkap SIMPEG.
     *
     * @return array{gelar_depan: ?string, name: string, gelar_belakang: ?string}
     */
    public function parseAndNormalizeGelar(?string $fullName): array
    {
        $clean = trim(str_replace(["\xc2\xa0", "\u{00a0}", "\u{200b}"], ' ', (string) $fullName));
        $clean = preg_replace('/\s+/', ' ', $clean);

        if ($clean === '') {
            return ['gelar_depan' => null, 'name' => '', 'gelar_belakang' => null];
        }

        $gelarBelakang = null;
        if (str_contains($clean, ',')) {
            // Perbaiki typo koma di dalam satu gelar (misal "S,Pd" -> "S.Pd") sebelum memecah nama & gelar
            $clean = preg_replace('/\b([SMA])\s*,\s*(Pd|Sos|Kom|Kep|Keb|Kes|Si|IP|AP|Ag|Pt|Pi|Md|Ma|T|E|H|M)\b/i', '$1.$2', $clean);
        }

        if (str_contains($clean, ',')) {
            [$namePart, $suffixPart] = explode(',', $clean, 2);
            $namePart = trim($namePart);
            $gelarBelakang = $this->normalizeGelar($suffixPart, false);
        } else {
            $namePart = $clean;
        }

        // Ekstrak gelar depan berurutan dari awal string nama
        $frontMap = [
            'prof'  => 'Prof.',
            'drg'   => 'drg.',
            'drh'   => 'drh.',
            'drs'   => 'Drs.',
            'dra'   => 'Dra.',
            'ir'    => 'Ir.',
            'hj'    => 'Hj.',
            'h'     => 'H.',
            'kh'    => 'K.H.',
            'apt'   => 'Apt.',
            'bdn'   => 'Bdn.',
            'bidan' => 'Bdn.',
            'ns'    => 'Ns.',
            'ners'  => 'Ns.',
        ];

        $gelarDepanList = [];
        $words = preg_split('/\s+/', $namePart, -1, PREG_SPLIT_NO_EMPTY);
        while (!empty($words)) {
            $rawWord = $words[0];
            $key = strtolower(str_replace('.', '', $rawWord));

            // Bedakan "dr." (dokter) dan "Dr." (Doktor) berdasarkan huruf awal sebelum normalisasi
            if ($key === 'dr' && (str_contains($rawWord, '.') || count($words) > 1)) {
                $gelarDepanList[] = ($rawWord === 'dr.' || $rawWord === 'dr') ? 'dr.' : 'Dr.';
                array_shift($words);
                continue;
            }

            if (isset($frontMap[$key]) && (str_contains($rawWord, '.') || strlen($key) >= 2 || $key === 'h')) {
                $gelarDepanList[] = $frontMap[$key];
                array_shift($words);
                continue;
            }

            break;
        }

        return [
            'gelar_depan'    => !empty($gelarDepanList) ? implode(' ', $gelarDepanList) : null,
            'name'           => implode(' ', $words),
            'gelar_belakang' => $gelarBelakang,
        ];
    }

    /**
     * Menormalkan string gelar depan atau gelar belakang (mendukung banyak gelar dipisah koma/spasi).
     */
    public function normalizeGelar(?string $gelar, bool $isFront = false): ?string
    {
        $clean = trim(str_replace(["\xc2\xa0", "\u{00a0}", "\u{200b}"], ' ', (string) $gelar));
        $clean = preg_replace('/\s+/', ' ', $clean);
        if ($clean === '') {
            return null;
        }

        if ($isFront) {
            $frontMap = [
                'prof'  => 'Prof.',
                'drg'   => 'drg.',
                'drh'   => 'drh.',
                'drs'   => 'Drs.',
                'dra'   => 'Dra.',
                'ir'    => 'Ir.',
                'hj'    => 'Hj.',
                'h'     => 'H.',
                'kh'    => 'K.H.',
                'apt'   => 'Apt.',
                'bdn'   => 'Bdn.',
                'bidan' => 'Bdn.',
                'ns'    => 'Ns.',
                'ners'  => 'Ns.',
            ];
            $tokens = preg_split('/\s+/', $clean, -1, PREG_SPLIT_NO_EMPTY);
            $out = [];
            foreach ($tokens as $tok) {
                $key = strtolower(str_replace('.', '', $tok));
                if ($key === 'dr') {
                    $out[] = ($tok === 'dr.' || $tok === 'dr') ? 'dr.' : 'Dr.';
                } elseif (isset($frontMap[$key])) {
                    $out[] = $frontMap[$key];
                } else {
                    $out[] = $tok;
                }
            }
            return !empty($out) ? implode(' ', $out) : null;
        }

        // Perbaiki typo koma di dalam satu gelar (misal "S,Pd" -> "S.Pd") sebelum memecah daftar gelar
        $clean = preg_replace('/\b([SMA])\s*,\s*(Pd|Sos|Kom|Kep|Keb|Kes|Si|IP|AP|Ag|Pt|Pi|Md|Ma|T|E|H|M)\b/i', '$1.$2', $clean);
        // Sisipkan koma jika dua gelar digabung dengan titik/spasi tanpa koma (misal "ST.M.Ikom." -> "ST, M.Ikom.")
        $clean = preg_replace('/(?<=[a-zA-Z])\.\s*(?=(?:M\.[A-Za-z]|Ph\.?D|Sp\.[A-Z]))/', ', ', $clean);
        $suffixTokens = preg_split('/\s*,\s*/', $clean, -1, PREG_SPLIT_NO_EMPTY);
        $normalizedSuffixes = [];
        foreach ($suffixTokens as $token) {
            $norm = $this->normalizeGelarToken($token, false);
            if ($norm !== '') {
                $normalizedSuffixes[] = $norm;
            }
        }

        return !empty($normalizedSuffixes) ? implode(', ', $normalizedSuffixes) : null;
    }

    /**
     * Menormalkan penulisan satu token gelar akademik/profesi (misal "S.p.B." -> "Sp.B.").
     */
    protected function normalizeGelarToken(string $token, bool $isFront = false): string
    {
        $token = trim(preg_replace('/\s+/', ' ', $token));
        if ($token === '') {
            return '';
        }

        $compact = strtolower(str_replace(['.', ' ', ','], '', $token));
        $standardMap = [
            'spb'      => 'Sp.B.',
            'sppd'     => 'Sp.PD.',
            'spa'      => 'Sp.A.',
            'spog'     => 'Sp.OG.',
            'span'     => 'Sp.An.',
            'spjp'     => 'Sp.JP.',
            'spm'      => 'Sp.M.',
            'spn'      => 'Sp.N.',
            'sprad'    => 'Sp.Rad.',
            'sppk'     => 'Sp.PK.',
            'sppa'     => 'Sp.PA.',
            'spp'      => 'Sp.P.',
            'sps'      => 'Sp.S.',
            'spkj'     => 'Sp.KJ.',
            'spkk'     => 'Sp.KK.',
            'spu'      => 'Sp.U.',
            'spot'     => 'Sp.OT.',
            'spthtkl'  => 'Sp.THT-KL.',
            'spd'      => 'S.Pd.',
            'spdi'     => 'S.Pd.I.',
            'spdaud'   => 'S.Pd.AUD.',
            'spdsd'    => 'S.Pd.SD.',
            'spdk'     => 'S.Pd.K.',
            'skom'     => 'S.Kom.',
            'sikom'    => 'S.I.Kom.',
            'ssos'     => 'S.Sos.',
            'sip'      => 'S.IP.',
            'sipust'   => 'S.I.Pust.',
            'st'       => 'S.T.',
            'se'       => 'S.E.',
            'sh'       => 'S.H.',
            'sp'       => 'S.P.',
            'sm'       => 'S.M.',
            'sst'      => 'S.S.T.',
            'sag'      => 'S.Ag.',
            'sap'      => 'S.AP.',
            'spt'      => 'S.Pt.',
            'spi'      => 'S.Pi.',
            'shut'     => 'S.Hut.',
            'sfarm'    => 'S.Farm.',
            'sked'     => 'S.Ked.',
            'skg'      => 'S.KG.',
            'skh'      => 'S.KH.',
            'skep'     => 'S.Kep.',
            'skepns'   => 'S.Kep., Ns.',
            'skepners' => 'S.Kep., Ns.',
            'skeb'     => 'S.Keb.',
            'skm'      => 'S.KM.',
            'sgz'      => 'S.Gz.',
            'spsi'     => 'S.Psi.',
            'sak'      => 'S.Ak.',
            'shum'     => 'S.Hum.',
            'ssi'      => 'S.Si.',
            'spem'     => 'S.Pem.',
            'strkep'   => 'S.Tr.Kep.',
            'strkeb'   => 'S.Tr.Keb.',
            'strip'    => 'S.Tr.IP.',
            'mpd'      => 'M.Pd.',
            'msi'      => 'M.Si.',
            'mkes'     => 'M.Kes.',
            'mm'       => 'M.M.',
            'mh'       => 'M.H.',
            'mkom'     => 'M.Kom.',
            'mikom'    => 'M.I.Kom.',
            'map'      => 'M.AP.',
            'mag'      => 'M.Ag.',
            'mt'       => 'M.T.',
            'me'       => 'M.E.',
            'mak'      => 'M.Ak.',
            'mhum'     => 'M.Hum.',
            'mkn'      => 'M.Kn.',
            'amd'      => 'A.Md.',
            'amk'      => 'A.MK.',
            'amdkep'   => 'A.Md.Kep.',
            'amdkeb'   => 'A.Md.Keb.',
            'amdak'    => 'A.Md.Ak.',
            'amdfarm'  => 'A.Md.Farm.',
            'amdgz'    => 'A.Md.Gz.',
            'amdkom'   => 'A.Md.Kom.',
            'amdrmik'  => 'A.Md.RMIK.',
            'amdkg'    => 'A.Md.KG.',
            'amdpi'    => 'A.Md.Pi.',
            'amdkes'   => 'A.Md.Kes.',
            'ama'      => 'A.Ma.',
            'amapd'    => 'A.Ma.Pd.',
            'amapust'  => 'A.Ma.Pust.',
            'ns'       => 'Ns.',
            'ners'     => 'Ns.',
            'apt'      => 'Apt.',
            'ak'       => 'Ak.',
            'phd'      => 'Ph.D.',
        ];

        if (isset($standardMap[$compact])) {
            return $standardMap[$compact];
        }

        return $token;
    }

    public function normalizeJabatanName(?string $jabatan, ?string $unitKerjaName = null, bool $isPimpinan = false): ?string
    {
        if (empty($jabatan)) {
            return null;
        }

        $jab = trim(str_replace(["\xc2\xa0", "\u{00a0}", "\u{200b}"], ' ', (string)$jabatan));
        $jab = mb_strtoupper($jab, 'UTF-8');
        // Hapus karakter liar di akhir (titik ganda, titik koma, titik satu di ujung)
        $jab = preg_replace('/[,\.]+\s*$/', '', $jab);
        // Padatkan spasi ganda atau tab liar sejak awal
        $jab = preg_replace('/\s+/', ' ', $jab);
        // Pisahkan kata kunci OPD/Instansi yang menempel tanpa spasi ke kata sebelumnya (misal: VETERINERDINAS -> VETERINER DINAS)
        $jab = preg_replace('/([A-Z])(DINAS|BADAN|INSPEKTORAT|SEKRETARIAT|KANTOR|KECAMATAN)\b/i', '$1 $2', $jab);

        // Hapus prefix PLT. / PLH. / PJ. / PJS. / JF. / JFT. / JFU.
        $jab = preg_replace('/^\s*(PLT|PLH|PJ|PJS|JF|JFT|JFU)\.?\s+/i', '', $jab);
        // Perbaiki typo penulisan umum seperti KEPALKEPALA, KEP., PENGENLOLA, GURUR, dsb.
        $jab = preg_replace('/^KEPALKEPALA\b/i', 'KEPALA', $jab);
        $jab = preg_replace('/^KEP\.\s*/i', 'KEPALA ', $jab);
        $jab = preg_replace('/\bPENGENLOLA\b/i', 'PENGELOLA', $jab);
        $jab = preg_replace('/\bPENGELOLAH\b/i', 'PENGOLAH', $jab);
        $jab = preg_replace('/\bGURUR\b/i', 'GURU', $jab);
        $jab = preg_replace('/\bFISIOTRAPI\b/i', 'FISIOTERAPIS', $jab);
        $jab = preg_replace('/^((?:(?:AHLI\s+(?:PERTAMA|MUDA|MADYA|UTAMA)|TERAMPIL|MAHIR|PENYELIA|PEMULA|PELAKSANA)\s*(?:-\s*)?)?)FISIOTERAPI\b/i', '$1FISIOTERAPIS', $jab);
        $jab = preg_replace('/\bANASTESIOLOGI\b/i', 'ANESTESIOLOGI', $jab);
        $jab = preg_replace('/\bANASTESI\b/i', 'ANESTESI', $jab);
        $jab = preg_replace('/\bEPIDEMOLOG\b/i', 'EPIDEMIOLOG', $jab);
        $jab = preg_replace('/\bKEWIRUSAHAAN\b/i', 'KEWIRAUSAHAAN', $jab);
        $jab = preg_replace('/\bPENGEMBANGAN\s+KEWIRAUSAHAAN\b/i', 'PENGEMBANG KEWIRAUSAHAAN', $jab);
        $jab = preg_replace('/\bKELAUTAN\s+DAN\s+PERIKAN\b/i', 'KELAUTAN DAN PERIKANAN', $jab);
        $jab = preg_replace('/\bAKUNTASI\b/i', 'AKUNTANSI', $jab);
        $jab = preg_replace('/\bPEMBIYAAN\b/i', 'PEMBIAYAAN', $jab);
        $jab = preg_replace('/\bDANN\b/i', 'DAN', $jab);
        $jab = preg_replace('/\bBULUPACCING\b/i', 'BULUPANCING', $jab);
        $jab = preg_replace('/\b(PUSKSEWAN|PUSKSE\s*WAN|PUSKES\s+WAN)\b/i', 'PUSKESWAN', $jab);
        $jab = preg_replace('/\bBBI\b/i', 'BALAI BENIH IKAN', $jab);
        $jab = preg_replace('/^KEPALA\s+(TATA\s+USAHA|TU|KTU)\s+(UPTD\s+)?BALAI\s+BENIH\s+IKAN\b/i', 'KEPALA TATA USAHA UPTD BALAI BENIH IKAN', $jab);
        $jab = preg_replace('/^KTU\s+(UPTD\s+)?BALAI\s+BENIH\s+IKAN\b/i', 'KEPALA TATA USAHA UPTD BALAI BENIH IKAN', $jab);
        $jab = preg_replace('/^KEPALA\s+(UPTD\s+)?BALAI\s+BENIH\s+IKAN\b/i', 'KEPALA UPTD BALAI BENIH IKAN', $jab);

        // Standarisasi UPTD Laboratorium DLHK -> LABORATORIUM LINGKUNGAN
        if (!empty($unitKerjaName) && (stripos($unitKerjaName, 'LINGKUNGAN HIDUP') !== false || stripos($unitKerjaName, 'DLHK') !== false)) {
            if (preg_match('/^KEPALA\s+(TATA\s+USAHA|TU|KTU)\s+(UPTD\s+|UPT\s+)?LABORATORIUM(\s+LINGKUNGAN(\s+HIDUP)?)?$/i', $jab) || preg_match('/^KTU\s+(UPTD\s+|UPT\s+)?LABORATORIUM(\s+LINGKUNGAN(\s+HIDUP)?)?$/i', $jab)) {
                $jab = 'KEPALA TATA USAHA UPTD LABORATORIUM LINGKUNGAN';
            } elseif (preg_match('/^KEPALA\s+(UPTD\s+|UPT\s+)?LABORATORIUM(\s+LINGKUNGAN(\s+HIDUP)?)?$/i', $jab)) {
                $jab = 'KEPALA UPTD LABORATORIUM LINGKUNGAN';
            }
        }

        // Standarisasi BARANG/JASA -> BARANG DAN JASA sebelum resolusi garis miring
        $jab = preg_replace('/\bBARANG\s*\/\s*JASA\b/i', 'BARANG DAN JASA', $jab);

        // Hapus embel-embel /SUB KOORDINATOR ... atau SUB.KOORDINATOR ... pada Jabatan Fungsional hasil Penyetaraan
        $jab = preg_replace('/[\/\s]+(?:SUB[\s\.\-_]*KOORDINATOR)\b.*$/i', '', $jab);

        // Resolusi jabatan kombinasi garis miring (Utamakan Jabatan Struktural / Manajerial / Kepala)
        if (strpos($jab, '/') !== false && !preg_match('/\b[IVX]+\/[A-D]\b/i', $jab)) {
            $parts = explode('/', $jab);
            if (count($parts) > 1 && strlen(trim($parts[0])) > 2 && strlen(trim($parts[1])) > 2) {
                $managerialKeywords = ['KEPALA', 'DIREKTUR', 'KOORDINATOR', 'KETUA', 'WAKIL', 'SEKRETARIS', 'KASUBAG', 'KASI', 'KABID', 'PIMPINAN', 'INSPEKTUR'];
                $chosen = null;
                foreach ($parts as $p) {
                    $pUpper = strtoupper(trim($p));
                    foreach ($managerialKeywords as $kw) {
                        if (stripos($pUpper, $kw) !== false) {
                            $chosen = $p;
                            break 2;
                        }
                    }
                }
                $jab = trim($chosen ?: $parts[0]);
            }
        }

        // Format Baku Kepala Sekolah, Kepala Puskesmas, & Direktur
        if (preg_match('/^(KEPALA|KEPALKEPALA|KEP\.?)\s+(SEKOLAH|(UPTD\s+(SPF\s+)?)?(SDN?|SMPN?|SMAN?|TKN?|SKB|TK|SD|SMP|SMA|SLB))\b/i', $jab)) {
            return 'KEPALA SEKOLAH';
        }
        if (preg_match('/^KEPALA\s+(UPTD\s+)?PUSKESMAS\b/i', $jab)) {
            return 'KEPALA PUSKESMAS';
        }
        if (preg_match('/^DIREKTUR\b/i', $jab)) {
            return 'DIREKTUR';
        }

        // Standarisasi KEPALA/KTU UPT -> KEPALA/KTU UPTD (Format Baku Perangkat Daerah)
        $jab = preg_replace('/\b(KEPALA\s+TATA\s+USAHA|KEPALA\s+TU|KTU|KEPALA)\s+UPT\s+(?!D\b)/i', '$1 UPTD ', $jab);

        // 1. Cek judul definitif pimpinan dari teks jabatan terlebih dahulu
        if (preg_match('/^LURAH\b/i', $jab) || (preg_match('/\bLURAH\b/i', $jab) && !preg_match('/\b(SEKRETARIS|SEKLUR|KEPALA\s+SEKSI|KASI|STAF|BENDAHARA|PENGELOLA|KELURAHAN)\b/i', $jab))) {
            return 'LURAH';
        }
        if (preg_match('/^CAMAT\b/i', $jab) || (preg_match('/\bCAMAT\b/i', $jab) && !preg_match('/\b(SEKRETARIS|SEKCAM|KEPALA\s+SEKSI|KASI|STAF|BENDAHARA|PENGELOLA|KECAMATAN)\b/i', $jab))) {
            return 'CAMAT';
        }
        // KEPALA BAGIAN di Unit yang memiliki Child Unit Bagian (Setda Bagian Hukum/Umum) disederhanakan,
        // sedangkan di Sekretariat DPRD dan RSUD (non-child unit), nama Bagian tetap dipertahankan penuh
        if (stripos($jab, 'KEPALA BAGIAN') === 0 || stripos($jab, 'KABAG') === 0) {
            $jab = preg_replace('/^KABAG\b/i', 'KEPALA BAGIAN', $jab);
            if (!empty($unitKerjaName) && strpos(strtoupper($unitKerjaName), 'BAGIAN ') === 0) {
                return 'KEPALA BAGIAN';
            }
            $jab = preg_replace('/\s+(?:(?:PADA|DI)\s+)?(?:SEKRETARIAT\s+DAERAH|SEKRETARIAT\s+DPRD|SETDA|SETWAN|(?:UPTD?\s+)?(?:RSUD|RUMAH\s+SAKIT)|KABUPATEN\s+SINJAI)\b.*$/i', '', $jab);
            return trim($jab);
        }
        if (stripos($jab, 'KEPALA DINAS') === 0 || stripos($jab, 'KADIS') === 0) {
            return 'KEPALA DINAS';
        }
        if (stripos($jab, 'KEPALA BADAN') === 0 || stripos($jab, 'KABAN') === 0 || stripos($jab, 'KEPALA BPBD') === 0) {
            return 'KEPALA BADAN';
        }
        if (stripos($jab, 'KEPALA SATUAN') === 0 || stripos($jab, 'KEPALA SATPOL') === 0 || stripos($jab, 'KASAT POL') === 0 || stripos($jab, 'KASATPOL') === 0) {
            return 'KEPALA SATUAN';
        }
        if (stripos($jab, 'INSPEKTUR') === 0 && stripos($jab, 'PEMBANTU') === false && stripos($jab, 'IRBAN') === false) {
            return 'INSPEKTUR';
        }

        // Normalisasi Khusus Asisten Sekda & Staf Ahli Bupati
        if (stripos($jab, 'ASISTEN') === 0 && stripos($jab, 'ASISTEN APOTEKER') === false && stripos($jab, 'ASISTEN PENATA ANESTESI') === false) {
            if (stripos($jab, 'PEMERINTAHAN') !== false || stripos($jab, 'KESRA') !== false || stripos($jab, 'KESEJAHTERAAN') !== false || preg_match('/\bASISTEN\s*(I|1)\b/i', $jab)) {
                return 'ASISTEN PEMERINTAHAN DAN KESEJAHTERAAN RAKYAT';
            } elseif (stripos($jab, 'EKONOMI') !== false || stripos($jab, 'PEREKONOMIAN') !== false || stripos($jab, 'PEMBANGUNAN') !== false || preg_match('/\bASISTEN\s*(II|2)\b/i', $jab)) {
                return 'ASISTEN PEREKONOMIAN DAN PEMBANGUNAN';
            } elseif (stripos($jab, 'ADMINISTRASI') !== false || stripos($jab, 'UMUM') !== false || preg_match('/\bASISTEN\s*(III|3)\b/i', $jab)) {
                return 'ASISTEN ADMINISTRASI UMUM';
            }
            return $jab;
        }

        if (stripos($jab, 'STAF AHLI') === 0) {
            if (stripos($jab, 'SOSIAL') !== false || stripos($jab, 'SDM') !== false || stripos($jab, 'SUMBER DAYA MANUSIA') !== false) {
                return 'STAF AHLI BIDANG SOSIAL DAN SUMBER DAYA MANUSIA';
            } elseif (stripos($jab, 'EKONOMI') !== false || stripos($jab, 'KEUANGAN') !== false || stripos($jab, 'PEMBANGUNAN') !== false) {
                return 'STAF AHLI BIDANG EKONOMI, KEUANGAN DAN PEMBANGUNAN';
            } elseif (stripos($jab, 'HUKUM') !== false || stripos($jab, 'POLITIK') !== false || stripos($jab, 'PEMERINTAHAN') !== false) {
                return 'STAF AHLI BIDANG HUKUM, POLITIK DAN PEMERINTAHAN';
            }
            return $jab;
        }

        // Format Ringkas Sekretaris OPD
        if (stripos($jab, 'SEKRETARIS DAERAH') === 0) {
            return 'SEKRETARIS DAERAH';
        }
        if (stripos($jab, 'SEKRETARIS DPRD') === 0 || stripos($jab, 'SEKWAN') === 0) {
            return 'SEKRETARIS DPRD';
        }
        if (stripos($jab, 'SEKRETARIS INSPEKTORAT') === 0) {
            return 'SEKRETARIS INSPEKTORAT';
        }
        if (stripos($jab, 'SEKRETARIS BADAN') === 0 || stripos($jab, 'SEKBAN') === 0 || stripos($jab, 'SEKRETARIS BPBD') === 0) {
            return 'SEKRETARIS BADAN';
        }
        if (stripos($jab, 'SEKRETARIS SATUAN') === 0 || stripos($jab, 'SEKRETARIS SATPOL') === 0) {
            return 'SEKRETARIS SATUAN';
        }
        if (stripos($jab, 'SEKRETARIS DINAS') === 0 || stripos($jab, 'SEKDIS') === 0) {
            return 'SEKRETARIS DINAS';
        }
        if (stripos($jab, 'SEKRETARIS CAMAT') === 0 || stripos($jab, 'SEKCAM') === 0 || stripos($jab, 'SEKRETARIS KECAMATAN') === 0) {
            return 'SEKRETARIS KECAMATAN';
        }
        if (stripos($jab, 'SEKRETARIS LURAH') === 0 || stripos($jab, 'SEKLUR') === 0 || stripos($jab, 'SEKRETARIS KELURAHAN') === 0) {
            return 'SEKRETARIS KELURAHAN';
        }
        if ($jab === 'SEKRETARIS' && !empty($unitKerjaName)) {
            $unitUpper = strtoupper($unitKerjaName);
            if (strpos($unitUpper, 'INSPEKTORAT') !== false) {
                return 'SEKRETARIS INSPEKTORAT';
            } elseif (strpos($unitUpper, 'SATUAN POLISI') !== false || strpos($unitUpper, 'SATPOL') !== false) {
                return 'SEKRETARIS SATUAN';
            } elseif (strpos($unitUpper, 'DINAS') !== false) {
                return 'SEKRETARIS DINAS';
            } elseif (strpos($unitUpper, 'BADAN') !== false || strpos($unitUpper, 'BPBD') !== false) {
                return 'SEKRETARIS BADAN';
            } elseif (strpos($unitUpper, 'KECAMATAN') !== false) {
                return 'SEKRETARIS KECAMATAN';
            } elseif (strpos($unitUpper, 'KELURAHAN') !== false) {
                return 'SEKRETARIS KELURAHAN';
            }
        }

        // Inferensi dari unit HANYA jika akun berstatus pimpinan generik (bukan jabatan spesifik non-pimpinan)
        $isSpecificNonTopLeader = preg_match('/\b(AUDITOR|PENGAWAS|ANALIS|PENELAAH|PERENCANA|PRANATA|GURU|DOKTER|PERAWAT|BIDAN|APOTEKER|ASISTEN APOTEKER|ASISTEN PENATA ANESTESI|PENATA ANESTESI|EPIDEMIOLOGI?|SANITARIAN|NUTRISIONIS|ARSIPARIS|PUSTAKAWAN|STATISTISI|PENELITI|INSTRUKTUR|PENYULUH|MEDIK|PARAMEDIK|FISIOTERAPIS|RADIOGRAFER|TERAPIS|PEREKAM MEDIS|ADMINISTRATOR KESEHATAN|ENTOMOLOG|TENAGA SANITASI|TENAGA PROMOSI|PSIKOLOG KLINIS|REFRAKSIONIS|OPTOMETRIS|OKUPASI TERAPIS|ORTOTIS PROSTETIS|FISIKAWAN MEDIS|PEMBIMBING KESEHATAN KERJA|PENGADMINISTRASI|OPERATOR|PENGELOLA|PENGOLAH|BENDAHARA|PENGEMUDI|PRAMU|PETUGAS|STAF|TEKNISI|FASILITATOR|PEMERIKSA|POLISI PAMONG PRAJA|SEKRETARIS|SEKRETARIAT|SEKDIS|SEKBAN|SEKCAM|SEKLUR|SEKWAN|SEKOLAH|PUSKESMAS|UPTD|UPT|BIDANG|SEKSI|SUB\s*BAGIAN|SUBBAG|SUB\s*BIDANG|SUBBID|RUANGAN|INSTALASI|LABORATORIUM)\b/i', $jab)
            || preg_match('/\b(AHLI\s+(PERTAMA|MUDA|MADYA|UTAMA)|TERAMPIL|MAHIR|PENYELIA|PEMULA)\b/i', $jab);

        $isGenericPimpinan = empty($jab)
            || preg_match('/^(KEPALA|PIMPINAN|KETUA)$/i', $jab)
            || preg_match('/^(KEPALA|PIMPINAN)\s+(PERANGKAT\s*DAERAH|OPD|INSTANSI|UNIT(\s*KERJA)?)$/i', $jab)
            || (!empty($unitKerjaName) && ($jab === strtoupper(trim($unitKerjaName))));

        if ($isPimpinan && $isGenericPimpinan && !$isSpecificNonTopLeader) {
            if (!empty($unitKerjaName)) {
                $unitUpper = strtoupper($unitKerjaName);
                if (strpos($unitUpper, 'KELURAHAN') !== false) {
                    return 'LURAH';
                } elseif (strpos($unitUpper, 'INSPEKTORAT') !== false) {
                    return 'INSPEKTUR';
                } elseif (strpos($unitUpper, 'SATUAN POLISI') !== false || strpos($unitUpper, 'SATPOL') !== false) {
                    return 'KEPALA SATUAN';
                } elseif (strpos($unitUpper, 'RUMAH SAKIT') !== false || strpos($unitUpper, 'RSUD') !== false) {
                    return 'DIREKTUR';
                } elseif (strpos($unitUpper, 'BAGIAN') !== false) {
                    return 'KEPALA BAGIAN';
                } elseif (strpos($unitUpper, 'DINAS') !== false) {
                    return 'KEPALA DINAS';
                } elseif (strpos($unitUpper, 'BADAN') !== false || strpos($unitUpper, 'BPBD') !== false) {
                    return 'KEPALA BADAN';
                } elseif (strpos($unitUpper, 'KECAMATAN') !== false) {
                    return 'CAMAT';
                } elseif (strpos($unitUpper, 'UPTD') !== false || strpos($unitUpper, 'UPT ') !== false) {
                    if (strpos($unitUpper, 'PUSKESMAS') !== false) {
                        return 'KEPALA PUSKESMAS';
                    } elseif (strpos($unitUpper, 'RUMAH SAKIT') !== false || strpos($unitUpper, 'RSUD') !== false) {
                        return 'DIREKTUR';
                    } elseif (strpos($unitUpper, 'SD') !== false || strpos($unitUpper, 'SMP') !== false || strpos($unitUpper, 'TK') !== false) {
                        return 'KEPALA SEKOLAH';
                    }
                    return 'KEPALA UPTD';
                }
            }
        }

        // Bersihkan embel-embel OPD pada Inspektur Pembantu (Irban)
        if (stripos($jab, 'INSPEKTUR PEMBANTU') === 0) {
            $jab = preg_replace('/\s+(INSPEKTORAT|PADA|DAERAH)\s*.*$/i', '', $jab);
        }

        $isHospital = (!empty($unitKerjaName) && (stripos($unitKerjaName, 'RUMAH SAKIT') !== false || stripos($unitKerjaName, 'RSUD') !== false || stripos($unitKerjaName, 'PRATAMA') !== false))
                      || (stripos($jab, 'RSUD') !== false || stripos($jab, 'RUMAH SAKIT') !== false || stripos($jab, 'PRATAMA') !== false || stripos($jab, 'BULUPANCING') !== false);

        // Koreksi Kasubag Tata Usaha dan Kepegawaian di OPD/Sekretariat
        $jab = preg_replace('/^KEPALA\s+TATA\s+USAHA\s+DAN\s+KEPEGAWAIAN\b/i', 'KEPALA SUB BAGIAN TATA USAHA DAN KEPEGAWAIAN', $jab);

        $isPuskesmas = (!empty($unitKerjaName) && stripos($unitKerjaName, 'PUSKESMAS') !== false) || stripos($jab, 'PUSKESMAS') !== false;

        // Standarisasi Singkatan Jabatan Struktural (KTU, Kepala TU, Kasubag, Kasubid, Kabid, Kasi, Kepala Tata Usaha)
        if ($isPuskesmas) {
            $jab = preg_replace('/\b(KTU|KEPALA\s+TU|(?:KASUBBAG|KASUBAG)(?:\.|\b)\s*(?:TU|TATA\s+USAHA)|KEPALA\s+TATA\s+USAHA|KEPALA\s+SUB\s*BAGIAN\s+TATA\s+USAHA|SUB\s*BAGIAN\s+TATA\s+USAHA)\b/i', 'KEPALA TATA USAHA', $jab);
        } else {
            $jab = preg_replace('/\b(?:KASUBBAG|KASUBAG)(?:\.|\b)\s*(?:TU|TATA\s+USAHA)\b/i', 'KEPALA SUB BAGIAN TATA USAHA', $jab);
            $jab = preg_replace('/\b(KTU|KEPALA\s+TU)\b/i', $isHospital ? 'KEPALA SUB BAGIAN TATA USAHA' : 'KEPALA TATA USAHA', $jab);
        }
        $jab = preg_replace('/\b(KEPALA\s+TATA\s+USAHA|KEPALA\s+SUB\s*BAGIAN\s+TATA\s+USAHA|KEPALA)\s+UPT\s+(?!D\b)/i', '$1 UPTD ', $jab);
        $jab = preg_replace('/\b(?:KASUBBAG|KASUBAG)(?:\.|\b)/i', 'KEPALA SUB BAGIAN', $jab);
        $jab = preg_replace('/\b(?:KASUBBID|KASUBID)(?:\.|\b)/i', 'KEPALA SUB BIDANG', $jab);
        $jab = preg_replace('/\bKABID(?:\.|\b)/i', 'KEPALA BIDANG', $jab);
        $jab = preg_replace('/\bKASI(?:\.|\b)/i', 'KEPALA SEKSI', $jab);
        $jab = preg_replace('/\bSEKDIS(?:\.|\b)/i', 'SEKRETARIS DINAS', $jab);
        $jab = preg_replace('/\bSEKBAN(?:\.|\b)/i', 'SEKRETARIS BADAN', $jab);

        // Pastikan tidak ada spasi ganda
        $jab = preg_replace('/\s+/', ' ', $jab);

        // Tambahkan prefix KEPALA jika di SIMPEG hanya tertulis "BIDANG ...", "SUB BAGIAN ...", "SEKSI ...", "SUB BIDANG ..."
        if (preg_match('/^(BIDANG|SUB BAGIAN|SUB\. BAGIAN|SUB BIDANG|SEKSI)\s+/i', $jab) && stripos($jab, 'KEPALA') === false) {
            $jab = 'KEPALA ' . $jab;
        }

        // Koreksi SUB. BAGIAN / SUB. BIDANG menjadi SUB BAGIAN / SUB BIDANG
        $jab = preg_replace('/\bSUB\.\s*/i', 'SUB ', $jab);
        $jab = preg_replace('/\bPELAYANAAN\b/i', 'PELAYANAN', $jab);

        // 1. Bersihkan akhiran OPD/Lokasi pada Jabatan Struktural (Kepala Dinas, Kabid, Kasubag, Kasi, dsb)
        if (preg_match('/^(KEPALA SEKSI|KEPALA SUB BAGIAN|KEPALA SUB BIDANG)\s+/i', $jab)) {
            $jab = preg_replace('/^(KEPALA\s+(?:SEKSI|SUB\s*BAGIAN|SUB\s*BIDANG)\s+.+?)\s+(?:(?:PADA|DI)\s+)?(?:BIDANG|BAGIAN|SEKRETARIAT)\b.*$/i', '$1', $jab);
        }
        if (preg_match('/^(KEPALA BIDANG|KEPALA SUB BAGIAN|KEPALA SEKSI|KEPALA SUB BIDANG|SEKRETARIS|KEPALA DINAS|KEPALA BADAN|INSPEKTUR)\b/i', $jab)) {
            if (!$isHospital) {
                $jab = preg_replace('/\s+(?:(?:PADA|DI)\s+)?(DINAS|BADAN|INSPEKTORAT|SEKRETARIAT|KANTOR|KECAMATAN|KEC(?:\.|\b)|KELURAHAN|KEL(?:\.|\b)|PUSKESMAS|SATPOL\s*PP|SATUAN\s+POLISI|SATPOL|BPBD)\b.*$/i', '', $jab);
            }
            $jab = preg_replace('/\s+(?:PADA|DI)\s+(UPTD|UPT|RSUD)\b.*$/i', '', $jab);
            $jab = preg_replace('/\s+(?:(?:PADA|DI)\s+)?(?:UPTD?\s+)?(?:RSUD|RUMAH\s+SAKIT)\b.*$/i', '', $jab);
            $jab = preg_replace('/\s+(?:(?:PADA|DI)\s+)?(?:KABUPATEN|KAB\.)\s+SINJAI\s*.*$/i', '', $jab);
        }

        // Bersihkan nama puskesmas pada KTU Puskesmas (karena Puskesmas adalah child unit)
        if (preg_match('/^KEPALA TATA USAHA\b/i', $jab)) {
            $jab = preg_replace('/\s+(?:(?:PADA|DI)\s+)?(UPTD\s+|UPT\s+)?PUSKESMAS\b.*$/i', '', $jab);
        }

        // Standarisasi Nomenklatur Profesi Kesehatan (Perawat Gigi -> Terapis Gigi dan Mulut sesuai PermenPAN-RB No. 37/2019)
        $jab = preg_replace('/\bPERAWAT\s+GIGI\b/i', 'TERAPIS GIGI DAN MULUT', $jab);
        // Standarisasi Nomenklatur Sanitarian -> Tenaga Sanitasi Lingkungan (PermenPAN-RB No. 71/2021)
        $jab = preg_replace('/\bSANITARIAN\b/i', 'TENAGA SANITASI LINGKUNGAN', $jab);
        $jab = preg_replace('/\bDOKTER\s+UMUM\b/i', 'DOKTER', $jab);
        $jab = preg_replace('/\bPEREKAM\s+MEDIK\b/i', 'PEREKAM MEDIS', $jab);
        $jab = preg_replace('/\bTEKNISI\s+ELEKTROMEDIK\b/i', 'TEKNISI ELEKTROMEDIS', $jab);
        $jab = preg_replace('/^PELAKSANA\s*(?:-\s*)?ELEKTROMEDIK\b/i', 'TEKNISI ELEKTROMEDIS TERAMPIL', $jab);
        $jab = preg_replace('/^PELAKSANA\s*(?:-\s*)?REKAM\s+MEDIK\b/i', 'PEREKAM MEDIS TERAMPIL', $jab);
        // Standarisasi Singkatan & Nomenklatur JF (PermenPAN-RB 6/2014, 37/2020, 81/2020)
        $jab = preg_replace('/\bANALIS\s+SDM\s+APARATUR\b/i', 'ANALIS SUMBER DAYA MANUSIA APARATUR', $jab);
        $jab = preg_replace('/\bPRANATA\s+HUMAS\b/i', 'PRANATA HUBUNGAN MASYARAKAT', $jab);
        $jab = preg_replace('/\bPENATA\s+KEPENDUDUKAN\s+DAN\s+KB\b/i', 'PENATA KEPENDUDUKAN DAN KELUARGA BERENCANA', $jab);

        // Standarisasi Nomenklatur Lama JF Bidang PUPR (PermenPAN-RB No. 5, 6, 7, 8 Tahun 2022)
        if (!preg_match('/^(KEPALA|SEKRETARIS|BIDANG|SEKSI|SUB\s)/i', $jab)) {
            $jab = preg_replace('/\b(?:TEKNIK|TEHNIK|TEKHNIK)\s+JALAN\s+DAN\s+JEMBATAN\b/i', 'PENATA KELOLA JALAN DAN JEMBATAN', $jab);
            $jab = preg_replace('/\b(?:TEKNIK|TEHNIK|TEKHNIK)\s+TATA\s+BANGUNAN\s+DAN\s+PERUMAHAN\b/i', 'PENATA KELOLA BANGUNAN GEDUNG DAN KAWASAN PERMUKIMAN', $jab);
            $jab = preg_replace('/\b(?:TEKNIK|TEHNIK|TEKHNIK)\s+PENYEHATAN\s+LINGKUNGAN\b/i', 'PENATA KELOLA PENYEHATAN LINGKUNGAN', $jab);
            $jab = preg_replace('/\b(?:TEKNIK|TEHNIK|TEKHNIK)\s+PENGAIRAN\b/i', 'PENGELOLA SUMBER DAYA AIR', $jab);
        }

        // Koreksi typo profesi EPIDEMIOLOGI -> EPIDEMIOLOG KESEHATAN tanpa mengubah disiplin ilmu seperti ANALIS EPIDEMIOLOGI
        $jab = preg_replace('/\bEPIDEMIOLOGI\s+KESEHATAN\b/i', 'EPIDEMIOLOG KESEHATAN', $jab);
        $jab = preg_replace('/^((?:(?:AHLI\s+(?:PERTAMA|MUDA|MADYA|UTAMA)|TERAMPIL|MAHIR|PENYELIA|PEMULA|PELAKSANA)\s*(?:-\s*)?)?)EPIDEMIOLOGI\b/i', '$1EPIDEMIOLOG KESEHATAN', $jab);

        // Standarisasi Nomenklatur Epidemiolog & Entomolog -> Epidemiolog & Entomolog Kesehatan (PermenPAN-RB No. 68 & 69/2021)
        $jab = preg_replace('/\bEPIDEMIOLOG\b(?!\s+KESEHATAN\b)/i', 'EPIDEMIOLOG KESEHATAN', $jab);
        $jab = preg_replace('/\bENTOMOLOG\b(?!\s+KESEHATAN\b)/i', 'ENTOMOLOG KESEHATAN', $jab);

        // Standarisasi Jenjang Keterampilan Format Lama: Pelaksana Lanjutan -> Mahir, Pelaksana Pemula -> Pemula
        $jab = preg_replace('/\bPELAKSANA\s+LANJUTAN\b/i', 'MAHIR', $jab);
        $jab = preg_replace('/\bPELAKSANA\s+PEMULA\b/i', 'PEMULA', $jab);

        // Standarisasi Format SSCASN (JENJANG - NAMA PROFESI) menjadi Format Baku PermenPAN-RB & BKN (NAMA PROFESI JENJANG)
        // Contoh: "AHLI PERTAMA - APOTEKER" -> "APOTEKER AHLI PERTAMA", "TERAMPIL - PERAWAT" -> "PERAWAT TERAMPIL", "MAHIR - FISIOTERAPIS" -> "FISIOTERAPIS MAHIR"
        if (preg_match('/^(AHLI PERTAMA|AHLI MUDA|AHLI MADYA|AHLI UTAMA|TERAMPIL|MAHIR|PENYELIA|PEMULA)\s*-\s*(.+)$/i', $jab, $matches)) {
            $jenjang = trim($matches[1]);
            $profesi = trim($matches[2]);
            $jab = $profesi . ' ' . $jenjang;
        }

        // 2. Bersihkan embel-embel lokasi/bagian pada Staf Pelaksana & Jabatan Fungsional (JF)
        // Hapus penyisipan nama OPD di tengah jabatan fungsional sebelum jenjang (misal: MEDIK VETERINER DINAS PETERNAKAN... AHLI PERTAMA)
        $jab = preg_replace('/\s+(DINAS|BADAN|INSPEKTORAT|SEKRETARIAT)\s+[A-Z\s]+(?=\s+(AHLI\s+(PERTAMA|MUDA|MADYA|UTAMA)|TERAMPIL|MAHIR|PENYELIA|PEMULA))/i', '', $jab);

        // Standarisasi Nomenklatur PPUPD (PermenPAN-RB No. 36/2020)
        $jab = preg_replace('/\bPENGAWAS\s+PENYELENGGARAAN\s+URUSAN\s+PEMERINTAHAN\s+DI\s+DAERAH\b/i', 'PENGAWAS PENYELENGGARAAN URUSAN PEMERINTAHAN DAERAH', $jab);

        if (preg_match('/^(PENGADMINISTRASI|PENGELOLA|PENGOLAH|PENELAAH|OPERATOR|PRANATA|BENDAHARA|PENGEMUDI|PRAMU|PETUGAS|STAF|TEKNISI|FASILITATOR|PENYUSUN|PEMERIKSA|ANALIS|GURU|DOKTER|PERAWAT|BIDAN|APOTEKER|ASISTEN APOTEKER|ASISTEN PENATA ANESTESI|PENATA ANESTESI|EPIDEMIOLOGI?|SANITARIAN|NUTRISIONIS|ARSIPARIS|PUSTAKAWAN|AUDITOR|PERENCANA|PENYULUH|INSTRUKTUR|STATISTISI|PENELITI|PENGUJI|POLISI PAMONG PRAJA|MEDIK VETERINER|PARAMEDIK VETERINER|PENGAWAS BIBIT|PENGAWAS MUTU|PENGAWAS|PENILIK|PENATA KELOLA|FISIOTERAPIS|RADIOGRAFER|PEREKAM MEDIS|TERAPIS GIGI DAN MULUT|TERAPIS WICARA|OKUPASI TERAPIS|ORTOTIS PROSTETIS|ADMINISTRATOR KESEHATAN|ENTOMOLOG|PEMBIMBING KESEHATAN KERJA|FISIKAWAN MEDIS|REFRAKSIONIS OPTISIEN|OPTOMETRIS|PSIKOLOG KLINIS|TENAGA SANITASI LINGKUNGAN|TENAGA PROMOSI KESEHATAN)\b/i', $jab)) {
            $jab = preg_replace('/\s+(?:(?:PADA|DI)\s+)?(?:SEKSI|SUB\s*BAGIAN|SUBAG|SUB\s*BIDANG|BIDANG|BAGIAN)\s+.*$/i', '', $jab);
            $jab = preg_replace('/\s+(PADA|DI)\s+(SEKRETARIAT|KEC\.|KECAMATAN|DINAS|BADAN|INSPEKTORAT|SATPOL|SATUAN POLISI|UPTD|UPT|RSUD|RSU|RUMAH\s+SAKIT|PUSKESMAS|KELURAHAN|KEL\.|BAGIAN|IFK|GFK|SKB|INSTALASI|LABKESDA|LABORATORIUM|SEKOLAH|SDN|SMPN|SMAN|TKN)\b.*$/i', '', $jab);
            $jab = preg_replace('/\s+(DINAS|BADAN|INSPEKTORAT|KECAMATAN|KELURAHAN)\s+[A-Z\s]+$/i', '', $jab);
        }

        // Bersihkan embel-embel nama sekolah pada jabatan Guru (karena sudah tertera di kolom Unit Kerja)
        if (preg_match('/^GURU\b/i', $jab)) {
            $jab = preg_replace('/\s+(PADA|DI|UPTD\s+SPF|UPTD\s+SMP|UPTD\s+SD|UPTD|SDN|SMPN|SMAN|TKN|TK\s+NEGERI|SD\s+NEG|SMP\s+NEG|TK\s+NEG|SD\s+NEGERI|SMP\s+NEGERI)\s+.*$/i', '', $jab);
        }

        // 1. Standarisasi Jenjang Fungsional Guru Format Lama (PermenPAN-RB & BKN)
        if (preg_match('/^GURU\b/i', $jab)) {
            $jab = preg_replace('/\b(TINGKAT|TK)[\.,\s]+[IVX\d]+\b/i', '', $jab);
            $jab = preg_replace('/\bGURU\s+PRATAMA\b/i', 'GURU AHLI PERTAMA', $jab);
            $jab = preg_replace('/\bGURU\s+DEWASA\b/i', 'GURU AHLI MUDA', $jab);
            $jab = preg_replace('/\bGURU\s+PEMBINA\s+UTAMA\b/i', 'GURU AHLI UTAMA', $jab);
            $jab = preg_replace('/\bGURU\s+PEMBINA\b/i', 'GURU AHLI MADYA', $jab);
        }

        // 2. Standarisasi [Profesi] [Pertama/Muda/Madya/Utama] -> [Profesi] AHLI [Jenjang]
        $profesiKeahlian = 'GURU|PERAWAT|BIDAN|DOKTER PENDIDIK KLINIS|DOKTER GIGI|DOKTER|AUDITOR|PENGAWAS PENYELENGGARAAN URUSAN PEMERINTAHAN DAERAH|PENGAWAS SEKOLAH|PENILIK|APOTEKER|ASISTEN APOTEKER|ASISTEN PENATA ANESTESI|PENATA ANESTESI|EPIDEMIOLOG KESEHATAN|EPIDEMIOLOG|SANITARIAN|NUTRISIONIS|ARSIPARIS|PUSTAKAWAN|PRANATA KOMPUTER|PENYULUH KESEHATAN MASYARAKAT|PENYULUH|PENGUJI|INSTRUKTUR|PERENCANA|STATISTISI|PENELITI|ANALIS KEBIJAKAN|ADMINISTRATOR KESEHATAN|MEDIK VETERINER|PARAMEDIK VETERINER|PENGAWAS BIBIT TERNAK|PENGAWAS MUTU PAKAN|FISIOTERAPIS|PRANATA LABORATORIUM KESEHATAN|PRANATA LABORATORIUM|TERAPIS GIGI DAN MULUT|RADIOGRAFER|REFRAKSIONIS OPTISIEN|OPTOMETRIS|TEKNISI ELEKTROMEDIS|TEKNISI TRANSFUSI DARAH|TEKNISI KARDIOVASKULER|PEREKAM MEDIS|OKUPASI TERAPIS|TERAPIS WICARA|ORTOTIS PROSTETIS|TEKNISI GIGI|FISIKAWAN MEDIS|PEMBIMBING KESEHATAN KERJA|ENTOMOLOG KESEHATAN|ENTOMOLOG|TENAGA SANITASI LINGKUNGAN|TENAGA PROMOSI KESEHATAN DAN ILMU PERILAKU|PSIKOLOG KLINIS|PENATA KELOLA|PENELAAH TEKNIS KEBIJAKAN';
        $jab = preg_replace("/\b({$profesiKeahlian})\s+PERTAMA\b/i", '$1 AHLI PERTAMA', $jab);
        $jab = preg_replace("/\b({$profesiKeahlian})\s+MUDA\b/i", '$1 AHLI MUDA', $jab);
        $jab = preg_replace("/\b({$profesiKeahlian})\s+MADYA\b/i", '$1 AHLI MADYA', $jab);
        $jab = preg_replace("/\b({$profesiKeahlian})\s+UTAMA\b/i", '$1 AHLI UTAMA', $jab);

        // 3. Standarisasi Jenjang Keterampilan Format Lama: Pelaksana Lanjutan -> Mahir, Pelaksana -> Terampil
        $jab = preg_replace("/\b({$profesiKeahlian})\s+PELAKSANA\b/i", '$1 TERAMPIL', $jab);
        $jab = preg_replace("/\bPELAKSANA\s+({$profesiKeahlian})\b/i", '$1 TERAMPIL', $jab);
        $jab = preg_replace("/\bPELAKSANA\s*-\s*({$profesiKeahlian})\b/i", '$1 TERAMPIL', $jab);

        // 4. Koreksi Singkatan / Nomenklatur Mata Pelajaran & Teknis Pelaksana
        $jab = preg_replace('/\bPKN\b/i', 'PPKN', $jab);
        $jab = preg_replace('/\bPENJASKES\b/i', 'PENJASORKES', $jab);
        $jab = preg_replace('/\b(TEHNIS|TEKHNIS)\b/i', 'TEKNIS', $jab);
        $jab = preg_replace('/\b(TEHNIK|TEKHNIK)\b/i', 'TEKNIK', $jab);
        $jab = preg_replace('/\bPENELAH\b/i', 'PENELAAH', $jab);
        $jab = preg_replace('/\bPENGOLA\b/i', 'PENGOLAH', $jab);
        $jab = preg_replace('/\bPENGADMINISTRASIAN\b/i', 'PENGADMINISTRASI', $jab);
        $jab = preg_replace('/\b(PELAKASANA|PELAKSAN)\b/i', 'PELAKSANA', $jab);

        // 6. Standarisasi Format Fungsional Tanpa Kata "AHLI" (Contoh: "GURU KELAS PERTAMA" -> "GURU KELAS AHLI PERTAMA", "PAMONG BELAJAR MADYA" -> "PAMONG BELAJAR AHLI MADYA")
        // Pengecualian: jangan tambahkan pada "SEKOLAH MENENGAH PERTAMA"
        $jab = preg_replace('/(?<!\bAHLI)(?<!\bMENENGAH)\s+(PERTAMA|MUDA|MADYA|UTAMA)\b/i', ' AHLI $1', $jab);

        // Spasi sebelum/setelah tanda baca titik dan koma
        $jab = preg_replace('/\s+([,\.])/', '$1', $jab);
        $jab = preg_replace('/([,\.])\s+/', '$1 ', $jab);
        // Standarisasi slash (III/a tanpa spasi)
        $jab = preg_replace('/\s*\/\s*/', '/', $jab);
        // Pastikan kata ulang tidak terpecah
        $jab = preg_replace('/\b(PERUNDANG|UNDANG|SARANA|ORGANISASI)\s*-\s*(UNDANGAN|UNDANG|PRASARANA)\b/i', '$1-$2', $jab);
        // Hapus spasi ganda atau tab liar
        $jab = preg_replace('/\s+/', ' ', trim($jab));

        // Koreksi typo umum di master data SIMPEG
        $jab = str_replace(
            ['TEHNOLOGI', 'KOMSUMSI', 'HOLTIKULTURA', 'TEHNIK'],
            ['TEKNOLOGI', 'KONSUMSI', 'HORTIKULTURA', 'TEKNIK'],
            $jab
        );

        return $jab;
    }

    /**
     * Menghitung Batas Usia Pensiun (BUP) berdasarkan Jabatan, Eselon, dan NIP/Tanggal Lahir
     * 
     * Aturan:
     * - 65 Tahun: JF Ahli Utama
     * - 60 Tahun: Pimpinan Tinggi (Eselon II), JF Ahli Madya, Guru, Kepala Sekolah, Dokter, Pengawas Sekolah, Penilik
     * - 58 Tahun: Pelaksana, Pengawas (Eselon IV), Administrator (Eselon III), JF Terampil/Mahir/Penyelia, JF Ahli Pertama & Muda
     *
     * @param array $account Data akun (nip, jabatan, eselon_id, tanggal_lahir)
     * @return array ['bup_age' => int, 'birth_date' => string|null, 'tmt_pensiun' => string|null, 'is_pensiun' => bool]
     */
    public function calculateBupInfo(array $account): array
    {
        require_once APPPATH . 'Shared/Helpers/TanggalHelper.php';
        $info = hitungBupInfo($account);

        if (!$info) {
            return [
                'bup_age'     => 58,
                'birth_date'  => null,
                'tmt_pensiun' => null,
                'is_pensiun'  => false,
            ];
        }

        return $info;
    }

    /**
     * Memproses penangguhan akun yang mencapai masa pensiun (Auto Pensiun)
     */
    public function processAutoPensiun(array $email, string $reason = 'BUP'): bool
    {
        try {
            $emailId = $email['id'] ?? null;
            $emailAddress = $email['email'] ?? null;
            if (!$emailId || !$emailAddress) {
                return false;
            }

            // 1. Suspend login cPanel
            try {
                $cpanelApi = new \App\Shared\Libraries\CpanelApi();
                $cpanelApi->suspend_email_login($emailAddress);
            } catch (\Throwable $ce) {
                log_message('error', 'Auto Pensiun cPanel suspend failed for ' . $emailAddress . ': ' . $ce->getMessage());
            }

            // 2. Update DB & Soft Delete
            $model = new \App\Domains\Email\Models\EmailModel();
            $model->update($emailId, [
                'suspended_login' => 1,
                'pensiun_at'      => date('Y-m-d H:i:s'),
                'pimpinan'        => 0,
                'pimpinan_desa'   => 0,
            ]);

            // Soft delete (pindahkan ke Kotak Sampah)
            $model->delete($emailId);

            // 3. Log Audit
            helper('audit');
            log_audit('AUTO_PENSIUN', 'Email', $emailId, "Auto pensiun ({$reason}): {$emailAddress}");

            // 4. Kirim Notifikasi Telegram
            try {
                $builder = new \App\Shared\Libraries\TelegramMessageBuilder();
                $builder->setTitle('AUTO PENSIUN', '🚫')
                        ->addUserProfile(
                            $email['name'] ?? '',
                            !empty($email['nip']) ? 'NIP: ' . $email['nip'] : '',
                            $email['jabatan'] ?? '',
                            $email['unit_kerja_name'] ?? $email['nama_unit_kerja'] ?? '',
                            $emailAddress
                        )
                        ->addText("\nℹ️ <i>Keterangan: {$reason}</i>");

                $telegram = new \App\Shared\Libraries\TelegramLibrary();
                $telegram->sendMessage($builder->build());
            } catch (\Throwable $te) {
                log_message('error', 'Failed to send Telegram notification for auto retirement: ' . $te->getMessage());
            }

            return true;
        } catch (\Throwable $e) {
            log_message('error', 'Error in processAutoPensiun: ' . $e->getMessage());
            return false;
        }
    }
}
