<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Shared\Models\JobModel;
use App\Shared\Libraries\TelegramLibrary;
use App\Shared\Libraries\TelegramMessageBuilder;

class QueueWorker extends BaseCommand
{
    protected $group       = 'Maintenance';
    protected $name        = 'queue:work';
    protected $description = 'Process background jobs from the queue.';

    protected $options = [
        '--stop-when-empty' => 'Stop the worker when the queue is empty instead of sleeping forever.'
    ];

    public function run(array $params)
    {
        $jobModel = new JobModel();
        $queue = $params['queue'] ?? 'default';
        $stopWhenEmpty = \CodeIgniter\CLI\CLI::getOption('stop-when-empty') !== null || array_key_exists('stop-when-empty', $params);
        $processedTypes = [];

        CLI::write("Queue worker started for queue: [$queue]", 'green');
        if ($stopWhenEmpty) {
            CLI::write("Mode: Stop when empty (Cron mode)", 'yellow');
        }
        
        while (true) {
            $job = $jobModel->getNextJob($queue);

            if ($job) {
                $this->process($job, $jobModel, $processedTypes);
            } else {
                if ($stopWhenEmpty) {
                    CLI::write("Queue is empty. Stopping worker.", 'yellow');
                    
                    // Clear caches because background sync changed data
                    \App\Shared\Services\CacheService::invalidateDashboard();
                    CLI::write("Dashboard caches cleared.", 'green');
                    
                    break;
                }
                // Sleep for 2 seconds if no jobs found to save CPU
                sleep(2);
            }
        }
    }

