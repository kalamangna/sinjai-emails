<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <?= view('components/head_meta', [
        'meta_title' => '400 - Permintaan Tidak Valid',
        'meta_description' => 'Permintaan tidak dapat diproses oleh server.',
        'meta_robots' => 'noindex, nofollow',
    ]) ?>
</head>

<body class="bg-slate-50 text-slate-800 antialiased font-sans flex flex-col min-h-screen">
    <main class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white p-6 sm:p-12 rounded-2xl shadow-2xl flex flex-col items-center gap-6 max-w-md w-full border border-slate-200 text-center">
            <div class="w-16 h-16 rounded-full bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-700">
                <i class="fas fa-exclamation-circle text-3xl" aria-hidden="true"></i>
            </div>
            <div class="space-y-1">
                <h1 class="text-xl sm:text-2xl font-bold text-slate-800 uppercase tracking-tight">400 - Permintaan Tidak Valid</h1>
                <p class="text-sm text-slate-600">
                    <?php if (ENVIRONMENT !== 'production') : ?>
                        <?= nl2br(esc($message)) ?>
                    <?php else : ?>
                        Permintaan tidak dapat diproses. Periksa kembali tautan atau data yang dikirim.
                    <?php endif; ?>
                </p>
            </div>
            <a href="/" class="btn btn-outline no-underline mt-4">
                <i class="fas fa-arrow-left mr-2" aria-hidden="true"></i> Kembali ke Beranda
            </a>
        </div>
    </main>
    <footer class="py-6 px-6 text-center">
        <p class="text-[10px] font-bold text-slate-700 uppercase tracking-widest">
            &copy; <?= date('Y') ?> Diskominfo-SP Sinjai
        </p>
    </footer>
</body>

</html>
