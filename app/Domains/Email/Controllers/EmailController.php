<?php

namespace App\Domains\Email\Controllers;

use App\Domains\Email\Services\EmailService;

use App\Domains\Email\Models\PkModel;

use App\Domains\Email\Models\EmailModel;

use App\Shared\BaseController;
use App\Shared\Models\AppSettingModel;
use App\Shared\Models\StatusAsnModel;
use App\Shared\Models\EselonModel;
use App\Domains\UnitKerja\Models\UnitKerjaModel;
use App\Shared\Libraries\TelegramLibrary;
use App\Shared\Services\SyncService;
use Exception;

class EmailController extends BaseController
{
    private $emailModel;
    private $pkModel;
    private $eselonModel;
    private $unitKerjaModel;
    private $statusAsnModel;
    private $syncService;
    private $emailService;

    public function __construct()
    {
        $this->emailModel = new EmailModel();
        $this->pkModel = new PkModel();
        $this->eselonModel = new EselonModel();
        $this->unitKerjaModel = new UnitKerjaModel();
        $this->statusAsnModel = new StatusAsnModel();
        $this->syncService = new SyncService();
        $this->emailService = new EmailService();
    }

    public function index()
    {
        try {
            $perPage = $this->request->getGet('per_page') ?? 100;
            $search  = $this->request->getGet('search');
            $bsre_status = $this->request->getGet('bsre_status');
            $disk_usage = $this->request->getGet('disk_usage');

            $data = $this->emailService->getEmailDashboardData($search, $bsre_status, $perPage, $disk_usage);

            $data['title']       = 'Email';
            $data['search']      = $search;
            $data['bsre_status'] = $bsre_status;
            $data['disk_usage']  = $disk_usage;
            $data['per_page']    = $perPage;

            $options = $data['bsre_status_labels'] ?? [];
            if (!isset($options['non_tte'])) {
                $options['non_tte'] = 'NON_TTE';
            }
            $data['bsre_status_options'] = $options;

            return view('email/index', $data);
        } catch (\Throwable $e) {
            $data['error'] = $e->getMessage();
            return view('email/error', $data);
        }
    }


    public function detail($username)
    {
        try {
            $data = $this->emailService->getEmailDetail($username);
            $data['title'] = 'Detail Akun';
            $data['back_url'] = site_url('email');

            // Gunakan token acak untuk URL verifikasi publik agar tidak mengekspos NIK
            $data['verification_hash'] = $this->emailModel->resolveVerificationToken($data['email']);

            $appSettingModel = new \App\Shared\Models\AppSettingModel();
            $last_sync_tte = $appSettingModel->where('key', 'last_sync_tte')->first();
            $last_sync_pegawai = $appSettingModel->where('key', 'last_sync_pegawai')->first();

            $data['last_sync_tte'] = $last_sync_tte['value'] ?? null;
            $data['last_sync_pegawai'] = $last_sync_pegawai['value'] ?? null;

            return view('email/detail', $data);
        } catch (\Throwable $e) {
            $data['error'] = $e->getMessage();
            $data['title'] = 'Detail Akun';
            $data['back_url'] = site_url('email');
            return view('email/error', $data);
        }
    }

    public function create()
    {
        $data['unit_kerja_options'] = $this->unitKerjaModel
            ->select('unit_kerja.*, parent.nama_unit_kerja as parent_name')
            ->join('unit_kerja as parent', 'parent.id = unit_kerja.parent_id', 'left')
            ->orderBy('unit_kerja.nama_unit_kerja', 'ASC')
            ->findAll();
        $data['status_asn_options'] = $this->statusAsnModel->orderBy('nama_status_asn', 'ASC')->findAll();
        $data['title'] = 'Buat Akun Tunggal';
        return view('email/create', $data);
    }