    private function process($job, $jobModel, &$processedTypes)
    {
        $payload = json_decode($job['payload'], true);
        $type = $payload['type'] ?? 'unknown';
        $processedTypes[$type] = true;

        CLI::write("[" . date('H:i:s') . "] Processing job #{$job['id']} ($type)...", 'yellow');

        try {
            switch ($type) {
                case 'sync_tte_batch':
                    $tteService = new \App\Shared\Services\TteSyncService();
                    $tteService->processBatch($payload['data']);
                    break;
                case 'sync_pegawai_batch':
                    $pegawaiService = new \App\Shared\Services\PegawaiSyncService();
                    $pegawaiService->processBatch($payload['data']);
                    break;
                case 'sync_cpanel':
                    $syncService = new \App\Shared\Services\SyncService();
                    $syncService->syncFromCpanel();
                    break;
                case 'sync_quota_report':
                    $alertService = new \App\Shared\Services\AlertService();
                    $alertService->checkQuotaAlerts();
                    break;
                case 'sync_tte_report':
                    // Panggil logika terpusat dari AlertService (jangan kirim pesan 'aman' jika kosong agar tidak spam)
                    $alertService = new \App\Shared\Services\AlertService();
                    $alertService->checkTteExpiredAlerts(false);
                    break;
                case 'sync_summary':
                    $this->sendSyncSummaryNotification($payload['data'] ?? []);
                    break;
                case 'export_pdf':
                case 'exportPdf':
                    $historyModel = new \App\Shared\Models\ExportHistoryModel();
                    $historyId = $payload['history_id'];
                    $task = $payload['task'];
                    $filters = $payload['filters'];

                    $historyModel->update($historyId, ['status' => 'PROCESSING']);

                    try {
                        $exportService = new \App\Domains\Email\Services\EmailExportService();
                        $result = null;

                        if ($task === 'export_unit_kerja_pdf' || $task === 'exportUnitKerjaPdf') {
                            $result = $exportService->generateUnitKerjaPdf(
                                $filters['unitKerjaId'],
                                $filters['search'] ?? null,
                                $filters['status_asn'] ?? null,
                                $filters['bsre_status'] ?? null,
                                $filters['pimpinan_desa'] ?? 1,
                                $filters['sub_unit'] ?? 'with'
                            );
                        } elseif ($task === 'export_account_detail_pdf' || $task === 'exportAccountDetailPdf') {
                            $result = $exportService->generateAccountDetailPdf(
                                $filters['unitKerjaId'],
                                $filters['search'] ?? null,
                                $filters['status_asn'] ?? null,
                                $filters['bsre_status'] ?? null,
                                $filters['pimpinan_desa'] ?? 1,
                                $filters['sub_unit'] ?? 'with'
                            );
                        }

                        if ($result && isset($result['dompdf'])) {
                            // Save the dompdf output to file
                            $output = $result['dompdf']->output();
                            
                            $saveDir = WRITEPATH . 'uploads/exports/';
                            if (!is_dir($saveDir)) {
                                mkdir($saveDir, 0755, true);
                            }
                            
                            $filepath = $saveDir . $result['filename'];
                            file_put_contents($filepath, $output);

                            $historyModel->update($historyId, [
                                'status' => 'COMPLETED',
                                'file_name' => $result['filename'],
                                'file_path' => 'uploads/exports/' . $result['filename']
                            ]);
                        } else {
                            throw new \Exception("Export task '$task' did not return a valid PDF.");
                        }

                    } catch (\Throwable $e) {
                        $historyModel->update($historyId, [
                            'status' => 'FAILED',
                            'error_message' => $e->getMessage()
                        ]);
                        throw $e;
                    }
                    break;
                case 'export_zip':
                case 'exportZip':
                    $historyModel = new \App\Shared\Models\ExportHistoryModel();
                    $historyId = $payload['history_id'];
                    $task = $payload['task'];
                    $filters = $payload['filters'] ?? [];

                    $historyModel->update($historyId, ['status' => 'PROCESSING']);

                    try {
                        $exportService = new \App\Domains\Email\Services\EmailExportService();
                        $parts = [];

                        if ($task === 'export_perjanjian_kerja_zip' || $task === 'exportPerjanjianKerjaZip') {
                            $parts = $exportService->generatePerjanjianKerjaZipQueue(
                                $filters['unitKerjaId'],
                                $filters['pk_type'] ?? null
                            );
                        }

                        if (!empty($parts)) {
                            $initialHistory = $historyModel->find($historyId);
                            $totalParts = count($parts);

                            // Update part 1 on existing historyId
                            $part1 = $parts[0];
                            $part1Filters = $filters;
                            if ($totalParts > 1) {
                                $part1Filters['part'] = "Part 1 dari {$totalParts} ({$part1['count']} berkas)";
                            } else {
                                $part1Filters['count'] = "{$part1['count']} berkas";
                            }

                            $historyModel->update($historyId, [
                                'status' => 'COMPLETED',
                                'file_name' => $part1['filename'],
                                'file_path' => $part1['file_path'],
                                'filters' => json_encode($part1Filters)
                            ]);

                            // Insert additional parts into export_histories if > 1
                            for ($i = 1; $i < $totalParts; $i++) {
                                $partN = $parts[$i];
                                $partNFilters = $filters;
                                $partNFilters['part'] = "Part " . ($i + 1) . " dari {$totalParts} ({$partN['count']} berkas)";

                                $historyModel->insert([
                                    'user_id' => $initialHistory['user_id'] ?? null,
                                    'type' => $initialHistory['type'] ?? 'ZIP_PK',
                                    'status' => 'COMPLETED',
                                    'file_name' => $partN['filename'],
                                    'file_path' => $partN['file_path'],
                                    'filters' => json_encode($partNFilters)
                                ]);
                            }
                        } else {
                            throw new \Exception("Export task '$task' tidak menghasilkan berkas ZIP.");
                        }

                    } catch (\Throwable $e) {
                        $historyModel->update($historyId, [
                            'status' => 'FAILED',
                            'error_message' => $e->getMessage()
                        ]);
                        throw $e;
                    }
                    break;
                default:
                    CLI::error("Unknown job type: $type");
            }

            // Success: Delete job
            $jobModel->delete($job['id']);
            CLI::write("Job #{$job['id']} completed.", 'green');
            
            // Alerts will be triggered at the end when queue is empty
        } catch (\Throwable $e) {
            CLI::error("Job #{$job['id']} failed: " . $e->getMessage());
            
            // If failed less than 3 times, release back to queue
            if ($job['attempts'] < 3) {
                $jobModel->update($job['id'], [
                    'reserved_at'  => null,
                    'available_at' => date('Y-m-d H:i:s', time() + 60) // Retry in 1 minute
                ]);
            } else {
                // Permanently failed
                CLI::error("Job #{$job['id']} permanently failed after 3 attempts.");
                $telegram = new \App\Shared\Libraries\TelegramLibrary();
                $builder = new \App\Shared\Libraries\TelegramMessageBuilder();
                $builder->setTitle('ANTREAN EKSPOR GAGAL', '❌')
                        ->addDivider()
                        ->addKeyValue('Job', "#{$job['id']} ($type)", '📋')
                        ->addKeyValue('Error', htmlspecialchars($e->getMessage(), ENT_NOQUOTES, 'UTF-8'), '❌');
                
                $telegram->sendMessage($builder->build());
                $jobModel->delete($job['id']);
            }
        }
    }

