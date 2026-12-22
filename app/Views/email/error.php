<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
<?= view('components/head_meta', [
    'meta_title'  => $title ?? 'Verifikasi Akun',
    'meta_robots' => 'noindex, follow',
], ['saveData' => false]) ?>
</head>

<body class="font-sans bg-slate-50 text-slate-800 antialiased min-h-screen flex items-center justify-center p-4">
    <main class="w-full max-w-xl bg-white border border-slate-200 rounded-2xl shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col my-auto">
        <!-- Header Card -->
        <div class="bg-slate-800 p-8 text-center relative overflow-hidden shrink-0">
            <div class="absolute inset-0 opacity-10 pointer-events-none" aria-hidden="true">
                <i class="fas fa-exclamation-triangle text-white text-[120px] absolute -right-8 -bottom-8 rotate-12" aria-hidden="true"></i>
            </div>
            
            <div class="relative z-10 text-white">
                <img src="<?= base_url('logo.png') ?>" alt="Logo Pemerintah Kabupaten Sinjai" class="w-16 h-16 object-contain mx-auto mb-4 drop-shadow-md">
                <p class="text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-1">Sistem Identitas Digital</p>
                <h1 class="text-lg font-bold uppercase tracking-tight leading-tight">Verifikasi Akun</h1>
            </div>
        </div>
        
        <!-- Content Card -->
        <div class="p-6 sm:p-8 space-y-6 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-red-50 border border-red-100 rounded-2xl text-red-600 shadow-sm" aria-hidden="true">
                <i class="fas fa-exclamation-circle text-2xl" aria-hidden="true"></i>
            </div>
            
            <div class="space-y-2">
                <h2 class="text-xs font-bold text-red-700 uppercase tracking-widest">Verifikasi Tidak Dapat Dilakukan</h2>
                <p class="text-sm font-semibold text-slate-700 leading-relaxed">
                    <?= esc($error ?? 'Data verifikasi tidak ditemukan atau tautan sudah tidak berlaku.') ?>
                </p>
            </div>
            
            <p class="text-[11px] text-slate-600 leading-relaxed max-w-xs mx-auto">Periksa kembali alamat atau QR code yang Anda pindai. Jika kendala berlanjut, hubungi pengelola Sistem Identitas Digital.</p>
            
            <div class="pt-4 border-t border-slate-100">
                <a href="<?= site_url('/') ?>" class="w-full btn btn-solid !bg-slate-800 hover:!bg-slate-900 !text-white !py-2.5 rounded-lg flex items-center justify-center gap-2 text-xs font-bold uppercase tracking-wider no-underline">
                    <i class="fas fa-arrow-left text-xs text-white/80" aria-hidden="true"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
        
        <!-- Footer inside card -->
        <div class="bg-slate-50 p-4 border-t border-slate-100 text-center shrink-0">
            <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest">
                &copy; <?= tahunSekarang() ?> Diskominfo-SP Sinjai
            </p>
        </div>
    </main>
</body>

</html>