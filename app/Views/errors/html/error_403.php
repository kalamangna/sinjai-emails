<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <?= view('components/head_meta', [
        'meta_title' => '403 - Akses Ditolak',
        'meta_description' => 'Akses ke halaman ini ditolak atau sesi telah berakhir.',
        'meta_robots' => 'noindex, nofollow',
    ]) ?>
</head>

<body class="bg-slate-50 text-slate-800 antialiased font-sans flex flex-col min-h-screen">
    <main class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white p-6 sm:p-10 md:p-12 rounded-2xl shadow-xl flex flex-col items-center gap-6 max-w-md w-full border border-slate-200 text-center">
            <div class="w-16 h-16 rounded-full bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-600">
                <i class="fas fa-shield-halved text-2xl"></i>
            </div>
            <div class="space-y-2">
                <h1 class="text-xl md:text-2xl font-bold text-slate-800 uppercase tracking-tight">403 - Akses Ditolak</h1>
                <p class="text-xs md:text-sm text-slate-600 leading-relaxed font-medium">
                    <?php if (ENVIRONMENT !== 'production') : ?>
                        <?= nl2br(esc($message ?? 'Akses tidak diizinkan.')) ?>
                    <?php else : ?>
                        Sesi berakhir atau akses tidak diizinkan. Silakan login kembali.
                    <?php endif; ?>
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 w-full mt-2">
                <a href="<?= site_url('login') ?>" class="btn btn-solid w-full justify-center">
                    Masuk Kembali
                </a>
                <a href="<?= site_url('/') ?>" class="btn btn-outline w-full justify-center">
                    Beranda
                </a>
            </div>
        </div>
    </main>
    <footer class="py-6 px-6 text-center">
        <p class="text-[10px] font-bold text-slate-700 uppercase tracking-widest">
            &copy; <?= date('Y') ?> Diskominfo-SP Sinjai
        </p>
    </footer>
</body>

</html>
