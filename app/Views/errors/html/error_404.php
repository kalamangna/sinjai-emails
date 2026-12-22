<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
<?= view('components/head_meta', [
    'meta_title'       => '404 - Halaman Tidak Ditemukan',
    'meta_description' => 'Portal Manajemen Identitas Digital & Sertifikat Elektronik Pemerintah Kabupaten Sinjai',
    'meta_robots'      => 'noindex, nofollow',
], ['saveData' => false]) ?>
</head>

<body class="font-sans bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">
    <main class="flex-grow flex items-center justify-center p-4">
        <div class="bg-white p-12 rounded-2xl shadow-2xl flex flex-col items-center gap-6 max-w-md w-full border border-slate-200 text-center">
            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-700">
                <i class="fas fa-question-circle text-3xl"></i>
            </div>
            <div class="space-y-1">
                <h1 class="text-2xl font-bold text-slate-800 uppercase tracking-tight">Halaman Tidak Ditemukan</h1>
                <p class="text-sm text-slate-600">
                    <?php if (ENVIRONMENT !== 'production') : ?>
                        <?= nl2br(esc($message)) ?>
                    <?php else : ?>
                        Alamat yang Anda tuju tidak tersedia. Periksa kembali tautan atau kembali ke beranda.
                    <?php endif; ?>
                </p>
            </div>
            <a href="/" class="btn btn-outline no-underline mt-4">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Beranda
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
