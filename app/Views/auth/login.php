<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="<?= $meta_robots ?? 'noindex, nofollow' ?>">
    <title><?= $title ?? 'Masuk' ?> | Sistem Identitas Digital</title>

    <meta name="description" content="<?= $meta_description ?? 'Sistem Identitas Digital & Sertifikat Elektronik Pemerintah Kabupaten Sinjai' ?>">
    <link rel="canonical" href="<?= current_url() ?>">

    <!-- Meta Tags -->
    <meta property="og:site_name" content="Sistem Identitas Digital Sinjai">
    <meta property="og:title" content="<?= $title ?? 'Masuk' ?> | Sistem Identitas Digital">
    <meta property="og:description" content="<?= $meta_description ?? 'Sistem Identitas Digital & Sertifikat Elektronik Pemerintah Kabupaten Sinjai' ?>">
    <meta property="og:url" content="<?= current_url() ?>">
    <meta property="og:image" content="<?= $meta_image ?? base_url('meta.png') ?>">
    <meta property="og:type" content="<?= $meta_type ?? 'website' ?>">
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $title ?? 'Masuk' ?> | Sistem Identitas Digital">
    <meta name="twitter:description" content="<?= $meta_description ?? 'Sistem Identitas Digital & Sertifikat Elektronik Pemerintah Kabupaten Sinjai' ?>">
    <meta name="twitter:image" content="<?= $meta_image ?? base_url('meta.png') ?>">

    <link rel="icon" type="image/png" href="<?= base_url('logo.png') ?>">

    <!-- Tailwind CSS (Local Build) -->
    <link href="<?= base_url('css/output.css') ?>?v=<?= @filemtime(FCPATH . 'css/output.css') ?: '1' ?>" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-700 antialiased min-h-screen flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-sm">
        <!-- Branding -->
        <div class="text-center mb-6 sm:mb-8">
            <img src="<?= base_url('logo.png') ?>" alt="Logo" class="w-12 h-12 object-contain mx-auto mb-4">
            <h1 class="text-xl font-bold text-slate-800 uppercase tracking-tight">sinjai<span class="text-slate-700">emails</span></h1>
            <p class="text-[10px] font-bold text-slate-700 uppercase tracking-widest mt-1">identitas digital</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white border border-slate-200 rounded-lg p-6 sm:p-8 shadow-sm">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-widest mb-6 border-b border-slate-100 pb-2">Masuk ke Sistem</h2>

            <form action="<?= site_url('auth/attemptLogin') ?>" method="POST" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label for="username" class="block text-xs font-medium text-slate-700 mb-1 uppercase tracking-wider">Username</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-700">
                            <i class="fas fa-user text-xs"></i>
                        </span>
                        <input type="text" name="username" id="username" value="<?= old('username') ?>" required autofocus
                            class="block w-full h-10 pl-9 pr-3 py-2 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-700 focus:border-slate-700 text-sm font-medium text-slate-800 placeholder-slate-400 placeholder:font-normal transition-all"
                            placeholder="admin">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-slate-700 mb-1 uppercase tracking-wider">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-700">
                            <i class="fas fa-lock text-xs"></i>
                        </span>
                        <input type="password" name="password" id="password" required
                            class="block w-full h-10 pl-9 pr-3 py-2 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-700 focus:border-slate-700 text-sm font-medium text-slate-800 placeholder-slate-400 placeholder:font-normal transition-all"
                            placeholder="••••••••">
                    </div>
                </div>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="flash-message bg-white border border-slate-200 border-l-4 border-l-red-600 px-4 py-2.5 rounded-lg flex items-center justify-between text-xs font-medium text-red-700 shadow-xs" role="alert">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-exclamation-circle text-red-600 shrink-0"></i>
                            <span><?= session()->getFlashdata('error') ?></span>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-700 transition-colors focus:outline-none cursor-pointer p-0.5" aria-label="Tutup">
                            <i class="fas fa-times text-xs"></i>
                        </button>
                    </div>
                <?php endif; ?>

                <div class="pt-2">
                    <button type="submit" id="btn-login" class="w-full btn btn-solid py-2.5">
                        <span>Masuk</span> <i class="fas fa-sign-in-alt ml-2 text-white/80"></i>
                    </button>
                </div>
            </form>

            <div class="mt-5 pt-3.5 border-t border-slate-100 text-center space-y-2">
                <div>
                    <a href="<?= site_url('portal-pk') ?>" class="text-xs font-semibold text-slate-700 hover:text-slate-900 transition-colors inline-flex items-center gap-1.5">
                        <i class="fas fa-file-signature text-slate-500"></i>
                        <span>Portal TTE PK &rarr;</span>
                    </a>
                </div>
                <div>
                    <a href="<?= site_url('/') ?>" class="inline-flex items-center gap-1.5 text-[10px] font-bold text-slate-400 hover:text-slate-700 transition-colors uppercase tracking-widest">
                        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>

        <p class="text-center text-[10px] font-bold text-slate-700 uppercase tracking-widest mt-8">
            &copy; <?= tahunSekarang() ?> DISKOMINFO-SP SINJAI
        </p>
    </div>

    <script>
        // Bersihkan data inaktivitas dari sesi sebelumnya agar tidak memicu auto-logout palsu saat login kembali
        try {
            localStorage.removeItem('sinjai_last_active');
        } catch (e) {}

        // Reload otomatis jika halaman dipulihkan dari bfcache browser
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                window.location.reload();
            }
        });

        // Pencegahan klik ganda saat submit formulir login
        const loginForm = document.querySelector('form');
        const loginBtn = document.getElementById('btn-login');
        if (loginForm && loginBtn) {
            loginForm.addEventListener('submit', () => {
                loginBtn.disabled = true;
                loginBtn.classList.add('opacity-75', 'cursor-not-allowed');
                loginBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin mr-2"></i> Memproses...';
            });
        }

        // Flash Message Auto Close
        document.addEventListener('DOMContentLoaded', () => {
            const flashMessages = document.querySelectorAll('.flash-message');
            flashMessages.forEach(msg => {
                setTimeout(() => msg.remove(), 5000);
            });
        });
    </script>
</body>

</html>