    public function editProfile($username)
    {
        try {
            $data = $this->emailService->getEmailDetail($username);
            $data['unit_kerja_options'] = $this->unitKerjaModel
                ->select('unit_kerja.*, parent.nama_unit_kerja as parent_name')
                ->join('unit_kerja as parent', 'parent.id = unit_kerja.parent_id', 'left')
                ->orderBy('unit_kerja.nama_unit_kerja', 'ASC')
                ->findAll();
            $data['status_asn_options'] = $this->statusAsnModel->orderBy('nama_status_asn', 'ASC')->findAll();
            $data['eselon_options'] = $this->eselonModel->orderBy('nama_eselon', 'ASC')->findAll();
            $data['title'] = 'Edit Profil';
            return view('email/edit_profile', $data);
        } catch (\Throwable $e) {
            return redirect()->to('email')->with('error', $e->getMessage());
        }
    }

    public function markPensiun($username)
    {
        try {
            $email = $this->emailModel->select('emails.*, unit_kerja.nama_unit_kerja as unit_kerja_name')
                                      ->join('unit_kerja', 'unit_kerja.id = emails.unit_kerja_id', 'left')
                                      ->where('emails.user', $username)
                                      ->first();
            if (!$email) {
                throw new \Exception("Akun email tidak ditemukan.");
            }

            $success = $this->emailService->processAutoPensiun($email, 'Penetapan Manual');
            if (!$success) {
                throw new \Exception("Gagal memproses penangguhan akun.");
            }

            $this->clearEmailCaches();

            return redirect()->to('email')->with('success', 'Akun berhasil ditangguhkan.');
            
        } catch (\Throwable $e) {
            return redirect()->to('email/detail/' . $username)->with('error', 'Gagal memproses pensiun: ' . $e->getMessage());
        }
    }

