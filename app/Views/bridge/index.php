<!DOCTYPE html>
<html lang="id">
<head>
    <?= view('components/head_meta', [
        'meta_title' => $title ?? 'Bridge TTE',
        'meta_description' => 'Layanan Bridge Tanda Tangan Elektronik Pemerintah Kabupaten Sinjai.',
        'meta_robots' => 'noindex, nofollow',
    ]) ?>
</head>
<body class="bg-slate-50 text-slate-700 antialiased font-sans min-h-screen flex items-center justify-center p-4">
    <main class="bg-white border border-slate-200 rounded-lg p-6 max-w-xs w-full shadow-sm text-center">
        <img src="<?= esc($logoUrl) ?>" alt="Logo Kabupaten Sinjai" class="w-12 h-12 object-contain mx-auto mb-3">
        <h1 class="text-sm font-bold uppercase tracking-wider text-slate-800 mb-4"><?= esc($title ?? 'Bridge TTE') ?></h1>
        <a href="<?= esc($docsUrl) ?>" class="w-full h-10 btn btn-outline">
            Panduan Integrasi
        </a>
    </main>
</body>
</html>
