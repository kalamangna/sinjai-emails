<!DOCTYPE html>
<html lang="id">

<head>
<?= view('components/head_meta', [
    'meta_title'       => $title ?? 'Masuk',
    'meta_description' => $meta_description ?? 'Sistem Identitas Digital & Sertifikat Elektronik Pemerintah Kabupaten Sinjai',
    'meta_robots'      => $meta_robots ?? 'noindex, nofollow',
    'meta_image'       => $meta_image ?? null,
    'meta_type'        => $meta_type ?? 'website',
], ['saveData' => false]) ?>
</head>

<body class="font-sans bg-slate-50 text-slate-700 antialiased min-h-screen flex items-center justify-center p-4 sm:p-6">
    <main class="w-full max-w-sm">
        <!-- Branding -->
        <div class="text-center mb-6 sm:mb-8">
            <img src="<?= base_url('logo.png') ?>" alt="Logo" class="w-12 h-12 object-contain mx-auto mb-4">
            <h1 class="text-xl font-bold text-slate-800 uppercase tracking-tight">sinjai<span class="text-slate-700">emails</span></h1>
            <p class="text-[10px] font-bold text-slate-700 uppercase tracking-widest mt-1">identitas digital</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white border border-slate-200 rounded-lg p-6 sm:p-8 shadow-sm">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-widest mb-6 border-b border-slate-100 pb-2">Akses Admin</h2>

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
                            placeholder="Masukkan username">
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
                    <div class="flash-message bg-red-50 border border-red-200 px-4 py-2.5 rounded-lg flex items-center justify-between text-xs font-medium text-red-700 shadow-sm" role="alert">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-exclamation-circle text-red-600 shrink-0"></i>
                            <span><?= session()->getFlashdata('error') ?></span>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-800 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400 rounded cursor-pointer p-1.5 -m-1" aria-label="Tutup">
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
                        <span>Portal TTE Perjanjian Kerja (PPPK) &rarr;</span>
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
    </main>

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
                loginBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin mr-2" aria-hidden="true"></i> Memeriksa akun...';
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