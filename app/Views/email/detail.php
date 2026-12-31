<?= $this->extend('layouts/main') ?>

<?php
$isDisdikSatuanPendidikan = false;
$parentId = $parent_unit_kerja['id'] ?? ($unit_kerja['parent_id'] ?? null);
if ((int)$parentId === 348) {
    $isDisdikSatuanPendidikan = true;
} elseif (!empty($parent_unit_kerja['nama_unit_kerja']) && stripos($parent_unit_kerja['nama_unit_kerja'], 'DINAS PENDIDIKAN') !== false) {
    $isDisdikSatuanPendidikan = true;
}
?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Navigasi dan Aksi -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div class="flex items-center gap-4">
            <button onclick="history.back()" class="btn btn-outline !w-10 !h-10 !p-0 shrink-0">
                <i class="fas fa-arrow-left"></i>
            </button>
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-800 uppercase tracking-tight truncate">Detail Akun</h1>
                <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1">
                    <?php if (!empty($email['created_at']) && $email['created_at'] !== '0000-00-00 00:00:00'): ?>
                        <p class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">
                            <i class="fas fa-calendar-alt mr-1"></i> Akun Dibuat:
                            <span class="text-slate-700"><?= formatTanggalWaktu($email['created_at']) ?></span>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($last_sync_pegawai) && empty($email['pensiun_at'])): ?>
                        <p class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">
                            <i class="fas fa-user-check mr-1"></i> Sinkron Pegawai:
                            <span class="text-slate-700"><?= formatTanggalWaktu($last_sync_pegawai) ?></span>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-2 w-full sm:flex sm:w-auto">
            <a href="https://<?= config('Cpanel')->cpanel_host ?>:2096" target="_blank" rel="noopener noreferrer" class="btn btn-solid no-underline justify-center col-span-2 sm:flex-none">
                <i class="fas fa-external-link-alt mr-2 text-white/80" aria-hidden="true"></i> Webmail
            </a>
        </div>
    </div>

    <!-- Informasi Utama -->
    <div class="bg-white border border-slate-200 rounded-lg p-4 sm:p-6 lg:p-8 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <div class="w-24 h-24 bg-slate-100 rounded-2xl flex items-center justify-center text-slate-700 border border-slate-200 shadow-sm shrink-0">
                    <i class="fas fa-user-circle text-5xl" aria-hidden="true"></i>
                </div>

                <div class="text-center md:text-left space-y-2">
                    <div class="flex flex-col md:flex-row md:items-center gap-2">
                        <p class="text-xl sm:text-2xl font-bold text-slate-800 break-all"><?= esc($email['email']) ?></p>
                        <button type="button" class="text-slate-700 hover:text-slate-800 transition-colors p-2 sm:p-1" onclick="copyToClipboard('<?= esc($email['email'], 'js') ?>', this)" title="Salin Email" aria-label="Salin Email">
                            <i class="fas fa-copy" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="flex items-center justify-center md:justify-start gap-2">
                        <p class="text-sm font-medium text-slate-700 uppercase tracking-tight"><?= esc($email['name']) ?: '-' ?></p>
                        <?php if (!empty($email['name'])): ?>
                            <button type="button" class="text-slate-700 hover:text-slate-800 transition-colors p-2 sm:p-1" onclick="copyToClipboard('<?= esc($email['name'], 'js') ?>', this)" title="Salin Nama" aria-label="Salin Nama">
                                <i class="fas fa-copy" aria-hidden="true"></i>
                            </button>
                        <?php endif; ?>
                    </div>

                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-2 mt-4">
                        <?php 
                        $isNeedTte = !empty($email['nip']) || ($email['pimpinan'] ?? 0) == 1 || ($email['pimpinan_desa'] ?? 0) == 1 || !empty($email['unit_kerja_id']);
                        ?>

                        <?php if ($isNeedTte): ?>
                            <div class="flex items-center gap-2 px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg">
                                <span class="text-[10px] font-bold text-slate-700 uppercase tracking-widest">Status TTE:</span>
                                <div id="bsre-status-container" class="flex items-center">
                                    <?php 
                                    $curStatus = $email['bsre_status'] ?? '';
                                    $lbl = (!empty($curStatus) && strtolower($curStatus) !== 'not_synced') ? strtoupper($curStatus) : 'NOT_SYNCED';
                                    $badgeClr = 'bg-slate-100 text-slate-700 border-slate-200';
                                    if ($lbl === 'ISSUE') $badgeClr = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                                    elseif ($lbl === 'EXPIRED') $badgeClr = 'bg-rose-50 text-rose-700 border-rose-200';
                                    elseif ($lbl === 'NO_CERTIFICATE' || $lbl === 'NEW') $badgeClr = 'bg-blue-50 text-blue-700 border-blue-200';
                                    ?>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border <?= $badgeClr ?>"><?= esc($lbl) ?></span>
                                </div>
                                <?php if (in_array(session()->get('role'), ['super_admin', 'admin'])): ?>
                                    <button type="button" id="sync-bsre-btn" onclick="syncBsreStatus('<?= esc($email['email'], 'js') ?>')" class="btn btn-solid btn-xs ml-2" data-tooltip-target="tooltip-sync-bsre" aria-label="Sinkronkan Status TTE">
                                        <i class="fas fa-sync-alt" aria-hidden="true"></i>
                                    </button>
                                    <div id="tooltip-sync-bsre" role="tooltip" class="absolute z-10 invisible inline-block px-2.5 py-1 text-[10px] font-bold text-white bg-slate-900 rounded-lg shadow-sm opacity-0 tooltip" x-cloak>
                                        Sinkronkan Status
                                        <div class="tooltip-arrow" data-popper-arrow></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="flex items-center gap-2 px-3 py-1.5 bg-slate-100 border border-slate-200 rounded-lg">
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                                    <i class="fas fa-info-circle mr-1 text-slate-400" aria-hidden="true"></i> Akun Layanan / NON_TTE
                                </span>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($email['pensiun_at'])): ?>
                            <span class="px-2.5 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-red-100 text-red-700 border border-red-200">
                                <i class="fas fa-user-slash mr-1" aria-hidden="true"></i> PENSIUN / PINDAH / KELUAR
                            </span>
                        <?php endif; ?>

                        <span id="badge-pimpinan-opd" class="px-2.5 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200 <?= (($email['pimpinan'] ?? 0) == 1) ? '' : 'hidden' ?>">
                            <i class="fas fa-user-tie mr-1" aria-hidden="true"></i> Pimpinan OPD
                        </span>

                        <?php if (($email['pimpinan_desa'] ?? 0) == 1): ?>
                            <span class="px-2.5 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200">
                                <i class="fas fa-landmark mr-1" aria-hidden="true"></i> Kepala Desa
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="flex-shrink-0 flex flex-col items-center lg:items-end gap-2 pt-6 lg:pt-0 lg:border-l lg:border-slate-100 lg:pl-8">
                <p class="text-[10px] font-bold text-slate-700 uppercase tracking-widest">Status Akun</p>
                <?php if (($email['suspended_login'] ?? 0) == 0): ?>
                    <span class="px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest bg-emerald-100 text-emerald-800 border-transparent">Aktif</span>
                <?php else: ?>
                    <span class="px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest bg-red-100 text-red-700 border-transparent">Suspended</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Detail Informasi -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profil -->
        <div class="order-2 lg:order-none lg:col-span-2 space-y-6">
            <!-- Data Personal & Kepegawaian -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden flex flex-col">
                <div class="px-4 sm:px-6 py-4 border-b border-slate-100 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-tight">Profil</h3>
                    <div class="flex flex-wrap items-center gap-2">
                        <?php if (in_array(session()->get('role'), ['super_admin', 'admin']) && !empty($email['nip']) && ($email['status_asn_id'] ?? 0) == 1): ?>
                            <button type="button" onclick="syncPegawai('<?= esc($email['nip'], 'js') ?>', this, '<?= esc($email['email'], 'js') ?>')" class="btn btn-outline btn-xs uppercase tracking-widest transition-colors flex items-center" title="Sinkronkan Data Pegawai dari API">
                                <i class="fas fa-sync-alt mr-1.5 text-slate-500" aria-hidden="true"></i> Sync Pegawai
                            </button>
                        <?php endif; ?>
                        <?php if (in_array(session()->get('role'), ['super_admin', 'admin'])): ?>
                            <a href="<?= site_url('email/edit_profile/' . $email['user']) ?>" class="btn btn-outline btn-xs no-underline">
                                <i class="fas fa-edit mr-1.5" aria-hidden="true"></i> Edit Profil
                            </a>

                        <?php endif; ?>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-x-12 gap-y-10">
                    <!-- Kolom 1: Informasi Personal -->
                    <div class="space-y-6">
                        <div>
                            <span class="block text-[10px] font-bold text-slate-700 uppercase tracking-widest mb-1.5">Data Pribadi</span>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[9px] font-bold text-slate-700 uppercase tracking-tight">NIK</label>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <p id="nik-text" class="text-sm font-semibold text-slate-800 font-mono"><?= esc($email['nik']) ?: '-' ?></p>
                                        <?php if (!empty($email['nik'])): ?>
                                            <button type="button" class="text-slate-700 hover:text-slate-800 transition-colors p-2 sm:p-1" onclick="copyToClipboard(document.getElementById('nik-text').textContent.trim(), this)" title="Salin NIK" aria-label="Salin NIK">
                                                <i class="fas fa-copy" aria-hidden="true"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[9px] font-bold text-slate-700 uppercase tracking-tight">Tempat, Tanggal Lahir</label>
                                    <p class="text-sm font-semibold text-slate-800 uppercase">
                                        <?= esc($email['tempat_lahir']) ?: '-' ?>,
                                        <?= formatTanggal($email['tanggal_lahir'] ?? null) ?>
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-[9px] font-bold text-slate-700 uppercase tracking-tight">Pendidikan Terakhir</label>
                                    <p class="text-sm font-semibold text-slate-800 uppercase"><?= esc($email['pendidikan']) ?: '-' ?></p>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[9px] font-bold text-slate-700 uppercase tracking-tight">Gelar Depan</label>
                                        <p id="gelar-depan-text" class="text-sm font-semibold text-slate-800"><?= esc($email['gelar_depan']) ?: '-' ?></p>
                                    </div>
                                    <div>
                                        <label class="block text-[9px] font-bold text-slate-700 uppercase tracking-tight">Gelar Belakang</label>
                                        <p id="gelar-belakang-text" class="text-sm font-semibold text-slate-800"><?= esc($email['gelar_belakang']) ?: '-' ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom 2: Kepegawaian -->
                    <div class="space-y-6">
                        <div>
                            <span class="block text-[10px] font-bold text-slate-700 uppercase tracking-widest mb-1.5 border-b border-slate-100 pb-1">Kepegawaian</span>
                            <?php $bupInfo = hitungBupInfo($email); ?>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[9px] font-bold text-slate-700 uppercase tracking-tight">NIP</label>
                                    <div class="flex items-center gap-2 flex-wrap mt-0.5">
                                        <p class="text-sm font-semibold text-slate-800 font-mono"><?= esc($email['nip']) ?: '-' ?></p>
                                        <?php if (!empty($email['nip'])): ?>
                                            <button type="button" class="text-slate-700 hover:text-slate-800 transition-colors p-2 sm:p-1" onclick="copyToClipboard('<?= esc($email['nip'], 'js') ?>', this)" title="Salin NIP" aria-label="Salin NIP">
                                                <i class="fas fa-copy" aria-hidden="true"></i>
                                            </button>
                                        <?php endif; ?>
                                        <?php if ($bupInfo && ($bupInfo['is_approaching'] || $bupInfo['is_pensiun'])): ?>
                                            <?php
                                            $bupBadgeClass = $bupInfo['is_pensiun']
                                                ? 'bg-rose-50 text-rose-700 border-rose-200'
                                                : 'bg-amber-50 text-amber-800 border-amber-200';
                                            ?>
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase border <?= $bupBadgeClass ?>" title="<?= esc($bupInfo['sisa_waktu_label']) ?>">
                                                BUP <?= $bupInfo['bup_age'] ?> • TMT <?= formatSingkat($bupInfo['tmt_pensiun']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[9px] font-bold text-slate-700 uppercase tracking-tight">Status ASN</label>
                                        <p class="text-sm font-semibold text-slate-800 uppercase mt-1">
                                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-bold uppercase border border-slate-200"><?= !empty($email['status_asn']) ? esc($email['status_asn']) : 'NON-ASN' ?></span>
                                        </p>
                                    </div>
                                    <div id="eselon-wrapper" class="<?= (($email['status_asn_id'] ?? 0) == 1 && !empty($email['eselon_name'])) ? '' : 'hidden' ?>">
                                        <label class="block text-[9px] font-bold text-slate-700 uppercase tracking-tight">Eselon</label>
                                        <p class="text-sm font-semibold text-slate-800 uppercase mt-1">
                                            <span id="eselon-text" class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-bold uppercase border border-slate-200"><?= esc($email['eselon_name'] ?? '') ?></span>
                                        </p>
                                    </div>
                                </div>

                                <?php if (($email['status_asn_id'] ?? 0) == 1): ?>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-[9px] font-bold text-slate-700 uppercase tracking-tight">Pangkat</label>
                                            <p id="pangkat-text" class="text-sm font-semibold text-slate-800 uppercase leading-snug"><?= esc($email['pangkat_nama'] ?? '') ?: '-' ?></p>
                                        </div>
                                        <div>
                                            <label class="block text-[9px] font-bold text-slate-700 uppercase tracking-tight">Golongan Ruang</label>
                                            <p id="golru-text" class="text-sm font-semibold text-slate-800 leading-snug"><?= esc($email['pangkat_golruang'] ?? '') ?: '-' ?></p>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (($email['status_asn_id'] ?? 0) == 2 && !empty($email['golongan'] ?? '')): ?>
                                    <div>
                                        <label class="block text-[9px] font-bold text-slate-700 uppercase tracking-tight">Golongan (PPPK)</label>
                                        <p class="text-sm font-semibold text-slate-800 uppercase mt-1">
                                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-bold uppercase border border-slate-200"><?= esc($email['golongan']) ?></span>
                                        </p>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <label class="block text-[9px] font-bold text-slate-700 uppercase tracking-tight">Jabatan</label>
                                    </div>
                                    <p id="jabatan-text" class="text-sm font-semibold text-slate-800 uppercase leading-snug"><?= esc($email['jabatan']) ?: '-' ?></p>
                                </div>
                                <div>
                                    <label class="block text-[9px] font-bold text-slate-700 uppercase tracking-tight">Unit Kerja</label>
                                    <div id="unit-kerja-container" class="bg-slate-50 border border-slate-200 rounded-lg p-3 hover:border-slate-800 transition-all space-y-1 mt-1">
                                        <?php if (!empty($unit_kerja)): ?>
                                            <?php if (!empty($parent_unit_kerja)): ?>
                                                <a href="<?= site_url('email/unit_kerja/' . $parent_unit_kerja['id']) ?>" class="block no-underline group/parent">
                                                    <p class="text-[10px] font-bold text-slate-700 uppercase group-hover/parent:text-slate-800 transition-colors leading-none"><?= esc($parent_unit_kerja['nama_unit_kerja']) ?></p>
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?= site_url('email/unit_kerja/' . $unit_kerja['id']) ?>" class="block no-underline group/child">
                                                <p class="text-xs font-bold text-slate-800 uppercase leading-tight group-hover/child:text-black transition-colors"><?= esc($unit_kerja['nama_unit_kerja']) ?></p>
                                            </a>
                                        <?php else: ?>
                                            <p class="text-xs font-bold text-slate-700 uppercase italic">TIDAK TERDAFTAR</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div id="plt-section" class="<?= !empty($email['jabatan_plt']) ? '' : 'hidden' ?>">
                                    <label class="block text-[9px] font-bold text-amber-800 uppercase tracking-tight mb-1">Pelaksana Tugas</label>
                                    <div class="bg-amber-50/60 border border-amber-200/80 rounded-lg p-3 hover:border-amber-400 transition-all space-y-2">
                                        <div>
                                            <span id="jabatan-plt-text" class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold uppercase border border-amber-300">
                                                <?= esc($email['jabatan_plt'] ?? '') ?>
                                            </span>
                                        </div>
                                        <div id="unit-kerja-plt-container" class="pt-1.5 border-t border-amber-200/60 space-y-0.5 <?= !empty($unit_kerja_plt) ? '' : 'hidden' ?>">
                                            <?php if (!empty($parent_unit_kerja_plt)): ?>
                                                <a href="<?= site_url('email/unit_kerja/' . $parent_unit_kerja_plt['id']) ?>" class="block no-underline group/parent">
                                                    <p class="text-[10px] font-bold text-slate-700 uppercase group-hover/parent:text-slate-800 transition-colors leading-none"><?= esc($parent_unit_kerja_plt['nama_unit_kerja']) ?></p>
                                                </a>
                                            <?php endif; ?>
                                            <?php if (!empty($unit_kerja_plt)): ?>
                                                <a id="unit-kerja-plt-link" href="<?= site_url('email/unit_kerja/' . $unit_kerja_plt['id']) ?>" class="block no-underline group/child">
                                                    <p id="unit-kerja-plt-text" class="text-xs font-bold text-slate-800 uppercase leading-tight group-hover/child:text-black transition-colors"><?= esc($unit_kerja_plt['nama_unit_kerja']) ?></p>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bagian: Kontrak Kerja (Hanya jika ada data PK atau status PPPK) -->
            <?php if (!empty($pk_data) || in_array($email['status_asn_id'] ?? 0, [2, 3])): ?>
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden flex flex-col">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                        <div class="flex items-center gap-2.5">
                            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-tight">Perjanjian Kerja (PK)</h3>
                            <?php if (!empty($pk_data)): ?>
                                <?php
                                $tteSt = $pk_data['tte_status'] ?? 'unsigned';
                                if ($tteSt === 'completed'):
                                ?>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        TTE Lengkap
                                    </span>
                                <?php elseif ($tteSt === 'signed_pppk'): ?>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-blue-50 text-blue-700 border border-blue-200">
                                        Menunggu TTE Bupati
                                    </span>
                                <?php else: ?>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-amber-50 text-amber-800 border border-amber-200">
                                        Belum TTE
                                    </span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        <div class="flex items-center gap-2">
                            <?php if (in_array(session()->get('role'), ['super_admin', 'admin'])): ?>
                                <a href="<?= site_url('email/edit_pk/' . $email['user']) ?>" class="btn btn-outline btn-xs no-underline">
                                    <i class="fas fa-<?= !empty($pk_data) ? 'edit' : 'plus' ?> mr-1.5"></i> <?= !empty($pk_data) ? 'Edit PK' : 'Tambah PK' ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if (!empty($pk_data)): ?>
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-1">Nomor PK</label>
                                    <p class="text-sm font-semibold text-slate-800 font-mono"><?= esc($pk_data['nomor']) ?></p>
                                </div>
                                <div>
                                    <label class="block text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-1">Masa Kontrak</label>
                                    <p class="text-sm font-medium text-slate-800">
                                        <?= formatSingkat($pk_data['tanggal_kontrak_awal']) ?>
                                        <span class="text-slate-400 mx-1">→</span>
                                        <?= formatSingkat($pk_data['tanggal_kontrak_akhir']) ?>
                                    </p>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-1">Gaji</label>
                                    <p class="text-sm font-bold text-slate-800">Rp <?= number_format($pk_data['gaji_nominal'], 0, ',', '.') ?></p>
                                </div>
                                <div>
                                    <label class="block text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-1">Berkas PK</label>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <?php 
                                            $isSignedDoc = in_array($pk_data['tte_status'] ?? '', ['completed', 'signed_pppk']);
                                            $pdfUrl = site_url('email/export_single_perjanjian_kerja_pdf/' . $email['user'] . (!$isSignedDoc ? '?draft=1' : ''));
                                        ?>
                                        <a href="<?= $pdfUrl ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-xs no-underline">
                                            <i class="fas fa-file-pdf mr-1 text-rose-600"></i> Lihat PK
                                        </a>
                                        <?php if (!empty($pk_data['tte_bupati_at'])): ?>
                                            <span class="text-[10px] text-slate-400"><?= date('d/m/Y H:i', strtotime($pk_data['tte_bupati_at'])) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="p-6 text-center">
                            <p class="text-slate-400 italic text-sm">Belum ada data PK.</p>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($pk_histories)): ?>
                        <div class="border-t border-slate-100 bg-slate-50/50 p-6 space-y-3">
                            <div class="flex items-center justify-between">
                                <h4 class="text-[10px] font-bold text-slate-700 uppercase tracking-widest flex items-center gap-1.5">
                                    <i class="fas fa-history text-slate-400"></i> Riwayat Kontrak Sebelumnya
                                </h4>
                                <span class="text-[9px] font-bold px-2 py-0.5 rounded-full bg-slate-200/70 text-slate-600">
                                    <?= count($pk_histories) ?> Arsip
                                </span>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="border-b border-slate-200 text-[9px] font-bold text-slate-500 uppercase tracking-wider">
                                            <th class="py-2 pr-3">Nomor PK</th>
                                            <th class="py-2 px-3">Masa Kontrak</th>
                                            <th class="py-2 px-3">Gaji</th>
                                            <th class="py-2 px-3">Diarsipkan</th>
                                            <th class="py-2 pl-3 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                                        <?php foreach ($pk_histories as $history): ?>
                                            <tr class="hover:bg-white/80 transition-colors">
                                                <td class="py-2.5 pr-3 font-mono font-medium text-slate-800">
                                                    <?= esc($history['nomor'] ?? '-') ?>
                                                </td>
                                                <td class="py-2.5 px-3">
                                                    <span class="inline-flex items-center gap-1 font-medium">
                                                        <?= formatSingkat($history['tanggal_kontrak_awal']) ?>
                                                        <i class="fas fa-arrow-right text-[8px] text-slate-400"></i>
                                                        <?= formatSingkat($history['tanggal_kontrak_akhir']) ?>
                                                    </span>
                                                </td>
                                                <td class="py-2.5 px-3 font-medium">
                                                    <?= !empty($history['gaji_nominal']) ? 'Rp ' . number_format((float)$history['gaji_nominal'], 0, ',', '.') : '-' ?>
                                                </td>
                                                <td class="py-2.5 px-3 text-[10px] text-slate-400">
                                                    <?= !empty($history['archived_at']) ? date('d/m/Y H:i', strtotime($history['archived_at'])) : '-' ?>
                                                </td>
                                                <td class="py-2.5 pl-3 text-right">
                                                    <a href="<?= site_url('email/export_single_perjanjian_kerja_pdf/' . $email['user'] . '?history_id=' . $history['id']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-xs no-underline">
                                                        <i class="fas fa-file-pdf mr-1 text-rose-600"></i> Lihat PK
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Infrastruktur & Kredensial -->
        <div class="contents lg:flex lg:flex-col lg:gap-6">
            <!-- Kata Sandi -->
            <div class="order-1 lg:order-none bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden flex flex-col">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-tight">Kredensial</h3>
                    <?php if (in_array(session()->get('role'), ['super_admin', 'admin'])): ?>
                        <a href="<?= site_url('email/edit_password/' . $email['user']) ?>" class="btn btn-outline btn-xs no-underline">
                            <i class="fas fa-key mr-1.5"></i> Edit Password
                        </a>
                    <?php endif; ?>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div>
                            <span class="block text-[10px] font-bold text-slate-700 uppercase tracking-widest mb-1">Password</span>
                            <div class="flex items-center justify-between bg-white border border-slate-200 rounded-lg p-3 shadow-sm group hover:border-slate-800 transition-all">
                                <p class="text-sm font-semibold text-slate-800 font-mono tracking-widest" id="password-text">••••••••</p>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="text-slate-700 hover:text-slate-800 transition-all p-2 sm:p-1 rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500" onclick="togglePasswordDisplay(this, '<?= esc($email['password'], 'js') ?>')" aria-label="Tampilkan atau sembunyikan password" title="Tampilkan Password">
                                        <i class="fas fa-eye text-xs" aria-hidden="true"></i>
                                    </button>
                                    <button type="button" class="text-slate-700 hover:text-slate-800 transition-colors p-2 sm:p-1 rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500" onclick="copyToClipboard('<?= esc($email['password'], 'js') ?>', this)" title="Salin Password" aria-label="Salin Password">
                                        <i class="fas fa-copy" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- QR Code (Visible only if TTE status is ISSUE) -->
            <div id="qrcode-card" class="order-3 lg:order-none hidden bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden flex flex-col">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-tight">QR Code</h3>
                </div>
                <div class="p-6 flex <?= !empty($email['jabatan_plt']) ? 'flex-wrap justify-center gap-6' : 'flex-col items-center gap-4' ?>">
                    <div class="flex flex-col items-center gap-2">
                        <?php if (!empty($email['jabatan_plt'])): ?>
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Definitif</span>
                        <?php endif; ?>
                        <a id="qrcode-link" href="" target="_blank" rel="noopener noreferrer" class="relative p-2 bg-white border border-slate-100 rounded-xl shadow-sm hover:border-slate-800 hover:shadow-md transition-all group/qr">
                            <img id="qrcode-image" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="QR Code Verifikasi Definitif" class="w-32 h-32">
                            <!-- Logo Overlay -->
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none" aria-hidden="true">
                                <div class="w-8 h-8 bg-white p-1 rounded-lg shadow-sm border border-slate-100">
                                    <img src="<?= base_url('logo.png') ?>" alt="" class="w-full h-full object-contain">
                                </div>
                            </div>
                        </a>
                        <div class="flex flex-wrap items-center justify-center gap-1.5">
                            <button type="button" onclick="downloadQrOnly('definitif', this)" class="btn btn-outline btn-xs flex items-center gap-1" aria-label="<?= !empty($email['jabatan_plt']) ? 'Unduh QR Definitif' : 'Unduh QR' ?>">
                                <i class="fas fa-qrcode" aria-hidden="true"></i>
                                <span>Unduh QR</span>
                            </button>
                            <button type="button" onclick="downloadSpecimen('definitif', this)" class="btn btn-outline btn-xs flex items-center gap-1" aria-label="<?= !empty($email['jabatan_plt']) ? 'Unduh Spesimen Definitif' : 'Unduh Spesimen' ?>">
                                <i class="fas fa-download" aria-hidden="true"></i>
                                <span>Unduh Spesimen</span>
                            </button>
                        </div>
                    </div>
                    <?php if (!empty($email['jabatan_plt'])): ?>
                    <div id="qrcode-plt-wrapper" class="flex flex-col items-center gap-2">
                        <span class="text-[10px] font-bold text-amber-700 uppercase tracking-wider">Plt</span>
                        <a id="qrcode-plt-link" href="" target="_blank" rel="noopener noreferrer" class="relative p-2 bg-white border border-amber-200 rounded-xl shadow-sm hover:border-amber-600 hover:shadow-md transition-all group/qr">
                            <img id="qrcode-plt-image" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="QR Code Verifikasi Plt" class="w-32 h-32">
                            <!-- Logo Overlay -->
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none" aria-hidden="true">
                                <div class="w-8 h-8 bg-white p-1 rounded-lg shadow-sm border border-slate-100">
                                    <img src="<?= base_url('logo.png') ?>" alt="" class="w-full h-full object-contain">
                                </div>
                            </div>
                        </a>
                        <div class="flex flex-wrap items-center justify-center gap-1.5">
                            <button type="button" onclick="downloadQrOnly('plt', this)" class="btn btn-outline btn-xs flex items-center gap-1" aria-label="Unduh QR Plt">
                                <i class="fas fa-qrcode" aria-hidden="true"></i>
                                <span>Unduh QR</span>
                            </button>
                            <button type="button" onclick="downloadSpecimen('plt', this)" class="btn btn-outline btn-xs flex items-center gap-1" aria-label="Unduh Spesimen Plt">
                                <i class="fas fa-download" aria-hidden="true"></i>
                                <span>Unduh Spesimen</span>
                            </button>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Penyimpanan -->
            <div class="order-4 lg:order-none bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden flex flex-col">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-tight">Penyimpanan</h3>
                </div>
                <div class="p-6 space-y-6 flex-grow">
                    <?php
                    $is_unlimited = ($email['diskquota'] ?? '') == 'unlimited' || empty($email['_diskquota']);
                    $usage_percent = round($email['diskusedpercent_float'] ?? 0, 1);
                    $progress_color = ($usage_percent > 85) ? 'bg-red-600' : (($usage_percent > 70) ? 'bg-amber-500' : 'bg-slate-800');
                    ?>

                    <div class="space-y-3">
                        <div class="flex justify-between items-end">
                            <div>
                                <p class="text-[10px] font-bold text-slate-700 uppercase tracking-widest mb-1">Penggunaan Disk</p>
                                <h3 class="text-2xl font-bold text-slate-800">
                                    <?= $is_unlimited ? '∞' : $usage_percent . '<span class="text-sm ml-0.5">%</span>' ?>
                                </h3>
                            </div>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2">
                            <div class="<?= $progress_color ?> h-full rounded-full transition-all duration-1000" style="width: <?= $is_unlimited ? 100 : $usage_percent ?>%"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-slate-50 rounded-lg p-3 border border-slate-200">
                            <p class="text-[9px] font-bold text-slate-700 uppercase tracking-widest mb-1">Digunakan</p>
                            <p class="text-xs font-bold text-slate-800"><?= $email['humandiskused'] ?? '0 KB' ?></p>
                        </div>
                        <div class="bg-slate-50 rounded-lg p-3 border border-slate-200">
                            <p class="text-[9px] font-bold text-slate-700 uppercase tracking-widest mb-1">Kuota</p>
                            <p class="text-xs font-bold text-slate-800"><?= $is_unlimited ? '∞' : ($email['humandiskquota'] ?? '-') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Zona Berbahaya (Danger Zone) -->
    <?php if (in_array(session()->get('role'), ['super_admin', 'admin'])): ?>
        <div class="mt-6 flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center justify-end gap-3">
            <?php if (empty($email['pensiun_at'])): ?>
                <form action="<?= site_url('email/mark_pensiun/' . $email['user']) ?>" method="POST" class="w-full sm:w-auto" onsubmit="return confirm('Tangguhkan akun <?= esc($email['email'], 'js') ?> (Pensiun / Pindah / Keluar)? Akses login email akan ditangguhkan dan data pegawai akan dilepas.');">
                    <?= csrf_field() ?>
                    <button type="submit" class="w-full sm:w-auto btn btn-outline text-amber-600 border-amber-300 hover:bg-amber-100 hover:border-amber-400" title="Tandai Pensiun / Pindah / Keluar">
                        <i class="fas fa-user-slash mr-1.5" aria-hidden="true"></i> Pensiun / Pindah / Keluar
                    </button>
                </form>
            <?php endif; ?>
            <?php if (session()->get('role') === 'super_admin'): ?>
                <form action="<?= site_url('email/delete/' . $email['id']) ?>" method="POST" class="w-full sm:w-auto" onsubmit="return confirm('Hapus permanen akun <?= esc($email['email'], 'js') ?> dari cPanel dan database? Tindakan ini tidak dapat dibatalkan.');">
                    <?= csrf_field() ?>
                    <button type="submit" class="w-full sm:w-auto btn btn-solid-danger" title="Hapus Akun">
                        <i class="fas fa-trash-alt mr-1.5" aria-hidden="true"></i> Hapus Permanen
                    </button>
                </form>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function copyToClipboard(text, btn) {
        navigator.clipboard.writeText(text).then(function() {
            const originalIcon = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check text-slate-600"></i>';
            setTimeout(() => {
                btn.innerHTML = originalIcon;
            }, 2000);
        });
    }

    function togglePasswordDisplay(btn, password) {
        const text = document.getElementById('password-text');
        const icon = btn.querySelector('i');
        if (text.textContent.includes('•')) {
            text.textContent = password;
            text.classList.remove('tracking-widest');
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            text.textContent = '••••••••';
            text.classList.add('tracking-widest');
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function renderBsreStatus(status) {
        const container = document.getElementById('bsre-status-container');
        if (!container) return;

        const colorClass = (typeof getJsStatusColor === 'function') ? getJsStatusColor(status) : 'bg-slate-100 text-slate-700 border-slate-200';
        const label = (status && status.toLowerCase() !== 'not_synced') ? status : 'NOT_SYNCED';

        container.innerHTML = `<span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border ${colorClass}">${label}</span>`;

        // Handle QR Code Visibility
        const qrcodeCard = document.getElementById('qrcode-card');
        const qrcodeImage = document.getElementById('qrcode-image');
        const qrcodeLink = document.getElementById('qrcode-link');
        const qrcodePltImage = document.getElementById('qrcode-plt-image');
        const qrcodePltLink = document.getElementById('qrcode-plt-link');
        const hash = '<?= $verification_hash ?>';

        if (status === 'ISSUE' && hash) {
            const profileUrl = `<?= site_url('verifikasi/') ?>${hash}`;
            const pltProfileUrl = `${profileUrl}/plt`;
            const qrBaseUrl = '<?= env('QR_BASE_URL') ?: 'https://api.qrserver.com' ?>';
            const qrBaseClean = qrBaseUrl.replace(/\/$/, '');
            if (qrcodeImage) qrcodeImage.src = `${qrBaseClean}/v1/create-qr-code/?size=200x200&ecc=H&data=${encodeURIComponent(profileUrl)}`;
            if (qrcodeLink) qrcodeLink.href = profileUrl;
            if (qrcodePltImage) qrcodePltImage.src = `${qrBaseClean}/v1/create-qr-code/?size=200x200&ecc=H&data=${encodeURIComponent(pltProfileUrl)}`;
            if (qrcodePltLink) qrcodePltLink.href = pltProfileUrl;
            if (qrcodeCard) qrcodeCard.classList.remove('hidden');
        } else if (qrcodeCard) {
            qrcodeCard.classList.add('hidden');
        }
    }

    async function syncBsreStatus(email) {
        const result = await syncSingleBsreStatus(email, 'bsre-status-container');
        if (result && result.success) {
            renderBsreStatus(result.status);
        }
    }

    function syncPegawai(nip, btn, email = '') {
        const elements = {
            nik: document.getElementById('nik-text'),
            gelarDepan: document.getElementById('gelar-depan-text'),
            gelarBelakang: document.getElementById('gelar-belakang-text'),
            jabatan: document.getElementById('jabatan-text'),
            pangkat: document.getElementById('pangkat-text'),
            golru: document.getElementById('golru-text'),
            unit: document.getElementById('unit-kerja-container'),
            eselon: document.getElementById('eselon-text'),
            eselonWrapper: document.getElementById('eselon-wrapper'),
            pltSection: document.getElementById('plt-section'),
            jabatanPlt: document.getElementById('jabatan-plt-text'),
            unitPltWrapper: document.getElementById('unit-kerja-plt-container'),
            unitPltLink: document.getElementById('unit-kerja-plt-link'),
            unitPltText: document.getElementById('unit-kerja-plt-text'),
            badgePimpinan: document.getElementById('badge-pimpinan-opd')
        };
        syncSinglePegawai(nip, btn, elements, email);
    }

    function loadImageCors(src) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => resolve(img);
            img.onerror = () => reject(new Error('Gagal memuat gambar'));
            img.src = src;
        });
    }

    function wrapCanvasText(ctx, text, maxWidth) {
        const words = (text || '').trim().split(/\s+/).filter(Boolean);
        if (words.length === 0) return ['-'];
        const lines = [];
        let current = words[0];
        for (let i = 1; i < words.length; i++) {
            const test = current + ' ' + words[i];
            if (ctx.measureText(test).width <= maxWidth) {
                current = test;
            } else {
                lines.push(current);
                current = words[i];
            }
        }
        lines.push(current);
        return lines;
    }

    function drawRoundedRectPath(ctx, x, y, w, h, r) {
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.arcTo(x + w, y, x + w, y + h, r);
        ctx.arcTo(x + w, y + h, x, y + h, r);
        ctx.arcTo(x, y + h, x, y, r);
        ctx.arcTo(x, y, x + w, y, r);
        ctx.closePath();
    }

    async function fetchQrAndLogoAssets(mode, hash) {
        const isPlt = (mode === 'plt');
        const verifyUrl = isPlt
            ? `<?= site_url('verifikasi/') ?>${hash}/plt`
            : `<?= site_url('verifikasi/') ?>${hash}`;
        const qrBaseClean = ('<?= env('QR_BASE_URL') ?: 'https://api.qrserver.com' ?>').replace(/\/$/, '');
        const qrSrc = `${qrBaseClean}/v1/create-qr-code/?size=600x600&ecc=H&margin=6&data=${encodeURIComponent(verifyUrl)}`;
        const logoSrc = '<?= base_url('logo.png') ?>';

        const [qrImg, logoImg] = await Promise.all([
            loadImageCors(qrSrc),
            loadImageCors(logoSrc)
        ]);

        return { isPlt, qrImg, logoImg };
    }

    function drawQrWithLogo(ctx, qrImg, logoImg, qrX, qrY, qrSize) {
        drawRoundedRectPath(ctx, qrX, qrY, qrSize, qrSize, 6);
        ctx.fillStyle = '#ffffff';
        ctx.fill();
        ctx.imageSmoothingEnabled = false;
        ctx.drawImage(qrImg, qrX + 2, qrY + 2, qrSize - 4, qrSize - 4);

        // Logo tengah QR proporsional (~21% lebar QR agar aman dipindai dengan ECC High)
        const badgeSize = Math.max(20, Math.round(qrSize * 0.21));
        const badgeX = qrX + (qrSize - badgeSize) / 2;
        const badgeY = qrY + (qrSize - badgeSize) / 2;
        drawRoundedRectPath(ctx, badgeX, badgeY, badgeSize, badgeSize, 4);
        ctx.fillStyle = '#ffffff';
        ctx.fill();
        ctx.strokeStyle = '#e2e8f0';
        ctx.lineWidth = 1;
        ctx.stroke();
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(logoImg, badgeX + 2, badgeY + 2, badgeSize - 4, badgeSize - 4);
    }

    function triggerCanvasDownload(canvas, filename) {
        const link = document.createElement('a');
        link.download = filename;
        link.href = canvas.toDataURL('image/png');
        document.body.appendChild(link);
        link.click();
        link.remove();
    }

    async function downloadQrOnly(mode, btn) {
        const hash = '<?= esc($verification_hash ?? '', 'js') ?>';
        if (!hash) return;

        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.setAttribute('aria-busy', 'true');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i><span>Menyiapkan...</span>';

        try {
            const { isPlt, qrImg, logoImg } = await fetchQrAndLogoAssets(mode, hash);
            const size = 600;
            const borderInset = 12;
            const qrPad = 28;
            const canvas = document.createElement('canvas');
            canvas.width = size;
            canvas.height = size;
            const ctx = canvas.getContext('2d');

            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, size, size);
            drawRoundedRectPath(ctx, borderInset, borderInset, size - (borderInset * 2), size - (borderInset * 2), 24);
            ctx.strokeStyle = '#334155';
            ctx.lineWidth = 4;
            ctx.stroke();

            drawQrWithLogo(ctx, qrImg, logoImg, qrPad, qrPad, size - (qrPad * 2));

            const username = '<?= esc($email['user'] ?? 'akun', 'js') ?>';
            const suffix = isPlt ? '_plt' : '';
            triggerCanvasDownload(canvas, `qr_${username}${suffix}.png`);
        } catch (err) {
            alert('QR Code gagal dibuat. Periksa koneksi internet Anda lalu coba unduh kembali.');
        } finally {
            btn.disabled = false;
            btn.removeAttribute('aria-busy');
            btn.innerHTML = originalHtml;
        }
    }

    async function downloadSpecimen(mode, btn) {
        const hash = '<?= esc($verification_hash ?? '', 'js') ?>';
        if (!hash) return;

        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.setAttribute('aria-busy', 'true');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i><span>Menyiapkan...</span>';

        try {
            const { isPlt, qrImg, logoImg } = await fetchQrAndLogoAssets(mode, hash);

            const formatJabatanTitleCase = (str) => {
                const lowerWords = new Set(['dan', 'di', 'ke', 'dari', 'pada', 'untuk', 'yang', 'dengan', 'atas', 'atau', 'dalam', 'terhadap']);
                const upperAcronyms = new Set(['UPTD', 'RSUD', 'TU', 'SD', 'SMP', 'SMA', 'SMK', 'TK', 'PAUD', 'SLB', 'OPD', 'PNS', 'PPPK', 'ASN', 'BBI', 'DPRD', 'BPBD', 'BKPSDM', 'BPKAD', 'BAPPEDA', 'DLHK', 'DPMPTSP', 'DISKOMINFO', 'PSC', 'KB', 'UKM', 'IKM', 'IT', 'TIK', 'SPBE', 'APBD', 'SKPD']);
                const romanRegex = /^(I|II|III|IV|V|VI|VII|VIII|IX|X)$/i;

                return str.trim().split(/\s+/).map((token, idx) => {
                    const match = token.match(/^([^A-Za-z0-9]*)([A-Za-z0-9-]+)([^A-Za-z0-9]*)$/);
                    if (!match) return token;
                    const [, prefix, core, suffix] = match;
                    const upperCore = core.toUpperCase();
                    const lowerCore = core.toLowerCase();

                    if (upperAcronyms.has(upperCore) || romanRegex.test(upperCore)) {
                        return `${prefix}${upperCore}${suffix}`;
                    }
                    if (idx > 0 && lowerWords.has(lowerCore)) {
                        return `${prefix}${lowerCore}${suffix}`;
                    }
                    const titled = lowerCore.replace(/(^|-)\w/g, (c) => c.toUpperCase());
                    return `${prefix}${titled}${suffix}`;
                }).join(' ');
            };
            const rawName = ('<?= esc($email['name'] ?? '', 'js') ?>'.trim()).toUpperCase();
            const gelarDepan = '<?= esc($email['gelar_depan'] ?? '', 'js') ?>'.trim();
            const gelarBelakang = '<?= esc($email['gelar_belakang'] ?? '', 'js') ?>'.trim();
            const fullName = [
                gelarDepan ? `${gelarDepan} ${rawName}` : rawName,
                gelarBelakang
            ].filter(Boolean).join(', ') || '-';

            const jabatanDefinitif = '<?= esc($email['jabatan'] ?? '', 'js') ?>'.trim();
            const jabatanPlt = '<?= esc($email['jabatan_plt'] ?? '', 'js') ?>'.trim();
            const jabatanText = formatJabatanTitleCase((isPlt && jabatanPlt) ? jabatanPlt : (jabatanDefinitif || '-'));
            const rawNip = '<?= esc($email['nip'] ?? '', 'js') ?>'.trim();
            const nipText = rawNip ? `NIP. ${rawNip}` : '';

            const scale = 3;
            const width = 450;
            const borderInset = 6;
            const padX = borderInset + 12;
            const padY = borderInset + 10;
            const qrTextGap = 14;

            const labelFont = '500 11.5px Inter, system-ui, -apple-system, sans-serif';
            const jabatanFont = '600 13.5px Inter, system-ui, -apple-system, sans-serif';
            const nameFont = '700 16px Inter, system-ui, -apple-system, sans-serif';
            const nipFont = '500 12px Inter, system-ui, -apple-system, sans-serif';
            const labelLineH = 18;
            const jabatanLineH = 17;
            const nameLineH = 20;
            const nipLineH = 16;
            const jabatanNameGap = 18;

            const measureCanvas = document.createElement('canvas');
            const mCtx = measureCanvas.getContext('2d');

            const computeTextLayout = (availWidth) => {
                mCtx.font = jabatanFont;
                const jLines = wrapCanvasText(mCtx, jabatanText, availWidth);
                mCtx.font = nameFont;
                const nLines = wrapCanvasText(mCtx, fullName, availWidth);
                const blockH = labelLineH + (jLines.length * jabatanLineH) + jabatanNameGap + (nLines.length * nameLineH) + (nipText ? nipLineH : 0);
                return { jLines, nLines, blockH };
            };

            // Pass 1: estimasi awal ukuran QR agar tinggi QR sejajar dengan tinggi blok teks
            let qrSize = 96;
            let layout = computeTextLayout(width - (padX * 2) - qrSize - qrTextGap);
            qrSize = Math.max(92, layout.blockH + 6);

            // Pass 2: hitung ulang wrapping teks dengan lebar akhir setelah qrSize menyesuaikan
            const textX = padX + qrSize + qrTextGap;
            const maxTextWidth = width - textX - padX;
            layout = computeTextLayout(maxTextWidth);
            qrSize = Math.max(92, layout.blockH + 6);

            // Rasio ~3.21:1 (450x140) dengan borderInset 6px agar seluruh border aman di dalam cropper
            const height = Math.max(140, qrSize + (padY * 2));
            const canvas = document.createElement('canvas');
            canvas.width = width * scale;
            canvas.height = height * scale;
            const ctx = canvas.getContext('2d');
            ctx.scale(scale, scale);

            // Latar putih penuh agar hasil crop selalu bersih, plus border dengan margin luar 6px
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, width, height);
            drawRoundedRectPath(ctx, borderInset, borderInset, width - (borderInset * 2), height - (borderInset * 2), 10);
            ctx.strokeStyle = '#334155';
            ctx.lineWidth = 2;
            ctx.stroke();

            // Area QR terpusat vertikal dan tingginya mengikuti tinggi blok teks
            const qrX = padX;
            const qrY = Math.round((height - qrSize) / 2);
            drawQrWithLogo(ctx, qrImg, logoImg, qrX, qrY, qrSize);

            // Blok teks (Jabatan + Nama) sejajar vertikal dengan QR
            let cursorY = qrY + Math.round((qrSize - layout.blockH) / 2) + 12;

            ctx.fillStyle = '#64748b';
            ctx.font = labelFont;
            ctx.fillText('Ditandatangani secara elektronik oleh:', textX, cursorY);
            cursorY += labelLineH;

            ctx.fillStyle = '#334155';
            ctx.font = jabatanFont;
            layout.jLines.forEach((line) => {
                ctx.fillText(line, textX, cursorY);
                cursorY += jabatanLineH;
            });

            cursorY += jabatanNameGap;
            ctx.fillStyle = '#0f172a';
            ctx.font = nameFont;
            layout.nLines.forEach((line) => {
                ctx.fillText(line, textX, cursorY);
                cursorY += nameLineH;
            });

            if (nipText) {
                ctx.fillStyle = '#475569';
                ctx.font = nipFont;
                ctx.fillText(nipText, textX, cursorY);
            }

            const username = '<?= esc($email['user'] ?? 'akun', 'js') ?>';
            const suffix = isPlt ? '_plt' : '';
            triggerCanvasDownload(canvas, `spesimen_${username}${suffix}.png`);
        } catch (err) {
            alert('Spesimen gagal dibuat. Periksa koneksi internet Anda lalu coba unduh kembali.');
        } finally {
            btn.disabled = false;
            btn.removeAttribute('aria-busy');
            btn.innerHTML = originalHtml;
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const initialStatus = '<?= esc($email['bsre_status'] ?? '', 'js') ?>';
        renderBsreStatus(initialStatus);
    });
</script>

<?= $this->endSection() ?>