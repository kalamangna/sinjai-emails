<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
<?= view('components/head_meta', [
    'meta_title'       => $title ?? 'Verifikasi Akun',
    'meta_description' => $meta_description ?? 'Sistem Identitas Digital & Sertifikat Elektronik Pemerintah Kabupaten Sinjai',
    'meta_robots'      => $meta_robots ?? 'noindex, follow',
    'meta_image'       => $meta_image ?? null,
    'meta_type'        => $meta_type ?? 'website',
], ['saveData' => false]) ?>
</head>

<body class="font-sans bg-slate-50 text-slate-800 antialiased min-h-screen flex items-center justify-center p-4">
    <main class="w-full max-w-xl bg-white border border-slate-200 rounded-2xl shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col my-auto">
        <!-- Header Identity -->
        <div class="bg-slate-800 p-6 sm:p-8 text-center relative overflow-hidden shrink-0">
            <div class="absolute inset-0 opacity-10 pointer-events-none" aria-hidden="true">
                <i class="fas fa-fingerprint text-white text-[120px] absolute -right-8 -bottom-8 rotate-12" aria-hidden="true"></i>
            </div>
            
            <div class="relative z-10 text-white">
                <img src="<?= base_url('logo.png') ?>" alt="Logo Pemerintah Kabupaten Sinjai" class="w-16 h-16 object-contain mx-auto mb-4 drop-shadow-md">
                <p class="text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Sistem Identitas Digital</p>
                <h1 class="text-lg font-bold uppercase tracking-tight leading-tight">Verifikasi Akun</h1>
            </div>
        </div>

        <!-- Detail Data -->
        <div class="p-6 sm:p-8 space-y-6">
            <div class="flex items-start gap-3 p-4 bg-emerald-50 border border-emerald-100 rounded-xl text-left">
                <i class="fas fa-check-circle text-emerald-600 text-lg shrink-0 mt-0.5" aria-hidden="true"></i>
                <div>
                    <h2 class="text-xs font-bold text-emerald-800 uppercase tracking-wider">Identitas Terverifikasi</h2>
                    <p class="text-[10px] text-emerald-700 leading-normal mt-0.5">Akun ini aktif dengan Sertifikat Elektronik Pemerintah Kabupaten Sinjai.</p>
                </div>
            </div>

            <?php
            $isPlt = !empty($is_plt_mode) && !empty($email['jabatan_plt']);
            $displayJabatan = $isPlt ? $email['jabatan_plt'] : ($email['jabatan'] ?? '');
            $displayUnitKerja = $isPlt ? ($unit_kerja_plt ?? $unit_kerja) : $unit_kerja;
            $displayParentUnitKerja = $isPlt ? ($unit_kerja_plt ? ($parent_unit_kerja_plt ?? null) : $parent_unit_kerja) : $parent_unit_kerja;

            $gelarDepan = trim((string) ($email['gelar_depan'] ?? ''));
            $rawName = mb_strtoupper(trim((string) ($email['name'] ?? '')), 'UTF-8');
            $gelarBelakang = trim((string) ($email['gelar_belakang'] ?? ''));
            $baseName = ($gelarDepan !== '' ? $gelarDepan . ' ' : '') . $rawName;
            $displayName = $baseName !== ''
                ? ($gelarBelakang !== '' ? $baseName . ', ' . $gelarBelakang : $baseName)
                : '-';
            ?>
            <div class="divide-y divide-slate-100 text-xs">
                <div class="py-3 flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4">
                    <span class="text-slate-600 font-medium uppercase tracking-wider text-[10px] shrink-0">Nama</span>
                    <span class="font-bold text-slate-800 sm:text-right break-words min-w-0"><?= esc($displayName) ?></span>
                </div>
                <div class="py-3 flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4">
                    <span class="text-slate-600 font-medium uppercase tracking-wider text-[10px] shrink-0">E-mail</span>
                    <span class="font-bold text-slate-700 lowercase sm:text-right break-all min-w-0"><?= esc($email['email']) ?></span>
                </div>
                <div class="py-3 flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4">
                    <span class="text-slate-600 font-medium uppercase tracking-wider text-[10px] shrink-0">Jabatan</span>
                    <span class="font-semibold text-slate-800 uppercase sm:text-right break-words min-w-0"><?= esc($displayJabatan) ?: '-' ?></span>
                </div>
                <div class="py-3 flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4">
                    <span class="text-slate-600 font-medium uppercase tracking-wider text-[10px] shrink-0">Unit Kerja</span>
                    <span class="font-semibold text-slate-800 uppercase sm:text-right break-words min-w-0">
                        <?php if (!empty($displayParentUnitKerja)): ?>
                            <span class="block text-[9px] text-slate-600 font-bold"><?= esc($displayParentUnitKerja['nama_unit_kerja']) ?></span>
                        <?php endif; ?>
                        <?= esc($displayUnitKerja['nama_unit_kerja'] ?? '-') ?>
                    </span>
                </div>
                <div class="py-3 flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-4">
                    <span class="text-slate-600 font-medium uppercase tracking-wider text-[10px] shrink-0">Instansi</span>
                    <span class="font-bold text-slate-800 uppercase sm:text-right">Pemerintah Kabupaten Sinjai</span>
                </div>
            </div>
        </div>

        <!-- Footer inside card -->
        <div class="bg-slate-50 p-6 border-t border-slate-100 text-center shrink-0">
            <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest">
                &copy; <?= tahunSekarang() ?> Diskominfo-SP Sinjai
            </p>
        </div>
    </main>
</body>

</html>