    public function updateDetails($username)
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return redirect()->to('email/detail/' . $username)->with('error', 'Metode permintaan tidak valid.');
        }

        $newEmail = trim((string)$this->request->getPost('email'));
        if ($newEmail === '') {
            $newEmail = $username . '@sinjaikab.go.id';
        }
        $newUser  = explode('@', $newEmail)[0];

        $isPimpinanDesa = $this->request->getPost('pimpinan_desa') ? 1 : 0;
        $jabatan = mb_strtoupper(trim((string) $this->request->getPost('jabatan')), 'UTF-8');
        if ($isPimpinanDesa === 1 && $jabatan === '') {
            $jabatan = 'KEPALA DESA';
        }

        $profileData = [
            'name'           => $this->request->getPost('name'),
            'gelar_depan'    => $this->request->getPost('gelar_depan'),
            'gelar_belakang' => $this->request->getPost('gelar_belakang'),
            'nik'            => $this->request->getPost('nik') ?: null,
            'nip'            => $this->request->getPost('nip') ?: null,
            'tempat_lahir'   => $this->request->getPost('tempat_lahir'),
            'pendidikan'     => $this->request->getPost('pendidikan'),
            'jabatan'        => $jabatan,
            'golongan'       => $this->request->getPost('golongan'),
            'pangkat_golruang' => $this->request->getPost('pangkat_golruang'),
            'pangkat_nama'   => $this->request->getPost('pangkat_nama'),
            'status_asn_id'  => $this->request->getPost('status_asn') ?: null,
            'eselon_id'      => $this->request->getPost('eselon') ?: null,
            'unit_kerja_id'  => $this->request->getPost('unit_kerja_id') ?: null,
            'pimpinan'       => $this->request->getPost('pimpinan') ? 1 : 0,
            'pimpinan_desa'  => $isPimpinanDesa,
            'tanggal_lahir'  => $this->request->getPost('tanggal_lahir') ?: null,
            'user'           => $newUser,
            'email'          => $newEmail,
        ];

        try {
            $newUser = $this->emailService->updateProfileDetails($username, $profileData);

            $this->clearEmailCaches();

            helper('audit');
            log_audit('UPDATE', 'Email', null, 'Profil diperbarui: ' . $newEmail);

            return redirect()->to('email/detail/' . $newUser)->with('success', 'Data profil berhasil diperbarui.');
        } catch (\Throwable $e) {
            log_message('error', 'Update error for ' . $username . ': ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    private function clearEmailCaches()
    {
        \App\Shared\Services\CacheService::invalidateDashboard();
    }

    public function editPassword($username)
    {
        try {
            $data = $this->emailService->getEmailDetail($username);
            $data['title'] = 'Edit Password';
            return view('email/edit_password', $data);
        } catch (\Throwable $e) {
            return redirect()->to('email')->with('error', $e->getMessage());
        }
    }

    public function updatePassword($username)
    {
        try {
            $password = $this->request->getPost('password');
            $cleanStorage = (bool)$this->request->getPost('clean_storage');

            if (empty($password)) {
                throw new Exception('Password tidak boleh kosong.');
            }
            if (strlen($password) < 8) {
                throw new Exception('Password minimal 8 karakter.');
            }

            $this->emailService->updatePassword($username, $password, $cleanStorage);

            helper('audit');
            $auditMsg = 'Ubah password: ' . $username . '@sinjaikab.go.id';
            if ($cleanStorage) {
                $auditMsg .= ' (Termasuk pembersihan total storage mailbox & spam queue)';
            }
            log_audit('CHANGE_PASSWORD', 'Email', null, $auditMsg);

            $successMsg = 'Password berhasil diperbarui.';
            if ($cleanStorage) {
                $successMsg = 'Password berhasil diperbarui dan seluruh storage mailbox telah dibersihkan.';

                // Notifikasi hanya saat pembersihan storage karena aksi bersifat permanen
                try {
                    $esc = static fn ($val) => htmlspecialchars((string) $val, ENT_NOQUOTES, 'UTF-8');
                    $executor = session()->get('name') ?: (session()->get('username') ?: 'Admin');
                    $builder = new \App\Shared\Libraries\TelegramMessageBuilder();
                    $builder->setTitle('KOSONGKAN MAILBOX', '🧹')
                            ->addKeyValue('Akun', $esc($username . '@sinjaikab.go.id'), '📧')
                            ->addKeyValue('Admin', $esc($executor), '👤')
                            ->addText('ℹ️ <i>Admin mengganti password dan mengosongkan mailbox serta antrean spam.</i>');

                    $telegram = new TelegramLibrary();
                    $telegram->sendMessage($builder->build());
                } catch (\Throwable $te) {
                    log_message('error', 'Failed to send Telegram notification for storage cleanup: ' . $te->getMessage());
                }
            }

            return redirect()->to('email/detail/' . $username)->with('success', $successMsg);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function editPk($username)
    {
        try {
            $data = $this->emailService->getEmailDetail($username);
            $data['title'] = 'Edit PK';
            return view('email/edit_pk', $data);
        } catch (\Throwable $e) {
            $data['error'] = $e->getMessage();
            $data['title'] = 'Edit PK';
            return view('email/error', $data);
        }
    }

    public function updatePk($username)
    {
        try {
            $email = $this->emailModel->where('user', $username)->first();
            if (!$email) {
                throw new \Exception('Data email tidak ditemukan.');
            }

            $rawGaji = $this->request->getPost('gaji_nominal') ?? '';
            $gajiNominal = preg_replace('/[^0-9]/', '', $rawGaji);

            $pkData = [
                'email'                 => $email['email'],
                'status_asn_id'         => $email['status_asn_id'] ?? null,
                'nomor'                 => $this->request->getPost('nomor'),
                'tanggal_kontrak_awal'  => $this->request->getPost('tanggal_kontrak_awal'),
                'tanggal_kontrak_akhir' => $this->request->getPost('tanggal_kontrak_akhir'),
                'gaji_nominal'          => $gajiNominal ?: null,
                'gaji_terbilang'        => $this->request->getPost('gaji_terbilang'),
            ];

            $this->pkModel->savePk($pkData);
            return redirect()->to('email/detail/' . $username)->with('success', 'Data Perjanjian Kerja berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Proses TTE Dokumen PK oleh Pihak Kesatu (Bupati Sinjai)
     */
    public function signPkBupati($username)
    {
        try {
            $passphrase = $this->request->getPost('passphrase');
            $nik = trim($this->request->getPost('nik') ?? '');

            if (empty($passphrase)) {
                return redirect()->back()->with('error', 'Passphrase BSrE Bupati wajib diisi.');
            }

            if (empty($nik)) {
                $nik = env('BSRE_BUPATI_NIK', '');
            }

            if (empty($nik)) {
                return redirect()->back()->with('error', 'NIK Bupati wajib diisi.');
            }

            $email = $this->emailModel->withDetails()->where('emails.user', $username)->first();
            if (!$email) {
                return redirect()->back()->with('error', 'Data pegawai tidak ditemukan.');
            }

            $pk = $this->pkModel->where('email', $email['email'])->first();
            if (!$pk) {
                return redirect()->back()->with('error', 'Data Perjanjian Kerja tidak ditemukan.');
            }

            if ($pk['tte_status'] === 'completed' && !empty($pk['tte_bupati_file'])) {
                return redirect()->back()->with('error', 'Dokumen PK sudah ditandatangani Bupati Sinjai.');
            }

            if (empty($pk['tte_pegawai_file'])) {
                return redirect()->back()->with('error', 'Dokumen belum ditandatangani PPPK terkait.');
            }

            $sourcePdfPath = WRITEPATH . 'uploads/signed_pk/' . $pk['tte_pegawai_file'];
            if (!file_exists($sourcePdfPath)) {
                return redirect()->back()->with('error', 'Berkas PDF tanda tangan PPPK tidak ditemukan.');
            }

            // Panggil API BSrE untuk TTE Bupati pada tag ${ttd_pengirim2}
            $bsreApi = new \App\Shared\Libraries\BsreApi();
            $token = $this->emailModel->resolveVerificationToken($email) ?? $email['user'];
            $verifyUrl = site_url('verifikasi/' . $token);

            $signResult = $bsreApi->signPdf($sourcePdfPath, $nik, $passphrase, [
                'tag_koordinat' => '${ttd_pengirim2}',
                'linkQR'        => $verifyUrl,
                'width'         => 80,
                'height'        => 80,
                'user'          => $email['user'],
            ]);

            if (!$signResult['success']) {
                $errorMsg = $signResult['message'] ?? 'Tanda tangan elektronik Bupati gagal diproses.';
                helper('audit');
                log_audit('TTE_BUPATI_FAILED', 'Pk', $pk['id'], 'TTE Bupati Gagal: ' . $errorMsg . ' (' . ($email['nip'] ?? $email['user']) . ')');
                return redirect()->back()->with('error', 'Gagal TTE Bupati: ' . $errorMsg);
            }

            // Simpan signed final PDF
            $signedDir = WRITEPATH . 'uploads/signed_pk/';
            if (!is_dir($signedDir)) {
                mkdir($signedDir, 0775, true);
            }

            $finalFilename = 'signed_final_' . ($email['nip'] ?: $email['user']) . '_' . date('Ymd_His') . '.pdf';
            file_put_contents($signedDir . $finalFilename, $signResult['pdf_content']);

            // Update database pk
            $this->pkModel->update($pk['id'], [
                'tte_status'      => 'completed',
                'tte_bupati_at'   => date('Y-m-d H:i:s'),
                'tte_bupati_file' => $finalFilename,
                'tte_bupati_ip'   => $this->request->getIPAddress(),
            ]);

            helper('audit');
            log_audit('TTE_BUPATI_SUCCESS', 'Pk', $pk['id'], 'TTE Bupati Sukses untuk PPPK: ' . $email['name'] . ' (' . ($email['nip'] ?? $email['user']) . ')');

            return redirect()->to('email/detail/' . $username)->with('success', 'Dokumen Perjanjian Kerja berhasil ditandatangani oleh Bupati Sinjai (Status Lengkap)!');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function profile($hash, $mode = 'definitif')
    {
        try {
            // Cari akun berdasarkan token acak, atau username untuk kompatibilitas dokumen lama
            $email = $this->emailModel
                ->groupStart()
                    ->where('verification_token', $hash)
                    ->orWhere('user', $hash)
                ->groupEnd()
                ->first();

            if (!$email) {
                throw new \Exception('Data identitas tidak ditemukan atau tidak valid.');
            }

            // Pastikan akun memiliki status BSrE ISSUE atau memiliki data Perjanjian Kerja TTE sah
            $isBsreIssue = !empty($email['bsre_status']) && strtoupper($email['bsre_status']) === 'ISSUE';
            $pk = (new \App\Domains\Email\Models\PkModel())->where('email', $email['email'])->first();
            $hasSignedPk = $pk && in_array($pk['tte_status'] ?? '', ['signed_pppk', 'completed']);

            if (!$isBsreIssue && !$hasSignedPk && ENVIRONMENT === 'production') {
                throw new \Exception('Status sertifikat elektronik pegawai belum aktif.');
            }

            $data = $this->emailService->getEmailDetail($email['user']);
            $data['title'] = 'Verifikasi Akun';
            $data['pk']    = $pk;
            // Fokus ke jabatan Plt hanya jika mode plt diminta dan data jabatan_plt masih aktif; jika tidak, fallback ke definitif
            $data['is_plt_mode'] = ($mode === 'plt' && !empty($data['email']['jabatan_plt']));
            
            // SEO for Public Profile
            $data['meta_robots'] = 'noindex, follow'; 
            $data['meta_type'] = 'profile';

            return view('email/verify', $data);
        } catch (\Throwable $e) {
            $data['error'] = $e->getMessage();
            $data['title'] = 'Verifikasi Akun';
            return view('email/error', $data);
        }
    }

    public function delete($id)
    {
        try {
            $cpanelApi = new \App\Shared\Libraries\CpanelApi();
            $email = $this->emailModel->find($id);
            if (!$email) return redirect()->to('email')->with('error', 'Akun email tidak ditemukan.');
            
            $cpanelApi->delete_email_account($email['email']);
            $this->emailModel->delete($id, true); // True to purge from soft deletes

            helper('audit');
            log_audit('FORCE_DELETE', 'Email', $id, 'Hapus permanen: ' . $email['email']);

            // Send Telegram Notification
            try {
                $builder = new \App\Shared\Libraries\TelegramMessageBuilder();
                $builder->setTitle('HAPUS PERMANEN AKUN', '🔥')
                        ->addDivider()
                        ->addUserProfile(
                            $email['name'] ?? '',
                            !empty($email['nip']) ? 'NIP: ' . $email['nip'] : '',
                            '',
                            '',
                            $email['email']
                        );

                $telegram = new \App\Shared\Libraries\TelegramLibrary();
                $telegram->sendMessage($builder->build());
            } catch (\Throwable $te) {
                log_message('error', 'Failed to send Telegram notification for deletion: ' . $te->getMessage());
            }

            return redirect()->to('email')->with('success', 'Akun berhasil dihapus permanen.');
        } catch (\Throwable $e) {
            log_message('error', 'Failed to delete email: ' . $e->getMessage());
            $this->emailModel->delete($id, true); // True to purge from soft deletes
            return redirect()->to('email')->with('error', 'Gagal menghapus dari cPanel, namun berhasil dihapus dari database.');
        }
    }

    public function swapForm()
    {
        $data['title'] = 'Tukar Data Akun (Swap)';
        return view('email/swap_data', $data);
    }

    public function swapProcess()
    {
        $email1 = $this->request->getPost('email_1');
        $email2 = $this->request->getPost('email_2');
        
        try {
            $this->emailService->swapAccountData($email1, $email2);
            log_audit('SWAP_DATA', 'emails', null, "Tukar data profil antara $email1 dan $email2");

            try {
                $esc = static fn ($val) => htmlspecialchars((string) $val, ENT_NOQUOTES, 'UTF-8');
                $executor = session()->get('name') ?: (session()->get('username') ?: 'Admin');
                $builder = new \App\Shared\Libraries\TelegramMessageBuilder();
                $builder->setTitle('TUKAR DATA AKUN', '🔀')
                        ->addKeyValue('Akun 1', $esc($email1), '📧')
                        ->addKeyValue('Akun 2', $esc($email2), '📧')
                        ->addKeyValue('Admin', $esc($executor), '👤');

                $telegram = new TelegramLibrary();
                $telegram->sendMessage($builder->build());
            } catch (\Throwable $te) {
                log_message('error', 'Failed to send Telegram notification for swap data: ' . $te->getMessage());
            }

            return redirect()->to('email')->with('success', 'Data profil akun berhasil ditukar.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }
}