    private function sendSyncSummaryNotification(array $data)
    {
        $mode = $data['mode'] ?? 'PENUH';
        $telegram = new TelegramLibrary();
        $builder = new TelegramMessageBuilder();
        $alertService = new \App\Shared\Services\AlertService();

        $builder->setTitle("SINKRONISASI $mode SELESAI", '✅')
                ->addDivider();

        $stats = $data['stats'] ?? [];

        // Ringkasan Objek & Target Sinkronisasi
        $objek = \App\Shared\Services\AlertService::getSyncObjectName($mode);
        $builder->addKeyValue('Objek', $objek, '🎯');

        if ($mode === 'HARIAN') {
            $totalTte = $stats['tte']['success'] ?? 0;
            if ($totalTte > 0) {
                $builder->addKeyValue('Cek', number_format($totalTte, 0, ',', '.') . ' akun', '📊');
            }
        }

        // 1. TTE Section (Harian / Bulanan / Penuh)
        $extraMessages = [];
        if (isset($stats['tte']['executed'])) {
            $extraMessages = array_merge($extraMessages, $alertService->appendTteReport($builder, $mode, true));
        }

        // 2. cPanel / Quota Section (Mingguan / Penuh)
        if (isset($stats['cpanel']['executed'])) {
            $extraMessages = array_merge($extraMessages, $alertService->appendQuotaReport($builder, true));
        }

        // 3. Pegawai Section (Bulanan / Penuh)
        if (isset($stats['pegawai']['executed'])) {
            $pegawaiTotal = $stats['pegawai']['success'] ?? 0;
            if ($pegawaiTotal > 0) {
                $builder->addKeyValue('SIMPEG', number_format($pegawaiTotal, 0, ',', '.') . ' Pegawai', '👥');
            }
        }

        // 4. Website Section (Bulanan / Penuh)
        if (isset($stats['website']['executed'])) {
            $extraMessages = array_merge($extraMessages, $alertService->appendWebExpirationReport($builder, true));
        }

        $msg = $builder->build();
        CLI::write("Sending summary notification to Telegram...", 'cyan');
        $sent = $telegram->sendMessage($msg);
        if (!$sent) {
            log_message('error', 'Failed to send sync summary Telegram notification');
            CLI::error('Failed to send sync summary Telegram notification');
        } else {
            CLI::write('Sync summary notification sent successfully to Telegram.', 'green');

            if (!empty($extraMessages) && is_array($extraMessages)) {
                foreach ($extraMessages as $extraMsg) {
                    sleep(1);
                    $telegram->sendMessage($extraMsg);
                }
            }
        }
    }
}
