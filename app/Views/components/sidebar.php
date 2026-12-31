<aside id="sidebar" class="fixed top-0 left-0 z-50 w-64 h-screen transition-transform bg-slate-800 border-r border-slate-700 flex flex-col lg:translate-x-0 -translate-x-full">
    <!-- Logo Section -->
    <div class="flex items-center h-16 px-6 border-b border-slate-700 flex-shrink-0">
        <a href="<?= site_url('/') ?>" data-sidebar-clear class="flex items-center no-underline">
            <img src="<?= base_url('logo.png') ?>" alt="Logo" class="w-8 h-8 object-contain mr-3">
            <div>
                <span class="block text-xs font-bold tracking-tight text-white leading-none uppercase">sinjai<span class="text-slate-300">emails</span></span>
                <span class="text-[8px] font-bold text-slate-300 uppercase tracking-widest block mt-0.5">identitas digital</span>
            </div>
        </a>
    </div>

    <?php
    // Get full URL including query parameters for strict matching
    $full_url = current_url();
    if (!empty($_SERVER['QUERY_STRING'])) {
        $full_url .= '?' . $_SERVER['QUERY_STRING'];
    }
    $current_clean_url = current_url(); // Base URL without query params

    // Helper to check if a URL is active (matches full URL or clean base path)
    $isActive = function($url) use ($full_url, $current_clean_url) {
        $target = site_url($url);
        return $full_url === $target || $current_clean_url === $target;
    };

    // Determine default active group based on child matches
    $default_active = '';
    if ($isActive('email/pns') || $isActive('email/pppk') || $isActive('email/pppk-pw')) {
        $default_active = 'pegawai';
    } elseif ($isActive('email/pimpinan') || $isActive('email/pimpinan_desa')) {
        $default_active = 'pejabat';
    } elseif (strpos($current_clean_url, site_url('email/unit_kerja')) !== false && strpos($current_clean_url, 'manage') === false) {
        $default_active = 'organisasi';
    } elseif ($isActive('email/eselon') || strpos($current_clean_url, site_url('email/eselon_detail')) !== false) {
        $default_active = 'organisasi';
    } elseif ($isActive('web_opd') || $isActive('web_desa_kelurahan')) {
        $default_active = 'website';
    } elseif ($isActive('batch') || $isActive('batch/update') || $isActive('batch/pk')) {
        $default_active = 'batch';
    } elseif ($isActive('tte-pk/pppk') || $isActive('tte-pk/pppk-pw') || $isActive('tte-pk') || $isActive('tte-bupati') || strpos($current_clean_url, site_url('tte-pk')) !== false || strpos($current_clean_url, site_url('tte-bupati')) !== false) {
        $default_active = 'tte_pk';
    } elseif ($isActive('unit_kerja/manage') || strpos($current_clean_url, site_url('auth/users')) !== false || $isActive('audit-trail')) {
        $default_active = 'master';
    } elseif ($isActive('assistance') || strpos($current_clean_url, site_url('assistance')) !== false || strpos($full_url, site_url('helpdesk/manage')) !== false || strpos($full_url, site_url('helpdesk/admin')) !== false || strpos($full_url, site_url('admin/helpdesk')) !== false) {
        $default_active = 'layanan';
    } elseif ($isActive('api-gateway') || strpos($current_clean_url, site_url('api/docs')) !== false || strpos($current_clean_url, site_url('api/log')) !== false || strpos($current_clean_url, site_url('api-gateway')) !== false || strpos($current_clean_url, site_url('bridge')) !== false || strpos($current_clean_url, site_url('admin/api-gateway-log')) !== false || strpos($current_clean_url, site_url('admin/bridge-log')) !== false || strpos($current_clean_url, site_url('admin/bridge-whitelist')) !== false) {
        $default_active = 'integrasi';
    }
    ?>

    <!-- Navigation Menu -->
    <nav class="flex-grow py-6 px-4 space-y-1 overflow-y-auto custom-scrollbar">
        <!-- Dashboard -->
        <a href="<?= site_url('dashboard') ?>" data-sidebar-clear class="flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('dashboard') ? 'bg-slate-700 text-white shadow-lg shadow-slate-900/20' : 'text-slate-100 hover:bg-slate-700/80 hover:text-white' ?>">
            <div class="w-5 h-5 flex items-center justify-center mr-3 shrink-0">
                <i class="fas fa-th-large <?= $isActive('dashboard') ? 'text-white' : 'text-slate-300' ?>"></i>
            </div>
            Dashboard
        </a>

        <!-- Email -->
        <a href="<?= site_url('email') ?>" data-sidebar-clear class="flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('email') ? 'bg-slate-700 text-white shadow-lg shadow-slate-900/20' : 'text-slate-100 hover:bg-slate-700/80 hover:text-white' ?>">
            <div class="w-5 h-5 flex items-center justify-center mr-3 shrink-0">
                <i class="fas fa-envelope <?= $isActive('email') ? 'text-white' : 'text-slate-300' ?>"></i>
            </div>
            Email
        </a>


        <!-- Pegawai Submenu -->
        <div>
            <button data-sidebar-toggle="pegawai" aria-expanded="<?= $default_active === 'pegawai' ? 'true' : 'false' ?>" class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium text-slate-100 rounded-lg hover:bg-slate-700/80 hover:text-white transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-inset">
                <div class="flex items-center">
                    <div class="w-5 h-5 flex items-center justify-center mr-3 shrink-0">
                        <i class="fas fa-users text-slate-300"></i>
                    </div>
                    <span>Pegawai</span>
                </div>
                <i class="fas fa-chevron-down text-[10px]"></i>
            </button>
            <div id="submenu-pegawai" class="sidebar-submenu mt-1 ml-4 pl-4 border-l border-slate-700 space-y-1">
                <a href="<?= site_url('email/pns') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('email/pns') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                    PNS
                </a>
                <a href="<?= site_url('email/pppk') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('email/pppk') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                    PPPK
                </a>
                <a href="<?= site_url('email/pppk-pw') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('email/pppk-pw') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                    PPPK PW
                </a>
            </div>
        </div>

        <!-- Pejabat Submenu -->
        <div>
            <button data-sidebar-toggle="pejabat" aria-expanded="<?= $default_active === 'pejabat' ? 'true' : 'false' ?>" class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium text-slate-100 rounded-lg hover:bg-slate-700/80 hover:text-white transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-inset">
                <div class="flex items-center">
                    <div class="w-5 h-5 flex items-center justify-center mr-3 shrink-0">
                        <i class="fas fa-user-tie text-slate-300"></i>
                    </div>
                    <span>Pejabat</span>
                </div>
                <i class="fas fa-chevron-down text-[10px]"></i>
            </button>
            <div id="submenu-pejabat" class="sidebar-submenu mt-1 ml-4 pl-4 border-l border-slate-700 space-y-1">
                <a href="<?= site_url('email/pimpinan') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('email/pimpinan') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                    Pimpinan
                </a>
                <a href="<?= site_url('email/pimpinan_desa') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('email/pimpinan_desa') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                    Kepala Desa
                </a>
            </div>
        </div>

        <!-- Organisasi Submenu -->
        <div>
            <button data-sidebar-toggle="organisasi" aria-expanded="<?= $default_active === 'organisasi' ? 'true' : 'false' ?>" class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium text-slate-100 rounded-lg hover:bg-slate-700/80 hover:text-white transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-inset">
                <div class="flex items-center">
                    <div class="w-5 h-5 flex items-center justify-center mr-3 shrink-0">
                        <i class="fas fa-building text-slate-300"></i>
                    </div>
                    <span>Organisasi</span>
                </div>
                <i class="fas fa-chevron-down text-[10px]"></i>
            </button>
            <div id="submenu-organisasi" class="sidebar-submenu mt-1 ml-4 pl-4 border-l border-slate-700 space-y-1">
                <a href="<?= site_url('email/unit_kerja') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('email/unit_kerja') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                    Unit Kerja
                </a>
                <a href="<?= site_url('email/eselon') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('email/eselon') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                    Eselon
                </a>
            </div>
        </div>

        <!-- Batch Submenu -->
        <?php if (in_array(session()->get('role'), ['super_admin', 'admin'])): ?>
            <div>
                <button data-sidebar-toggle="batch" aria-expanded="<?= $default_active === 'batch' ? 'true' : 'false' ?>" class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium text-slate-100 rounded-lg hover:bg-slate-700/80 hover:text-white transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-inset">
                    <div class="flex items-center">
                        <div class="w-5 h-5 flex items-center justify-center mr-3 shrink-0">
                            <i class="fas fa-layer-group text-slate-300"></i>
                        </div>
                        <span>Batch</span>
                    </div>
                    <i class="fas fa-chevron-down text-[10px]"></i>
                </button>
                <div id="submenu-batch" class="sidebar-submenu mt-1 ml-4 pl-4 border-l border-slate-700 space-y-1">
                    <a href="<?= site_url('batch') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('batch') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                        Buat Akun Massal
                    </a>
                    <a href="<?= site_url('batch/update') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('batch/update') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                        Edit Akun Massal
                    </a>
                    <a href="<?= site_url('batch/pk') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('batch/pk') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                        Edit PK Massal
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- TTE PK Submenu -->
        <?php if (session()->get('role') === 'super_admin'): ?>
            <?php
            $totalPendingTtePk = (new \App\Domains\Email\Models\PkModel())
                ->where('tte_status', 'signed_pppk')
                ->where('tte_pegawai_file IS NOT NULL')
                ->where('tte_pegawai_file !=', '')
                ->countAllResults();

            $isPppkActive = ($current_clean_url === site_url('tte-pk/pppk') || $current_clean_url === site_url('tte-bupati/pppk') || $current_clean_url === site_url('tte-pk') || $current_clean_url === site_url('tte-bupati'));
            $isPppkPwActive = ($current_clean_url === site_url('tte-pk/pppk-pw') || $current_clean_url === site_url('tte-bupati/pppk-pw'));
            ?>
            <div>
                <button data-sidebar-toggle="tte_pk" aria-expanded="<?= $default_active === 'tte_pk' ? 'true' : 'false' ?>" class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium text-slate-100 rounded-lg hover:bg-slate-700/80 hover:text-white transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-inset">
                    <div class="flex items-center">
                        <div class="w-5 h-5 flex items-center justify-center mr-3 shrink-0">
                            <i class="fas fa-file-signature text-slate-300"></i>
                        </div>
                        <span>TTE PK</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <?php if ($totalPendingTtePk > 0): ?>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-slate-900 leading-none">
                                <?= $totalPendingTtePk ?>
                            </span>
                        <?php endif; ?>
                        <i class="fas fa-chevron-down text-[10px]"></i>
                    </div>
                </button>
                <div id="submenu-tte_pk" class="sidebar-submenu mt-1 ml-4 pl-4 border-l border-slate-700 space-y-1">
                    <a href="<?= site_url('tte-pk/pppk') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isPppkActive ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                        PK PPPK
                    </a>
                    <a href="<?= site_url('tte-pk/pppk-pw') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isPppkPwActive ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                        PK PPPK PW
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Layanan Submenu -->
        <?php if (in_array(session()->get('role'), ['super_admin', 'admin'])): ?>
            <div>
                <button data-sidebar-toggle="layanan" aria-expanded="<?= $default_active === 'layanan' ? 'true' : 'false' ?>" class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium text-slate-100 rounded-lg hover:bg-slate-700/80 hover:text-white transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-inset">
                    <div class="flex items-center">
                        <div class="w-5 h-5 flex items-center justify-center mr-3 shrink-0">
                            <i class="fas fa-headset text-slate-300"></i>
                        </div>
                        <span>Layanan</span>
                    </div>
                    <i class="fas fa-chevron-down text-[10px]"></i>
                </button>
                <div id="submenu-layanan" class="sidebar-submenu mt-1 ml-4 pl-4 border-l border-slate-700 space-y-1">
                    <a href="<?= site_url('helpdesk/manage') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= (strpos($full_url, site_url('helpdesk/manage')) !== false || strpos($full_url, site_url('helpdesk/admin')) !== false || strpos($full_url, site_url('admin/helpdesk')) !== false) ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                        Helpdesk
                    </a>
                    <?php if (session()->get('role') === 'super_admin'): ?>
                        <a href="<?= site_url('assistance') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('assistance') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                            Log Layanan
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Website Submenu -->
        <div>
            <button data-sidebar-toggle="website" aria-expanded="<?= $default_active === 'website' ? 'true' : 'false' ?>" class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium text-slate-100 rounded-lg hover:bg-slate-700/80 hover:text-white transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-inset">
                <div class="flex items-center">
                    <div class="w-5 h-5 flex items-center justify-center mr-3 shrink-0">
                        <i class="fas fa-globe text-slate-300"></i>
                    </div>
                    <span>Website</span>
                </div>
                <i class="fas fa-chevron-down text-[10px]"></i>
            </button>
            <div id="submenu-website" class="sidebar-submenu mt-1 ml-4 pl-4 border-l border-slate-700 space-y-1">
                <a href="<?= site_url('web_opd') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('web_opd') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                    Website OPD
                </a>
                <a href="<?= site_url('web_desa_kelurahan') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('web_desa_kelurahan') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                    Website Desa dan Kelurahan
                </a>
            </div>
        </div>

        <!-- Integrasi Submenu -->
        <?php if (in_array(session()->get('role'), ['super_admin', 'admin'])): ?>
            <div>
                <button data-sidebar-toggle="integrasi" aria-expanded="<?= $default_active === 'integrasi' ? 'true' : 'false' ?>" class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium text-slate-100 rounded-lg hover:bg-slate-700/80 hover:text-white transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-inset">
                    <div class="flex items-center">
                        <div class="w-5 h-5 flex items-center justify-center mr-3 shrink-0">
                            <i class="fas fa-network-wired text-slate-300"></i>
                        </div>
                        <span>Integrasi</span>
                    </div>
                    <i class="fas fa-chevron-down text-[10px]"></i>
                </button>
                <div id="submenu-integrasi" class="sidebar-submenu mt-1 ml-4 pl-4 border-l border-slate-700 space-y-1">
                    <a href="<?= site_url('api/docs') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= (strpos($full_url, site_url('api/docs')) !== false || (strpos($full_url, site_url('api-gateway')) !== false && strpos($full_url, site_url('api-gateway/log')) === false && strpos($full_url, site_url('api-gateway-log')) === false)) ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                        Panduan API
                    </a>
                    <a href="<?= site_url('api/log') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= (strpos($full_url, site_url('api/log')) !== false || strpos($full_url, site_url('api-gateway/log')) !== false || strpos($full_url, site_url('admin/api-gateway-log')) !== false || strpos($full_url, site_url('api-gateway-log')) !== false) ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                        Log API
                    </a>
                    <a href="<?= site_url('bridge/whitelist') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= (strpos($full_url, site_url('bridge/whitelist')) !== false || strpos($full_url, site_url('admin/bridge-whitelist')) !== false || strpos($full_url, site_url('bridge-whitelist')) !== false) ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                        Whitelist Bridge
                    </a>
                    <a href="<?= site_url('bridge/log') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= (strpos($full_url, site_url('bridge/log')) !== false || strpos($full_url, site_url('admin/bridge-log')) !== false || strpos($full_url, site_url('bridge-log')) !== false) ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                        Log Bridge
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Master Data Submenu -->
        <?php if (session()->get('role') === 'super_admin'): ?>
            <div>
                <button data-sidebar-toggle="master" aria-expanded="<?= $default_active === 'master' ? 'true' : 'false' ?>" class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium text-slate-100 rounded-lg hover:bg-slate-700/80 hover:text-white transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-inset">
                    <div class="flex items-center">
                        <div class="w-5 h-5 flex items-center justify-center mr-3 shrink-0">
                            <i class="fas fa-database text-slate-300"></i>
                        </div>
                        <span>Master Data</span>
                    </div>
                    <i class="fas fa-chevron-down text-[10px]"></i>
                </button>
                <div id="submenu-master" class="sidebar-submenu mt-1 ml-4 pl-4 border-l border-slate-700 space-y-1">
                    <a href="<?= site_url('unit_kerja/manage') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('unit_kerja/manage') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                        Unit Kerja
                    </a>
                    <a href="<?= site_url('auth/users') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('auth/users') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                        User Login
                    </a>
                    <a href="<?= site_url('audit-trail') ?>" class="block px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('audit-trail') ? 'text-white bg-slate-700' : 'text-slate-100 hover:text-white hover:bg-slate-700/80' ?>">
                        Audit Trail
                    </a>
                </div>
            </div>

        <?php endif; ?>

        <!-- Trash -->
        <a href="<?= site_url('email/trash') ?>" data-sidebar-clear class="flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all <?= $isActive('email/trash') ? 'bg-slate-700 text-white shadow-lg shadow-slate-900/20' : 'text-slate-100 hover:bg-slate-700/80 hover:text-white' ?>">
            <div class="w-5 h-5 flex items-center justify-center mr-3 shrink-0">
                <i class="fas fa-trash-alt <?= $isActive('email/trash') ? 'text-white' : 'text-slate-300' ?>"></i>
            </div>
            Kotak Sampah
        </a>
    </nav>
</aside>
