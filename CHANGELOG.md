# Riwayat Perubahan — Sistem Identitas Digital Sinjai

Semua perubahan penting pada proyek ini dicatat di berkas ini.
Format mengacu pada [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

# [1 Januari 2027] — Audit Log Admin, Adapt/Clarify Lanjutan, dan Polish Kontras

### Ditambahkan
- Pencatatan `log_audit()` pada `CREATE`, `UPDATE`, dan `DELETE` user admin di [`UserManagementController.php`](app/Domains/Auth/Controllers/UserManagementController.php) (tanpa mencatat password asli), operasi whitelist bridge di [`BridgeWhitelistController.php`](app/Domains/Bridge/Controllers/BridgeWhitelistController.php), serta `FORCE_DELETE` hapus permanen akun langsung di [`EmailController.php`](app/Domains/Email/Controllers/EmailController.php).

### Diubah
- Menumpuk 4 grid `grid-cols-2` menjadi `grid-cols-1 sm:grid-cols-2` di [`detail.php`](app/Views/email/detail.php) dan peran khusus di [`edit_profile.php`](app/Views/email/edit_profile.php) (plus `px-5 sm:px-8` dan `aria-label` select `pimpinan`/`pimpinan_desa`).
- Menambahkan `viewport-fit=cover` pada [`head_meta.php`](app/Views/components/head_meta.php), `flex-wrap` pada footer [`modal.php`](app/Views/components/modal.php), `tabular-nums` pada angka KPI [`card_metric.php`](app/Views/components/card_metric.php), serta memperbesar target sentuh tombol tutup/reveal di [`login.php`](app/Views/auth/login.php), [`portal_pk_login.php`](app/Views/auth/portal_pk_login.php), [`portal_pk_dashboard.php`](app/Views/email/portal_pk_dashboard.php), dan [`api/index.php`](app/Views/api/index.php).
- Menyeragamkan tombol `Export PDF` menjadi `Ekspor PDF` pada [`web_desa_kelurahan/index.php`](app/Views/web_desa_kelurahan/index.php), [`web_opd/index.php`](app/Views/web_opd/index.php), [`assistance/index.php`](app/Views/assistance/index.php), [`pimpinan.php`](app/Views/email/pimpinan.php), dan [`pimpinan_desa.php`](app/Views/email/pimpinan_desa.php); meringkas konfirmasi hapus riwayat di [`history.php`](app/Views/email/exports/history.php); serta menyelaraskan pesan error/komentar header di [`unit-kerja-batch.js`](public/js/unit-kerja-batch.js), [`session-timeout.js`](public/js/session-timeout.js), dan [`utils.js`](public/js/utils.js).

### Diperbaiki
- Mengganti kelas Tailwind v4 tidak aktif (`shadow-xs` ke `shadow-sm`) di [`login.php`](app/Views/auth/login.php), [`portal_pk_login.php`](app/Views/auth/portal_pk_login.php), [`portal_pk_dashboard.php`](app/Views/email/portal_pk_dashboard.php), dan [`history.php`](app/Views/email/exports/history.php), lalu mengompilasi ulang [`output.css`](public/css/output.css).
- Menyelaraskan kontras `amber` ke `text-amber-800` pada latar `bg-amber-50` di 10 view (serta `text-amber-700` di [`create.php`](app/Views/email/create.php) dan [`tte_bupati.php`](app/Views/email/tte_bupati.php)), dan menaikkan 40 `<label>` filter dari `text-slate-400` ke `text-slate-500` di 14 view daftar.
- Menambahkan `aria-label="Hapus Tiket"` pada tombol hapus di [`admin_index.php`](app/Views/helpdesk/admin_index.php).

# [1 Januari 2027] — Perluasan Notifikasi Telegram, Dokumentasi Produk/Desain, dan Perbaikan Audit UI

### Ditambahkan
- Notifikasi Telegram tiket publik baru (`TIKET HELPDESK BARU`) lengkap dengan no. tiket, data pemohon, layanan, keperluan, dan tautan detail pada [`HelpdeskPublicController.php`](app/Domains/Helpdesk/Controllers/HelpdeskPublicController.php).
- Notifikasi Telegram aksi sensitif dan keamanan: `KOSONGKAN MAILBOX` (saat ubah password dengan pembersihan storage) dan `TUKAR DATA AKUN` di [`EmailController.php`](app/Domains/Email/Controllers/EmailController.php), `TAMBAH`/`UBAH`/`HAPUS USER ADMIN` di [`UserManagementController.php`](app/Domains/Auth/Controllers/UserManagementController.php) (tanpa mengirim password asli), serta `TAMBAH`/`UBAH`/`AKTIFKAN`/`NONAKTIFKAN`/`HAPUS WHITELIST BRIDGE` di [`BridgeWhitelistController.php`](app/Domains/Bridge/Controllers/BridgeWhitelistController.php).
- Dokumentasi [`PRODUCT.md`](PRODUCT.md), [`DESIGN.md`](DESIGN.md), dan sidecar [`.impeccable/design.json`](.impeccable/design.json) sebagai acuan sistem desain "The Civic Ledger".

### Diubah
- Menampilkan seluruh OPD pada laporan `TTE Pegawai Expired` saat sinkronisasi `BULANAN`/`PENUH` (split per 40 OPD), seluruh akun pada laporan `KUOTA EMAIL (>90%)` (split per 10 akun), dan seluruh website pada `DOMAIN EXPIRED (<30 HARI)` (split per 15 website) melalui `$extraMessages` di [`AlertService.php`](app/Shared/Services/AlertService.php) dan [`QueueWorker.php`](app/Commands/QueueWorker.php).
- Menampilkan seluruh akun terhapus permanen pada `BERSIHKAN KOTAK SAMPAH` (split per 35 akun) dengan escape HTML di [`SyncAllCommand.php`](app/Commands/SyncAllCommand.php).
- Meringkas dan mengaktifkan seluruh teks notifikasi Telegram di 11 berkas controller, service, dan command (hapus em dash, ubah label `Dieksekusi oleh` menjadi `Admin`, ubah judul pasif ke bentuk aktif, serta escape pesan error antrean di [`QueueWorker.php`](app/Commands/QueueWorker.php)).
- Mengubah warna `::selection`, `caret-color`, `text-underline-offset`, dan menaikkan `.btn-xs` dari `text-[9px]` ke `text-[10px]` pada [`input.css`](public/css/input.css) lalu mengompilasi ulang [`output.css`](public/css/output.css).

### Diperbaiki
- Menambahkan `rel="noopener noreferrer"` pada 11 tautan `target="_blank"`, `focus-visible:ring-*` pada 9 toggle [`sidebar.php`](app/Views/components/sidebar.php) dan tombol kontrol lain, `aria-label` pada 13 input pencarian serta tombol ikon, tautan `<label for>` di [`bridge/whitelist.php`](app/Views/bridge/whitelist.php) dan [`email/edit_pk.php`](app/Views/email/edit_pk.php), serta `alt` pada QR template PDF.
- Memperbaiki kontras badge `warning` (`text-amber-500` ke `text-amber-800`) dan `info` (`text-slate-700` ke `text-blue-800`) di [`badge.php`](app/Views/components/badge.php), [`card_metric.php`](app/Views/components/card_metric.php), dan 6 view daftar; menyamakan radius kartu `Total Email` di [`unit_kerja_detail.php`](app/Views/email/unit_kerja_detail.php).
- Memperbaiki dropdown hover-only (`Export`/`Ekspor`, `Batch PK`, `Sync`) dengan `group-focus-within` di [`pimpinan.php`](app/Views/email/pimpinan.php) dan [`unit_kerja_detail.php`](app/Views/email/unit_kerja_detail.php), serta menyesuaikan padding mobile `p-5 sm:p-8` / `p-6 sm:p-12` pada 8 view formulir/error/verifikasi.
- Menambahkan `esc(..., 'js')` pada inline handler di [`modal.php`](app/Views/components/modal.php), [`api/index.php`](app/Views/api/index.php), dan [`email/exports/history.php`](app/Views/email/exports/history.php); memigrasikan [`error_400.php`](app/Views/errors/html/error_400.php), [`error_403.php`](app/Views/errors/html/error_403.php), [`bridge/index.php`](app/Views/bridge/index.php), dan [`bridge/panduan.php`](app/Views/bridge/panduan.php) ke [`head_meta.php`](app/Views/components/head_meta.php).
- Mengunci versi dan menambahkan SRI SHA-384 pada CDN `apexcharts@8.10.2`, `choices.js@11.2.4`, dan `flowbite@2.5.2` di [`layouts/main.php`](app/Views/layouts/main.php), [`home/index.php`](app/Views/home/index.php), [`web_desa_kelurahan/index.php`](app/Views/web_desa_kelurahan/index.php), [`web_opd/index.php`](app/Views/web_opd/index.php), [`email/unit_kerja_detail.php`](app/Views/email/unit_kerja_detail.php), [`helpdesk/public_form.php`](app/Views/helpdesk/public_form.php), dan [`email/portal_pk_dashboard.php`](app/Views/email/portal_pk_dashboard.php).
- Mengganti seluruh teks kosong generik `"Data tidak ditemukan"` dan `placeholder="Cari..."` dengan label spesifik, serta menyelaraskan istilah `Ekspor`, `Perbarui Status`, `Perbarui PK`, dan `Detail Galat Ekspor`.

# [22 Desember 2026] — Perbaikan Responsivitas Mobile dan Tablet, serta Normalisasi Gelar Ak.

- **Perbaikan**: Menambahkan pemetaan `'ak' => 'Ak.'` pada `EmailService::normalizeGelarToken()` ([`EmailService.php`](app/Domains/Email/Services/EmailService.php)) agar gelar Akuntan memiliki titik akhir (contoh: `IFA MULYANA, SE, Ak.M.Si` menjadi `S.E., Ak., M.Si.`).
- **Perbaikan**: Memperbaiki responsivitas mobile (`360px–430px`) dan mengganti seluruh kelas warna Tailwind tidak valid (`slate-850`, `slate-650`, `amber-550`, `amber-450`, `emerald-450`): menumpuk baris di [`verify.php`](app/Views/email/verify.php) dengan `break-all`/`break-words`, mengubah kartu statistik `grid-cols-3` menjadi `grid-cols-1 sm:grid-cols-3` di [`pimpinan.php`](app/Views/email/pimpinan.php), [`pimpinan_desa.php`](app/Views/email/pimpinan_desa.php), dan [`unit_kerja_detail.php`](app/Views/email/unit_kerja_detail.php), melonggarkan `min-w-[240px]` di [`eselon_detail.php`](app/Views/email/eselon_detail.php), memperbaiki warna tombol `Buat Laporan Baru` dan `break-words` di [`public_success.php`](app/Views/helpdesk/public_success.php), [`verify_pdf.php`](app/Views/email/verify_pdf.php), dan [`admin_detail.php`](app/Views/helpdesk/admin_detail.php), memperbesar target sentuh salin NIK/NIP, `flex-wrap` tombol QR, serta `w-full sm:w-auto` tombol aksi di [`detail.php`](app/Views/email/detail.php), memperbesar tombol tutup di [`modal.php`](app/Views/components/modal.php), menampilkan label `Layar Penuh` di mobile pada [`portal_pk_dashboard.php`](app/Views/email/portal_pk_dashboard.php), serta merapikan padding kartu pada [`error_404.php`](app/Views/errors/html/error_404.php), [`error_403.php`](app/Views/errors/html/error_403.php), [`change_password.php`](app/Views/auth/change_password.php), [`edit_password.php`](app/Views/email/edit_password.php), [`assistance/form.php`](app/Views/assistance/form.php), [`web_opd/form.php`](app/Views/web_opd/form.php), dan [`web_desa_kelurahan/form.php`](app/Views/web_desa_kelurahan/form.php).
- **Perbaikan**: Memperbaiki responsivitas tablet (`768px` dan `1024px`): memecah bilah filter yang terjepit di `md:col-span-2` pada [`bridge/log.php`](app/Views/bridge/log.php), [`api/log.php`](app/Views/api/log.php), [`assistance/index.php`](app/Views/assistance/index.php), [`bridge/whitelist.php`](app/Views/bridge/whitelist.php), dan [`unit_kerja/manage.php`](app/Views/unit_kerja/manage.php); memindahkan grid grafik donat dan 4 kartu metrik ke breakpoint `xl` pada [`home/index.php`](app/Views/home/index.php), [`unit_kerja_detail.php`](app/Views/email/unit_kerja_detail.php), [`bridge/whitelist.php`](app/Views/bridge/whitelist.php), [`bridge/log.php`](app/Views/bridge/log.php), dan [`api/log.php`](app/Views/api/log.php); serta menyesuaikan grid profil di [`detail.php`](app/Views/email/detail.php) menjadi `lg:grid-cols-1 xl:grid-cols-2`.

# [22 Desember 2026] — Penulisan Aktif dan Ringkas pada 34 Halaman

- **Perbaikan**: Menghapus kalimat pasif, kata pengisi, kontras biner, dan label berbahasa Inggris pada 8 halaman publik ([`landing.php`](app/Views/home/landing.php), [`verify.php`](app/Views/email/verify.php), [`error.php`](app/Views/email/error.php), [`verify_pdf.php`](app/Views/email/verify_pdf.php), [`public_form.php`](app/Views/helpdesk/public_form.php), [`public_success.php`](app/Views/helpdesk/public_success.php), [`error_404.php`](app/Views/errors/html/error_404.php), dan [`login.php`](app/Views/auth/login.php)).
- **Perbaikan**: Meringkas teks dan memperjelas dialog konfirmasi (menyebut username, alamat email, nama unit kerja, atau nomor tiket beserta dampak permanen) di 26 halaman admin: [`user_index.php`](app/Views/auth/user_index.php), [`swap_data.php`](app/Views/email/swap_data.php), [`portal_pk_dashboard.php`](app/Views/email/portal_pk_dashboard.php), [`edit_password.php`](app/Views/email/edit_password.php), [`create.php`](app/Views/email/create.php), [`home/index.php`](app/Views/home/index.php), [`email/index.php`](app/Views/email/index.php), [`pimpinan.php`](app/Views/email/pimpinan.php), [`pimpinan_desa.php`](app/Views/email/pimpinan_desa.php), [`unit_kerja_detail.php`](app/Views/email/unit_kerja_detail.php), [`eselon_detail.php`](app/Views/email/eselon_detail.php), [`eselon_list.php`](app/Views/email/eselon_list.php), [`history.php`](app/Views/email/exports/history.php), [`tte_bupati.php`](app/Views/email/tte_bupati.php), [`batch/update.php`](app/Views/batch/update.php), [`batch/pk.php`](app/Views/batch/pk.php), [`unit_kerja/manage.php`](app/Views/unit_kerja/manage.php), [`unit_kerja/batch_create.php`](app/Views/unit_kerja/batch_create.php), [`helpdesk/admin_index.php`](app/Views/helpdesk/admin_index.php), [`helpdesk/admin_detail.php`](app/Views/helpdesk/admin_detail.php), [`assistance/index.php`](app/Views/assistance/index.php), [`api/index.php`](app/Views/api/index.php), [`api/log.php`](app/Views/api/log.php), [`bridge/log.php`](app/Views/bridge/log.php), [`bridge/whitelist.php`](app/Views/bridge/whitelist.php), dan [`web_desa_kelurahan/index.php`](app/Views/web_desa_kelurahan/index.php).
- **Perbaikan**: Menambahkan escape `esc($item['domain'], 'js')` pada konfirmasi hapus domain di [`whitelist.php`](app/Views/bridge/whitelist.php) dan menyamakan istilah `Log Layanan` pada [`admin_detail.php`](app/Views/helpdesk/admin_detail.php).

# [22 Desember 2026] — Penyempurnaan Teks Antarmuka, Validasi PDF, & Standarisasi Metadata

- **Perbaikan**: Menyempurnakan kejelasan teks antarmuka, label aksi, *empty state*, dan dialog konfirmasi pada [`landing.php`](app/Views/home/landing.php), [`error.php`](app/Views/email/error.php), [`verify_pdf.php`](app/Views/email/verify_pdf.php), [`public_form.php`](app/Views/helpdesk/public_form.php), [`public_success.php`](app/Views/helpdesk/public_success.php), [`login.php`](app/Views/auth/login.php), [`portal_pk_login.php`](app/Views/auth/portal_pk_login.php), [`portal_pk_dashboard.php`](app/Views/email/portal_pk_dashboard.php), [`error_404.php`](app/Views/errors/html/error_404.php), [`detail.php`](app/Views/email/detail.php), [`edit_password.php`](app/Views/email/edit_password.php), [`change_password.php`](app/Views/auth/change_password.php), [`trash.php`](app/Views/email/trash.php), [`sync-helper.js`](public/js/sync-helper.js), [`batch.js`](public/js/batch.js), dan [`unit-kerja-batch.js`](public/js/unit-kerja-batch.js) — termasuk mencantumkan alamat akun dan konsekuensi nyata pada konfirmasi penghapusan/penangguhan permanen serta opsi pembersihan penyimpanan email.
- **Perbaikan**: Menyelaraskan pesan respons JSON dan exception berbahasa Inggris ke Bahasa Indonesia di [`UserController.php`](app/Domains/Auth/Controllers/UserController.php), [`BsreController.php`](app/Domains/Email/Controllers/BsreController.php), [`BatchController.php`](app/Domains/Batch/Controllers/BatchController.php), [`EmailBatchService.php`](app/Domains/Batch/Services/EmailBatchService.php), [`EmailService.php`](app/Domains/Email/Services/EmailService.php), [`WebDesaKelurahanController.php`](app/Domains/Website/Controllers/WebDesaKelurahanController.php), dan [`UnitKerjaController.php`](app/Domains/UnitKerja/Controllers/UnitKerjaController.php).
- **Perbaikan**: Menambahkan penegakan batas ukuran PDF `10 MB` di sisi klien ([`verify_pdf.php`](app/Views/email/verify_pdf.php)) maupun server ([`BsreController::verifyPdf()`](app/Domains/Email/Controllers/BsreController.php), termasuk penanganan `UPLOAD_ERR_INI_SIZE` dan HTTP `413`).
- **Perbaikan**: Menerapkan komponen metadata bersama [`head_meta.php`](app/Views/components/head_meta.php), kelas `font-sans`, dan landmark `<main>` pada [`login.php`](app/Views/auth/login.php), [`portal_pk_login.php`](app/Views/auth/portal_pk_login.php), [`portal_pk_dashboard.php`](app/Views/email/portal_pk_dashboard.php), [`public_form.php`](app/Views/helpdesk/public_form.php), [`public_success.php`](app/Views/helpdesk/public_success.php), dan [`error_404.php`](app/Views/errors/html/error_404.php); menghapus aksen `border-l-4` pada [`login.php`](app/Views/auth/login.php), [`portal_pk_login.php`](app/Views/auth/portal_pk_login.php), dan [`edit_password.php`](app/Views/email/edit_password.php); memperbaiki kontras pesan peringatan pada [`edit_password.php`](app/Views/email/edit_password.php); serta menyelaraskan warna banner informasi di [`public_form.php`](app/Views/helpdesk/public_form.php) ke palet `slate`.

# [22 Desember 2026] — Audit & Perbaikan Aksesibilitas, Metadata, dan Performa UI

- **Fitur & Perombakan**: Mengekstrak partial metadata bersama [`head_meta.php`](app/Views/components/head_meta.php) (termasuk `esc()` pada seluruh nilai dinamis, `theme-color`, `apple-touch-icon`, `og:locale`, dimensi `og:image`, kartu Twitter, serta SRI `sha512` pada Font Awesome CDN) dan menerapkannya pada [`verify.php`](app/Views/email/verify.php), [`error.php`](app/Views/email/error.php), [`landing.php`](app/Views/home/landing.php), [`verify_pdf.php`](app/Views/email/verify_pdf.php), dan [`main.php`](app/Views/layouts/main.php).
- **Perbaikan**: Memperbaiki aksesibilitas dan semantik UI pada [`verify.php`](app/Views/email/verify.php), [`error.php`](app/Views/email/error.php), [`verify_pdf.php`](app/Views/email/verify_pdf.php), [`detail.php`](app/Views/email/detail.php), dan [`main.php`](app/Views/layouts/main.php): mengganti wrapper utama ke `<main>`, menambahkan `focus-visible:ring` pada tombol modal/toast/dropdown/aksi, menambahkan `aria-label` dan `aria-hidden="true"` pada kontrol/ikon, menambahkan `aria-busy` saat unduh QR/spesimen, menambahkan `rel="noopener noreferrer"` pada tautan Webmail, memperbaiki kontras label/badge status, serta memperbaiki kelas Tailwind tidak valid di [`error.php`](app/Views/email/error.php).
- **Perbaikan**: Menambahkan `@media (prefers-reduced-motion: reduce)` dan memperbesar target sentuh mobile `.btn-xs` di [`input.css`](public/css/input.css), menghapus transisi properti layout (`height`, `margin-left`) di [`main.php`](app/Views/layouts/main.php), mendaftarkan `fontFamily.sans` pada [`tailwind.config.js`](tailwind.config.js) serta mengganti blok inline `body { font-family: 'Inter' }` dengan kelas `font-sans`, dan mengganti `src=""` kosong pada gambar QR di [`detail.php`](app/Views/email/detail.php).
- **Perbaikan**: Menetapkan `meta_robots => 'index, follow'` dan deskripsi khusus pada halaman publik verifikasi PDF di [`BsreController::publicVerify()`](app/Domains/Email/Controllers/BsreController.php).

# [18 Desember 2026] — Penyempurnaan Normalisasi Gelar & Skeleton Sync Pegawai

- **Perbaikan**: Memperbaiki format penulisan jabatan pada spesimen TTE di [`detail.php`](app/Views/email/detail.php) melalui `formatJabatanTitleCase()` agar kata hubung (`dan`, `di`, `pada`, dll.) tetap huruf kecil serta singkatan instansi (`UPTD`, `RSUD`, `TU`, `SD`, `SMP`, dll.) dan angka Romawi tetap huruf kapital.
- **Fitur**: Menambahkan baris `NIP. {nip}` di bawah nama lengkap pada generator spesimen TTE di [`detail.php`](app/Views/email/detail.php) apabila akun memiliki NIP.
- **Perbaikan**: Menambahkan pemisahan otomatis dua gelar yang digabung titik/spasi tanpa koma (contoh: `ST.M.Ikom.` → `S.T., M.I.Kom.`) serta pemetaan `S.I.Kom.` dan `M.I.Kom.` pada [`EmailService.php`](app/Domains/Email/Services/EmailService.php).
- **Perbaikan**: Menambahkan *skeleton loading* dan pembaruan nilai otomatis untuk `Gelar Depan` dan `Gelar Belakang` saat sinkronisasi pegawai di [`detail.php`](app/Views/email/detail.php) dan [`sync-helper.js`](public/js/sync-helper.js).

# [17 Desember 2026] — Penampilan Gelar pada Halaman Verifikasi Publik

- **Fitur**: Menambahkan normalisasi dan sinkronisasi gelar depan serta gelar belakang dari field `nama` API SIMPEG (`parseAndNormalizeGelar()`, `normalizeGelar()`, dan `normalizeGelarToken()`) pada [`EmailService.php`](app/Domains/Email/Services/EmailService.php), dengan perlindungan agar hanya mengisi kolom yang masih kosong sehingga edit manual tidak tertimpa.
- **Fitur**: Menambahkan migrasi [`2026-12-17-113800_NormalizeGelarInEmails.php`](app/Database/Migrations/2026-12-17-113800_NormalizeGelarInEmails.php) untuk menormalkan data `gelar_depan` dan `gelar_belakang` yang sudah ada di tabel `emails`.
- **Perbaikan**: Menampilkan gelar depan (`gelar_depan`) dan gelar belakang (`gelar_belakang`) pada baris Nama di halaman verifikasi publik ([`verify.php`](app/Views/email/verify.php)) serta menghapus kelas `uppercase` pada elemen nama agar format penulisan gelar tetap sesuai aslinya.

# [16 Desember 2026] — Standarisasi Dokumentasi

- **Dokumentasi**: **Standarisasi Dokumentasi (`README.md`)**: Menyelaraskan struktur `README.md` menjadi empat bagian baku yaitu `Fitur Utama`, `Prasyarat Sistem`, `Langkah Instalasi`, dan `Perintah Operasional Utama`.

# [16 Desember 2026] — Token Acak Verifikasi Publik & Halaman Verifikasi Khusus Plt

- **Perbaikan**: Memperkecil ukuran tombol unduh QR dan spesimen menjadi `btn-xs` sejajar horizontal serta menambahkan border sudut membulat (`#334155`) pada hasil unduhan QR Code di [`detail.php`](app/Views/email/detail.php).
- **Fitur**: Menambahkan tombol unduh QR Code saja (`Unduh QR PNG`, atau terpisah `Unduh QR Definitif` dan `Unduh QR Plt` bila memiliki Plt) berukuran `600x600` px berlogo Pemkab dengan `ecc=H` pada [`detail.php`](app/Views/email/detail.php).
- **Perbaikan**: Menyesuaikan kanvas spesimen TTE pada [`detail.php`](app/Views/email/detail.php) ke rasio `3.21:1` (`450x140`, output 3x `1350x420` px) dengan margin luar `6px` di sekeliling border agar keempat sisi border masuk utuh ke dalam *cropper* BeSign/SRIKANDI.
- **Perbaikan**: Menyesuaikan rasio minimum spesimen TTE pada [`detail.php`](app/Views/email/detail.php) menjadi `2.8:1` (`420x150`, output 3x `1260x450` px) agar seluruh border masuk utuh ke dalam *cropper* BeSign/SRIKANDI tanpa terpotong.
- **Perbaikan**: Menyesuaikan tinggi QR Code dan kartu spesimen TTE pada [`detail.php`](app/Views/email/detail.php) secara dinamis mengikuti tinggi blok teks (lebar `480`, skala 3x), serta menghapus batas 2 baris agar jabatan panjang terbungkus rapi tanpa terpotong.
- **Perbaikan**: Memperpendek lebar kanvas spesimen TTE pada [`detail.php`](app/Views/email/detail.php) menjadi `600x220` (output `1800x660` px), mengaktifkan koreksi galat tinggi (`ecc=H`) pada QR Code, serta memperkecil *badge* logo tengah menjadi `34px` agar spesimen mudah dipindai.
- **Perbaikan**: Meningkatkan resolusi generator spesimen TTE pada [`detail.php`](app/Views/email/detail.php) menjadi 3x (`2280x660` px, sumber QR `600x600`), menambah jarak antara jabatan dan nama (`28px`), membedakan format penulisan (jabatan *Title Case* `#334155`, nama `UPPERCASE` `#0f172a`), serta menggunakan latar putih solid dengan sudut membulat dan border tipis.
- **Fitur**: Menambahkan tombol unduh template spesimen TTE per akun (PNG transparan dengan border berisi QR verifikasi berlogo, jabatan, dan nama lengkap) pada kartu QR Code di [`detail.php`](app/Views/email/detail.php), mendukung unduhan terpisah untuk spesimen Definitif (`Unduh Spesimen Definitif`) dan Plt (`Unduh Spesimen Plt`).

- **Keamanan & Fitur**: Mengganti penggunaan NIK pada URL verifikasi publik (`/verifikasi/{token}`) dengan token acak 32 karakter heksadesimal:
  - Menambahkan kolom unik `verification_token` pada tabel `emails` melalui migrasi [`2026-12-16-094000_AddVerificationTokenToEmails.php`](app/Database/Migrations/2026-12-16-094000_AddVerificationTokenToEmails.php) beserta pengisian otomatis untuk seluruh akun yang sudah ada.
  - Memperbarui [`EmailModel.php`](app/Domains/Email/Models/EmailModel.php) untuk menghasilkan `verification_token` otomatis saat pembuatan akun baru (`ensureVerificationToken`) dan menyediakan `resolveVerificationToken()`, serta menyertakan `emails.verification_token` pada [`PkModel::withPegawaiDetails()`](app/Domains/Email/Models/PkModel.php).
  - Menghapus pencarian berdasarkan `nik` dan `nip` pada [`EmailController::profile()`](app/Domains/Email/Controllers/EmailController.php) untuk menutup celah enumerasi data pribadi, serta memperbarui seluruh pembentuk tautan verifikasi di [`EmailController.php`](app/Domains/Email/Controllers/EmailController.php), [`PortalPkController.php`](app/Domains/Email/Controllers/PortalPkController.php), [`TteBupatiController.php`](app/Domains/Email/Controllers/TteBupatiController.php), [`EmailExportService.php`](app/Domains/Email/Services/EmailExportService.php), [`perjanjian_kerja_pppk_template.php`](app/Views/email/exports/perjanjian_kerja_pppk_template.php), dan [`perjanjian_kerja_template.php`](app/Views/email/exports/perjanjian_kerja_template.php) agar menggunakan `verification_token`.
- **Fitur**: Menambahkan halaman verifikasi khusus Plt (`/verifikasi/{token}/plt`):
  - Menambahkan rute `verifikasi/([^/]+)/plt` pada [`Routes.php`](app/Config/Routes.php) dan dukungan parameter `$mode` pada [`EmailController::profile()`](app/Domains/Email/Controllers/EmailController.php) dengan *fallback* otomatis ke jabatan definitif apabila masa Plt sudah berakhir.
  - Memperbarui [`verify.php`](app/Views/email/verify.php) untuk menampilkan `jabatan_plt` dan `unit_kerja_plt` saat mode Plt aktif serta memperbaiki *typo* `"resmi dan memiliki"`.
  - Memperbarui [`detail.php`](app/Views/email/detail.php) agar menampilkan dua QR Code terpisah (**Definitif** dan **Plt**) ketika pegawai memiliki `jabatan_plt` dan berstatus `ISSUE`.

# [7 Desember 2026] — Perapian Responsivitas Mobile dan Tablet

- **Perbaikan**: Menghapus penguncian zoom (`maximum-scale=1.0, user-scalable=no`) pada 8 halaman publik dan autentikasi (`landing.php`, `verify_pdf.php`, `verify.php`, `portal_pk_login.php`, `public_success.php`, `public_form.php`, `portal_pk_dashboard.php`, `error.php`) serta memperluas aturan anti auto-zoom `font-size: 16px` pada [`input.css`](public/css/input.css) hingga `max-width: 1023px`.
- **Perbaikan**: Memperbesar target sentuh pagination mobile (`40px`, `flex-wrap`) pada [`slate.php`](app/Views/Pagers/slate.php), menambahkan padding kontainer pada `#global-loading` ([`main.php`](app/Views/layouts/main.php), [`verify_pdf.php`](app/Views/email/verify_pdf.php)), serta merapikan spasi dan tinggi kontrol pada [`landing.php`](app/Views/home/landing.php) dan [`login.php`](app/Views/auth/login.php).
- **Perbaikan**: Menyesuaikan grid filter pada layar tablet (`md:col-span-6`) pada [`email/index.php`](app/Views/email/index.php) dan [`web_desa_kelurahan/index.php`](app/Views/web_desa_kelurahan/index.php) agar tombol dan dropdown memiliki ruang proporsional.

# [6 Desember 2026] — Endpoint Daftar Website untuk WebMon

- **Fitur**: Menambahkan rute `GET /api/v1/websites` pada [`Routes.php`](app/Config/Routes.php) dan `GatewayController::listWebsites()` pada [`GatewayController.php`](app/Domains/Api/Controllers/GatewayController.php) untuk menyediakan daftar domain OPD, Kecamatan, Kelurahan, dan Desa beserta platform dan statusnya melalui API Gateway.

# [3 Desember 2026] — Pemetaan Status RDAP Auto Renew pada Website Desa

- **Fitur**: Pemetaan status RDAP PANDI `auto renew period` menjadi status `NONAKTIF` dan penambahan penanda `Auto Renew` di bawah tanggal berakhir pada modul Website Desa dan Kelurahan:
  - Menambahkan `fetchPandiDomainInfo()`, `isAutoRenewStatus()`, dan `determineDomainSyncData()` pada [`WebsiteService.php`](app/Domains/Website/Services/WebsiteService.php) untuk membaca array `status` dari RDAP PANDI selain tanggal kedaluwarsa.
  - Menambahkan kolom `is_auto_renew` melalui migrasi [`2026-12-03-085000_AddIsAutoRenewToWebDesaKelurahan.php`](app/Database/Migrations/2026-12-03-085000_AddIsAutoRenewToWebDesaKelurahan.php) serta mendaftarkannya pada [`WebDesaKelurahanModel.php`](app/Domains/Website/Models/WebDesaKelurahanModel.php).
  - Memperbarui [`WebDesaKelurahanController.php`](app/Domains/Website/Controllers/WebDesaKelurahanController.php) (`index`, `update`, dan `syncExpiration`) serta [`SyncAllCommand.php`](app/Commands/SyncAllCommand.php) (`syncWebExpirations`) agar domain berstatus `auto renew period` otomatis dipetakan ke `NONAKTIF` dan menyimpan penanda `is_auto_renew`.
  - Menampilkan keterangan `Auto Renew` di bawah kolom Tanggal Berakhir (baik render awal maupun setelah sinkronisasi AJAX) pada [`index.php`](app/Views/web_desa_kelurahan/index.php).
- **Perbaikan**: Mengganti loading state tombol Sync dan baris tabel pada [`index.php`](app/Views/web_desa_kelurahan/index.php) dari ikon spinner menjadi pola skeleton (`animate-pulse`) disertai progres sinkronisasi.
- **Fitur**: Memetakan kolom `keterangan` menjadi `Domain / hosting expired` untuk domain berstatus `auto renew` pada [`WebDesaKelurahanController.php`](app/Domains/Website/Controllers/WebDesaKelurahanController.php) dan [`SyncAllCommand.php`](app/Commands/SyncAllCommand.php), serta memperbarui tampilan kolom Keterangan via AJAX pada [`index.php`](app/Views/web_desa_kelurahan/index.php).
- **Fitur**: Menambahkan `checkWebsiteHttpHealth()` pada [`WebsiteService.php`](app/Domains/Website/Services/WebsiteService.php) untuk mendeteksi halaman hosting expired, akun ditangguhkan, maupun kode HTTP error pada domain eksternal, serta memetakannya ke status `NONAKTIF` dan keterangan `Domain / hosting expired` pada [`WebDesaKelurahanController.php`](app/Domains/Website/Controllers/WebDesaKelurahanController.php) dan [`SyncAllCommand.php`](app/Commands/SyncAllCommand.php).
- **Fitur**: Menambahkan kembali pilihan platform `SIDEKA-NG` melalui migrasi [`2026-12-03-091000_AddSidekaNgPlatform.php`](app/Database/Migrations/2026-12-03-091000_AddSidekaNgPlatform.php), memperbarui urutan platform pada [`WebDesaKelurahanController.php`](app/Domains/Website/Controllers/WebDesaKelurahanController.php) dan [`WebsiteService.php`](app/Domains/Website/Services/WebsiteService.php), serta memetakan website desa pada server SIDEKA-NG (`103.225.242.176`).
- **Fitur**: Memetakan 9 website desa ber-nameserver `ns1.komdigi.desa.id` (`45.126.56.83`) ke platform `SIDEKA-NG` melalui migrasi [`2026-12-03-094500_MapKomdigiParkingDomainsToSidekaNg.php`](app/Database/Migrations/2026-12-03-094500_MapKomdigiParkingDomainsToSidekaNg.php) (mengecualikan `barania.desa.id` yang tetap pada platform `MANDIRI`).
- **Perbaikan**: Warna kolom Platform pada ekspor PDF website desa di [`pdf_export.php`](app/Views/web_desa_kelurahan/exports/pdf_export.php) disesuaikan dengan platform aktif: `KOMINFO` biru, `SIDEKA-NG` ungu, `MANDIRI` oranye. Sebelumnya `KOMINFO` dan `MANDIRI` tampil abu-abu karena pemetaan masih memakai platform `OPENSID` dan `PIHAK KETIGA` yang sudah tidak ada.
- **Fitur**: Memetakan 22 website desa yang di-*reverse proxy* oleh Apache `server1` ke `103.8.238.19` ke platform `SIDEKA-NG` melalui migrasi [`2026-12-03-095500_MapProxiedSidekaNgDomains.php`](app/Database/Migrations/2026-12-03-095500_MapProxiedSidekaNgDomains.php).

---

# [30 November 2026] — Penyeragaman Resolusi Sub-Unit Kerja Definitif dan Plt

- **Perbaikan Resolusi Provider Hosting Website**:
  - Mengganti endpoint lookup IP di [`WebsiteService::resolveIspProvider()`](app/Domains/Website/Services/WebsiteService.php) ke `ipwho.is` dengan fallback `api.ipapi.is` serta menambahkan guard untuk IP private/loopback agar tidak menghasilkan status `UNKNOWN` akibat timeout `ipwhois.app`.
  - Menambahkan fallback `dns_get_record(..., DNS_A)` pada [`WebsiteService::getHostingInfo()`](app/Domains/Website/Services/WebsiteService.php) ketika `gethostbyname()` mengembalikan IP lokal/private dari `/etc/hosts`.
  - Menambahkan deteksi IP server sendiri pada [`WebsiteService::getHostingInfo()`](app/Domains/Website/Services/WebsiteService.php) agar domain yang di-host di server yang sama langsung ditandai `AKTIF` tanpa `fsockopen` yang selalu gagal akibat blokir loopback firewall. IP publik server dikonfigurasi lewat variabel `SERVER_PUBLIC_IP` di berkas `.env`.

- **Perombakan Resolusi Sub-Unit Kerja**:
  - Mengekstrak logika pencocokan sub-unit kerja (normalisasi nama sekolah, puskesmas, kelurahan, bagian, perbaikan ejaan, angka romawi, dan pemetaan alias Setda/SMP/Satap/RSUD/Labkesda) ke helper `resolveSubUnitKerja()` pada [`EmailService.php`](app/Domains/Email/Services/EmailService.php).
  - Menggunakan `resolveSubUnitKerja()` secara seragam untuk penentuan unit kerja definitif maupun unit kerja Plt di [`EmailService::syncPegawaiFromApi()`](app/Domains/Email/Services/EmailService.php).

---

# [25 November 2026] — Peningkatan Keamanan dan Antarmuka Bridge TTE

- **Perbaikan Keamanan dan Validasi Bridge TTE**:
  - Mempersempit pengecualian filter CSRF pada [`Filters.php`](app/Config/Filters.php) dari `bridge/*` menjadi `bridge/api/*` (dengan tetap mempertahankan `bridge` untuk rute legacy), sehingga rute admin `POST bridge/log/clear` dan seluruh `POST bridge/whitelist/*` kembali terlindungi CSRF.
  - Menambahkan validasi *magic bytes* (`%PDF-`) serta pemeriksaan MIME type `finfo` (`application/pdf` atau `application/x-pdf`) pada unggahan berkas di [`BridgeController::proxy()`](app/Domains/Bridge/Controllers/BridgeController.php) untuk mencegah *spoofing* ekstensi berkas.
  - Memperbaiki fungsi `handleFormSubmit()` pada [`whitelist.php`](app/Views/bridge/whitelist.php) agar mengenali tombol submit di luar elemen `<form>` (atribut `form="..."`) sehingga pencegahan klik ganda aktif pada modal tambah dan ubah domain, serta meringkas label checkbox status aktif menjadi `Izinkan Akses Bridge`.

---

# [24 November 2026] — Penyempurnaan Normalisasi Jabatan Fungsional Kesehatan

- **Perbaikan Normalisasi Jabatan Fungsional Kesehatan**:
  - Menambahkan standarisasi nomenklatur `EPIDEMIOLOG` menjadi `EPIDEMIOLOG KESEHATAN` dan `ENTOMOLOG` menjadi `ENTOMOLOG KESEHATAN` sesuai PermenPAN-RB Nomor 68 dan 69 Tahun 2021 pada [`EmailService::normalizeJabatanName()`](app/Domains/Email/Services/EmailService.php).
  - Menambahkan pengecualian `ASISTEN PENATA ANESTESI` pada deteksi jabatan Asisten Sekda di `$isTopSetdaLeader`, `isPimpinanJabatan()`, dan `normalizeJabatanName()` pada [`EmailService.php`](app/Domains/Email/Services/EmailService.php) agar tidak terdeteksi sebagai pimpinan daerah.
  - Melengkapi daftar `$isSpecificNonTopLeader`, pembersihan embel-embel lokasi unit kerja (termasuk `UPT`, `RSU`, dan `RUMAH SAKIT`), serta daftar `$profesiKeahlian` (dengan pengurutan frasa terpanjang seperti `EPIDEMIOLOG KESEHATAN`, `ENTOMOLOG KESEHATAN`, `PENYULUH KESEHATAN MASYARAKAT`, `ASISTEN PENATA ANESTESI`, `DOKTER PENDIDIK KLINIS`, `DOKTER GIGI`, serta penambahan `TENAGA SANITASI LINGKUNGAN`, `TENAGA PROMOSI KESEHATAN DAN ILMU PERILAKU`, `TEKNISI TRANSFUSI DARAH`, `TEKNISI KARDIOVASKULER`, `OPTOMETRIS`, dan `PSIKOLOG KLINIS`) pada [`EmailService.php`](app/Domains/Email/Services/EmailService.php).
  - Menambahkan koreksi typo dan ejaan lama profesi kesehatan (`EPIDEMIOLOGI` menjadi `EPIDEMIOLOG KESEHATAN`, `FISIOTERAPI` menjadi `FISIOTERAPIS`, `PEREKAM MEDIK` menjadi `PEREKAM MEDIS`, serta `PELAKSANA ELEKTROMEDIK` dan `TEKNISI ELEKTROMEDIK` menjadi `TEKNISI ELEKTROMEDIS`) pada [`EmailService::normalizeJabatanName()`](app/Domains/Email/Services/EmailService.php).
  - Menambahkan pembersihan akhiran `UPTD RSUD`, `RSUD`, dan `RUMAH SAKIT` tanpa kewajiban kata `PADA`/`DI` pada jabatan struktural (`KEPALA BAGIAN`, `KEPALA BIDANG`, `KEPALA SEKSI`, `KEPALA SUB BAGIAN`) di [`EmailService::normalizeJabatanName()`](app/Domains/Email/Services/EmailService.php).
  - Menambahkan koreksi typo `ANASTESIOLOGI` menjadi `ANESTESIOLOGI`, `ANASTESI` menjadi `ANESTESI`, serta standarisasi `DOKTER UMUM` menjadi `DOKTER` pada [`EmailService::normalizeJabatanName()`](app/Domains/Email/Services/EmailService.php).
  - Menambahkan standarisasi nomenklatur `SANITARIAN` menjadi `TENAGA SANITASI LINGKUNGAN` sesuai PermenPAN-RB Nomor 71 Tahun 2021 pada [`EmailService::normalizeJabatanName()`](app/Domains/Email/Services/EmailService.php).
  - Menambahkan koreksi typo (`EPIDEMOLOG`, `KEWIRUSAHAAN`, `PENGEMBANGAN KEWIRAUSAHAAN`, `KELAUTAN DAN PERIKAN`, `AKUNTASI`, `PEMBIYAAN`, `DANN`, `PELAKSANA REKAM MEDIK`), standarisasi singkatan JF (`ANALIS SDM APARATUR`, `PRANATA HUMAS`, `PENATA KEPENDUDUKAN DAN KB`), serta standarisasi nomenklatur lama JF Bidang PUPR (PermenPAN-RB Nomor 5–8 Tahun 2022) pada [`EmailService::normalizeJabatanName()`](app/Domains/Email/Services/EmailService.php).

---

# [17 November 2026] — Optimalisasi Pencarian Global Mobile dan Pencegahan Auto-Zoom Formulir

- **Perbaikan Responsivitas Riwayat Laporan**:
  - Menambahkan tampilan daftar ringkas vertikal khusus mobile (`md:hidden`) beserta tombol aksi dan hapus ramah sentuh (`h-10`, `w-10`) pada [`history.php`](app/Views/email/exports/history.php), sambil mempertahankan tabel 5 kolom untuk layar desktop.
  - Mengompilasi ulang aset CSS ke [`public/css/output.css`](public/css/output.css).

- **Peningkatan Halaman Detail Akun**:
  - Menambahkan tombol salin (*copy*) untuk kolom nama, NIK, dan NIP pada [`detail.php`](app/Views/email/detail.php).
  - Mengatur ulang tata letak kartu pada [`detail.php`](app/Views/email/detail.php) agar kartu Kredensial tampil di atas kartu Profil pada layar mobile, serta memindahkan kartu QR Code ke bawah kartu Kredensial pada tampilan desktop.
  - Mengompilasi ulang aset CSS ke [`public/css/output.css`](public/css/output.css).

- **Validasi Format dan Proteksi Sinkronisasi NIK/NIP**:
  - Menambahkan validasi panjang dan format angka wajib 16 digit untuk `nik` serta 18 digit untuk `nip` pada proses pembuatan dan pembaruan profil di [`EmailService.php`](app/Domains/Email/Services/EmailService.php).
  - Menambahkan proteksi pada `syncPegawaiFromApi` di [`EmailService.php`](app/Domains/Email/Services/EmailService.php) agar nilai `nik` dan `nip` dari API SIMPEG yang tidak memenuhi format baku atau sudah digunakan akun lain otomatis diabaikan.

- **Pengisian Otomatis Jabatan Kepala Desa**:
  - Menambahkan pengisian otomatis kolom `jabatan` menjadi `KEPALA DESA` saat opsi `Kepala Desa` dipilih pada formulir edit profil ([`edit_profile.php`](app/Views/email/edit_profile.php)).
  - Menambahkan *fallback* otomatis pengisian `jabatan` menjadi `KEPALA DESA` pada [`EmailController.php`](app/Domains/Email/Controllers/EmailController.php) dan pembaruan massal di [`EmailBatchService.php`](app/Domains/Batch/Services/EmailBatchService.php) apabila peran Kepala Desa aktif dan jabatan masih kosong.

- **Penambahan Cache Buster Aset CSS**:
  - Menambahkan parameter versi berbasis `filemtime` (`?v=...`) pada pemanggilan [`public/css/output.css`](public/css/output.css) di [`main.php`](app/Views/layouts/main.php), halaman autentikasi, publik, verifikasi, dan halaman galat agar peramban selalu memuat berkas CSS terbaru secara otomatis tanpa *hard reload* setelah pembaruan gaya.

- **Optimalisasi Pencarian Global pada Perangkat Mobile**:
  - Memperlebar daftar hasil pencarian ([`global_search.php`](app/Views/components/global_search.php)) secara penuh di layar mobile (`fixed left-3 right-3 top-[4.25rem]` dengan tinggi maksimal `70vh`) agar informasi pegawai tidak terpotong ruang header yang sempit, sambil mempertahankan tata letak dropdown standar pada layar desktop.
  - Menyesuaikan tinggi input pencarian menjadi `h-10` dan menambahkan tombol hapus cepat (`#global-search-clear`) untuk mempermudah pengosongan kata kunci pada perangkat sentuh.
  - Menambahkan pembukaan ulang hasil saat input difokuskan kembali, pembatalan *request* sebelumnya menggunakan `AbortController` saat pengetikan cepat, serta *HTML escaping* pada penyajian hasil pencarian.
  - Mengompilasi ulang aset CSS ke [`public/css/output.css`](public/css/output.css).

- **Perbaikan Ukuran Font Input Mobile**:
  - Menambahkan aturan `@media (max-width: 767px)` pada [`public/css/input.css`](public/css/input.css) untuk memastikan elemen `input` (selain `checkbox`, `radio`, `range`, `file`, `hidden`), `select`, `textarea`, serta `.choices__inner` dan `.choices__input` memiliki `font-size: 16px !important` pada layar mobile guna mencegah peramban (seperti iOS Safari) melakukan *auto-zoom* saat pengisian formulir, tanpa mengubah ukuran tampilan desktop.
  - Mengompilasi ulang aset CSS ke [`public/css/output.css`](public/css/output.css).

---

# [08 November 2026] — Perbaikan Validasi CSRF Pasca Auto-Logout dan Standardisasi Pesan Galat

- **Penanganan Validasi CSRF Pasca Auto-Logout**:
  - Mengubah masa berlaku cookie CSRF (`$expires`) menjadi `0` (*session cookie*) pada [`Security.php`](app/Config/Security.php) agar cookie keamanan tidak kedaluwarsa secara sepihak saat sesi pengguna ditinggalkan (*idle timeout*).
  - Menyematkan `withCookies()` pada pengalihan status sesi di [`AuthController.php`](app/Domains/Auth/Controllers/AuthController.php), [`PortalPkController.php`](app/Domains/Email/Controllers/PortalPkController.php), dan [`AuthFilter.php`](app/Filters/AuthFilter.php) untuk memastikan persistensi cookie respons ke peramban.
  - Menerapkan header HTTP pencegah penyimpanan cache (`Cache-Control: no-store, no-cache, must-revalidate`) pada tampilan formulir login di [`AuthController.php`](app/Domains/Auth/Controllers/AuthController.php) dan [`PortalPkController.php`](app/Domains/Email/Controllers/PortalPkController.php).
  - Menambahkan penanganan pemulihan *bfcache* (`pageshow`) dan perlindungan klik ganda (*double-click prevention*) pada formulir masuk di [`login.php`](app/Views/auth/login.php) serta [`portal_pk_login.php`](app/Views/auth/portal_pk_login.php).
- **Lokalisasi dan Standardisasi Pesan Galat**:
  - Menambahkan berkas bahasa [`app/Language/id/Security.php`](app/Language/id/Security.php) untuk menerjemahkan penolakan validasi keamanan CSRF menjadi pesan informatif baku: `Sesi berakhir. Silakan login kembali.`
  - Menyederhanakan dan menata ulang pesan galat di seluruh kontroler dan filter aplikasi ([`PortalPkController.php`](app/Domains/Email/Controllers/PortalPkController.php), [`EmailController.php`](app/Domains/Email/Controllers/EmailController.php), [`TteBupatiController.php`](app/Domains/Email/Controllers/TteBupatiController.php), [`UserManagementController.php`](app/Domains/Auth/Controllers/UserManagementController.php), [`TrashController.php`](app/Domains/Email/Controllers/TrashController.php), [`BridgeWhitelistController.php`](app/Domains/Bridge/Controllers/BridgeWhitelistController.php), [`HelpdeskAdminController.php`](app/Domains/Helpdesk/Controllers/HelpdeskAdminController.php), [`RoleFilter.php`](app/Filters/RoleFilter.php), dan [`error_403.php`](app/Views/errors/html/error_403.php)) agar ringkas, lugas, mempertahankan konteks objek, serta bebas dari tanda kurung dan pleonasme.
  - Memperbarui placeholder formulir masuk pada [`login.php`](app/Views/auth/login.php) agar menggunakan format contoh riil sesuai panduan penulisan teks.

---

# [07 November 2026] — Pemisahan Multi-Pesan Notifikasi TTE Expired Harian dan Resolusi Paksa IPv4

- **Penyajian Lengkap Akun TTE Pimpinan Expired pada Sinkronisasi Harian**:
  - Menghilangkan pembatasan 5 akun (`array_slice`) pada [`AlertService.php`](app/Shared/Services/AlertService.php) agar seluruh akun pimpinan dengan sertifikat TTE kedaluwarsa ditampilkan secara utuh tanpa terpotong.
  - Menerapkan pembagian pesan otomatis (*auto-chunking*) per 9 akun per pesan pada [`AlertService.php`](app/Shared/Services/AlertService.php) dan [`QueueWorker.php`](app/Commands/QueueWorker.php) jika jumlah akun kedaluwarsa banyak, guna mencegah batas panjang karakter Telegram (4096 karakter) serta menjaga keterbacaan pesan di ponsel.
  - Mengurutkan daftar akun pimpinan kedaluwarsa secara konsisten (Lurah terlebih dahulu, dilanjutkan Kepala Desa berdasarkan abjad nama desa dan nama pejabat).
  - Menghilangkan tanda kurung pada label status laporan ringkasan sesuai panduan copywriting.
- **Resolusi Paksa IPv4 pada Pustaka Telegram**:
  - Menambahkan opsi konfigurasi `'force_ip_resolve' => 'v4'` pada inisialisasi cURL di [`TelegramLibrary.php`](app/Shared/Libraries/TelegramLibrary.php) guna mencegah kegagalan pengiriman notifikasi akibat percobaan koneksi ke alamat IPv6 Telegram (`api.telegram.org`) pada lingkungan server tanpa rute keluar IPv6 publik.
- **Pengerasan Koneksi API Eksternal**:
  - Menambahkan konfigurasi `'force_ip_resolve' => 'v4'` pada pustaka [`BsreApi.php`](app/Shared/Libraries/BsreApi.php) dan [`PegawaiApi.php`](app/Shared/Libraries/PegawaiApi.php) untuk menjamin kestabilan komunikasi data dengan server intranet atau jaringan eksternal berbasis IPv4.

---

# [06 November 2026] — Implementasi Log API Gateway, Pengerasan Keamanan, dan Penataan Rute Modular

- **Implementasi Fitur Log Akses API Gateway**:
  - Mengembangkan pencatatan log pada filter [`ApiGatewayFilter.php`](app/Filters/ApiGatewayFilter.php) untuk merekam seluruh riwayat permintaan API (`Timestamp | IP | Method | Path | Status | Duration | User Agent`) ke dalam berkas `writable/logs/api_gateway.log`.
  - Mengembangkan controller [`GatewayLogController.php`](app/Domains/Api/Controllers/GatewayLogController.php) dan tampilan antarmuka [`app/Views/api/log.php`](app/Views/api/log.php) bertema Slate Clean dengan 4 kartu ringkasan metrik (Total, Berhasil, Ditolak, Kendala Server), formulir filter pencarian entri, filter status kode HTTP, filter metode, paginasi data, serta fitur unduh berkas log dan pengosongan riwayat.
- **Pengerasan Keamanan API Gateway**:
  - Menerapkan komparasi token otentikasi *timing-safe* menggunakan fungsi `hash_equals` pada [`ApiGatewayFilter.php`](app/Filters/ApiGatewayFilter.php) untuk mencegah serangan kebocoran waktu (*timing attack*).
  - Menerapkan *Static IP Whitelist* berbasis subnet/CIDR khusus untuk server VM SinjaiKab (Subnet DC `10.91.162.0/24`, Tailscale `100.64.0.0/10`, IP publik `103.170.105.101`, dan `36.88.112.133`) serta menolak akses dari localhost atau IP luar.
  - Mengaktifkan pembatasan laju (*rate limiting / throttling*) maksimal 120 permintaan per menit per alamat IP pada rute `api/v1` dan `api/v1/*`.
- **Perbaikan Bug Antarmuka & Sidebar Glitch**:
  - Memperbaiki kedipan (*glitch*) saat mengklik submenu `Integrasi` dan `Layanan` pada [`app/Views/layouts/main.php`](app/Views/layouts/main.php) menggunakan atribut inline `data-sidebar-menu` dan aturan CSS `display: block` sebelum manipulasi DOM selesai dijalankan.
- **Standarisasi dan Penataan Rute Aplikasi**:
  - Menata ulang arsitektur rute dengan menghapus inkonsistensi prefiks `/admin` menuju format domain modular kanonikal:
    - `/helpdesk/manage` untuk panel pengelolaan tiket helpdesk internal.
    - `/api/docs` untuk panduan integrasi API dan `/api/log` untuk riwayat log akses API Gateway.
    - `/bridge/whitelist` dan `/bridge/log` untuk manajemen whitelist IP dan log akses Bridge TTE.
  - Mempertahankan seluruh rute lama (`admin/helpdesk`, `admin/bridge-log`, `admin/bridge-whitelist`, `admin/api-gateway-log`, dll.) sebagai alias kompatibilitas penuh (*backward compatibility*).
  - Memperketat pengecualian filter CSRF pada [`app/Config/Filters.php`](app/Config/Filters.php) dari `api/*` menjadi spesifik `api/v1` dan `api/v1/*` agar antarmuka web admin tetap terproteksi CSRF penuh.
  - Menyelaraskan teks label pada menu navigasi sidebar menjadi `Panduan API` dan `Log API`.

---

# [04 November 2026] — Implementasi Whitelist IP dan Pemantauan Log Koneksi Bridge TTE

- **Pengerasan Keamanan Verifikasi IP dan Mitigasi Header Spoofing**:
  - Mengimplementasikan metode `getRealClientIp()` pada [`BridgeController.php`](app/Domains/Bridge/Controllers/BridgeController.php) untuk mengunci pembacaan IP pemanggil langsung ke variabel koneksi TCP `REMOTE_ADDR`, mencegah manipulasi pemalsuan IP (*header spoofing*) melalui `X-Forwarded-For`.
  - Memperbarui filter pembatas laju [`Throttle.php`](app/Filters/Throttle.php) agar menggunakan alamat IP riil koneksi jaringan guna mencegah *bypass* pembatasan laju permintaan (*rate limiting*) melalui rotasi header HTTP.
  - Mengosongkan daftar properti `$proxyIPs` pada konfigurasi [`app/Config/App.php`](app/Config/App.php) untuk menonaktifkan kepercayaan terhadap sembarang proksi eksternal yang tidak sah.
- **Penyederhanaan dan Pemetaan Instansi pada Log Bridge**:
  - Menghubungkan alamat IP pada riwayat log koneksi bridge dengan entitas whitelist (`bridge_whitelists`) melalui metode `getIpToAgencyMap()` di [`BridgeLogController.php`](app/Domains/Bridge/Controllers/BridgeLogController.php) sehingga nama instansi pemanggil dapat ditampilkan secara otomatis.
  - Memperluas fitur filter pencarian log agar dapat mencari data berdasarkan nama instansi di samping alamat IP, endpoint, dan pengguna.
  - Menyederhanakan struktur tabel data pada [`app/Views/bridge/log.php`](app/Views/bridge/log.php) menjadi 5 kolom esensial (Waktu, Instansi, Alamat IP, Endpoint dengan badge metode HTTP, dan Status respons) serta mengeliminasi kolom yang tidak esensial (Pengguna, Durasi, dan Aplikasi Klien) agar tabel lebih ringkas dan proporsional.
- **Implementasi Fitur Whitelist IP Bridge TTE**:
  - Membuat tabel basis data `bridge_whitelists` melalui berkas migrasi [`app/Database/Migrations/2026-11-04-093000_CreateBridgeWhitelistsTable.php`](app/Database/Migrations/2026-11-04-093000_CreateBridgeWhitelistsTable.php).
  - Mengembangkan model [`BridgeWhitelistModel.php`](app/Domains/Bridge/Models/BridgeWhitelistModel.php) dengan pembersihan host murni (`cleanHost`), mekanisme resolusi otomatis DNS A record ke alamat IP (`resolveHostToIps`), dan verifikasi IP klien (`isIpAllowed`) dengan sistem *fail-open* terbuka terproteksi Basic Auth jika belum ada entri aktif.
  - Membangun controller [`BridgeWhitelistController.php`](app/Domains/Bridge/Controllers/BridgeWhitelistController.php) untuk manajemen domain whitelist (CRUD), pengubahan status aktif atau nonaktif, serta sinkronisasi DNS IP mandiri maupun massal.
  - Menerapkan antarmuka web [`app/Views/bridge/whitelist.php`](app/Views/bridge/whitelist.php) bertema Slate Clean dengan kartu metrik aksen garis tepi, pencarian dan filter status, modal tambah/ubah data, serta paginasi standar.
  - Mengintegrasikan validasi whitelist IP pada [`BridgeController.php`](app/Domains/Bridge/Controllers/BridgeController.php) di mana permintaan dari IP tidak terdaftar ditolak dengan kode status HTTP 403 Forbidden.
- **Penyesuaian Formulir dan Tabel Whitelist**:
  - Menambahkan input manual alamat IP server pada modal tambah dan ubah data domain whitelist guna memfasilitasi server dengan CDN/Cloudflare atau IP publik khusus (*origin IP*).
  - Menambahkan fungsi sanitasi dan validasi multi-IP `cleanIpList()` pada [`BridgeWhitelistModel.php`](app/Domains/Bridge/Models/BridgeWhitelistModel.php) untuk mendukung pendaftaran beberapa IP dipisahkan tanda koma.
  - Memperbarui mekanisme sinkronisasi IP agar menggabungkan (*merge*) IP hasil resolusi DNS dengan IP manual yang sudah ada tanpa menghapus konfigurasi sebelumnya.
  - Memperbarui tabel data dengan menampilkan masing-masing alamat IP dalam bentuk lencana individual yang rapi.
- **Implementasi Fitur Log Koneksi Bridge TTE**:
  - Mengembangkan controller [`BridgeLogController.php`](app/Domains/Bridge/Controllers/BridgeLogController.php) dan antarmuka [`app/Views/bridge/log.php`](app/Views/bridge/log.php) untuk pemantauan riwayat koneksi masuk ke bridge API dengan filter status HTTP, metode, pencarian entri, serta opsi unduh berkas log dan pengosongan riwayat.
  - Menambahkan pencatatan riwayat koneksi masuk ke dalam berkas `writable/logs/bridge_access.log` pada [`BridgeController.php`](app/Domains/Bridge/Controllers/BridgeController.php).
- **Penyelarasan Menu Sidebar & Standardisasi Antarmuka**:
  - Menata ulang menu sidebar pada [`app/Views/components/sidebar.php`](app/Views/components/sidebar.php) dengan urutan hierarki definitif dan menambahkan submenu `Integrasi` yang memuat tautan `API Gateway`, `Whitelist Bridge`, dan `Log Bridge`.
  - Menyelaraskan seluruh styling kartu metrik (`border-l-4`), bilah filter berfokus cincin aktif, tabel data, serta komponen paginasi bersama [`components/pagination.php`](app/Views/components/pagination.php) agar seragam dengan modul lainnya.

---

# [03 November 2026] — Migrasi MVC dan Pengerasan Keamanan Layanan Bridge TTE

- **Migrasi Modul Bridge ke Arsitektur MVC**:
  - Memindahkan seluruh logika perantara layanan Bridge TTE ke dalam arsitektur CodeIgniter MVC melalui controller [`BridgeController.php`](app/Domains/Bridge/Controllers/BridgeController.php) pada domain `App\Domains\Bridge`.
  - Mendaftarkan rute CodeIgniter resmi untuk `bridge`, `bridge/panduan`, `bridge/docs`, dan `bridge/(:any)` pada [`app/Config/Routes.php`](app/Config/Routes.php).
  - Menghapus direktori terisolasi `bridge/` dan berkas symlink `public/bridge`.
  - Mengonfigurasi pengecualian proteksi CSRF untuk rute API `bridge` dan `bridge/*` pada [`app/Config/Filters.php`](app/Config/Filters.php).
- **Pengerasan Keamanan Layanan Bridge TTE**:
  - Menerapkan proteksi SSRF dan Path Traversal dengan memblokir karakter traversal `..`, `\`, dan null byte serta memvalidasi endpoint hanya untuk rute berawalan `api/` resmi dengan respon HTTP 403 Forbidden.
  - Menerapkan pembatasan laju permintaan (*rate limiting*) menggunakan filter *throttle* maksimal 120 permintaan per menit per alamat IP guna mencegah serangan *brute force* dan DoS.
  - Menerapkan validasi ketat berkas unggahan: membatasi ukuran berkas maksimal 25 MB (HTTP 413 Payload Too Large) dan membatasi format berkas hanya berekstensi PDF (HTTP 400 Bad Request) sebelum koneksi cURL backend diinisialisasi.
  - Mengamankan komunikasi cURL dengan mengunci protokol hanya pada HTTP dan HTTPS, menonaktifkan pengalihan lokasi (`CURLOPT_FOLLOWLOCATION = false`), dan menetapkan batas waktu koneksi `CURLOPT_CONNECTTIMEOUT` 10 detik.
  - Menerapkan pembersihan karakter CRLF pada pencatatan transaksi log untuk mencegah manipulasi catatan log (*Log Injection*) dan menambahkan rotasi berkas log otomatis saat ukuran melampaui 10 MB.
- **Penyempurnaan Halaman Panduan Teknis & Antarmuka Status**:
  - Membuat halaman dokumentasi integrasi teknis interaktif pada [`app/Views/bridge/panduan.php`](app/Views/bridge/panduan.php) dengan format akordeon per endpoint, tabel parameter lengkap, dan contoh pemanggilan cURL.
  - Memperbarui tampilan kartu status layanan pada [`app/Views/bridge/index.php`](app/Views/bridge/index.php).
- **Peningkatan Lingkungan Pengembangan**:
  - Menambahkan perintah `composer dev` dan `npm run dev` untuk menjalankan server lokal CodeIgniter bersamaan dengan *watcher* kompilasi Tailwind CSS.

---

# [02 November 2026] — Standardisasi Jalur Tunggal Bridge dan Penyederhanaan Halaman Status

- **Standardisasi Rute Bridge TTE**:
  - Menstandarkan jalur pemanggilan API bridge secara eksklusif hanya melalui prefix rute tunggal `/bridge/` pada [`bridge/index.php`](bridge/index.php) dan tautan publik [`public/bridge`](public/bridge).
  - Menyederhanakan tampilan antarmuka status layanan menjadi kartu minimalis proporsional serta menambahkan dukungan respons JSON otomatis saat permintaan menyertakan header `Accept: application/json`.

---

# [02 November 2026] — Pembersihan Berkas Panduan Integrasi TTE BSrE

- **Pembersihan Berkas Panduan**:
  - Menghapus berkas dokumentasi integrasi API TTE BSrE lokal (`bridge/PANDUAN_TTE_BSRE.md` dan `bridge/panduan-tte.html`) dari modul *bridge* guna menjaga kerapian dan keamanan struktur berkas repositori.

---

# [02 November 2026] — Implementasi Bridge Layanan API TTE BSrE

- **Modul Bridge Layanan API TTE BSrE**:
  - Menambahkan modul *bridge* mandiri pada direktori [`bridge/`](bridge/) yang mencakup router pemanggil [`index.php`](bridge/index.php), konfigurasi [`config.php`](bridge/config.php), aturan penulisan ulang Apache [`bridge/.htaccess`](bridge/.htaccess), serta dokumentasi teknis [`PANDUAN_TTE_BSRE.md`](bridge/PANDUAN_TTE_BSRE.md) dan [`panduan-tte.html`](bridge/panduan-tte.html).
  - Mengimplementasikan pengamanan autentikasi HTTP Basic Auth wajib guna mencegah akses tanpa hak ke server lokal e-Sign BSrE (`http://10.91.162.6`).
  - Menambahkan penanganan otomatis dan penerusan muatan berformat JSON (`application/json`) untuk endpoint API V2 serta berkas PDF berformat *multipart/form-data*.
  - Menambahkan deteksi dinamis jalur *sub-path* (*relative path*) dan dukungan penerusan header otorisasi pada lingkungan Apache FastCGI/PHP-FPM (`REDIRECT_HTTP_AUTHORIZATION`).

---

# [02 November 2026] — Tampilan Tanggal Pembuatan Akun pada Halaman Detail

- **Penyesuaian Informasi Tanggal Pembuatan Akun**:
  - Menampilkan metadata tanggal dan waktu pembuatan akun pada header halaman detail akun di [`app/Views/email/detail.php`](app/Views/email/detail.php) secara eksklusif hanya jika kolom `created_at` basis data lokal tersedia dan valid.
  - Menghapus penggunaan atribut `mtime` cPanel karena merefleksikan waktu modifikasi sistem berkas Maildir, bukan waktu pembuatan awal akun.

---

# [31 Oktober 2026] — Perbaikan Logika Auto-Logout Sesi dan Alur Pembaruan Server

- **Perbaikan Penanganan Auto-Logout Prematur Sesi Pengguna**:
  - Memperbarui mekanisme pelacakan inaktivitas pada [`public/js/session-timeout.js`](public/js/session-timeout.js) agar selalu memvalidasi dan mereset nilai `sinjai_last_active` saat halaman berautentikasi baru dimuat dari server, mencegah terjadinya auto-logout 1 detik setelah pengguna berhasil masuk akibat *timestamp* kedaluwarsa dari sesi lampau di penyimpanan lokal (`localStorage`).
  - Menambahkan pengamanan nilai *fallback* pada perhitungan sisa waktu inaktivitas jika data di `localStorage` bernilai anomali (NaN atau masa depan).
  - Menambahkan pembersihan kunci `sinjai_last_active` saat halaman masuk dibuka di [`app/Views/auth/login.php`](app/Views/auth/login.php) serta saat tautan tombol keluar diklik di [`app/Views/layouts/main.php`](app/Views/layouts/main.php).
  - Menstandarkan penulisan metode HTTP pada rute `auth/keep-alive` di [`app/Config/Routes.php`](app/Config/Routes.php) menjadi huruf kapital `['GET', 'POST']` guna mencegah pesan peringatan *deprecation* pada CodeIgniter 4.7.2.
- **Standarisasi Alur Pembaruan Server**:
  - Menambahkan instruksi baku pada [`GEMINI.md`](GEMINI.md) yang melarang transfer berkas langsung menggunakan `rsync`, `scp`, atau `sftp`, serta mewajibkan alur pembaruan server melalui `git push` dari repositori lokal dan dilanjutkan `git pull` di server.

---

# [30 Oktober 2026] — Pembaruan Unit Kerja & Standardisasi Sinkronisasi Jabatan Plt

- **Pembaruan Nomenklatur Master Unit Kerja**:
  - Menambahkan berkas migrasi [`2026-10-30-154000_RenameBagianKeuanganDanPerencanaan.php`](app/Database/Migrations/2026-10-30-154000_RenameBagianKeuanganDanPerencanaan.php) untuk memperbarui nama unit kerja ID 673 di bawah Sekretariat Daerah dari `BAGIAN KEUANGAN DAN PERENCANAAN` menjadi `BAGIAN PERENCANAAN DAN KEUANGAN` sesuai tata naskah dan susunan organisasi resmi.
- **Penyempurnaan Resolusi Sub-Unit Kerja & Jabatan Plt**:
  - Memperbarui pencocokan sub-unit Plt di [`EmailService::syncPegawaiFromApi()`](app/Domains/Email/Services/EmailService.php) dengan dukungan normalisasi permutasi urutan kata (`Perencanaan dan Keuangan` $\leftrightarrow$ `Keuangan dan Perencanaan`).
  - Menstandarkan penyederhanaan jabatan kepala bagian pada penugasan Plt menjadi format baku `PLT. KEPALA BAGIAN` saat terpetakan ke sub-unit bagian yang definitif.
  - Memperluas kueri [`EmailModel::withDetails()`](app/Domains/Email/Models/EmailModel.php) agar turut menyertakan kolom `parent_unit_kerja_id` dan `parent_unit_kerja_plt_id`.
- **Penyelarasan Tampilan & Sinkronisasi JavaScript**:
  - Memperbarui logika deteksi `isPltInSameUnit` pada [`sync-helper.js`](public/js/sync-helper.js), [`unit_kerja_detail.php`](app/Views/email/unit_kerja_detail.php), [`unit_kerja_pdf.php`](app/Views/email/exports/unit_kerja_pdf.php), dan [`account_detail_pdf.php`](app/Views/email/exports/account_detail_pdf.php) agar mengenali kesamaan OPD induk (`parent_unit_kerja_id` setara `parent_unit_kerja_plt_id`).
  - Memperbarui perenderan dinamis hierarki unit kerja Plt (`parent_unit_kerja_plt_name` dan `unit_kerja_plt_name`) pada halaman detail profil pegawai di [`detail.php`](app/Views/email/detail.php) dan [`sync-helper.js`](public/js/sync-helper.js).

---

# [29 Oktober 2026] — Pemilihan Akun Email Profil & Penanganan Rename Akun Email cPanel

- **Dukungan Pemilihan Akun Email pada Edit Profil**:
  - Mengembalikan elemen pemilih email interaktif dengan pencarian AJAX Choices.js pada [`edit_profile.php`](app/Views/email/edit_profile.php) agar admin dapat memilih akun email yang tersedia di sistem saat memperbarui profil pegawai.
  - Memperbarui mekanisme [`EmailService::updateProfileDetails()`](app/Domains/Email/Services/EmailService.php) agar mengalihkan data profil (nama, NIK, NIP, jabatan, unit kerja) ke akun email tujuan yang dipilih, mengosongkan data identitas pada akun asal guna mencegah konflik duplikasi NIK/NIP, serta memindahkan relasi kontrak kerja pada tabel `pk` dan `pk_histories`.
- **Implementasi Penanganan Rename Akun Email cPanel**:
  - Menambahkan method [`rename_email_account()`](app/Shared/Libraries/CpanelApi.php) dan alias [`renameEmailAccount()`](app/Shared/Libraries/CpanelApi.php) pada [`CpanelApi`](app/Shared/Libraries/CpanelApi.php) untuk menangani pemanggilan pengubahan username akun email secara aman tanpa menyebabkan galat *undefined method*.
  - Menambahkan bypass simulasi pada mode pengembangan/lokal serta respons validasi informatif pada mode server *live* bahwa cPanel tidak mendukung pengubahan langsung alamat mailbox.
- **Pengamanan Validasi Profil & Alamat Email**:
  - Memperbarui [`EmailService::updateProfileDetails()`](app/Domains/Email/Services/EmailService.php) dan [`EmailController::updateDetails()`](app/Domains/Email/Controllers/EmailController.php) agar secara otomatis mempertahankan email awal akun jika formulir mengirimkan nilai kosong, serta menambahkan verifikasi keunikan email sebelum pembaruan data utama.
  - Mempertahankan integritas unit kerja dan jabatan bagi pegawai PNS di lingkungan Satuan Pendidikan Dinas Pendidikan (TK, SD, SMP) pada sinkronisasi SIMPEG di [`EmailService.php`](app/Domains/Email/Services/EmailService.php) dan [`detail.php`](app/Views/email/detail.php).

---

# [28 Oktober 2026] — Perbaikan Validasi CSRF dan Pemeriksaan Ketersediaan Akun Tunggal

- **Perbaikan Validasi CSRF dan Pemeriksaan Ketersediaan Akun Tunggal**:
  - Menambahkan mekanisme penanganan token keamanan CSRF (`getCsrfToken`, `getCsrfHeader`, dan `updateCsrf`) serta menyematkan header `X-CSRF-TOKEN` dan payload aman pada panggilan AJAX pemeriksaan NIK, NIP, ketersediaan email, dan eksekusi pembuatan akun tunggal di [`create.php`](app/Views/email/create.php) guna mengatasi kendala status akun yang selalu tertahan menjadi `Unavailable`.
  - Mengisolasi lingkup skrip formulir akun tunggal dalam *closure* IIFE dan mengubah nama fungsi lokal pembaca token CSRF menjadi `fetchCsrfToken()` pada [`create.php`](app/Views/email/create.php) guna mencegah konflik penimpaan fungsi global yang memicu rekursi tak terbatas (*call stack exceeded*).
  - Mengoptimalkan proses tombol Preview pada [`create.php`](app/Views/email/create.php) agar memanfaatkan endpoint `batch_check_availability` dalam satu kali panggilan jaringan untuk memeriksa NIK, NIP, serta seluruh variasi kandidat username sekaligus.
  - Memperbarui method [`UserController::checkEmailAvailability()`](app/Domains/Auth/Controllers/UserController.php) dan [`UserController::checkNiknip()`](app/Domains/Auth/Controllers/UserController.php) agar selalu mengembalikan token CSRF terbaru (`csrf_token`), mendukung pembacaan input JSON maupun POST, serta memeriksa status akun terhapus (`withDeleted`) secara konsisten.
- **Penyempurnaan Penanganan Kesalahan & Sesi Keamanan**:
  - Menambahkan halaman penanganan kesalahan akses ditolak 403 terstandar di [`error_403.php`](app/Views/errors/html/error_403.php) dengan panduan informatif saat sesi kedaluwarsa.
  - Menyesuaikan konfigurasi rute filter `auth/keep-alive` pada [`Filters.php`](app/Config/Filters.php) dan pengalihan kegagalan validasi keamanan di [`Security.php`](app/Config/Security.php).
  - Memastikan pemuatan helper tanggal terisolasi langsung di [`EmailService::calculateBupInfo()`](app/Domains/Email/Services/EmailService.php).

---

# [21 Oktober 2026] — Perbaikan Impor Spreadsheet Batch & Penguatan Keamanan CSRF

- **Standarisasi Ejaan Baku Normalisasi Jabatan Teknis**:
  - Menambahkan aturan pembersihan typo variasi ejaan tidak baku `TEHNIK` dan `TEKHNIK` menjadi kata baku **`TEKNIK`** pada [`EmailService::normalizeJabatanName()`](app/Domains/Email/Services/EmailService.php) agar penyeragaman nomenklatur jabatan fungsional (seperti Teknik Pengairan, Teknik Penyehatan Lingkungan, Teknik Jalan dan Jembatan) konsisten sesuai standar KBBI dan PermenPAN-RB.
- **Penyederhanaan Logika Auto-Logout Tanpa Modal Konfirmasi**:
  - Menghapus modal peringatan sesi kedaluwarsa ([`session-timeout-modal`](app/Views/layouts/main.php)) beserta tombol konfirmasi **Tetap Masuk** dan **Keluar Sekarang** dari layout utama aplikasi.
  - Memperbarui skrip pemantauan inaktivitas ([`session-timeout.js`](public/js/session-timeout.js)) agar langsung mengeksekusi pengalihan logout otomatis (`/logout?expired=1`) tanpa meminta konfirmasi pengguna ketika masa tenggang inaktivitas tercapai.
  - Menambahkan pengiriman sinyal penyegaran sesi (*silent keep-alive*) berkala di latar belakang pada [`session-timeout.js`](public/js/session-timeout.js) selama pengguna aktif berinteraksi, menjaga sesi di server tetap aktif tanpa mengganggu pengguna.
- **Perbaikan Impor Spreadsheet Formulir Massal & Eksekusi Akun**:
  - Menyertakan token CSRF dinamis (`csrf_test_name` dan header `X-CSRF-TOKEN`) pada fungsi unggah berkas spreadsheet, validasi ketersediaan data massal (`batchCheckAvailability`), serta eksekusi pembuatan akun tunggal (`create_single`) di [`batch.js`](public/js/batch.js), [`batch-update.js`](public/js/batch-update.js), [`batch-pk.js`](public/js/batch-pk.js), dan [`unit-kerja-batch.js`](public/js/unit-kerja-batch.js) guna mencegah kendala "An unknown error occurred" akibat penolakan permintaan oleh filter CSRF CodeIgniter 4.
  - Memperbarui pembaca berkas pada [`BatchController::importGenericSpreadsheet()`](app/Domains/Batch/Controllers/BatchController.php) menggunakan `\PhpOffice\PhpSpreadsheet\IOFactory::load()` untuk membaca format spreadsheet (`.xlsx` dan `.xls`) secara otomatis tanpa terpengaruh variasi MIME type dari peramban klien.
  - Menstandarkan pencocokan nama kolom header secara *case-insensitive* serta mengabaikan kolom kosong berlebih di akhir baris spreadsheet.
  - Menambahkan kolom tersembunyi `<?= csrf_field() ?>` dan atribut `data-import-url` pada formulir impor berkas di [`batch/create.php`](app/Views/batch/create.php), [`batch/update.php`](app/Views/batch/update.php), [`batch/pk.php`](app/Views/batch/pk.php), dan [`unit_kerja/batch_create.php`](app/Views/unit_kerja/batch_create.php).
  - Mengembalikan pembaruan token CSRF baru pada respons JSON berhasil di [`BatchController.php`](app/Domains/Batch/Controllers/BatchController.php), [`EmailApiController.php`](app/Domains/Email/Controllers/EmailApiController.php), dan [`UserController.php`](app/Domains/Auth/Controllers/UserController.php) agar formulir dan proses berulang dapat terus berjalan tanpa terputus masa kedaluwarsa token.
  - Mengarahkan pengalihan otomatis (*redirect*) setelah eksekusi pembuatan akun massal langsung ke halaman detail unit kerja terkait pada [`batch.js`](public/js/batch.js) dan [`create.php`](app/Views/batch/create.php) berdasarkan unit kerja yang dipilih pada formulir.

---

# [12 Oktober 2026] — Penghapusan Fitur Batch Update Password

- **Penghapusan Fitur Batch Update Password Akun Email**:
  - Menghapus endpoint API `POST email/api_batch_update_password` pada [`Routes.php`](app/Config/Routes.php).
  - Menghapus method controller `apiBatchUpdatePassword()` pada [`EmailListController.php`](app/Domains/Email/Controllers/EmailListController.php).
  - Menghapus tombol antarmuka, modal formulir, dan fungsi JavaScript eksekusi batch update password pada [`unit_kerja_detail.php`](app/Views/email/unit_kerja_detail.php).

---

# [05 Oktober 2026] — Pengecualian RSUD Pratama Bulupancing dari Status Pimpinan

- **Penyesuaian Kriteria Pimpinan Daerah/OPD**:
  - Mengecualikan Direktur UPT RSU Daerah Kelas D Pratama (Bulupancing) dari penandaan status pimpinan (`pimpinan = 1`) pada [`EmailService::isPimpinanJabatan()`](app/Domains/Email/Services/EmailService.php) agar daftar pimpinan OPD tetap fokus pada Kepala SKPD/OPD utama dan Direktur RSUD Kabupaten.

---

# [04 Oktober 2026] — Optimasi Indeks Database, Penguatan Proteksi CSRF, Refaktorisasi Logika BUP, & Peningkatan Sinkronisasi Pegawai

- **Optimasi Indeks Database (*Performance Indexes*)**:
  - Menambahkan migrasi database [`2026-10-04-092212_AddPerformanceIndexesPhase2.php`](app/Database/Migrations/2026-10-04-092212_AddPerformanceIndexesPhase2.php) untuk menambahkan indeks kritis pada tabel:
    - `emails`: `nip`, `user`, `unit_kerja_id`, `status_asn_id`, dan `pensiun_at`.
    - `pk`: `tte_status`, `status_asn_id`, dan `nomor`.
    - `audit_logs`: `created_at` dan komposit `(entity, entity_id)`.
  - Berhasil diterapkan dan diverifikasi di database lokal serta database server produksi (`server1` - `tte_db`).
- **Penguatan Keamanan (*CSRF Protection*) & Kompatibilitas AJAX Sinkronisasi**:
  - Mengaktifkan filter `csrf` secara global pada `$globals['before']` di [`Filters.php`](app/Config/Filters.php) dengan pengecualian rute API publik serta endpoint AJAX internal berotentikasi sesi (`email/sync_pegawai`, `bsre/sync-status`).
  - Menambahkan penyematan CSRF header dinamis melalui `window.getCsrfToken()` pada [`main.php`](app/Views/layouts/main.php), [`sync-helper.js`](public/js/sync-helper.js), dan [`unit_kerja_detail.php`](app/Views/email/unit_kerja_detail.php) guna mencegah kegagalan token (*CSRF mismatch*) saat sinkronisasi data berlangsung.
- **Refaktorisasi & Eliminasi Duplikasi Logika Bisnis**:
  - Mengarahkan [`EmailService::calculateBupInfo()`](app/Domains/Email/Services/EmailService.php) ke fungsi tunggal [`hitungBupInfo()`](app/Shared/Helpers/TanggalHelper.php) untuk memastikan konsistensi aturan Batas Usia Pensiun antara CLI cron dan antarmuka web.
  - Menyederhanakan tindakan penangguhan pensiun manual di [`EmailController::markPensiun()`](app/Domains/Email/Controllers/EmailController.php) agar memanfaatkan [`EmailService::processAutoPensiun()`](app/Domains/Email/Services/EmailService.php).
  - Menyelaraskan sinkronisasi data kepangkatan, jabatan definitif/Plt, dan unit kerja pada [`EmailService::syncPegawaiFromApi()`](app/Domains/Email/Services/EmailService.php) dengan mempertahankan data `name` serta `tanggal_lahir` akun yang telah ada.
  - Memperbaiki resolusi `unit_kerja_plt_id` agar penugasan Plt divisi internal (Sub Bagian, Bidang, Seksi, Sekretariat) tidak keliru terpetakan ke sub-unit desa/kelurahan anak.
- **Penyeragaman Bahasa Pesan Alert**:
  - Menyeragamkan seluruh teks dialog notifikasi/peringatan pada antarmuka web ([`tte_bupati.php`](app/Views/email/tte_bupati.php), [`unit_kerja_detail.php`](app/Views/email/unit_kerja_detail.php), [`create.php`](app/Views/email/create.php), [`batch/pk.php`](app/Views/batch/pk.php), [`batch/update.php`](app/Views/batch/update.php), [`home/index.php`](app/Views/home/index.php)) agar singkat, lugas, padat (*to the point*), dan kontekstual.
- **Pembersihan Berkas & Repositori (*Housekeeping*)**:
  - Menghapus berkas petunjuk teknis usang (`pdf-petunjuk-teknis-api-esign-client-service-v221-sign-2_compress.pdf`) dan skrip duplikat `sync` (skrip resmi dipertahankan pada `sync.sh`).
  - Menambahkan direktori `raw/` ke berkas [`.gitignore`](.gitignore) untuk mencegah unggahan berkas mentah spreadsheet dan draf dokumen ke repositori Git.

---

# [01 Oktober 2026] — Koreksi Data PPPK Paruh Waktu Dinas Kesehatan & Pengamanan Filter TTE PK

- **Koreksi Data PPPK Paruh Waktu Dinas Kesehatan (Susi Susanti)**:
  - Memulihkan dan mengaktifkan akun PPPK Paruh Waktu NIP `199301132025212124` (`susisusanti@sinjaikab.go.id`, Perawat Ahli Pertama) dengan mempertahankan nama bersambung `SUSISUSANTI`, mengarsipkan kontrak lama ke `pk_histories`, serta menerbitkan kontrak perpanjangan 2026–2027 nomor `0389` (gaji Rp 600.000).
  - Menangguhkan akun NIP `198908052025212104` (`susisusanti89@sinjaikab.go.id`, Perawat Terampil) yang sebenarnya mengundurkan diri / tidak diusulkan perpanjangan, membatalkan kontrak 2026–2027, serta memperbarui target NIP pada [`ProcessNonUsulanCommand.php`](app/Commands/ProcessNonUsulanCommand.php).
- **Pengamanan Filter Antrean TTE PK Bupati**:
  - Menambahkan klausul filter `emails.deleted_at IS NULL` pada relasi `withPegawaiDetails()` di [`PkModel.php`](app/Domains/Email/Models/PkModel.php) untuk mencegah akun pegawai yang telah pensiun atau mengundurkan diri (soft-deleted) muncul di antrean TTE Bupati.

---

# [30 September 2026] — Pembatalan Auto Status Kedaluwarsa Domain & Standarisasi Dropdown Keterangan

- **Pembatalan Penentuan Status Otomatis dari Tanggal Kedaluwarsa**:
  - Menghapus logika auto-status kedaluwarsa yang sebelumnya mengunci atau mengalihkan status website menjadi `NONAKTIF` secara otomatis saat tanggal berakhir telah lewat.
  - Mengembalikan kebebasan penentuan status (`AKTIF` / `NONAKTIF`) secara manual pada formulir edit website ([`form.php`](app/Views/web_desa_kelurahan/form.php)), proses penyimpanan data ([`WebDesaKelurahanController.php`](app/Domains/Website/Controllers/WebDesaKelurahanController.php)), serta perintah sinkronisasi ([`SyncAllCommand.php`](app/Commands/SyncAllCommand.php)).
- **Standarisasi Dropdown Keterangan**:
  - Mengganti textarea bebas pada formulir edit website ([`form.php`](app/Views/web_desa_kelurahan/form.php)) menjadi dropdown pilihan ringkas standar: `Belum registrasi domain`, `Domain / hosting expired`, dan `Bukan domain resmi (desa.id)`.
  - Melakukan normalisasi dan penyeragaman seluruh data teks keterangan lama di database ke format standar baru (termasuk mengalihkan website yang sebelumnya terindikasi deface/judi online ke status `Domain / hosting expired`).

---

# [30 September 2026] — Implementasi Auto-Logout Berbasis Idle Timer & Pengelolaan Sesi Kedaluwarsa

- **Auto-Logout Sisi Peramban (Client-Side Idle Timer)**:
  - Mengembangkan skrip pemantauan aktivitas [`session-timeout.js`](public/js/session-timeout.js) yang memantau interaksi pengguna (`mousemove`, `mousedown`, `keydown`, `scroll`, `touchstart`) secara efisien (*throttled*).
  - Menerapkan sinkronisasi status aktif antar tab peramban (*multi-tab synchronization*) melalui `localStorage` (`sinjai_last_active`) sehingga interaksi di satu tab tidak menyebabkan tab lain terputus.
  - Menambahkan modal dialog peringatan sesi berakhir ([`session-timeout-modal`](app/Views/layouts/main.php)) pada layout utama yang aktif 60 detik sebelum masa kedaluwarsa dengan hitungan mundur langsung (*live countdown*), tombol **[Tetap Masuk]**, dan opsi **[Keluar Sekarang]**.
- **Penyempurnaan Penanganan Sesi di Sisi Server**:
  - Menambahkan endpoint rute aman [`auth/keep-alive`](app/Config/Routes.php) dan metode [`keepAlive()`](app/Domains/Auth/Controllers/AuthController.php) untuk memperpanjang sesi aktif pengguna via AJAX tanpa perlu memuat ulang (*reload*) halaman.
  - Memperbarui metode [`logout()`](app/Domains/Auth/Controllers/AuthController.php) dengan penanganan parameter `expired=1` untuk mencatat audit log khusus (*Logout otomatis: Sesi berakhir karena tidak aktif*) dan menyajikan pesan peringatan kedaluwarsa sesi pada formulir login.
  - Memperbarui filter otentikasi [`AuthFilter.php`](app/Filters/AuthFilter.php) agar menyertakan pesan flash saat mengarahkan kembali pengguna yang mencoba mengakses halaman terproteksi dengan sesi yang telah habis.

---

# [29 September 2026] — Optimalisasi Unduhan Simultan Laporan & Perbaikan Pemetaan Nomenklatur Satuan Pendidikan

- **Perbaikan Pemetaan Unit Kerja Satuan Pendidikan (SMPN 3 Sinjai Tengah)**:
  - Memperbaiki kamus konversi penomoran sekolah lama di [`EmailService.php`](app/Domains/Email/Services/EmailService.php) untuk kata kunci `SINJAI TENGAH` nomor `3` dari sebelumnya `UPTD SMP NEGERI 25 SINJAI` menjadi `UPTD SMP NEGERI 34 SINJAI` sesuai penataan Dapodik dan Perbup Sinjai.
  - Memindahkan data 9 guru PNS penempatan SMPN 3 Sinjai Tengah ke UPTD SMP Negeri 34 Sinjai disertai pencatatan riwayat *audit log*.
- **Dukungan Unduhan Simultan / Multi-Download**:
  - Menambahkan pelepasan kunci sesi (`session_write_close()`) pada metode `downloadHistory()` dan `downloadZipFile()` di [`EmailExportController.php`](app/Domains/Email/Controllers/EmailExportController.php) sebelum berkas disajikan ke peramban.
  - Mengatasi kendala antrean unduhan (*blocking session lock*) pada PHP bawaan, memungkinkan pengguna mengunduh banyak berkas ZIP atau PDF secara bersamaan (*concurrent/parallel*) dari halaman Riwayat Laporan tanpa harus menunggu proses unduhan sebelumnya selesai.

---

# [28 September 2026] — Migrasi Ekspor ZIP Perjanjian Kerja ke Sistem Antrean Server-Side (QueueWorker)

- **Migrasi Ekspor Batch ZIP ke Background Queue**:
  - Mengalihkan mekanisme ekspor batch Perjanjian Kerja (PPPK dan PPPK PW) dari loop AJAX sisi peramban (*client-side*) ke sistem antrean latar belakang (*server-side queue worker*) pada [`EmailExportController.php`](app/Domains/Email/Controllers/EmailExportController.php) dan [`QueueWorker.php`](app/Commands/QueueWorker.php).
  - Mengembangkan metode [`generatePerjanjianKerjaZipQueue()`](app/Domains/Email/Services/EmailExportService.php) pada [`EmailExportService.php`](app/Domains/Email/Services/EmailExportService.php) yang memproses seluruh PDF PK pegawai secara efisien dengan manajemen memori DOMPDF berkala (`gc_collect_cycles()`).
  - Menerapkan pembagian berkas otomatis (*auto-chunking*) per 250 berkas PDF per arsip ZIP untuk unit kerja berskala besar (seperti Dinas Kesehatan), di mana setiap part tercatat otomatis sebagai baris riwayat tersendiri di tabel `export_histories`.
  - Berkas ZIP disimpan terpusat di direktori `uploads/exports/` dan dibersihkan secara otomatis setelah 3 hari oleh perintah `queue:clean-exports`.
- **Penyempurnaan Halaman Riwayat Laporan & Detail Unit Kerja**:
  - Memperbarui halaman [`history.php`](app/Views/email/exports/history.php) dengan identifikasi visual tipe ZIP (ikon arsip `fa-file-archive` amber) dan tombol **[Unduh ZIP]** langsung yang disajikan secara streaming melalui `response->download()`.
  - Mengubah aksi tombol dropdown **Batch PK** pada [`unit_kerja_detail.php`](app/Views/email/unit_kerja_detail.php) menjadi tautan langsung yang mendaftarkan job antrean dan mengarahkan pengguna ke halaman riwayat laporan, serta membersihkan modal dan script proses AJAX yang sudah usang.
  - Mendaftarkan rute antrean baru `email/export_perjanjian_kerja_zip/(:num)` pada [`Routes.php`](app/Config/Routes.php).

---

# [28 September 2026] — Penyempurnaan Tata Letak Dokumen PK, Penyelarasan Tag SRIKANDI, Standarisasi Modal Proses, dan Struktur Ekspor ZIP

- **Penyempurnaan Format & Tata Letak Dokumen Perjanjian Kerja (PK)**:
  - Memperbaiki pemutus halaman (*page break*) pada template dokumen PK ([`perjanjian_kerja_template.php`](app/Views/email/exports/perjanjian_kerja_template.php) dan [`perjanjian_kerja_pppk_template.php`](app/Views/email/exports/perjanjian_kerja_pppk_template.php)) dengan menempatkannya sebelum Pasal 12, memastikan Pasal 12, Pasal 13, dan tabel tanda tangan tersaji rapi dan utuh pada halaman penutup (10 halaman untuk PPPK Paruh Waktu dan 8 halaman untuk PPPK Penuh Waktu).
  - Menghapus penekanan cetak tebal (*bold*) pada angka dan kalimat terbilang nominal gaji di Pasal 6 agar selaras dengan draf resmi.
  - Menyesuaikan posisi koordinat tag tanda tangan `${ttd_pengirim2}` dan `${ttd_pengirim1}` menggunakan kelas `.sig-tag` (`padding-left: 65px`), memastikan posisi stempel QR barcode hasil unggah di aplikasi SRIKANDI terpusat presisi di atas nama penandatangan.
- **Standarisasi Penamaan Berkas & Struktur Arsip Ekspor ZIP**:
  - Mengubah prefix penamaan berkas ekspor PDF dan arsip ZIP dari `perjanjian_kerja_` menjadi `pk_` pada [`EmailExportService.php`](app/Domains/Email/Services/EmailExportService.php) dan [`EmailApiController.php`](app/Domains/Email/Controllers/EmailApiController.php):
    - Format PDF: `pk_pppk_{nama}_{nip}.pdf` dan `pk_pppk_paruh_waktu_{nama}_{nip}.pdf`.
    - Format ZIP: `pk_pppk_{unit_kerja}.zip` dan `pk_pppk_paruh_waktu_{unit_kerja}.zip`.
  - Menghapus pembuatan subfolder di dalam arsip ZIP, sehingga seluruh berkas PDF langsung tersimpan di *root* arsip ZIP (*flat*) karena tombol aksi ekspor antar jenis pegawai telah dipisahkan.
- **Standarisasi Desain Modal Proses (UI/UX)**:
  - Menyelaraskan struktur dan komponen visual modal progress ekspor massal (`exportProgressModal`) pada [`unit_kerja_detail.php`](app/Views/email/unit_kerja_detail.php) agar seragam dengan `modal-batch-tte` (status ikon spinner, persentase monospaced, dan progress bar `h-2 bg-slate-900`).
  - Menyederhanakan redaksi status agar ringkas dan lugas tanpa teks deskriptif yang berlebihan, dengan tetap menampilkan nama pegawai yang sedang diproses.
  - Memperbaiki pemanggilan modal menggunakan helper Flowbite (`openModal()` / `closeModal()`) untuk mengaktifkan efek backdrop blur gelap secara konsisten.
  - Menyelaraskan dimensi dan gaya progress bar pada modal Batch Password.

---

# [27 September 2026] — Penyempurnaan TTE PK, Desain QR Code Berlogo, Footer Srikandi Kondisional, dan Halaman Verifikasi

- **Penyempurnaan Visual & Interaktivitas QR Code TTE**:
  - Mengimplementasikan tata letak tanda tangan vertikal simetris (Model 1) dengan ukuran proporsional 80x80 px pada template dokumen Perjanjian Kerja ([`perjanjian_kerja_pppk_template.php`](app/Views/email/exports/perjanjian_kerja_pppk_template.php) dan [`perjanjian_kerja_template.php`](app/Views/email/exports/perjanjian_kerja_template.php)).
  - Menyematkan Logo Resmi Pemerintah Kabupaten Sinjai di tengah QR Code dengan resolusi warna asli (TrueColor GD) dan tingkat koreksi kesalahan tinggi (*High Error Correction* / `ecc=H`), memastikan QR Code tetap terbaca sempurna saat dipindai.
  - Menjadikan QR Code di dalam berkas PDF interaktif (*clickable hyperlink*) yang langsung mengarahkan ke URL verifikasi keabsahan dokumen saat diklik pada aplikasi pembaca PDF.
- **Footer Srikandi Kondisional**:
  - Menyederhanakan footer dokumen PDF menjadi pernyataan resmi BSrE: *"Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh Balai Sertifikasi Elektronik (BSrE), BSSN."*
  - Mengatur visibilitas footer agar **hanya tampil jika dokumen telah ditandatangani secara elektronik (TTE)**, menjaga kebersihan halaman pada draf perjanjian kerja yang belum ditandatangani.
- **Perbaikan Resolusi URL & Endpoint Verifikasi Publik**:
  - Memperbaiki pembentukan URL QR Code menggunakan `site_url('verifikasi/' . $email['user'])` yang dinamis sesuai domain/host aplikasi aktif.
  - Mengoptimalkan metode `profile()` pada [`EmailController.php`](app/Domains/Email/Controllers/EmailController.php) agar mendukung pencarian fleksibel melalui **Username/User**, **NIK**, maupun **NIP**, serta memvalidasi kepemilikan status Perjanjian Kerja sah.
  - Memperbarui judul kartu identitas pada halaman verifikasi ([`verify.php`](app/Views/email/verify.php)) menjadi **Verifikasi Akun**.
- **Penyederhanaan Perilaku Alert**:
  - Menghapus animasi transisi, sliding, dan fade-out pada toast notifikasi dan flash message ([`main.php`](app/Views/layouts/main.php), [`portal_pk_dashboard.php`](app/Views/email/portal_pk_dashboard.php), [`login.php`](app/Views/auth/login.php), [`portal_pk_login.php`](app/Views/auth/portal_pk_login.php)), sehingga proses penutupan pesan alert berjalan instan tanpa jeda gerakan visual.

---

# [25 September 2026] — Peluncuran Fitur Tanda Tangan Elektronik (TTE) Bupati untuk Perjanjian Kerja (TTE PK)

- **Modul Antrean & Manajemen TTE PK (`/tte-pk`)**:
  - Mengembangkan modul baru antrean TTE Bupati melalui [`TteBupatiController.php`](app/Domains/Email/Controllers/TteBupatiController.php) dan antarmuka [`tte_bupati.php`](app/Views/email/tte_bupati.php) dengan pembagian menu **PK PPPK** (`/tte-pk/pppk`) dan **PK PPPK PW** (`/tte-pk/pppk-pw`).
  - Menyediakan tab filter **Menunggu TTE** dan **Lengkap** dengan indikator counter dinamis serta pagination 20 data per halaman.
  - Mengintegrasikan filter Unit Kerja Induk (Parent) dengan fitur pencarian interaktif Choices.js, yang secara otomatis memfilter dokumen pegawai pada unit induk beserta seluruh unit kerja anak di bawahnya.
  - Mendukung eksekusi **TTE Tunggal** dan **TTE Massal (Batch Sign)** via API BSrE menggunakan tag koordinat `${ttd_pengirim2}` dan QR Code verifikasi publik.
  - Menerapkan pengaman otomatis pada proses Batch Sign: menghentikan eksekusi seketika jika terjadi kegagalan otentikasi (401/unauthorized/passphrase salah/terblokir) untuk melindungi akun BSrE dari pemblokiran.
- **Menu Navigasi Sidebar Baru (`TTE PK`)**:
  - Menambahkan menu accordion **TTE PK** pada [`sidebar.php`](app/Views/components/sidebar.php) khusus untuk role `super_admin` dengan badge counter dokumen yang menunggu tanda tangan bupati.
  - Menyediakan sub-menu **PK PPPK** dan **PK PPPK PW** dengan penanganan *active state* presisi (mencocokkan *path URL* bersih guna mencegah benturan substring atau hilangnya status aktif akibat query parameter pencarian/filter).
- **TTE Bupati di Halaman Detail Pegawai & Alur Ekspor Berkas**:
  - Menambahkan aksi modal TTE Bupati langsung pada seksi Perjanjian Kerja di [`detail.php`](app/Views/email/detail.php) untuk akun PPPK yang telah bertandatangan mandiri (`signed_pppk`).
  - Memperbarui [`EmailExportController.php`](app/Domains/Email/Controllers/EmailExportController.php) dan [`PortalPkController.php`](app/Domains/Email/Controllers/PortalPkController.php) agar otomatis memprioritaskan penyajian dan unduhan berkas PDF final lengkap bertandatangan Bupati (`signed_final_...`).
- **Perbaikan Bug & Peningkatan UI Antrean TTE Bupati**:
  - Memperbaiki bug kritis pada [`TteBupatiController.php`](app/Domains/Email/Controllers/TteBupatiController.php) di mana filter `unit_kerja_id`, `search`, dan `status_asn_id` tidak diterapkan ke query builder utama akibat refactoring sebelumnya, menyebabkan filter Unit Kerja dan pencarian tidak berfungsi.
  - Menyederhanakan navigasi tab menjadi 3 tab: **Menunggu TTE Bupati**, **Belum TTE PPPK**, dan **Selesai**, dengan label dan counter yang lebih jelas dan tidak duplikat.
  - Memperbarui *empty state* menjadi singkat ("Tidak ada dokumen") untuk mengurangi kepadatan tampilan.
  - Memperbaiki tampilan dropdown Choices.js agar item yang dipilih ditampilkan dalam satu baris dengan elipsis, mencegah teks melebar ke bawah.
  - Menyesuaikan label tab "Belum TTE" agar dinamis sesuai konteks halaman: **Belum TTE PPPK** di `/tte-pk/pppk`, **Belum TTE PPPK PW** di `/tte-pk/pppk-pw`, dan **Belum TTE** di halaman umum.
  - Memperbaiki `base_route` pada halaman umum TTE PK dari `tte-bupati` ke `tte-pk` agar URL navigasi tab konsisten.
  - Mempersingkat seksi **Berkas TTE** pada halaman detail pegawai ([`detail.php`](app/Views/email/detail.php)): label diubah dari "Status & Berkas TTE" menjadi "Berkas TTE", teks tombol dipersingkat ("Unduh Lengkap", "Unduh TTE PPPK"), prefix "Bupati:" dihapus dari tampilan tanggal, dan fallback text dipersingkat menjadi "Belum ada berkas."
  - Menyederhanakan card **Perjanjian Kerja (PK)** di halaman detail: masa kontrak ditampilkan satu baris inline (tanpa dua box terpisah), teks gaji terbilang dihapus, label field diperhalus, padding empty state dikurangi.
  - Menghapus tombol duplikat **"Export PK"** dari header halaman detail — akses unduh dipusatkan di dalam card PK dengan tiga varian: "Unduh Lengkap" (completed), "Unduh TTE PPPK" (signed_pppk), dan "Draft PK" (unsigned/draft).
- **Skema Basis Data & Konfigurasi**:
  - Menambahkan migrasi [`2026-09-25-142500_AddTteBupatiColumnsToPkTable.php`](app/Database/Migrations/2026-09-25-142500_AddTteBupatiColumnsToPkTable.php) untuk menambahkan kolom `tte_bupati_at`, `tte_bupati_file`, dan `tte_bupati_ip` pada tabel `pk`.
  - Memperbarui [`PkModel.php`](app/Domains/Email/Models/PkModel.php) dengan penambahan `allowedFields` baru dan helper method `withPegawaiDetails()` yang memuat relasi data pegawai, unit kerja hierarki, dan status ASN.
  - Mendukung konfigurasi environment `BSRE_BUPATI_NIK` pada `.env` untuk kemudahan pengisian otomatis NIK penandatangan pada seluruh modal TTE.

---

# [24 September 2026] — Peluncuran Portal TTE Perjanjian Kerja (PK) untuk PPPK

- **Penyederhanaan & Konsistensi Antarmuka Portal PPPK (`/portal-pk`)**:
  - Memindahkan penempatan alert notifikasi error pada [`login.php`](app/Views/auth/login.php) dan [`portal_pk_login.php`](app/Views/auth/portal_pk_login.php) dari bagian atas kartu ke bagian bawah form tepat di atas tombol submit "Masuk", mencegah pergeseran elemen input form saat terjadi kesalahan validasi.
  - Menghilangkan notifikasi non-error pada halaman login untuk menjaga antarmuka tetap bersih dan minimalis.
  - Mengoptimalkan penanganan validasi login pada [`PortalPkController.php`](app/Domains/Email/Controllers/PortalPkController.php) dengan pesan error spesifik dan ringkas: membedakan NIP tidak terdaftar ("NIP tidak terdaftar."), NIP berstatus non-PPPK ("NIP yang diinput bukan PPPK."), dan ketidakcocokan kredensial ("NIK atau tanggal lahir tidak sesuai.").
  - Menyesuaikan toleransi *rate limiter* autentikasi portal menjadi 10 kali per 10 menit dengan perhitungan waktu tunggu dinamis, serta otomatis membersihkan throttle key saat berhasil login.
  - Menyelaraskan alert notifikasi pada [`portal_pk_dashboard.php`](app/Views/email/portal_pk_dashboard.php) di bagian atas konten utama (identik dengan layout dasbor email utama) lengkap dengan auto-dismiss 5 detik dan MutationObserver untuk membersihkan sisa ruang kontainer secara otomatis.
  - Menyederhanakan tampilan halaman autentikasi [`portal_pk_login.php`](app/Views/auth/portal_pk_login.php) agar selaras dengan desain minimalis *Slate Clean Government* pada [`login.php`](app/Views/auth/login.php).
  - Menghilangkan ornamen visual berlebih, merapikan struktur form input (NIP, NIK, Tanggal Lahir), serta mengintegrasikan auto-dismiss flash message.
  - Mempersingkat teks tautan navigasi di halaman masuk ([`login.php`](app/Views/auth/login.php)) menjadi "Portal TTE PPPK &rarr;".
  - Memperbaiki styling global placeholder input (`input::placeholder` / `textarea::placeholder`) pada [`input.css`](public/css/input.css) dengan warna slate halus (`text-slate-400`) dan bobot normal (`font-normal`), serta merapikan teks panduan placeholder pada form login utama dan portal.
  - Menyesuaikan meta title halaman portal di [`PortalPkController.php`](app/Domains/Email/Controllers/PortalPkController.php) dan [`portal_pk_login.php`](app/Views/auth/portal_pk_login.php) menjadi "Portal TTE PPPK | Sistem Identitas Digital", menyelaraskan title halaman login di [`AuthController.php`](app/Domains/Auth/Controllers/AuthController.php) menjadi "Masuk | Sistem Identitas Digital", serta melengkapi tag OpenGraph dan Twitter card.
  - Menyelaraskan desain dashboard portal di [`portal_pk_dashboard.php`](app/Views/email/portal_pk_dashboard.php) dengan standar aplikasi (kartu `rounded-lg`, header slate, footer copyright resmi).
  - Memperbarui teks tombol eksekusi tanda tangan menjadi "Tandatangani" (menggantikan "Bubuhkan TTE").
  - Memperbaiki pemetaan kolom unit kerja dan status ASN pada [`PortalPkController.php`](app/Domains/Email/Controllers/PortalPkController.php) serta menampilkan unit kerja dan unit kerja induk secara presisi pada kartu data aparatur.
- **Portal Publik Mandiri PPPK (`/portal-pk`)**:
  - Mengembangkan portal terpisah bagi aparatur PPPK dan PPPK Paruh Waktu untuk mengakses dan menandatangani dokumen Perjanjian Kerja secara digital melalui [`PortalPkController.php`](app/Domains/Email/Controllers/PortalPkController.php).
  - Menerapkan mekanisme masuk berbasis verifikasi identitas 3 faktor (NIP 18 digit, NIK 16 digit, dan Tanggal Lahir) dengan proteksi *rate limiting* maksimal 5 kali percobaan gagal per 15 menit.
- **Integrasi Tanda Tangan Elektronik (TTE) BSrE**:
  - Menambahkan method `signPdf()` pada [`BsreApi.php`](app/Shared/Libraries/BsreApi.php) yang terhubung ke endpoint resmi `POST /api/sign/pdf` pada BSrE E-Sign Client Service.
  - Memanfaatkan penandaan tag koordinat `${ttd_pengirim1}` pada lembar PK untuk pembubuhan stempel visual QR Code verifikasi dokumen secara presisi.
  - Passphrase BSrE diproses secara aman langsung ke API tanpa pernah disimpan di basis data lokal maupun di session.
- **Skema & Manajemen Berkas PDF**:
  - Menambahkan kolom `tte_status`, `tte_pegawai_at`, `tte_pegawai_file`, dan `tte_pegawai_ip` pada tabel `pk` melalui migrasi [`AddTteColumnsToPkTable.php`](app/Database/Migrations/2026-09-24-165500_AddTteColumnsToPkTable.php).
  - Menyediakan *live embedded preview* dokumen PDF serta fitur unduh berkas PK bertandatangan secara instan.
  - Menyempurnakan ketahanan deteksi path font Bookman Old Style dan logo Garuda pada [`EmailExportService.php`](app/Domains/Email/Services/EmailExportService.php), [`perjanjian_kerja_template.php`](app/Views/email/exports/perjanjian_kerja_template.php), dan [`perjanjian_kerja_pppk_template.php`](app/Views/email/exports/perjanjian_kerja_pppk_template.php).
- **Antarmuka & Navigasi**:
  - Menambahkan antarmuka login verifikasi di [`portal_pk_login.php`](app/Views/auth/portal_pk_login.php) dan dashboard interaktif di [`portal_pk_dashboard.php`](app/Views/email/portal_pk_dashboard.php).
  - Menambahkan kartu layanan "TTE PPPK" pada grid halaman beranda [`landing.php`](app/Views/home/landing.php) dan tautan pintas di halaman [`login.php`](app/Views/auth/login.php).

---

# [24 September 2026] — Penghapusan Integrasi Autentikasi SSO Simpeg

- **Autentikasi Lokal Mandiri**:
  - Menghapus integrasi Single Sign-On (SSO) Simpeg ASN dari [`AuthService.php`](app/Domains/Auth/Services/AuthService.php), sehingga autentikasi login kini sepenuhnya memvalidasi password lokal yang tersimpan di basis data secara aman.
  - Menghapus metode `authenticate()` pada [`PegawaiApi.php`](app/Shared/Libraries/PegawaiApi.php) yang sebelumnya digunakan untuk memverifikasi kredensial ke API Simpeg.
- **Penyederhanaan Manajemen User**:
  - Menghapus ketergantungan pencarian NIP ke API Simpeg (`checkNip` / `auth/users/check_nip`) pada [`UserManagementController.php`](app/Domains/Auth/Controllers/UserManagementController.php) dan [`Routes.php`](app/Config/Routes.php).
  - Memperbarui form penambahan user di [`user_add.php`](app/Views/auth/user_add.php) menjadi form pembuatan pengguna lokal standar dengan input username, nama lengkap, password (min. 6 karakter), dan role akses.
  - Menambahkan kolom input nama lengkap pada form edit user di [`user_edit.php`](app/Views/auth/user_edit.php) dan memperbarui penanganan data pada method `update()`.

---

# [23 September 2026] — Penambahan Fitur Arsip Riwayat Kontrak Perjanjian Kerja (PK)

- **Tabel & Trigger Riwayat Kontrak (`pk_histories`)**:
  - Menambahkan tabel `pk_histories` melalui migrasi [`CreatePkHistoriesTable.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Database/Migrations/2026-09-23-162000_CreatePkHistoriesTable.php) untuk mencatat arsip seluruh kontrak lama pegawai setiap kali terjadi pembaruan data Perjanjian Kerja (PK).
  - Mengimplementasikan database trigger `trg_pk_before_update` di level MySQL pada tabel `pk` agar data kontrak lama otomatis terarsip saat nomor kontrak atau masa kontrak diperbarui (baik melalui Web UI maupun skrip query massal).
- **Model & Service Riwayat PK**:
  - Menambahkan [`PkHistoryModel.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Models/PkHistoryModel.php) untuk mengelola data tabel `pk_histories`.
  - Menambahkan method `savePk()` dan `getHistories()` pada [`PkModel.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Models/PkModel.php).
  - Memperbarui `getEmailDetail()` pada [`EmailService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailService.php) agar otomatis mengikutsertakan data riwayat kontrak (`pk_histories`).
  - Menyempurnakan penanganan pembaruan data PK pada `updatePk()` di [`EmailController.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Controllers/EmailController.php).
- **Tampilan Riwayat Kontrak pada Antarmuka Pengguna**:
  - Menambahkan tabel *Riwayat Kontrak Sebelumnya* pada kartu Perjanjian Kerja di [`detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/detail.php) untuk menampilkan nomor PK lama, masa kontrak (TMT awal s/d akhir), nominal gaji, dan waktu pengarsipan.

---

# [22 September 2026] — Pembaruan Template Perjanjian Kerja (PK) PPPK Paruh Waktu

- **Pembaruan Klausul & Tanggal Template Perjanjian Kerja PPPK Paruh Waktu**:
  - Menyesuaikan tanggal pembuatan perjanjian kerja pada preamble template [`perjanjian_kerja_template.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/perjanjian_kerja_template.php) menjadi `JUMAT, DUA PULUH LIMA SEPTEMBER DUA RIBU DUA PULUH ENAM` (25 September 2026) sesuai format draf terbaru.
  - Memperbarui masa kerja sebelumnya pada Pasal 1 menjadi `01 Tahun 00 Bulan` serta merapikan pemisah rentang tanggal kontrak menjadi `s.d.`.
  - Menyelaraskan redaksional Pasal 6 ayat (5) dan (6) terkait jaminan dan tunjangan gaji sesuai dokumen draf resmi.

---

# [22 September 2026] — Penambahan Filter Status ASN pada Penamaan Berkas Ekspor & Riwayat Laporan

- **Penambahan Filter ASN pada Penamaan Berkas Laporan**:
  - Menambahkan method pembantu `getAsnSuffix()` pada [`EmailExportService.php`](app/Domains/Email/Services/EmailExportService.php) untuk mendeteksi filter ASN aktif (`PNS`, `PPPK`, atau `PPPK PARUH WAKTU`).
  - Memperbarui pembentukan nama berkas ekspor PDF Unit Kerja (`PDF_UNIT_KERJA`) dan PDF Detail Akun Pegawai (`PDF_DETAIL_AKUN`) agar menyertakan status ASN yang difilter ke dalam format nama berkas (`[unit]_[asn]_[bulan]_[tahun].pdf` dan `[unit]_detail_akun_[asn]_[bulan]_[tahun].pdf`).
  - Menyesuaikan penamaan berkas pada ekspor Excel (`.xlsx`) dan CSV/ZIP agar konsisten mencantumkan status ASN yang dipilih.
  - Memastikan berkas laporan dengan filter ASN berbeda dalam unit kerja yang sama tidak saling menimpa (*overwrite*) serta mempermudah identifikasi berkas pada menu **Riwayat Laporan** (`reports/history`).

---

# [21 September 2026] — Penyempurnaan Normalisasi Jabatan & Sinkronisasi Otomatis Status Pimpinan

- **Penyempurnaan Normalisasi Jabatan Pasca Pelantikan & Mutasi**:
  - Memperbaiki logika inferensi pimpinan dari unit kerja pada [`EmailService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailService.php) dengan menambahkan pengaman `$isGenericPimpinan` dan `$isSpecificNonTopLeader` agar jabatan fungsional maupun pelaksana (seperti `Auditor`, `Pengawas`, `PPUPD`, `Guru`, `Dokter`, `Perawat`, `Analis`, `Penelaah`, `Penata Kelola`, serta seluruh jenjang keahlian/keterampilan) tidak tertimpa menjadi jabatan pimpinan puncak OPD (`INSPEKTUR`, `KEPALA DINAS`, `KEPALA BADAN`, `CAMAT`, dll.).
  - Menstandarisasi nomenklatur PPUPD (`PENGAWAS PENYELENGGARAAN URUSAN PEMERINTAHAN DAERAH`) sesuai PermenPAN-RB No. 36/2020.
  - Menambahkan penanganan normalisasi khusus `KEPALA BPBD` $\rightarrow$ `KEPALA BADAN` dan `SEKRETARIS BPBD` $\rightarrow$ `SEKRETARIS BADAN`.
  - Menambahkan dukungan penambahan kata `AHLI` pada profesi fungsional keahlian baru (PPUPD, Pengawas Sekolah, Penilik, Penata Kelola, Penelaah Teknis Kebijakan).
  - Menyempurnakan pembersihan dan pemetaan Kepala Bagian di lingkungan Sekretariat Daerah.
- **Otomatisasi Sinkronisasi Status Pimpinan**:
  - Menambahkan method `isPimpinanJabatan()` pada [`EmailService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailService.php) untuk memvalidasi secara presisi jabatan pimpinan definitif Pemkab Sinjai.
  - Memperbarui alur `syncPegawaiFromApi()` agar otomatis menyinkronkan kolom `pimpinan` (diturunkan ke `0` jika pejabat mengalami rotasi/mutasi ke jabatan fungsional/pelaksana, dan `1` jika menjabat posisi pimpinan resmi), serta mereset `pimpinan_desa` ke `0` untuk pegawai PNS.
- **Pembaruan Dinamis Badge Pimpinan OPD di Detail Akun**:
  - Menambahkan identifikasi atribut `id="badge-pimpinan-opd"` pada elemen badge Pimpinan OPD di [`detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/detail.php).
  - Menyertakan nilai `pimpinan` pada seluruh skenario respon data sinkronisasi pegawai di [`EmailService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailService.php) dan [`EmailApiController.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Controllers/EmailApiController.php).
  - Memperbarui `syncSinglePegawai` pada [`sync-helper.js`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/public/js/sync-helper.js) agar langsung menampilkan atau menyembunyikan badge **Pimpinan OPD** secara instan sesuai respon status pimpinan terbaru tanpa memuat ulang halaman.
- **Penanganan Komprehensif Rate Limit API SIMPEG**:
  - Menerapkan *safe pacing* 1,1 detik (`1100ms`) pada [`PegawaiSyncService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Shared/Services/PegawaiSyncService.php), [`sync-helper.js`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/public/js/sync-helper.js), dan [`unit_kerja_detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/unit_kerja_detail.php) untuk menjaga lalu lintas pemanggilan konstan di angka ~54 req/menit (di bawah batas 60 req/menit SIMPEG).
  - Menambahkan *circuit breaker* dan cooldown 15 detik berbasis cache pada [`PegawaiApi.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Shared/Libraries/PegawaiApi.php) saat terdeteksi HTTP 429 atau teks `Too Many Requests`.
  - Memperbaiki deteksi respon rate limit pada [`EmailService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailService.php) agar pesan error pembatasan tidak lagi disalahartikan sebagai "Data Tidak Ditemukan", serta mengembalikan status HTTP 429 pada [`EmailApiController.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Controllers/EmailApiController.php).
  - Mengoptimasi pemindaian Plt lintas OPD pada `getAllPltAssignments()` dengan memperpanjang cache menjadi 6 jam, menambahkan mikro-jeda 150ms antar unit, dan penghentian otomatis saat mendeteksi rate limit.
- **Perbaikan Tampilan Badge Status Sinkronisasi Jabatan**:
  - Menambahkan kelas `items-start` pada container `.jabatan-sync-target` di [`unit_kerja_detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/unit_kerja_detail.php) dan [`pimpinan.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/pimpinan.php) untuk mencegah perilaku *default* CSS flex column (`align-items: stretch`) meregangkan elemen turunan secara penuh.
  - Memperbarui badge `NO DATA`, `NO DATA API`, `ANTREAN ULANG`, `RATE LIMIT`, `FAILED`, dan `ERROR` pada [`sync-helper.js`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/public/js/sync-helper.js) dan [`unit_kerja_detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/unit_kerja_detail.php) dengan kelas `inline-flex items-center w-fit self-start` agar selalu tampil kompak (*compact/fit-content*) dan tidak meregang memenuhi lebar kolom (*full width*).
- **Normalisasi Singkatan Jabatan Bertitik & Preservasi UPTD**:
  - Menyempurnakan pembersihan singkatan jabatan struktural berakhiran tanda titik (`Kasubag.`, `Kasubbag.`, `Kabid.`, `Kasi.`, `Sekdis.`, `Sekban.`) pada [`EmailService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailService.php) agar tanda titik tidak tertinggal menjadi bagian nama jabatan hasil normalisasi.
  - Memperbaiki ekspansi `Kasubag. TU` / `Kasubbag. TU` menjadi `KEPALA SUB BAGIAN TATA USAHA` pada instansi non-Puskesmas.
  - Memperbaiki aturan pembersihan entitas lokasi agar nama UPTD definitif (seperti `UPTD PENGUJIAN KENDARAAN BERMOTOR`) tetap dipertahankan pada jabatan Kasubag TU / Seksi UPTD dan hanya dibersihkan jika didahului preposisi `PADA` atau `DI`.

---

# [9 September 2026] — Pembersihan & Pengembalian Alur Standar Sinkronisasi TTE

- **Penghapusan Fitur Sinkronisasi NIK & Email Terdaftar BSrE**:
  - Menghapus kolom `tte_source` dan `email_bsre` dari tabel `emails` melalui migrasi [`DropTteSourceAndEmailBsreFromEmails.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Database/Migrations/2026-09-09-214140_DropTteSourceAndEmailBsreFromEmails.php) serta menghapusnya dari [`EmailModel.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Models/EmailModel.php).
  - Menghapus rute `POST bsre/check-nik` pada [`Routes.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Config/Routes.php) dan method `checkNikStatus()` pada [`BsreController.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Controllers/BsreController.php).
  - Mengembalikan alur sinkronisasi status TTE pada [`BsreController.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Controllers/BsreController.php), [`TteSyncService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Shared/Services/TteSyncService.php), dan CLI [`SyncTteUnit.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Commands/SyncTteUnit.php) murni berbasis alamat email resmi dinas `@sinjaikab.go.id`.
  - Menghapus field input manual pada [`edit_profile.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/edit_profile.php) dan penanganannya pada [`EmailController.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Controllers/EmailController.php).
  - Membersihkan elemen antarmuka pada [`detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/detail.php) dan [`unit_kerja_detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/unit_kerja_detail.php) dari badge penanda tambahan dan fungsi pengecekan NIK.
- **Perbaikan Bug Render Status TTE Detail Akun**:
  - Memperbaiki `SyntaxError` pemanggilan fungsi asinkron pada `syncBsreStatus()` di [`detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/detail.php).
  - Merender badge Status TTE awal langsung dari sisi server (PHP) untuk menghilangkan kendala *loading/pulsing skeleton* saat halaman dimuat.
- **Aset & Antarmuka**:
  - Mengompilasi ulang berkas CSS Tailwind (`npm run build`).

---

# [7 September 2026] — Optimalisasi & Perapian Format Notifikasi Ringkasan Telegram

- **Format Notifikasi Telegram Ringkas & Kontekstual**:
  - Menyempurnakan format notifikasi ringkasan sinkronisasi (`sync:all`) pada [`QueueWorker.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Commands/QueueWorker.php) dengan menampilkan objek/target sinkronisasi (`🎯`) dan jumlah akun yang diperiksa (`📊`).
  - Mengubah penyajian daftar akun bermasalah (TTE Expired, Kuota Kritis, dan Domain Expired) pada [`AlertService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Shared/Services/AlertService.php) agar to-the-point dan memiliki konteks yang jelas, menggantikan kartu profil besar yang sebelumnya membingungkan.
  - Membatasi panjang teks per baris agar tidak bertumpuk atau terpotong pada layar ponsel Telegram, dengan memisahkan nama (`👤`), instansi/unit kerja (`🏛️`), dan email (`📧`) ke dalam baris masing-masing secara rapi.
  - Menggunakan ikon kontekstual spesifik (`🎯`, `📊`, `⚠️`, `👤`, `🏛️`, `📧`, `🌐`, `⏳`, `✅`) serta menghilangkan karakter ambigu seperti `/` dan alternatif teks yang berlebihan (`Semua Aktif`, `Semua Normal`).
  - Menyelaraskan label target/objek sinkronisasi (`🎯`) agar 100% konsisten antara notifikasi saat dimulai (`SyncAllCommand.php`) dan saat selesai (`QueueWorker.php`) menggunakan method terpusat `AlertService::getSyncObjectName()` (`TTE Pimpinan`, `Email & Website`, `Data & TTE Pegawai`, `Data Pegawai`, `TTE Pegawai`, `Semua Data`).
  - Menghilangkan penayangan status normal pada notifikasi ringkasan (seperti "Semua Normal" atau "Semua Aktif") saat tidak ada akun/domain bermasalah agar pesan tetap ringkas, serta memperbarui judul seksi domain menjadi "Domain Expired <30 Hari" dengan pelabelan hari yang akurat (`Expired` atau `Sisa X hari`).

---

# [7 September 2026] — Penghapusan Efek Animasi Tombol & Penyelarasan UI Statis

- **Penghapusan Animasi Hover & Transform Tombol**:
  - Menghapus efek rotasi ikon, pembesaran skala, dan transisi transform (`group-hover:rotate-180`, `group-hover:scale-110`, `transition-transform duration-500`) pada seluruh tombol aksi di aplikasi, termasuk tombol **Sync cPanel** di dasbor ([`home/index.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/home/index.php)) serta tombol **Sync TTE** dan **Sync Pegawai** pada halaman ASN ([`pns_list.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/pns_list.php), [`pppk_list.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/pppk_list.php), dan [`pppk_pw_list.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/pppk_pw_list.php)).
  - Menghapus animasi hover scale (`hover:scale-[1.02]`) dan pergeseran panah (`group-hover:translate-x-1`) pada tombol dan kartu di halaman depan ([`landing.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/home/landing.php)).
  - Menghapus efek animasi skala tombol (`hover:scale-[1.01] active:scale-[0.99]`) pada formulir helpdesk ([`public_form.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/helpdesk/public_form.php)), konfirmasi laporan ([`public_success.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/helpdesk/public_success.php)), dan halaman verifikasi gagal ([`error.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/error.php)).
  - Menghapus animasi putar (`hover:rotate-180 duration-500`) pada indikator tukar data akun ([`swap_data.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/swap_data.php)).
  - Menghapus animasi putar panah chevron dropdown pada tombol **Export**, **Batch PK**, dan **Sync** di [`pimpinan.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/pimpinan.php) dan [`unit_kerja_detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/unit_kerja_detail.php).
  - Menghapus animasi `transition-transform` pada panah navigasi submenu sidebar ([`sidebar.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/components/sidebar.php)), dropdown profil pengguna header ([`main.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/layouts/main.php)), serta kartu daftar unit kerja dan eselon ([`unit_kerja_list.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/unit_kerja_list.php), [`eselon_list.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/eselon_list.php)).
- **Standardisasi Tampilan Tombol**:
  - Menyelaraskan tombol aksi formulir Unit Kerja ([`unit_kerja/add.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/unit_kerja/add.php), [`unit_kerja/edit.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/unit_kerja/edit.php)) menggunakan kelas komponen baku `btn btn-solid` dan `btn btn-outline`.
- **Aset & Antarmuka**:
  - Mengompilasi ulang berkas CSS Tailwind (`npm run build`).

---

# [7 September 2026] — Fitur Tombol Sinkronisasi cPanel di Dasbor & Pembaruan Otomatis Cache

- **Tombol Sinkronisasi cPanel di Dasbor**:
  - Menambahkan tombol aksi **Sync cPanel** (`btn btn-outline`) pada header halaman dasbor ([`index.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/home/index.php)) untuk mempermudah administrator (`admin` & `super_admin`) menyinkronkan data akun dan kuota email cPanel secara on-demand.
  - Mengintegrasikan dialog konfirmasi, animasi proses sinkronisasi, dan penayangan modal hasil sinkronisasi (`global-sync-result-modal`) lengkap dengan statistik akun disinkronkan dan dihapus.
- **Rute & Endpoint Sinkronisasi Dasbor**:
  - Menambahkan method `syncCpanel()` pada [`HomeController.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Dashboard/Controllers/HomeController.php) dengan proteksi peran otorisasi, penyesuaian batas waktu eksekusi (`set_time_limit`), dan penanganan galat.
  - Mendaftarkan rute `POST dashboard/sync_cpanel` dan `POST dashboard/sync-cpanel` pada [`Routes.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Config/Routes.php).
- **Pembaruan Otomatis Cache & Pemanasan Cache (Cache Warm-Up)**:
  - Menambahkan method `updateDashboardCache()` pada [`CacheService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Shared/Services/CacheService.php) untuk menghapus cache lama dan segera melakukan kalkulasi ulang serta pemanasan (*warm-up*) data ringkasan dasbor.
  - Memperbarui [`SyncService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Shared/Services/SyncService.php) agar otomatis memperbarui timestamp `last_sync_cpanel` dan menjalankan pembaruan cache dasbor setiap kali sinkronisasi cPanel berhasil.
  - Menyertakan [`TanggalHelper.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Shared/Helpers/TanggalHelper.php) pada [`DashboardService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Dashboard/Services/DashboardService.php) untuk memastikan fungsi tanggal (`bulanSekarang`, `tahunSekarang`) dapat dieksekusi secara aman di berbagai konteks (web maupun CLI/worker).
- **Aset & Antarmuka**:
  - Membangun dan mengompilasi berkas CSS Tailwind (`npm run build`).

---

# [1 September 2026] — Penyelarasan Hierarki Unit PDF, Pengaman Dev cPanel & Perapian Sinkronisasi Pegawai

- **Penyelarasan Kolom & Dokumen PDF**:
  - Mengubah header kolom tabel PDF dari `NAMA` menjadi `NAMA / JABATAN` pada [`account_detail_pdf.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/account_detail_pdf.php) dan [`unit_kerja_pdf.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/unit_kerja_pdf.php).
  - Menyelaraskan urutan hierarki unit kerja pada [`pimpinan_pdf.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/pimpinan_pdf.php) agar sesuai dengan tabel web (Unit Induk di atas dengan warna abu-abu, Sub Unit di bawah dengan teks standar normal tanpa *bold*).
  - Mengatur kondisi penayangan jabatan & unit Plt pada tabel dan PDF unit kerja definitif ([`unit_kerja_detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/unit_kerja_detail.php), [`unit_kerja_pdf.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/unit_kerja_pdf.php), [`account_detail_pdf.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/account_detail_pdf.php)): ditampilkan jika penugasan Plt berada di **unit kerja/OPD yang sama**, dan disembunyikan jika penugasan Plt berada di **OPD eksternal berbeda**.
  - Memperbarui tampilan kolom Unit Kerja & Jabatan ketika akun Plt dilihat dari unit penugasannya ([`unit_kerja_detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/unit_kerja_detail.php), [`unit_kerja_pdf.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/unit_kerja_pdf.php), [`account_detail_pdf.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/account_detail_pdf.php)): teks jabatan Plt utama diberi warna amber (`text-amber-700`) dan hanya menampilkan hierarki sub-unit penugasan Plt-nya (bukan unit definitif luar).
  - Menerapkan **pengurutan hierarki struktural pejabat dan sub-unit** pada tabel dan PDF unit kerja ([`EmailService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailService.php), [`EmailExportService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailExportService.php)): memprioritaskan pejabat struktural bereselon (Eselon II $\rightarrow$ III $\rightarrow$ IV) di posisi teratas, mengurutkan kelompok **Asisten Sekda** sebelum **Staf Ahli Bupati**, disusul para **Kepala Bagian** dan staf pelaksana per sub-unit.
- **Penyederhanaan Pesan Notifikasi**:
  - Mempersingkat pesan notifikasi antrean ekspor PDF pada [`EmailExportController.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Controllers/EmailExportController.php) menjadi `Ekspor PDF berhasil ditambahkan ke antrean.`.
- **Pengaman Environment Pengembangan/Lokal (cPanel Mock)**:
  - Menerapkan mekanisme *bypass/mock* pada [`CpanelApi.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Shared/Libraries/CpanelApi.php) dan [`SyncService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Shared/Services/SyncService.php) saat berjalan di lingkungan lokal (`CI_ENVIRONMENT = development` atau `CPANEL_MOCK = true`), sehingga seluruh request cPanel tidak menembus server live produksi.
- **Logika Sinkronisasi Pegawai PNS & Resolusi Sub Unit Plt**:
  - Menambahkan pengisian otomatis kolom NIK dari respon API SIMPEG (`data_pegawai`) jika NIK di database lokal masih kosong pada [`EmailService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailService.php).
  - Menambahkan *skeleton loading pulse* pada field NIK serta memperbarui interaktivitas DOM pada halaman Detail Akun ([`detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/detail.php), [`sync-helper.js`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/public/js/sync-helper.js)).
  - Merapikan struktur *skeleton pulse* pada tabel unit kerja ([`unit_kerja_detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/unit_kerja_detail.php), [`sync-helper.js`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/public/js/sync-helper.js)) agar secara adaptif menampilkan pulse ganda (slate & amber) untuk jabatan ber-Plt dan pulse tunggal untuk jabatan non-Plt, serta mempertahankan kestabilan label status ASN.
  - Menambahkan dukungan pemetaan sub unit anak untuk formasi **Kelurahan**, **Desa**, serta normalisasi variasi penulisan garis miring (`BARANG/JASA` $\rightarrow$ `BARANG DAN JASA`) pada penugasan Plt di [`EmailService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailService.php).
  - Menyesuaikan filter antrean sinkronisasi pada [`sync-helper.js`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/public/js/sync-helper.js) agar secara ketat hanya mengeksekusi akun ber-NIP (`nip !== ''`) dan bukan berstatus PPPK/Non-ASN.
- **Fitur Pembersihan Mailbox & Penanganan Akun Disusupi**:
  - Menambahkan opsi checkbox *Kosongkan storage email* pada formulir Edit Password ([`edit_password.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/edit_password.php)).
  - Mengimplementasikan pustaka socket IMAP native ([`ImapMailboxCleaner.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Shared/Libraries/ImapMailboxCleaner.php)) untuk mengosongkan seluruh folder mailbox (`INBOX`, `Sent`, `Trash`, `Spam`, `Drafts`, dll.) dan mengeksekusi `EXPUNGE` saat akun mengalami insiden penyusupan spam.
  - Mengintegrasikan pembersihan antrean email tertahan cPanel (`delete_held_messages`) serta pembaruan otomatis statistik kuota penyimpanan lokal pada [`EmailService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailService.php) dan [`EmailController.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Controllers/EmailController.php).
- **Aset & Antarmuka**:
  - Membangun dan mengompilasi berkas CSS Tailwind (`npm run build`).

---

# [31 Agustus 2026] — Integrasi Hierarki Sub Unit Kerja Plt

- **Dukungan Hierarki Sub Unit Kerja Plt**:
  - Menambahkan relasi *left join* `parent_unit_kerja_plt` pada [`EmailModel.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Models/EmailModel.php) untuk mengambil nama unit induk dan sub unit penugasan Plt.
  - Memperbarui logika sinkronisasi jabatan Plt pada [`EmailService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailService.php) agar otomatis memetakan nama bagian/divisi ke sub unit kerja terkait (seperti *Bagian Pengadaan Barang dan Jasa* di bawah *Sekretariat Daerah*).
  - Menyelaraskan tampilan unit kerja Plt berjenjang (induk & sub unit) pada antarmuka web ([`pimpinan.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/pimpinan.php)) dan dokumen cetak PDF ([`pimpinan_pdf.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/pimpinan_pdf.php)).
- **Aset & Antarmuka**:
  - Membangun dan mengompilasi berkas CSS Tailwind (`npm run build`).

---

# [31 Agustus 2026] — Penyempurnaan PDF Plt & Perapian Riwayat Laporan

- **Penyempurnaan Jabatan Plt Dokumen PDF**:
  - Memperbaiki logika query pada [`EmailExportService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailExportService.php) agar penugasan Plt lintas OPD (`is_plt_in_this_unit`) dan kolom `jabatan_plt` masuk ke dalam dokumen PDF Daftar Akun & Detail Akun Unit Kerja.
  - Menyelaraskan pewarnaan aksen amber (`#b45309`) untuk penugasan Plt pada [`account_detail_pdf.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/account_detail_pdf.php).
- **Antarmuka Riwayat Laporan**:
  - Merapikan tombol "Lihat PDF" dengan standar `btn btn-outline`, ikon PDF merah, serta memastikan teks selalu 1 baris (`whitespace-nowrap flex-nowrap`).
  - Mengatur proporsi lebar kolom tabel secara seimbang dan menambahkan utilitas `break-all` pada kolom nama file di [`history.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/history.php).
  - Menghapus skrip lama pemicu *auto-download* otomatis via *hidden iframe*.
- **Aset & Antarmuka**:
  - Membangun dan mengompilasi berkas CSS Tailwind (`npm run build`).

---

# [31 Agustus 2026] — Pembersihan Kategori Pensiun dari Tabel Status ASN

- **Pembersihan Data Status ASN**:
  - Menghapus baris `PENSIUN` (ID 4) dari tabel `status_asn` melalui migrasi [`2026-08-31-203000_RemovePensiunFromStatusAsn.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Database/Migrations/2026-08-31-203000_RemovePensiunFromStatusAsn.php) agar dropdown dan filter Status ASN murni hanya menampilkan formasi resmi (**PNS**, **PPPK**, **PPPK PARUH WAKTU**).
- **Aset & Antarmuka**:
  - Membangun dan mengompilasi berkas CSS Tailwind (`npm run build`).

---

# [31 Agustus 2026] — Migrasi Modal Dialog Terpadu, Penyederhanaan Teks & Preview Ekspor PDF

- **Migrasi Modal Dialog Global & Pembersihan Alert Browser**:
  - Menambahkan modal dialog terpadu `global-alert-modal` dan JavaScript helper `showGlobalAlert(title, message, type, onOk)` pada [`main.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/layouts/main.php) dengan dukungan varian visual (*success*, *warning*, *error*, *info*).
  - Mengganti seluruh sisa pemanggilan native `alert()` browser pada seluruh modul JavaScript ([`sync-helper.js`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/public/js/sync-helper.js), [`batch.js`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/public/js/batch.js), [`batch-update.js`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/public/js/batch-update.js), [`batch-pk.js`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/public/js/batch-pk.js), [`unit-kerja-batch.js`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/public/js/unit-kerja-batch.js)) dan tampilan view ([`create.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/create.php), [`user_add.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/auth/user_add.php), [`pk.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/batch/pk.php), [`update.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/batch/update.php), [`unit_kerja_detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/unit_kerja_detail.php), [`history.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/history.php)).
  - Menyederhanakan seluruh pesan teks (*microcopy*) modal agar ringkas, kontekstual, dan *to the point*.
  - Menghapus duplikasi flash message pada [`history.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/history.php) dan [`swap_data.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/swap_data.php).
- **Pratinjau (*Inline Preview*) Seluruh Ekspor PDF**:
  - Mengubah header HTTP response seluruh dokumen PDF menjadi `Content-Disposition: inline` pada [`PimpinanController.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Pimpinan/Controllers/PimpinanController.php), [`EmailExportController.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Controllers/EmailExportController.php), [`AssistanceController.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Assistance/Controllers/AssistanceController.php), [`WebOpdController.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Website/Controllers/WebOpdController.php), dan [`WebDesaKelurahanController.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Website/Controllers/WebDesaKelurahanController.php).
  - Menambahkan atribut `target="_blank"` pada tombol ekspor PDF agar langsung membuka pratinjau tab baru peramban tanpa mengunduh langsung.
- **Penyempurnaan PDF Unit Kerja**:
  - Menyelaraskan tampilan penugasan Plt pada dokumen PDF Unit Kerja ([`unit_kerja_pdf.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/unit_kerja_pdf.php)) dengan warna aksen amber (`#b45309`).
- **Aset & Antarmuka**:
  - Membangun dan mengompilasi berkas CSS Tailwind (`npm run build`).

---

# [31 Agustus 2026] — Integrasi Jabatan Plt (Pelaksana Tugas) & Normalisasi Nama Jabatan

- **Manajemen & Penanganan Jabatan Plt**:
  - Menambahkan kolom `jabatan_plt` dan `unit_kerja_plt_id` pada tabel `emails` melalui migrasi [`2026-08-31-194100_AddJabatanPltToEmails.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Database/Migrations/2026-08-31-194100_AddJabatanPltToEmails.php).
  - Mengintegrasikan resolusi tugas Plt pada [`PegawaiApi.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Shared/Libraries/PegawaiApi.php) dan [`EmailService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailService.php) dengan mekanisme auto-detect lintas unit (`getAllPltAssignments`) agar pegawai yang profil perorangannya tercatat definitif tetap otomatis terdeteksi jika memiliki tugas Plt di OPD lain.
  - Menstandarisasi penulisan nama jabatan Plt pimpinan secara ringkas tanpa pengulangan nama instansi/OPD (contoh: `PLT. KEPALA DINAS`, `PLT. SEKRETARIS DINAS`, `PLT. KEPALA BADAN`, `PLT. CAMAT`, `PLT. LURAH`, `PLT. DIREKTUR`).
- **Integrasi Antarmuka & Dokumen Export**:
  - Menampilkan seksi terpadu `Pelaksana Tugas` pada kartu profil Kepegawaian di halaman Detail Akun ([`detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/detail.php)).
  - Menampilkan jabatan dan unit kerja Plt pada Tabel Halaman Pimpinan ([`pimpinan.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/pimpinan.php)) dan Dokumen Export PDF ([`pimpinan_pdf.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/pimpinan_pdf.php)) dengan tipografi yang serasi.
  - Menampilkan pegawai Plt pada tabel Web Detail Unit Kerja ([`unit_kerja_detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/unit_kerja_detail.php)) dan Dokumen Export PDF ([`unit_kerja_pdf.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/unit_kerja_pdf.php) & [`account_detail_pdf.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/account_detail_pdf.php)) di unit kerja Plt tujuan maupun penugasan Plt internal di unit asal.
- **Aset & Antarmuka**:
  - Membangun dan mengompilasi ulang berkas CSS Tailwind (`npm run build`).

---

# [31 Agustus 2026] — Integrasi Indikator BUP pada Halaman Detail Akun

- **Tampilan Indikator BUP pada Detail Akun (`detail.php`)**:
  - Menempatkan badge ringkas BUP di samping nomor NIP pada kartu Profil bagian Kepegawaian (`BUP [Usia] • TMT [Tanggal Singkat]`).
  - Indikator otomatis muncul khusus untuk ASN yang $\le 1$ tahun menuju TMT pensiun atau telah mencapai BUP.

---

# [31 Agustus 2026] — Standarisasi Logika & Frasa Ringkas Filter BUP Pegawai ASN

- **Penyederhanaan Frasa & Indikator BUP**:
  - Menyederhanakan opsi filter dropdown BUP menjadi 2 pilihan spesifik: **`BUP < 1 Tahun`** dan **`Mencapai BUP`** pada seluruh halaman ASN ([`pns_list.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/pns_list.php), [`pppk_list.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/pppk_list.php), [`pppk_pw_list.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/pppk_pw_list.php)).
  - Menyertakan tanggal TMT langsung di dalam badge BUP (`BUP [Usia] • TMT [Tanggal]`) dan menyederhanakan teks tooltip saat hover menjadi frasa ringkas (*to the point*): `Sisa X Bulan` atau `Mencapai BUP`.
  - Mengoptimalkan logika query SQL pada [`EmailService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailService.php) untuk penghitungan dan penyaringan BUP berbasis database.

---

# [31 Agustus 2026] — Integrasi Indikator & Filter BUP pada Halaman Pegawai ASN

- **Indikator & Filter BUP pada Daftar Pegawai (PNS, PPPK, PPPK Paruh Waktu)**:
  - Memindahkan indikator BUP ke 3 halaman pegawai ([`pns_list.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/pns_list.php), [`pppk_list.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/pppk_list.php), [`pppk_pw_list.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/pppk_pw_list.php)) dan meletakkannya di samping nomor NIP/identitas.
  - Menambahkan toolbar filter lengkap (Pencarian, Filter BUP, Status TTE, Tombol Filter & Reset) pada ketiga halaman pegawai dengan susunan 1 baris grid yang simetris (4-3-3-2 kolom).
  - Memperbarui method `getAsnList` pada [`EmailService.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Services/EmailService.php) dan controller [`EmailListController.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Domains/Email/Controllers/EmailListController.php) untuk memproses pencarian teks dan filter status BUP di tingkat database.
  - Mengembalikan tampilan kolom tabel Detail Unit Kerja ([`unit_kerja_detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/unit_kerja_detail.php)) ke format standar.
- **Aset & Antarmuka**:
  - Membangun dan mengompilasi ulang berkas CSS Tailwind (`npm run build`).

---

# [31 Agustus 2026] — Tampilan Indikator BUP & Perapian Filter Detail Unit Kerja

- **Indikator Batas Usia Pensiun (BUP) di Tabel Unit Kerja**:
  - Menambahkan fungsi helper `hitungBupInfo()` pada [`TanggalHelper.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Shared/Helpers/TanggalHelper.php) untuk menghitung usia BUP (58/60/65 tahun), tanggal lahir, TMT pensiun, dan sisa waktu pensiun bagi semua ASN.
  - Menampilkan badge adaptif BUP di kolom *Jabatan / Status* pada [`unit_kerja_detail.php`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/unit_kerja_detail.php) khusus bagi ASN yang $\le 1$ tahun menuju TMT pensiun (Badge Amber) atau telah mencapai masa pensiun (Badge Rose).
- **Penyederhanaan & Perapian Grid Filter Toolbar**:
  - Menghapus filter dropdown Sub Unit dan menyelaraskan seluruh kontrol (Pencarian, Status ASN, Status TTE, Password, Tombol Filter & Reset) ke dalam 1 baris grid (12 kolom) yang rapi.
- **Aset & Antarmuka**:
  - Membangun dan mengompilasi ulang berkas CSS Tailwind (`npm run build`).

---

# [31 Agustus 2026] — Fitur Kebijakan Retensi Log 90 Hari (Database & Filesystem)

- **Kebijakan & Perintah Pembersihan Retensi Log**:
  - Menambahkan Spark CLI Command baru: `php spark audit:clean [--days=90] [--dry-run]` untuk membersihkan rekaman riwayat `audit_logs` pada basis data serta berkas log `writable/logs/log-*.log` pada filesystem yang telah melewati batas umur simpan (default: 90 hari / 3 bulan).
  - Menambahkan method `countOldLogs` dan `purgeOldLogs` pada [`AuditLogModel`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Shared/Models/AuditLogModel.php).
  - Mengintegrasikan fungsi pembersihan retensi log secara otomatis ke dalam siklus cron job harian pada [`SyncAllCommand`](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Commands/SyncAllCommand.php).

---

# [31 Agustus 2026] — Standarisasi Teks Log Audit & Penyelarasan Notifikasi Telegram

- **Standarisasi Log Audit (*Audit Trail*)**:
  - Menyeragamkan seluruh string teks `log_audit()` ke format Bahasa Indonesia yang ringkas, padat, dan *to the point* pada aksi Pensiun, Auto Pensiun, Buat Akun, Ubah Password, Pulihkan Akun, Hapus Permanen, Login/Logout, serta Helpdesk.
- **Penyelarasan Notifikasi Telegram Admin**:
  - Memperbaiki helper `TelegramMessageBuilder::addUserProfile()` agar nomor identitas NIP selalu dicetak konsisten di bawah nama pemilik akun.
  - Menyeragamkan judul dan format notifikasi monitoring: `KUOTA EMAIL (>90%)`, `TTE PIMPINAN EXPIRED`, dan `DOMAIN EXPIRED (<30 HARI)`.
  - Menghapus subjudul duplikatif pada pesan alert sistem agar tampilan pesan di Telegram lebih bersih, padat, dan langsung menampilkan rincian data.
  - Menyelaraskan seluruh judul aksi siklus akun: `AKUN BARU DIBUAT`, `AUTO PENSIUN`, `AKUN PENSIUN`, `AKUN DIPULIHKAN`, `AKUN DIHAPUS PERMANEN`, `PEMBERSIHAN KOTAK SAMPAH`, `BACKUP DATABASE GAGAL`, dan `ANTREAN EKSPOR GAGAL`.

---

# [31 Agustus 2026] — Penyederhanaan Tampilan Kotak Sampah & Kompilasi CSS

- **Penyelarasan & Penyederhanaan Antarmuka Kotak Sampah (`trash.php`)**:
  - Menyelaraskan tata letak tabel dengan menambahkan kolom **No.** font mono, kolom **Akun** (Email, Nama, NIP), kolom **Unit Kerja** (Instansi Induk & Sub-Unit), kolom **Tgl Dihapus** (Tanggal & Badge Hitung Mundur Sisa Hari Ringkas), serta kolom **Aksi**.
  - Menyederhanakan copy teks (*microcopy*) agar lebih ringkas dan konsisten dengan halaman tabel lainnya di sistem.
  - Membangun dan mengompilasi ulang aset CSS Tailwind (`npm run build`).

---

# [31 Agustus 2026] — Retensi Data NIP & Unit Kerja pada Akun Pensiun di Kotak Sampah

- **Retensi Data NIP & Unit Kerja saat Pensiun/Soft Delete**:
  - Mempertahankan data identitas NIP, unit kerja, dan profil ASN pada akun yang ditandai pensiun / auto-pensiun (`markPensiun` dan `processAutoPensiun`) agar integritas riwayat historis tetap terjaga.
  - Memastikan pencabutan hak akses dan status keamanan tetap berjalan: menangguhkan login email (`suspended_login = 1`), mengisi `pensiun_at`, mencabut peran pimpinan, dan memindahkan akun ke Kotak Sampah (*Soft Delete*).
- **Pembaruan Tampilan Kotak Sampah (`trash.php`)**:
  - Menambahkan kolom **Unit Kerja** (termasuk unit kerja induk jika ada) pada tabel Kotak Sampah.
  - Menampilkan nomor **NIP** di bawah nama pemilik akun untuk memudahkan identifikasi dan verifikasi sebelum pemulihan (*restore*) atau pembersihan permanen.

---

# [31 Agustus 2026] — Fitur Auto Pensiun Berbasis BUP & Pembaruan Antarmuka Kotak Sampah

- **Fitur Auto Pensiun Berbasis Batas Usia Pensiun (BUP)**:
  - Menambahkan kalkulator otomatis BUP ASN khusus PNS (`status_asn_id = 1`) sesuai UU ASN & BKN: 58 tahun (Pelaksana/Pengawas/Administrator/JF Pertama-Muda-Terampil), 60 tahun (Pimpinan Tinggi Eselon II/JF Madya/Guru/Dokter/Pengawas Sekolah), dan 65 tahun (JF Utama) dengan perhitungan TMT Pensiun pada tanggal 1 bulan berikutnya (`calculateBupInfo`).
  - Menambahkan method `processAutoPensiun` untuk otomatis menangguhkan login cPanel, mencatat `pensiun_at`, memindahkan data ke Kotak Sampah (*Soft Delete*), dan mengirim notifikasi audit ke Telegram Admin.
  - Menambahkan Spark CLI Command baru: `php spark email:auto-pensiun` (dengan opsi simulasi `--dry-run`).
  - Mengintegrasikan pengecekan Auto Pensiun ke dalam siklus *cron job* harian/bulanan `php spark sync:all`.
- **Pembaruan Halaman Kotak Sampah (`trash.php`)**:
  - Menyederhanakan tampilan tabel menjadi 3 kolom utama: **Akun / Pengguna** (Email & Nama), **Tgl Dihapus & Sisa Retensi 30 Hari**, dan **Aksi** (Pulihkan / Hapus Permanen).
  - Menambahkan badge indikator hitung mundur masa retensi 30 hari (*countdown*) sebelum akun dihapus permanen oleh sistem.
  - Memastikan pelepasan seluruh atribut kepegawaian ASN secara bersih saat akun ditandai pensiun / masuk ke kotak sampah.

---

# [31 Agustus 2026] — Normalisasi Jabatan Penelaah Teknis Kebijakan & Pembersihan Penugasan Subag

- **Pembersihan Penugasan Seksi & Subag pada Penelaah Teknis Kebijakan**:
  - Menghapus embel-embel seksi atau subbagian penugasan internal pada jabatan `PENELAAH TEKNIS KEBIJAKAN` dan staf pelaksana lainnya (seperti `PENELAAH TEKNIS KEBIJAKAN SEKSI PEMERINTAHAN` $\rightarrow$ `PENELAAH TEKNIS KEBIJAKAN`, `PENGADMINISTRASI PERKANTORAN SUBAG UMUM...` $\rightarrow$ `PENGADMINISTRASI PERKANTORAN`).
- **Koreksi Typo & Singkatan**:
  - Menambahkan penanganan otomatis koreksi variasi ejaan kata `TEKHNIS` $\rightarrow$ **`TEKNIS`**.

---

# [31 Agustus 2026] — Perbaikan Glitch Tooltip pada Donut Chart Status ASN & TTE

- **Optimalisasi Tooltip Donut Chart**:
  - Menonaktifkan *floating tooltip* bawaan ApexCharts (`tooltip: { enabled: false }`) pada grafik donut Status TTE dan Status ASN di halaman Detail Unit Kerja (`unit_kerja_detail.php`), Dashboard (`home/index.php`), Monitoring Web OPD (`web_opd/index.php`), dan Web Desa/Kelurahan (`web_desa_kelurahan/index.php`) untuk menghilangkan *glitch/flickering* saat kursor diarahkan ke irisan chart.
  - Memanfaatkan indikator dinamis di bagian tengah lingkaran (*center donut label*) yang secara responsif menampilkan rincian nama kategori dan jumlah akun.
  - Menambahkan aturan `pointer-events: none !important;` pada kelas `.apexcharts-tooltip` di `input.css`.

---

# [31 Agustus 2026] — Normalisasi Jabatan Kelurahan/Kecamatan & Pembersihan Penugasan Seksi

- **Pembersihan Nama Kelurahan/Kecamatan pada Jabatan Struktural**:
  - Menghapus akhiran nama Kelurahan atau Kecamatan pada jabatan struktural Kasi dan Kasubag (seperti `KEPALA SEKSI PEMERINTAHAN KELURAHAN BALANGNIPA` $\rightarrow$ `KEPALA SEKSI PEMERINTAHAN`, `KEPALA SUB BAGIAN PROGRAM DAN KEUANGAN KEC. SINJAI UTARA` $\rightarrow$ `KEPALA SUB BAGIAN PROGRAM DAN KEUANGAN`).
- **Pembersihan Penugasan Seksi pada Staf Pelaksana**:
  - Menghapus embel-embel seksi/bidang penugasan pada staf pelaksana (*"PENGOLAH DATA DAN INFORMASI SEKSI PEMBANGUNAN..."* $\rightarrow$ *"PENGOLAH DATA DAN INFORMASI"*).
- **Koreksi Typo**:
  - Menambahkan koreksi otomatis kesalahan penulisan kata `PELAYANAAN` $\rightarrow$ **`PELAYANAN`**.

---

# [31 Agustus 2026] — Standarisasi Jabatan Fungsional Kesehatan & Jenjang Keterampilan

- **Koreksi Ejaan Profesi Fisioterapis**:
  - Menambahkan koreksi otomatis typo ejaan `FISIOTRAPI` $\rightarrow$ **`FISIOTERAPIS`**.
- **Standarisasi Jenjang Keterampilan Format Lama**:
  - Mengonversi format lama `Pelaksana Lanjutan` $\rightarrow$ **`Mahir`**, `Pelaksana Pemula` $\rightarrow$ **`Pemula`**, dan `[Profesi] Pelaksana` $\rightarrow$ **`[Profesi] Terampil`**.
- **Konversi Nomenklatur Profesi Kesehatan**:
  - Mengonversi nomenklatur profesi `Perawat Gigi` menjadi **`Terapis Gigi dan Mulut`** sesuai dengan PermenPAN-RB No. 37 Tahun 2019.
- **Perluasan Rumpun Fungsional Kesehatan**:
  - Memperluas daftar profesi fungsional tenaga kesehatan yang dinormalisasi secara otomatis mencakup *Fisioterapis, Pranata Laboratorium Kesehatan, Terapis Gigi dan Mulut, Radiografer, Asisten Apoteker, Refraksionis Optisien, Perekam Medis, Teknisi Elektromedis, Okupasi Terapis, Terapis Wicara, dll.*

---

# [31 Agustus 2026] — Pemetaan Presisi 10 Bagian Setda & Normalisasi Kasubag TU Pimpinan

- **Penyempurnaan Pemetaan 10 Bagian Sekretariat Daerah**:
  - Memperluas aturan kata kunci subbagian (seperti Subbagian TU Pimpinan, BUMD/BLUD, Penyusunan Program, Perbendaharaan) ke masing-masing Bagian Setda terkait.
  - Memperketat regex pimpinan utama Setda (`isTopSetdaLeader`) agar tidak keliru menandai `Kepala Sub Bagian TU Pimpinan Sekda, Staf Ahli dan Kepegawaian` sebagai pimpinan puncak, sehingga dapat dipetakan secara akurat ke *Bagian Umum dan Perlengkapan*.
- **Normalisasi Jabatan Kasubag TU Pimpinan**:
  - Menjaga nomenklatur `KEPALA SUB BAGIAN TATA USAHA PIMPINAN SEKDA, STAF AHLI DAN KEPEGAWAIAN` agar tidak diubah menjadi `KEPALA TATA USAHA`.

---

# [31 Agustus 2026] — Filter Dengan / Tanpa Sub-Unit pada Detail Unit Kerja

- **Filter Cakupan Sub-Unit pada Detail Unit Kerja**:
  - Menambahkan filter `Dengan Sub Unit` (mencakup unit induk dan sub-unit) dan `Tanpa Sub Unit` (hanya unit induk) pada halaman Detail Unit Kerja yang memiliki child unit (seperti Setda, Dinkes, Disdik, Kecamatan).
  - Menyesuaikan kalkulasi statistik (Total Email, TTE Aktif/Expired, Status ASN) serta fitur ekspor laporan (PDF, Excel, CSV) agar mematuhi filter sub-unit yang dipilih.

---

# [31 Agustus 2026] — Standarisasi Frasa BARANG/JASA & Pemetaan Bagian Pengadaan Barang dan Jasa

- **Standarisasi Frasa BARANG/JASA**:
  - Mengonversi frasa `BARANG/JASA` menjadi `BARANG DAN JASA` sebelum pemrosesan pemecahan tanda garis miring, mencegah hilangnya kata `JASA` pada jabatan seperti `Kepala Sub Bagian Pengelolaan Barang/jasa` $\rightarrow$ `KEPALA SUB BAGIAN PENGELOLAAN BARANG DAN JASA`.
- **Penyempurnaan Pemetaan Unit Bagian Pengadaan Barang dan Jasa**:
  - Memperluas regex pengenalan `PENGADAAN` agar secara fleksibel mencakup variasi penulisan `BARANG JASA` tanpa konjungsi `DAN`.

---

# [31 Agustus 2026] — Pemetaan Otomatis 10 Bagian Sekretariat Daerah dari Subbagian & Jabatan Fungsional

- **Pemetaan Otomatis 10 Child Unit (Bagian) Setda**:
  - Menambahkan aturan pencocokan cerdas berdasarkan kata kunci Subbagian dan Jabatan Fungsional pada `syncPegawaiFromApi` sehingga seluruh pejabat dan staf di lingkungan Sekretariat Daerah otomatis dipetakan ke 10 Bagian Setda terkait (seperti `KEPALA SUB BAGIAN PROTOKOL` $\rightarrow$ `BAGIAN PROTOKOL DAN KOMUNIKASI PIMPINAN`, Subbagian PBJ $\rightarrow$ `BAGIAN PENGADAAN BARANG DAN JASA`, Subbagian Rumah Tangga $\rightarrow$ `BAGIAN UMUM DAN PERLENGKAPAN`, dsb.).

---

# [31 Agustus 2026] — Nomenklatur Kepala Bagian & Kasubag TU Kepegawaian Sekretariat DPRD

- **Pemeliharaan Nama Lengkap Kepala Bagian Setwan & RSUD**:
  - Mempertahankan nama lengkap Bagian pada Sekretariat DPRD (seperti `KEPALA BAGIAN UMUM DAN KEUANGAN`, `KEPALA BAGIAN PERSIDANGAN DAN PERUNDANG-UNDANGAN`, `KEPALA BAGIAN FASILITASI PENGANGGARAN DAN PENGAWASAN`) dan RSUD (`KEPALA BAGIAN TATA USAHA`) karena entitas tersebut tidak memiliki child unit terpisah.
- **Standarisasi Kasubag Tata Usaha dan Kepegawaian**:
  - Menetapkan nama baku `KEPALA SUB BAGIAN TATA USAHA DAN KEPEGAWAIAN` pada Sekretariat DPRD / OPD Induk dan membersihkan akhiran instansi (seperti `KEPALA TATA USAHA DAN KEPEGAWAIAN SEKRETARIAT DPRD KAB. SINJAI` $\rightarrow$ `KEPALA SUB BAGIAN TATA USAHA DAN KEPEGAWAIAN`).

---

# [31 Agustus 2026] — Pembersihan Nama Bidang Induk pada Kasi & Satpol PP/BPBD pada Kabid

- **Pembersihan Nama Bidang Induk pada Jabatan Seksi & Subbagian**:
  - Menghapus akhiran nama bidang/bagian/sekretariat induk yang tersemat pada nama seksi (seperti `KEPALA SEKSI PEMBINAAN DAN PENCEGAHAN KEBAKARAN BIDANG PEMADAM KEBAKARAN` $\rightarrow$ `KEPALA SEKSI PEMBINAAN DAN PENCEGAHAN KEBAKARAN`).
- **Pembersihan Nama Instansi Satpol PP & BPBD pada Jabatan Kepala Bidang**:
  - Menghapus akhiran nama instansi Satpol PP & Damkar serta BPBD pada jabatan Kepala Bidang (seperti `KEPALA BIDANG PENEGAKAN PERDA SATPOL PP DAN PEMADAM KEBAKARAN` $\rightarrow$ `KEPALA BIDANG PENEGAKAN PERDA`).

---

# [31 Agustus 2026] — Standarisasi Nomenklatur Baku UPTD Laboratorium Lingkungan DLHK

- **Standarisasi UPTD Laboratorium Lingkungan DLHK**:
  - Menstandarisasi penamaan UPTD Laboratorium di bawah DLHK ke format baku nasional (**Permen LHK No. P.23/2020**) menjadi **`KEPALA UPTD LABORATORIUM LINGKUNGAN`** dan **`KEPALA TATA USAHA UPTD LABORATORIUM LINGKUNGAN`**.

---

# [31 Agustus 2026] — Pembersihan Embel-Embel Sub.Koordinator & Standarisasi UPTD Lab DLHK

- **Pembersihan Embel-Embel Sub.Koordinator pada JF Penyetaraan**:
  - Menghapus keterangan tugas subkoordinasi/struktural asal dengan variasi penulisan titik/spasi/garis miring (`Sub.Koordinator`, `Sub Koordinator`, `Sub-Koordinator`, `/Sub Koordinator`) yang menempel pada jabatan fungsional hasil penyetaraan birokrasi (seperti `Pengendali Dampak Lingkungan Ahli Muda Sub.Koordinator Kasi Pengelolaan Sampah` $\rightarrow$ `PENGENDALI DAMPAK LINGKUNGAN AHLI MUDA`).
- **Standarisasi UPTD Laboratorium DLHK**:
  - Menstandarisasi penamaan UPTD Laboratorium di bawah DLHK menjadi `KEPALA UPTD LABORATORIUM LINGKUNGAN HIDUP` dan `KEPALA TATA USAHA UPTD LABORATORIUM LINGKUNGAN HIDUP`.

---

# [31 Agustus 2026] — Standarisasi Singkatan BBI (Balai Benih Ikan) pada UPTD Perikanan

- **Standarisasi Singkatan BBI**:
  - Menambahkan ekspansi otomatis singkatan `BBI` menjadi format baku **`BALAI BENIH IKAN`** (UPTD Balai Benih Ikan Dinas Perikanan).
  - Mengonversi `KEPALA TATA USAHA BBI` / `KEPALA TU BBI` / `KTU BBI` $\rightarrow$ **`KEPALA TATA USAHA UPTD BALAI BENIH IKAN`**.
  - Mengonversi `KEPALA BBI` / `KEPALA UPTD BBI` $\rightarrow$ **`KEPALA UPTD BALAI BENIH IKAN`**.

---

# [31 Agustus 2026] — Koreksi Typo Nomenklatur PUSKSEWAN menjadi PUSKESWAN

- **Koreksi Typo PUSKSEWAN**:
  - Menambahkan penanganan otomatis koreksi typo SIMPEG dari `PUSKSEWAN` atau `PUSKES WAN` menjadi format baku **`PUSKESWAN`** (Pusat Kesehatan Hewan), seperti `KEPALA TATA USAHA UPTD PUSKSEWAN` $\rightarrow$ `KEPALA TATA USAHA UPTD PUSKESWAN`.

---

# [31 Agustus 2026] — Penyesuaian Urutan Parser SSCASN & Pembersihan Suffix OPD

- **Penyesuaian Urutan Parser SSCASN & Pembersihan Suffix OPD**:
  - Mengubah urutan eksekusi standarisasi format SSCASN (`AHLI PERTAMA - [PROFESI] [OPD]`) agar berjalan mendahului pembersihan lokasi, sehingga format API SIMPEG seperti `AHLI PERTAMA - MEDIK VETERINERDINAS PETERNAKAN DAN KESEHATAN HEWANDINAS PETERNAKAN DAN KESEHATAN HEWAN` terkonversi bersih menjadi **`MEDIK VETERINER AHLI PERTAMA`**.
  - Memperluas daftar profesi keahlian untuk rumpun veteriner dan peternakan.

---

# [31 Agustus 2026] — Pembersihan Duplikasi Nama OPD & Penggabungan String pada Jabatan Fungsional

- **Pembersihan Duplikasi & Penggabungan String Nama OPD**:
  - Menangani anomali data SIMPEG berupa penggabungan/duplikasi nama OPD di tengah nama jabatan fungsional (seperti `MEDIK VETERINERDINAS PETERNAKAN DAN KESEHATAN HEWANDINAS PETERNAKAN DAN KESEHATAN HEWAN AHLI PERTAMA` $\rightarrow$ `MEDIK VETERINER AHLI PERTAMA`).
  - Menambahkan pemisahan otomatis kata kunci instansi yang menempel tanpa spasi (*`VETERINERDINAS`* $\rightarrow$ *`VETERINER DINAS`*).
  - Menambahkan dukungan jabatan fungsional rumpun peternakan & kesehatan hewan (`MEDIK VETERINER`, `PARAMEDIK VETERINER`, `PENGAWAS BIBIT TERNAK`, `PENGAWAS MUTU PAKAN`).

---

# [31 Agustus 2026] — Standarisasi Nomenklatur UPTD pada Jabatan Kepala Tata Usaha

- **Standarisasi UPT ke UPTD pada Kepala Tata Usaha**:
  - Menyelaraskan singkatan `UPT` menjadi `UPTD` pada jabatan `KEPALA TATA USAHA` teknis perangkat daerah (seperti `KEPALA TATA USAHA UPT PENGOLAHAN HASIL PETERNAKAN` $\rightarrow$ `KEPALA TATA USAHA UPTD PENGOLAHAN HASIL PETERNAKAN` dan `KEPALA TATA USAHA UPT PENGOLAHAN LOGAM` $\rightarrow$ `KEPALA TATA USAHA UPTD PENGOLAHAN LOGAM`).

---

# [31 Agustus 2026] — Pembersihan Prefix Jabatan Fungsional (JF/JFT/JFU) & Standarisasi KEPALA TU

- **Pembersihan Prefix Jabatan Fungsional**:
  - Menghapus prefix teknis `JF.`, `JF`, `JFT.`, `JFT`, `JFU.`, `JFU` di awal nama jabatan (seperti `JF PENGUJI KENDARAAN BERMOTOR PENYELIA` $\rightarrow$ `PENGUJI KENDARAAN BERMOTOR PENYELIA`).
- **Standarisasi Singkatan KEPALA TU**:
  - Menambahkan variasi singkatan `KEPALA TU` ke dalam pola ekspansi baku **`KEPALA TATA USAHA`** (seperti `KEPALA TU UPTD TERMINAL DAN PERPARKIRAN` $\rightarrow$ `KEPALA TATA USAHA UPTD TERMINAL DAN PERPARKIRAN`).

---

# [31 Agustus 2026] — Standarisasi Nomenklatur Baku Kepala UPTD pada Perangkat Daerah

- **Standarisasi Nomenklatur KEPALA UPTD**:
  - Menyelaraskan seluruh variasi penulisan `KEPALA UPT` menjadi format yuridis baku perangkat daerah **`KEPALA UPTD`** (seperti `KEPALA UPTD RADIO SUARA BERSATU DAN TV SINJAI` dan `KEPALA UPTD PERLINDUNGAN PEREMPUAN DAN ANAK`).
  - Mempertahankan format ringkas `KEPALA PUSKESMAS` dan `KEPALA TATA USAHA` pada UPTD Puskesmas, serta `KEPALA SEKOLAH` pada Satuan Pendidikan.
  - Mempertahankan `KEPALA SUB BAGIAN TATA USAHA` khusus untuk RS Pratama Bulupancing.

---

# [31 Agustus 2026] — Pemeliharaan Nomenklatur Lengkap UPTD pada OPD Teknis Non-Child Unit

- **Pemeliharaan Nama UPTD pada OPD Teknis**:
  - Mempertahankan nama lengkap UPTD teknis pada kolom jabatan (seperti `KEPALA UPT RADIO SUARA BERSATU DAN TV SINJAI`, `KEPALA UPT PERLINDUNGAN PEREMPUAN DAN ANAK`, dan `KEPALA TATA USAHA RADIO SINJAI BERSATU DAN TV SINJAI`) karena UPTD tersebut berada langsung di bawah dinas induk dan tidak dibuatkan entitas child unit terpisah.
  - Mempertahankan format ringkas `KEPALA PUSKESMAS` dan `KEPALA TATA USAHA` pada UPTD Puskesmas, serta `KEPALA SEKOLAH` pada Satuan Pendidikan karena nama unit kerjanya sudah tertera mandiri pada kolom Unit Kerja.
  - Menetapkan `KEPALA SUB BAGIAN TATA USAHA` khusus untuk RS Pratama Bulupancing.

---

# [31 Agustus 2026] — Penyesuaian Nomenklatur Tata Usaha RS Pratama & UPTD/Puskesmas

- **Penyesuaian Nomenklatur Tata Usaha**:
  - Menetapkan nama jabatan baku **`KEPALA SUB BAGIAN TATA USAHA`** khusus untuk pejabat tata usaha pada UPT RSUD Kelas D Pratama.
  - Menetapkan nama jabatan baku **`KEPALA TATA USAHA`** untuk pejabat tata usaha di lingkungan UPTD Teknis dan UPTD Puskesmas.
  - Mempertahankan format **`KEPALA SUB BAGIAN UMUM DAN KEPEGAWAIAN`** dan **`KEPALA SUB BAGIAN PROGRAM DAN KEUANGAN`** pada pejabat Eselon IV.a Sekretariat OPD Induk.

---

# [31 Agustus 2026] — Standarisasi Jabatan Kepala Tata Usaha (KTU) di Lingkungan UPTD & Puskesmas

- **Standarisasi Jabatan Kepala Tata Usaha (KTU)**:
  - Menetapkan nama jabatan baku **`KEPALA TATA USAHA`** untuk seluruh pejabat tata usaha di lingkungan UPTD Teknis, UPTD Puskesmas, dan UPT RSUD Pratama.
  - Membedakan secara tegas pejabat tata usaha UPTD/Puskesmas (`KEPALA TATA USAHA`) dengan pejabat struktural Eselon IV.a di Sekretariat OPD Induk (`KEPALA SUB BAGIAN UMUM DAN KEPEGAWAIAN`, `KEPALA SUB BAGIAN PROGRAM DAN KEUANGAN`).
  - Membersihkan suffix unit kerja teknis seperti `RADIO`, `TV`, `BALAI`, `LOKA` dari nama jabatan struktural.

---

# [31 Agustus 2026] — Koreksi Pencocokan Sub-Unit Berbasis Batas Kata Utuh (Word Boundary)

- **Pencegahan Tabrakan Substring Antar-Nama Sub-Unit**:
  - Menghapus pencarian string tanpa spasi yang sempat menyebabkan tabrakan karakter antar-kata (seperti kata `ASKA` yang tidak sengaja terbentuk di antara `...PUSKESMAS KAMPALA...`), sehingga akun Kepala Puskesmas Kampala (Asrul) sempat keliru terpetakan ke Puskesmas Aska.
  - Menerapkan pencocokan berbasis batas kata utuh (*word boundary regex* `\b[NAMA]\b`) untuk memastikan resolusi unit kerja selalu presisi dan tidak tertukar.

---

# [31 Agustus 2026] — Standarisasi Jabatan Kepala UPTD Teknis & Peningkatan Keandalan Sinkronisasi SIMPEG

- **Standarisasi Jabatan Pimpinan UPTD Teknis**:
  - Menetapkan nama jabatan baku **`KEPALA UPTD`** untuk seluruh pimpinan UPTD teknis non-sekolah dan non-puskesmas (misal: UPT Perlindungan Perempuan dan Anak, UPT Radio Suara Bersatu dan TV Sinjai, UPTD Labkesda, UPTD Metrologi, dsb.).
- **Peningkatan Keandalan Sinkronisasi Akun Pegawai**:
  - Menambahkan pengiriman parameter `email` bersama `nip` pada AJAX sinkronisasi di halaman Detail Unit Kerja (`unit_kerja_detail.php`), sehingga akun yang belum memiliki NIP di database tetap dapat disinkronkan secara mulus.
  - Memastikan update data pasca-sinkronisasi dieksekusi berdasarkan Primary Key ID akun dan kolom NIP yang kosong otomatis terisi dari respon API SIMPEG.

---

# [31 Agustus 2026] — Normalisasi Jabatan Struktural RSUD Pratama & Pemetaan Sub-Unit Dinas Kesehatan

- **Normalisasi Jabatan Struktural & Pembersihan Suffix Unit Kerja**:
  - Membersihkan suffix unit kerja langsung pada jabatan struktural (seperti `UPTD RSUD Bulupaccing` pada `Kepala Seksi Pelayanan Penunjang`) sehingga menghasilkan nama jabatan ringkas dan baku (`KEPALA SEKSI PELAYANAN PENUNJANG`).
  - Mengoreksi penulisan ejaan `BULUPACCING` $\rightarrow$ `BULUPANCING`.
- **Pemetaan Sub-Unit UPT RSUD Kelas D Pratama**:
  - Memastikan pencocokan sub-unit UPT RSUD Kelas D Pratama mengenali variasi penulisan `BULUPACCING` pada jabatan penempatan di SIMPEG.

---

# [31 Agustus 2026] — Disambiguasi Jenjang Pangkat Guru dan Koreksi Ejaan Sekolah Dasar

- **Disambiguasi Level Pangkat Era Lama vs Jenjang Sekolah**:
  - Menangani variasi penulisan pangkat `tk I` (tanpa tanda titik) agar tidak salah teridentifikasi sebagai jenjang sekolah Taman Kanak-kanak (*TK*), sehingga pencocokan ke Sekolah Dasar (seperti `SD NEG. NO. 185 MACCONGI` pada akun Hermiwaty) dapat berjalan akurat.
  - Memastikan token prefix `SDN`, `SMPN`, `SMAN`, `TKN` memiliki spasi pemisah standar untuk menjaga keutuhan penomoran sekolah.
- **Penyempurnaan Regex & Ejaan Nama Sekolah**:
  - Memperbaiki penanganan typo penomoran SD di SIMPEG (seperti `SDN No. 253 Tarangkeke` yang secara resmi adalah `SD NEG. NO. 235 TARANGKEKE`) agar tidak terjadi duplikasi nomor pada saat proses pencocokan string regex.
  - Memastikan variasi nama SD seperti `Macconggi` langsung terpetakan ke `SD NEG. NO. 185 MACCONGI`.

---

# [30 Agustus 2026] — Penyempurnaan Pemetaan Otomatis Sub-Unit Kerja Sekolah (SD, SMP, Satap, TK)

- **Penyempurnaan Algoritma Pemetaan Sekolah ke Sub-Unit Dinas Pendidikan**:
  - Menyelaraskan pencocokan penomoran UPTD SD Negeri (`SDN [nomor]` $\rightarrow$ `SD NEG. NO. [nomor]`) agar langsung terpetakan secara presisi tanpa terhalang perbedaan penulisan nama desa/kabupaten pada SIMPEG.
  - Melengkapi tabel relasi SMP format per-kecamatan di seluruh 9 kecamatan ke UPTD SMP Negeri resmi Kabupaten Sinjai (UPTD SMPN 1 s.d. 40 Sinjai).
  - Melengkapi pemetaan SMP Satu Atap (Satap) seperti Satap Sinjai Tengah/Kanrung (UPTD SMPN 28), Satap Burung Loe (UPTD SMPN 38), Satap Tasosso (UPTD SMPN 39), Satap Terasa (UPTD SMPN 40), Satap Balappangi (UPTD SMPN 36), Satap Palangka (UPTD SMPN 37), dan Satap Kanalo (UPTD SMPN 35).
  - Menambahkan koreksi typo SIMPEG dan alias khusus penamaan sekolah (contoh: SDN 253 Tarangkeke $\rightarrow$ SD NEG. NO. 235 TARANGKEKE, SDN Pussanti $\rightarrow$ SD NEG. NO. 76 PUSANTI, SDN 277 Balang $\rightarrow$ SD NEG. NO. 227 BALANG, TK Pertiwi V Mangarabombang $\rightarrow$ TK NEGERI V SINJAI TIMUR).

---

# [30 Agustus 2026] — Penyempurnaan Normalisasi Jabatan Fungsional Guru & Tenaga Pendidik

- **Penyempurnaan Logika Normalisasi Jabatan Guru**:
  - Menghapus karakter spasi tak kasat mata (*non-breaking space* `\u00A0` dan `\u200B`) pada awal/akhir teks jabatan dari SIMPEG.
  - Memperbaiki typo SIMPEG seperti `GURUR MUDA` $\rightarrow$ `GURU AHLI MUDA`, `PENGELOLAH` $\rightarrow$ `PENGOLAH`, dan `PENJASKES` $\rightarrow$ `PENJASORKES`.
  - Membersihkan sisa akhiran jenjang tingkat lama (`Tk. I`, `Tingkat. I`, `Tk,I`) pada jabatan guru.
  - Menstandarisasi formasi guru mata pelajaran & pamong belajar tanpa kata *"Ahli"* (seperti `Guru Kelas Pertama`, `Guru Matematika Pertama`, `Pamong Belajar Madya`) menjadi format baku PermenPAN-RB & BKN (`GURU KELAS AHLI PERTAMA`, `PAMONG BELAJAR AHLI MADYA`), dengan proteksi pengecualian kata *Sekolah Menengah Pertama* (SMP).

---

# [30 Agustus 2026] — Tampilan NIP pada Tabel Akun Pegawai

- **Penyajian NIP Pegawai di Bawah Nama**:
  - Menampilkan NIP dengan format teks monospace (`font-mono text-slate-500`) tepat di bawah nama pegawai pada tabel daftar akun di halaman Detail Unit Kerja (`unit_kerja_detail.php`), Daftar Email Utama (`index.php`), dan Detail Eselon (`eselon_detail.php`).

---

# [30 Agustus 2026] — Penambahan Kolom Jabatan pada Pencarian Unit Kerja

- **Pencarian Berdasarkan Jabatan pada Detail Unit Kerja**:
  - Menambahkan pencocokan kolom `emails.jabatan` pada *query filter* `getUnitKerjaDetail` di `EmailService`.
  - Menyelaraskan filter pencarian kolom `jabatan` pada semua fungsi ekspor unit kerja (`generateUnitKerjaPdf`, `generateAccountDetailPdf`, `generateUnitKerjaExcel`, dan `generateUnitKerjaCsv`) di `EmailExportService`.

---

# [30 Agustus 2026] — Perbaikan Bug Normalisasi Unit Kerja Sekolah

- **Fix: "Tk." (Tingkat Pangkat) Salah Terdeteksi sebagai TK (Taman Kanak-kanak)**:
  - Memperbaiki bug pada fungsi `normalizeForMatching` di `EmailService` di mana singkatan `"Tk."` (Tingkat, misal *Guru Dewasa Tk. I*) berubah menjadi `"TK 1"` setelah normalisasi titik, sehingga `searchIsTk = true` dan seluruh child SD/SMP di-skip tanpa diperiksa.
  - Solusi: menambahkan langkah `preg_replace('/\bTK\.\s*(?=[IVXLCDM\d])/i', 'TINGKAT ', $s)` sebelum `str_replace('.')` untuk mengubah `"Tk. I/II/III"` → `"TINGKAT 1/2/3"` sebelum konversi romawi, sehingga tidak bertabrakan dengan deteksi jenis unit TK sekolah.

---

# [30 Agustus 2026] — Normalisasi Unit Kerja Sekolah

- **Penambahan Unit Kerja Sekolah Baru (Dinas Pendidikan)**:
  - Menambahkan `TK PERTIWI BONTOSALAMA SINJAI BARAT` sebagai child unit kerja Dinas Pendidikan (`parent_id = 348`), berdasarkan verifikasi `jabatan_grup` API SIMPEG untuk NIP 196708041987032005.
  - Menambahkan `TK PERTIWI PALAE SINJAI SELATAN` sebagai child unit kerja Dinas Pendidikan (`parent_id = 348`), berdasarkan verifikasi `jabatan_grup` API SIMPEG untuk NIP 197904232007012008.
  - Menambahkan `SD NEG. NO. 27 TONDONG` sebagai child unit kerja Dinas Pendidikan, berdasarkan verifikasi `jabatan_grup` API SIMPEG untuk NIP 197307101999032010.
- **Perbaikan Penulisan Nama Unit Kerja**:
  - Mengoreksi `SD NEG. NO. 27 TONDONG SINJAI TIMUR` → `SD NEG. NO. 27 TONDONG` agar konsisten dengan format penamaan SD lainnya (tanpa keterangan wilayah).
  - Mengoreksi `TK NEGERI XI PANRENG` → `TK NEGERI XI PANRENG SINJAI UTARA` agar konsisten dengan format penamaan TK lainnya (dengan keterangan wilayah). Kecamatan Sinjai Utara dikonfirmasi dari data `jabatan_grup` API SIMPEG.

---

# [30 Agustus 2026]

- **Penyelarasan Modal Hasil Sinkronisasi Global**:
  - Mengganti seluruh popup `alert()` browser pada proses sinkronisasi data pegawai dan TTE dengan modal hasil sinkronisasi terpadu `showSyncResult` (`global-sync-result-modal`) dan modal error terpadu `showGlobalError`.
- **Perbaikan Prioritas Normalisasi Jabatan Pimpinan (Lurah vs Camat)**:
  - Menetapkan prioritas judul jabatan definitif (`LURAH`, `CAMAT`, `KEPALA BAGIAN`, `KEPALA DINAS`, `KEPALA BADAN`, `KEPALA SATUAN`, `DIREKTUR`, `INSPEKTUR`) di atas inferensi unit induk, mencegah jabatan Lurah tertukar menjadi Camat saat berada di bawah unit induk Kantor Kecamatan.
  - Memastikan resolusi sub-unit anak dieksekusi sebelum normalisasi jabatan pimpinan.
- **Integrasi Bidang `jabatan_grup` Respon API SIMPEG untuk Pemetaan Child Unit**:
  - Memanfaatkan bidang `jabatan_grup` dari respon API SIMPEG sebagai parameter pencocokan hierarki sub-unit anak (Kelurahan, Bagian Setda, UPTD RSUD/Puskesmas) dengan akurasi tinggi.
- **Perbaikan TypeError pada Kelola Unit Kerja**:
  - Memperbaiki `TypeError: count()` pada `app/Views/unit_kerja/manage.php` dengan menyelaraskan pengikatan data `$data['unit_kerja_list']` di `UnitKerjaController` serta menambahkan *null-safe check*.
- **Penyempurnaan Tampilan Halaman Pimpinan & Skeleton Loading**:
  - Menghapus tampilan teks NIP pada tabel pimpinan untuk tampilan yang lebih bersih dan proporsional.
  - Menerapkan animasi *skeleton loading placeholder* (`animate-pulse`) pada sel jabatan dan unit kerja saat proses *fetch* data per baris berlangsung.
- **Penanganan Rate Limit API Eksternal (Exponential Backoff & Jitter)**:
  - Menerapkan mekanisme proteksi request cerdas `requestWithRetry` pada `PegawaiApi` (SIMPEG) dan `BsreApi` (BSrE) dengan jeda bertingkat (*exponential backoff*) 1.5s, 3s, 6s (+ jitter acak) saat menerima status HTTP `429` (Too Many Requests), `503` (Service Unavailable), atau `504` (Gateway Timeout).
  - Menetapkan jeda mikro aman (`100ms`, ~10 req/s) di setiap iterasi worker untuk menjaga kestabilan server API.
- **Standarisasi Nomenklatur Jabatan Fungsional & Pelaksana (PermenPAN-RB & BKN SIASN)**:
  - Menyeragamkan seluruh format awalan tanda hubung SSCASN (`[JENJANG] - [PROFESI]`) menjadi format baku resmi SK Jabatan BKN (`[NAMA PROFESI] [JENJANG]`), contoh: `APOTEKER AHLI PERTAMA`, `ASISTEN APOTEKER TERAMPIL`, `PERAWAT TERAMPIL`, `PERAWAT AHLI PERTAMA`, `GURU KELAS AHLI PERTAMA`, `AUDITOR AHLI PERTAMA`, `PRANATA KOMPUTER AHLI PERTAMA`.
  - Mengonversi jenjang fungsional era lama ke format modern: `Guru Pratama` $\rightarrow$ `GURU AHLI PERTAMA`, `Guru Dewasa` $\rightarrow$ `GURU AHLI MUDA`, `Perawat Pelaksana Lanjutan` $\rightarrow$ `PERAWAT MAHIR`, `Bidan Pelaksana` $\rightarrow$ `BIDAN TERAMPIL`.
  - Mengoreksi otomatis kesalahan ketik (*typo*) master data: `Penelah` $\rightarrow$ `PENELAAH`, `Pengola` $\rightarrow$ `PENGOLAH`, `Pengadministrasian` $\rightarrow$ `PENGADMINISTRASI`, `Tehnis` $\rightarrow$ `TEKNIS`, `Pkn` $\rightarrow$ `PPKN`.
- **Standarisasi Nomenklatur Instansi Khusus**:
  - Satpol PP & Damkar: Standarisasi format pimpinan menjadi `KEPALA SATUAN` dan sekretaris menjadi `SEKRETARIS SATUAN`.
  - Inspektorat Daerah: Standarisasi format pimpinan menjadi `INSPEKTUR`, sekretaris menjadi `SEKRETARIS INSPEKTORAT`, `INSPEKTUR PEMBANTU WILAYAH I s.d. IV`, `INSPEKTUR PEMBANTU INVESTIGASI`, serta pembersihan otomatis embel-embel instansi pada Kasubag.
  - Perangkat Daerah Lainnya: Format ringkas `KEPALA DINAS`, `KEPALA BADAN`, `KEPALA BAGIAN`, `DIREKTUR`, `CAMAT`, `LURAH`.
- **Penyediaan Wrapper Executable CLI `./sync`**:
  - Menambahkan skrip executable `./sync` di root proyek untuk memudahkan eksekusi berbagai mode sinkronisasi via terminal (`./sync pegawai`, `./sync tte`, `./sync unit "<opd>"`, `./sync tte-unit "<opd>"`, `./sync daily/weekly/monthly`).
- **Integrasi Sinkronisasi Mutasi Unit Kerja & Hierarki Parent-Child**:
  - Sinkronisasi otomatis `unit_kerja_id` berdasarkan pemetaan `unit_id` SIMPEG saat terjadi mutasi atau alih tugas pegawai ke OPD baru.
  - Proteksi penempatan *child unit*: akun yang telah ditempatkan pada sub-unit spesifik (Sekolah, Puskesmas, Kelurahan/Desa) tidak akan ditimpa atau diturunkan ke unit induk (*parent*) selama masih dalam rumpun OPD yang sama.

---

# [29 Agustus 2026]

- **Penyederhanaan UI & Pembersihan Kode Migrasi ASN (`PNS`, `PPPK`, `PPPK PW`)**:
  - Menghapus form filter bar pada halaman daftar Pegawai PNS (`/email/pns`), PPPK (`/email/pppk`), dan PPPK Paruh Waktu (`/email/pppk-pw`) untuk tampilan yang lebih bersih, fokus, dan cepat.
  - Menghapus logic, service (`generatePnsExcel`, `generatePnsCsv`), controller method (`exportPnsExcel`, `exportPnsCsv`), serta rute endpoint ekspor PNS untuk efisiensi kode dan perampingan arsitektur.
  - Membersihkan berkas command migrasi dan file redundan (`CheckPensiun.php`, `MatchPegawaiNip.php`, data CSV sementara, dan cache JSON lokal) setelah seluruh proses rekonsiliasi NIP dan penangguhan pensiun selesai dijalankan di production.
  - Memfokuskan fungsionalitas header halaman pada tombol aksi sinkronisasi utama: **Sync TTE** dan **Sync Pegawai**.
- **Penyelarasan & Integrasi Cron Bulanan Sinkronisasi Pegawai SIMPEG**:
  - Membatasi logika sinkronisasi data pegawai (`syncPegawaiFromApi`, `sync:pegawai-unit`, dan cron bulanan `sync:all --monthly`) secara ketat hanya untuk akun berstatus **PNS** (`status_asn_id = 1`), secara otomatis mengabaikan akun **PPPK** dan **PPPK Paruh Waktu** agar formasi khusus mereka tidak tertimpa.
  - Memperbarui mekanisme normalisasi nama jabatan pada seluruh jalur sinkronisasi (`PegawaiSyncService` & `EmailService`): membersihkan tanda titik/koma liar di akhir, menghapus spasi ganda, serta merapikan spasi tanda hubung (` - `) dan garis miring (`/`).
  - Mengintegrasikan proses pembaruan dan normalisasi nama jabatan langsung ke dalam cron bulanan (`sync:all --monthly`) melalui background queue worker tanpa memerlukan command terpisah.

## API Gateway & Integrasi Hierarki Unit Kerja
- **Penyempurnaan Respon API Gateway**:
  - Menambahkan field `unit_kerja` (nama unit langsung/sub-unit) dan `parent_unit_kerja` (nama OPD induk) pada seluruh endpoint API Gateway (`/api/v1/emails`, `/api/v1/pns`, `/api/v1/pppk`, `/api/v1/pppk-pw`, dan `/api/v1/unit/{id}`).
  - Memfasilitasi pemetaan relasi hierarkis *child* (seperti UPTD Sekolah/Puskesmas/Kelurahan/Desa) dan *parent* (Dinas/Kecamatan/Setda), khususnya untuk pegawai kategori PPPK Paruh Waktu dan ASN lainnya.
  - Menambahkan parameter query filter baru `unit_kerja` dan `parent_unit_kerja` untuk fleksibilitas pencarian data via API.
- **Pembaruan Halaman Dokumentasi API**:
  - Menyelaraskan teks judul, deskripsi, dan contoh respon JSON pada halaman dokumentasi API Gateway (`/api-gateway`) agar padat, ringkas, dan *to the point*.
  - Melengkapi tabel parameter filter dengan parameter pencarian unit kerja dan OPD induk.

---

# [28 Agustus 2026]

## Notifikasi Telegram & Penyelarasan Background Sync
- **Konsolidasi Notifikasi Selesai & Laporan**:
  - Mengubah alur pengiriman notifikasi `SINKRONISASI SELESAI` agar dieksekusi oleh queue worker (`sync_summary`) setelah seluruh antrean proses latar belakang (*background queue*) benar-benar tuntas diproses.
  - Menggabungkan laporan temuan/peringatan (TTE expired, kuota >90%, domain website desa <30 hari) ke dalam satu pesan ringkasan penutup komprehensif.
  - Menerapkan prinsip *alert-only* pada kondisi aman (menghilangkan baris status aman yang redundan agar pesan tetap ringkas).
- **Standardisasi Format Pesan (Header — Content — Footer)**:
  - **Header**: Judul ringkas dan huruf kapital tebal dengan emoji semantik status.
  - **Content**: Struktur informasi profil akun terstandar 4 baris (`👤 Nama`, `📧 Email`, `💼 Jabatan`, `🏛️ Unit Kerja`) dan metrik kunci yang padat tanpa spasi kosong berlebih.
  - **Footer**: Timestamp otomatis terstandar dengan zona waktu WITA (`🕒 [Tanggal, Jam] WITA`).
- **Penyelarasan Sinkronisasi Bulanan & Pembersihan**:
  - Menambahkan sinkronisasi status sertifikat TTE & data kepegawaian SIMPEG untuk seluruh pegawai ASN (non-pimpinan) dengan proteksi jeda mikro (80ms) dan backoff adaptif saat menghadapi potensi rate limit.
  - Mengelompokkan laporan temuan TTE pegawai expired pada sinkronisasi bulanan berbasis per Unit Kerja (OPD).
  - Menampilkan jumlah data pegawai yang berhasil diselaraskan pada notifikasi penutup sinkronisasi bulanan (`👥 Sukses: [Jumlah] Data Pegawai`).
  - Menjamin ketahanan pembentukan pesan Telegram (*null-safety*) agar notifikasi ringkasan akhir selalu berhasil terkirim.
  - Memperbaiki penanganan error saat pembersihan akun pensiun permanen (>30 hari) agar rekaman database lokal tetap terhapus tuntas meskipun akun sudah tidak ada di cPanel.
  - Menyederhanakan format notifikasi pembersihan akun menjadi daftar ringkas (bullet) agar pesan tidak terlalu panjang.
- **Penyelarasan Jadwal Sinkronisasi**:
  - Memindahkan pemantauan masa aktif domain website desa/kelurahan dari bulanan ke rutinitas mingguan bersama sinkronisasi cPanel.
  - Menyederhanakan baris peringatan masa aktif website desa dengan hanya menampilkan nama domain dan sisa hari agar lebih ringkas.
- **Penyederhanaan Label Dasbor**:
  - Memperbarui label pada card *Terakhir Sinkronisasi* di dasbor menjadi lebih ringkas dan to the point: **Kuota Email**, **Sertifikat TTE**, **Data Pegawai**, dan **Website Desa**.

## Antarmuka, Pembuatan Akun & Standarisasi Data
- **Pembuatan Akun Tunggal**:
  - Mengarahkan (*redirect*) otomatis langsung ke halaman detail akun yang baru dibuat setelah proses pembuatan berhasil.
  - Menjadikan kolom NIP dan Status ASN sebagai kolom opsional (dengan opsi default `Non-ASN`) untuk mengakomodasi pembuatan akun staf / perangkat desa non-ASN.
  - Menyesuaikan logika pembuatan sandi awal otomatis agar tetap menghasilkan pola acak yang aman ketika NIP tidak diisi.
- **Standardisasi Status ASN**:
  - Menyeragamkan seluruh opsi dropdown Status ASN di seluruh aplikasi (`email/create.php`, `batch/create.php`, `email/edit_profile.php`, `email/unit_kerja_detail.php`) menjadi pilihan baku: `Non-ASN` (default), `PNS`, `PPPK`, dan `PPPK PARUH WAKTU`.
  - Menampilkan badge `NON-ASN` secara konsisten pada halaman Detail Akun dan tabel Unit Kerja ketika data status ASN kosong.
- **Penyempurnaan Filter Halaman Pimpinan & Monitoring Website**:
  - Menerapkan tombol reset filter yang tampil dinamis (hanya muncul saat kolom pencarian atau filter status terisi) pada halaman Pimpinan, Pimpinan Desa, Monitoring Website OPD, dan Monitoring Website Desa/Kelurahan.
  - Merapikan tata letak grid filter agar konsisten di seluruh *viewport* (mobile, tablet, desktop) dengan penguncian tinggi elemen 40px (`h-[40px]`).
  - Menstandarkan teks *placeholder* kotak pencarian menjadi `Cari...`.
- **Pencarian Unit Kerja & Penanganan Desa Kembar**:
  - Mengoptimalkan konfigurasi pencarian Choices.js dengan `ignoreLocation: true` dan limit 100 hasil agar pencarian kata kunci di posisi mana pun (seperti "kehutanan") langsung menampilkan pilihan yang relevan.
  - Menambahkan data `DESA PATTONGKO` untuk Kecamatan Tellu Limpoe ke tabel `unit_kerja` dan menyertakan nama kecamatan khusus untuk unit kerja Desa/Kelurahan pada dropdown agar pilihan tidak tertukar.
- **Penyempurnaan Dokumentasi API Gateway**:
  - Menambahkan fitur intip (*reveal*) dan tombol salin instan untuk Bearer Header Authorization.
  - Mengganti notifikasi salin URL berbasis browser alert dengan umpan balik indikator centang (*smooth inline feedback*).
  - Menyederhanakan seluruh teks dan *copywriting* halaman dokumentasi agar padat dan *to the point*.
  - Melengkapi contoh respon JSON dengan properti `api_unit_id` sesuai output aktual API.
- **Audit Pesan Sukses Seluruh Sistem**:
  - Menstandarkan dan menyederhanakan seluruh pesan flash sukses di berbagai Controller agar lebih singkat, profesional, dan kontekstual.

---

# [6 Agustus 2026]

## Antarmuka & Standardisasi Data
- **Standardisasi Badge Status**: Menyeragamkan label, warna, dan ikon badge status (Available, Created, Failed, Existing, Unavailable, Duplicate, Checking...) pada fitur Pembuatan Tunggal dan Massal.
- **Auto-Uppercase**: Memastikan penamaan (kolom `name`) selalu menggunakan huruf kapital (*uppercase*), baik secara visual di UI (`placeholder` dan form input) maupun logika penyimpanan (`.toUpperCase()`) sebelum dikirim ke server.

## Keamanan & Refactoring
- **Sentralisasi `generatePassword`**: Memindahkan logika generator password ke berkas *shared* `public/js/utils.js` agar seragam antara pembuatan tunggal dan batch. Memperbaiki bug pembuatan *alt-password* yang tidak berjalan di batch.
- **Validasi Server-Side & Audit Log**:
    - Menambahkan validasi ketat (minimal 8 karakter) di sisi server untuk pergantian password (`EmailController` dan `EmailListController`).
    - Mendelegasikan aksi ke `EmailService::updatePassword` untuk mencegah duplikasi pemanggilan cPanel API.
    - Mengintegrasikan pencatatan ke Audit Log (`log_audit`) setiap ada pergantian password.
- **Pembersihan Model**: Menghapus duplikasi properti `nik` dan `nip` pada `allowedFields` di `EmailModel`.

---

# [28 Juli 2026]

## Penyederhanaan Platform Website Desa / Kelurahan

- **Migrasi Pembaruan Data Kelurahan di Production**:
    - Menambahkan migrasi khusus `SetKelurahanPlatformToKominfo.php` untuk memastikan seluruh record Kelurahan di database production secara otomatis diperbarui platform-nya ke **`KOMINFO`**.
- **Pembaruan Tampilan Dashboard & Website**:
    - Memindahkan tag `<style>` pada halaman Dashboard (`home/index.php`) ke section `styles` agar tidak menimbulkan spasi kosong (*extra space*) di atas teks judul Dashboard.
    - Mengubah label tombol **Sync Expiration** menjadi **Sync** pada halaman Website Desa/Kelurahan (`index.php`).
- **Sederhanakan Kategori Platform**:
    - Mengubah dan menyederhanakan opsi master platform website desa/kelurahan dari 4 opsi (*SIDEKA-NG*, *OPENSID*, *PIHAK KETIGA*, *KOMINFO*) menjadi 2 opsi utama: **`KOMINFO`** dan **`MANDIRI`**.
- **Migrasi Data Platform**:
    - Menambahkan berkas migrasi `SimplifyPlatformsToKominfoAndMandiri.php` untuk memindahkan data website ber-platform *SIDEKA-NG* serta seluruh **Kelurahan** ke **`KOMINFO`**, serta *OPENSID* & *PIHAK KETIGA* (pada Desa) ke **`MANDIRI`**.
- **Penyesuaian Berkas Terkait**:
    - Memperbarui `WebDesaKelurahanController` & `WebsiteService` untuk menyesuaikan urutan filter serta statistik pengelompokan platform.
    - Memperbarui `WebDesaKelurahanSeeder` untuk memetakan data `SIDEKA` ke `KOMINFO` dan platform lainnya ke `MANDIRI`.

---

# [27 Juli 2026]

## Fitur Filter Tanpa Password & Batch Update Password (Detail Unit Kerja)

- **Filter Status Password**:
    - Mengubah filter password menjadi dropdown `<select>` (Semua Status, Tanpa Password, Ada Password) pada halaman Detail Unit Kerja (`unit_kerja_detail.php`).
    - Filter hanya diterapkan saat tombol **Filter** diklik (tanpa pemicu *auto-submit*).
    - Memperbarui `EmailService->getUnitKerjaDetail()` untuk mendukung penyaringan status password (`password_status`).

- **Batch Update Password**:
    - Menambahkan tombol dan modal **Batch Update Password** pada halaman Detail Unit Kerja.
    - Mendukung dua mode pembaruan password massal:
      - **Auto per Akun**: Generate password unik secara otomatis untuk tiap akun berdasar NIP & Nama Pemilik (menggunakan logika persis seperti di `edit_password.php`).
      - **Manual Seragam**: Menentukan 1 password tunggal yang diterapkan seragam ke seluruh akun yang tampil.
    - Menambahkan endpoint API `POST email/api_batch_update_password` di `EmailListController` yang memicu pembaruan ke server cPanel dan pembaruan database lokal.
    - Menampilkan progress bar real-time per akun (indikator persentase, status item aktif, animasi spinner) beserta ringkasan hasil (berhasil/gagal).
    - Memperbarui styling & struktur modal batch password agar konsisten dengan standar UI aplikasi (penggunaan `openModal` / `closeModal` helper dan footer button standar).

## Penyempurnaan Format Notifikasi Telegram & UI Landing Page

- **Pembaruan Beranda (`landing.php`)**:
    - Menghapus badge `"Portal Layanan Digital Resmi"` di halaman depan karena sistem ini merupakan sistem internal non-publik.

- **Hapus Duplikat Timestamp**:
    - Menghapus `addKeyValue('Waktu', date(...))` di `BackupCommand.php` yang duplikat dengan timestamp otomatis dari `build()`.
    - Menghapus `addText("🕒 " . date(...))` di `EmailService.php` yang juga duplikat.

- **Sederhanakan Konten Notifikasi**:
    - Menghapus `addText` redundant (teks yang sudah terwakili oleh title) di: `QueueWorker`, `SyncAllCommand`, `EmailController` (pensiun & delete), `TrashController` (restore & force delete).
    - Menghapus `addKeyValue('Status', 'Auto Backup...')` di `BackupCommand` yang tidak informatif.
    - Menggabungkan dua key-value `ID Job` dan `Tipe` menjadi satu baris `Job: #id — type` di `QueueWorker`.
    - Memperbarui title `SyncAllCommand` start notification agar menyertakan nama mode langsung (`SINKRONISASI HARIAN BERJALAN`).

- **Perbaikan Format Profil (`addUserProfile`)**:
    - NIP/NIK dipindah ke baris tersendiri dengan emoji 🪪 (sebelumnya inline dengan nama).
    - Nama, jabatan, dan unit kerja kini otomatis di-*uppercase* via `mb_strtoupper`.
    - NIK dihapus dari semua notifikasi Telegram (privasi) — hanya NIP yang ditampilkan.

- **Hapus Garis Divider**:
    - `addDivider()` dikosongkan di `TelegramMessageBuilder` — garis panjang tidak lagi muncul di bawah header, tanpa perlu mengubah semua caller.
    - Menyederhanakan logika spasi di `build()` (hapus kondisi khusus `title → divider`).

---

# [22 Juli 2026]


## Penyesuaian Ikon Upload & Identifier NIP Batch

- **Dukungan Identifier NIP pada Operasi Edit Massal**:
    - Menambahkan opsi pengenal **NIP** pada modul **Edit Akun Massal** (`batch/update.php`) dan **Edit PK Massal** (`batch/pk.php`).
    - Memperbarui pencarian massal di `EmailBatchService->processBatchUpdate()` untuk memproses pencarian berdasarkan NIP secara presisi (`whereIn('nip', $chunk)`) dengan penanganan pembersihan karakter pemisah (spasi, titik, garis hubung).

- **Perbaikan Sinkronisasi Pegawai & TTE (Unit Kerja Detail)**:
    - **Penanganan Status NO DATA**: Mengubah respons saat data tidak ditemukan di SIMPEG API agar dikembalikan sebagai `success: true` (`no_data: true`), sehingga dihitung sebagai proses sukses/terproses dan tidak lagi dihitung sebagai item gagal (`FAILED`).
    - **Perbaikan Respons Data Identik**: Memperbarui `EmailService->syncPegawaiFromApi()` agar mengembalikan `success: true` (`message: 'Data sudah terbaru'`) ketika data di SIMPEG API identik dengan DB lokal, mencegah frontend menandai status sebagai `FAILED`.
    - **Stabilitas cURL SIMPEG**: Menambahkan `timeout => 15` dan `verify => false` pada `PegawaiApi.php` untuk mencegah kesalahan jabat tangan SSL di lingkungan produksi.
    - **Pemicu Refresh Modal**: Memperbarui `global-sync-result-modal` di `layouts/main.php` sehingga peremajaan halaman (`location.reload()`) dipicu persis saat pengguna mengklik tombol **OK** pada modal hasil sinkronisasi.
    - **Penghapusan Kontainer Toast Kosong**: Menambahkan `MutationObserver` pada `toast-container` di `layouts/main.php` (dengan pemantauan perubahan class & style) agar kontainer pembungkus ikut dihapus secara instan dari DOM ketika semua banner toast telah ditutup atau disembunyikan (termasuk kelas `hidden` yang ditambahkan oleh utilitas Flowbite).
    - **Alert NO DATA Detail Akun**: Menambahkan penanganan modal alert "Data Tidak Ditemukan" pada `syncSinglePegawai` di `public/js/sync-helper.js` saat koneksi API berhasil namun NIP tidak ditemukan di database SIMPEG, dengan menampilkan pesan kesalahan yang ramah pengguna dan memuat nomor NIP pegawai yang bersangkutan.
    - **Tabel Riwayat Laporan**: Menambahkan kelas `whitespace-nowrap` pada header dan sel kolom **Waktu Mulai** di [history.php](file:///Users/abedzul/Desktop/htdocs/sinjai-emails/app/Views/email/exports/history.php) agar teks waktu/tanggal tidak dibungkus (wrap) ke baris baru.

- **Peningkatan Visual Form Impor Excel (Batch)**:
    - Menambahkan ikon FontAwesome `<i class="fas fa-file-excel"></i>` pada header card "Impor dari Excel (XLSX)".
    - Menambahkan ikon FontAwesome `<i class="fas fa-upload"></i>` pada label field input "File Excel".
    - Perubahan diterapkan pada seluruh halaman berorientasi batch: **Buat Akun Massal** (`batch/create.php`), **Edit Akun Massal** (`batch/update.php`), **Edit PK Massal** (`batch/pk.php`), dan **Buat Unit Kerja Massal** (`unit_kerja/batch_create.php`).

# [21 Juli 2026]

## Penyesuaian Aksi & Penangguhan Akun

- **Pemberhentian & Pemindahan Akun (`Pensiun / Pindah / Keluar`)**:
    - Memperbarui penamaan label dan notifikasi konfirmasi dari "Pensiun" menjadi **"Pensiun / Pindah / Keluar"** pada seluruh tampilan detail dan tabel utama.
    - Menggeser posisi tombol-tombol aksi di halaman detail (`detail.php` dan `admin_detail.php`) ke sudut kanan paling bawah secara rapi.
    - Mengintegrasikan pemanggilan API cPanel (`suspend_email_login` & `unsuspend_email_login`) secara wajib (*mandatory*), di mana proses akan dibatalkan dengan notifikasi error jika API cPanel gagal.
    - Menyesuaikan format notifikasi Telegram untuk pemberitahuan penangguhan akun (Pensiun/Pindah/Keluar) serta pemulihan akun (*restore*).

- **Standardisasi Notifikasi Telegram (3-Tier)**:
    - Melakukan *refactoring* ekstensif pada `TelegramMessageBuilder` untuk menghapus anomali *double/triple spacing* dan spasi ganda.
    - Menetapkan struktur 3-Tier konsisten di seluruh notifikasi sistem: Header, Divider, Body (dengan Label tebal otomatis), dan Footer/Timestamp.
    - Menerapkan format pesan yang terstandar pada controller: `EmailController`, `TrashController`, `BatchController`, `SyncAllCommand`, `QueueWorker`, `BackupCommand`, `AlertService`, dan `EmailService`.
    - Menggubah *wording* pesan peringatan menjadi lebih formal (contoh: "dibumihanguskan" menjadi "dihapus secara permanen").

## Refactor & Konsistensi Tampilan

- **Refactor Global Konsistensi Desain UI**:
    - **Card Border Radius**: Memperbarui kelengkungan seluruh kontainer kartu utama dan pembungkus form dari `rounded-lg` menjadi `rounded-2xl` agar lebih premium dan modern.
    - **Tipografi Kontras Tinggi**: Menyeragamkan elemen label input dan header tabel menggunakan gaya modern: `text-[10px] font-bold text-slate-400 uppercase tracking-widest`.
    - **Aksi Tabel Minimalis**: Mengganti pewarnaan tombol 'Hapus' di dalam seluruh tabel menjadi abu-abu netral secara default, dengan implementasi efek hover `.btn-table-danger` (merah) kustom pada `input.css` agar tabel tidak mencolok dan mata fokus pada data.
- **Penyelarasan Teks Placeholder**:
    - Memangkas kata 'contoh' dan melakukan standarisasi *Sentence case* pada atribut `placeholder` di seluruh form sistem.
    - Menyederhanakan seluruh placeholder pada form filter pencarian (yang sebelumnya panjang) menjadi cukup `"Cari..."` agar antarmuka lebih bersih dan to-the-point.
    - Menerapkan *class* Tailwind `placeholder-slate-400` pada seluruh field `<input>` dan `<textarea>` secara global untuk menjaga konsistensi warna yang elegan.

## Perbaikan Bug & Ketahanan Data

- **Fix Scroll Terkunci di Mobile (Tabel)**:
    - Menghapus kelas bawaan Tailwind `touch-pan-x` dari seluruh elemen kontainer tabel (seperti di modul *Email*, *Helpdesk*, dan *Audit Trail*).
    - Sebelumnya kelas ini memblokir perilaku sentuhan layar secara vertikal sehingga pengguna ponsel pintar tidak bisa menggulir layar web (scroll) ke bawah jika jari mereka berada di atas area tabel.

- **Validasi Ketat Duplikat NIK & NIP (`EmailService.php`)**:
    - Menambahkan validasi keamanan tambahan di form *Edit Profil* dan *Tambah Akun Baru*. Sistem kini otomatis memeriksa apakah NIP/NIK baru yang diinputkan telah terdaftar pada entitas akun/email pengguna lain.
    - Menampilkan *flash error message* yang jelas (contoh: *"NIP sudah digunakan oleh akun lain (budi@sinjaikab.go.id)"*).
- **Keterbacaan Filter Laporan (`EmailExportController.php`)**:
    - Memperbaiki tampilan paramter pencarian di halaman *Riwayat Laporan* yang sebelumnya hanya menampilkan angka ID database dari *Status ASN* (contoh: `ASN: 1`). Sistem kini membaca referensi master dan menampilkannya sebagai nama status yang jelas (contoh: `ASN: PNS`).
    - Menyederhanakan judul halaman dari "Riwayat Export Laporan" menjadi "Riwayat Laporan".

---

# [20 Juli 2026]

## Refactor & Penghapusan Fitur

- **Penghapusan Fitur Registrasi BSrE**:
    - Menghapus endpoint `POST /bsre/register` dari `Routes.php`.
    - Menghapus method `registerUser()` dari `BsreController.php` dan pustaka `BsreApi.php`.
    - Menghapus tombol pendaftaran BSrE ("Daftarkan BSrE" & "Register BSrE" batch) beserta fungsi JavaScript `registerBsreUser()` & `batchRegisterBsre()` pada tampilan detail akun (`detail.php`) dan detail unit kerja (`unit_kerja_detail.php`).
    - Menghapus berkas skrip uji coba redundan `public/test_bsre_reg.php`.

## Desain & Responsivitas Tampilan

- **Peningkatan Responsivitas Layout (Mobile-First & Touch Optimization)**:
    - **Layout Utama (`main.php`)**: Menyesuaikan padding konten utama pada smartphone (`p-4 sm:p-6`) agar lebih lega di layar kecil.
    - **Form Filter Row-by-Row**: Menghapus tombol toggle collapsible pada tampilan mobile sehingga seluruh field filter dan pencarian tampil terbuka secara urut baris per baris (*row-by-row*) dengan `gap-y-4 gap-x-4` yang konsisten pada halaman Email (`email/index.php`), Detail Unit Kerja (`unit_kerja_detail.php`), dan Audit Trail (`audit_log/index.php`).
    - **Grup Tombol Non-Scroll (`flex-wrap`)**: Menghilangkan scroll horizontal pada seluruh grup tombol aksi di modul Email, Detail Akun, Unit Kerja, dan Helpdesk. Tombol aksi kini menyesuaikan lebar layar secara alami (*flex-wrap*) tanpa bantuan scrollbar.
    - **Tabel Responsif Standar Tailwind**: Menggunakan utility class bawaan Tailwind CSS (`overflow-x-auto touch-pan-x`) serta batas lebar minimum (`min-w-[650px]` / `min-w-[700px]`) pada tabel data di modul Email, Unit Kerja, Audit Trail, dan Helpdesk untuk menjamin keterbacaan data di smartphone.
    - **Grafik Donut & Bar Responsif**: Menyesuaikan skala kontainer, padding (`p-4 sm:p-6`), dan scrollbar legenda grafik ApexCharts pada Dashboard (`home/index.php`), Detail Unit Kerja (`unit_kerja_detail.php`), Monitoring Web OPD (`web_opd/index.php`), dan Web Desa/Kelurahan (`web_desa_kelurahan/index.php`) untuk kenyamanan tampilan smartphone.

## Perbaikan Bug

- **Fix: Status Ekspor PDF Menunggu Terus (`Routes.php`, `QueueWorker.php`, `EmailExportController.php`)**:
    - Memperbaiki panggilan AJAX trigger worker di `history.php` yang memanggil `/api_trigger_queue` tetapi rute terdaftar menggunakan format `camelCase` (`apiTriggerQueue`), yang menyebabkan respons 404 dan antrean worker tidak pernah berjalan otomatis dari browser.
    - Memperbaiki ketidaksesuaian tipe payload job (`exportPdf` vs `export_pdf` & `exportAccountDetailPdf` vs `export_account_detail_pdf`) pada `EmailExportController.php` dan `QueueWorker.php` agar job ekspor PDF dapat diproses secara sempurna hingga selesai (*COMPLETED*).
- **Fix: Error 404 Halaman Hilang pada Ekspor CSV & File Ekspor Unit Kerja (`Routes.php`)**:
    - Memperbaiki ketidaksesuaian penamaan rute URL ekspor di `Routes.php` yang sebelumnya hanya mendaftarkan format `camelCase` (`exportUnitKerjaCsv`, `exportPnsExcel`, dsb.) sementara tampilan *view* dan skrip JS memanggil rute format `snake_case` (`export_unit_kerja_csv`, `export_single_perjanjian_kerja_pdf`, `eselon_detail`, dsb.).
    - Menambahkan rute alias *snake_case* pada `Routes.php` sehingga seluruh tautan ekspor (CSV, Excel, PDF, ZIP) dan detail eselon dapat diakses dengan normal tanpa error 404.
- **Fix: Layout Berantakan pada Halaman Detail Unit Kerja (`unit_kerja_detail.php`)**:
    - Memperbaiki tag HTML berlisensial/terbuka ganda pada bagian grup tombol header dan merapikan grid metrik unit kerja (`grid-cols-3 w-full lg:w-auto`) agar tampilan desktop dan tablet menjadi presisi dan simetris kembali.
- **Fix: Error "Invalid file" pada Halaman Email (Unit Kerja, Eselon, PNS, PPPK)**:
    - Memperbaiki ketidaksesuaian penamaan file *view* pada `EmailListController.php` yang sebelumnya menggunakan format *camelCase* (`email/unitKerjaList`) padahal file fisiknya menggunakan *snake_case* (`unit_kerja_list.php`).
    - Hal ini menyelesaikan masalah halaman error saat membuka navigasi pada modul Email.

---

# [10 Juli 2026]
## Refactor & Konsistensi Kode

- **UI: Peningkatan Lebar Filter Penggunaan Disk (`email/index.php`)**:
    - Meningkatkan lebar dropdown filter "Penggunaan Disk" di halaman daftar email (menjadi `lg:col-span-3` dan `md:col-span-4`).
    - Menyesuaikan lebar filter "Pencarian" menjadi `lg:col-span-5` dan `md:col-span-3` agar layout grid grid-cols-12 tetap seimbang dan presisi.

- **Fix: Pemulihan Kolom Database `pimpinan_desa` dari `pimpinanDesa`**:
    - Memperbaiki kesalahan penggantian nama kolom database `pimpinan_desa` (snake_case) menjadi `pimpinanDesa` (camelCase) yang tidak sengaja dilakukan oleh skrip penggantian method.
    - Mengembalikan ke format `pimpinan_desa` di seluruh berkas model, query SQL/ActiveRecord, array key, dan param view.
    - Mencegah error database: `Unknown column 'pimpinanDesa' in 'field list'` (DatabaseException #1054).

- **Fix: Pemulihan URI Route ke `snake_case` (`Routes.php`)**:
    - Mengembalikan seluruh URI path route (parameter pertama fungsi `$routes->get()`, `$routes->post()`, dsb.) ke format original `snake_case` (e.g. `sync_pegawai`, `process_batch_create`, `check_niknip`).
    - Hal ini menjamin kompabilitas penuh dengan seluruh pemanggilan AJAX fetch / XMLHttpRequest dari file frontend Javascript (`batch.js`, `sync-helper.js`, `unit-kerja-batch.js`) serta tag `<form>` pada Views.
    - Pemanggilan action method pada controller tetap dipertahankan menggunakan nama camelCase baru.

- **Refactor: Pembuatan `UnitKerjaService` dan Pemisahan Logika Bisnis (`UnitKerjaService.php` baru & `UnitKerjaController.php`)**:
    - Membuat `App\Domains\UnitKerja\Services\UnitKerjaService` untuk merangkum seluruh logika bisnis CRUD Unit Kerja, termasuk penanganan batch creation baik dari format textarea (newline-separated) maupun dari array JSON.
    - Merampingkan `UnitKerjaController` sehingga semua data-write dan data-mutation dialihkan sepenuhnya ke service.

- **Refactor: Pemindahan Manajemen Cache Dashboard ke Service (`DashboardService.php` & `HomeController.php`)**:
    - Memindahkan logika pengecekan dan penyimpanan cache dari `HomeController::dashboard()` ke `DashboardService::getSummaryData()`.
    - `HomeController` kini lebih ramping dan hanya mendelegasikan pengambilan data ke service.

- **Refactor: Pembuatan `AuthService` dan Pemisahan Logika Bisnis (`AuthService.php` baru & `AuthController.php`)**:
    - Membuat `App\Domains\Auth\Services\AuthService` sebagai tempat penampung seluruh logika bisnis autentikasi (pemeriksaan pendaftaran lokal, verifikasi SSO eksternal ke PegawaiApi, sinkronisasi nama, dan fallback otentikasi password lokal).
    - Merampingkan `AuthController::attemptLogin()` agar hanya menangani request input, inisialisasi session, pencatatan log audit, dan response redirect.

- **Standarisasi Penamaan Kelas Controller (Suffix `Controller`)**:
    - Melakukan rename/move pada 13 file controller yang sebelumnya tidak memiliki suffix `Controller` menjadi berakhiran `Controller` secara konsisten (e.g. `Home` -> `HomeController`, `Email` -> `EmailController`, `Bsre` -> `BsreController`, dsb.).
    - Memperbarui deklarasi nama kelas di dalam seluruh file tersebut dan memperbarui pemanggilannya di `app/Config/Routes.php`.

- **Standarisasi Penamaan Method (Refactor ke `camelCase`)**:
    - Mengubah 40+ method di controller yang sebelumnya menggunakan format `snake_case` menjadi `camelCase` (e.g. `edit_profile` -> `editProfile`, `eselon_list` -> `eselonList`, `export_unit_kerja_csv` -> `exportUnitKerjaCsv`, dsb.) untuk mengikuti standar PSR-12 dan konvensi CodeIgniter 4.
    - Menyelaraskan seluruh pemanggilan method di file route (`Routes.php`), internal service, dan model terkait.

- **Keamanan Route: Proteksi `api_trigger_queue` (`Routes.php`)**:
    - Route `GET /api_trigger_queue` sebelumnya tidak memiliki filter apapun dan bisa diakses oleh siapa saja tanpa autentikasi.
    - Ditambahkan filter `role:admin,super_admin` untuk membatasi akses hanya kepada administrator.

- **Keamanan Route: Konsolidasi Route BSrE (`Routes.php`)**:
    - Route `GET /bsre/check-status` sebelumnya berada di luar grup `bsre` sehingga bisa diakses oleh semua user yang login tanpa pembatasan role.
    - Dipindahkan ke dalam grup `bsre` yang sudah dilindungi filter `role:admin,super_admin`.

- **Refactor: Terpusatkan Manajemen Cache (`CacheService.php` baru)**:
    - Dibuat `App\Shared\Services\CacheService` sebagai titik terpusat untuk semua cache key dan TTL.
    - Mendefinisikan konstanta: `KEY_DASHBOARD_SUMMARY`, `KEY_EMAIL_SUMMARY`, `KEY_SYSTEM_HEALTH`, `TTL_DASHBOARD`, `TTL_EMAIL`, `TTL_HEALTH`.
    - Menyediakan method static: `invalidateDashboard()` dan `invalidateHealth()`.
    - Mengganti semua string literal cache key yang sebelumnya tersebar di **7 file berbeda** (`Email.php`, `EmailApi.php`, `TrashController.php`, `BatchController.php`, `EmailService.php`, `QueueWorker.php`, `SyncAllCommand.php`) dengan pemanggilan ke `CacheService`.

- **Refactor: Pisahkan Business Logic Helpdesk ke `HelpdeskService` (`HelpdeskService.php` baru)**:
    - Dibuat `App\Domains\Helpdesk\Services\HelpdeskService` dengan method `updateTicketStatus()`.
    - Logika cross-domain (insert ke `AssistanceModel` saat tiket selesai) dipindahkan dari `HelpdeskAdminController::updateStatus()` ke `HelpdeskService`.
    - `HelpdeskAdminController::updateStatus()` kini hanya bertugas menangani HTTP request dan response, delegasi ke service.

## Perbaikan & Ketahanan Sistem

- **Bugfix: BSrE Status API Selalu Offline di Production (`SystemHealthService.php`)**:
    - Ditemukan bahwa health check BSrE selalu mengembalikan status **DOWN** di lingkungan production meskipun server sebenarnya dapat dijangkau.
    - Penyebab: kode lama selalu melakukan TCP ping ke **port 443 (HTTPS)** secara hardcode, padahal `BSRE_BASE_URL` menggunakan skema `http://` yang seharusnya diuji di **port 80**.
    - Perbaikan: mengganti logika parsing host dengan `parse_url()` yang lebih andal, lalu menentukan port secara otomatis — menggunakan port eksplisit dari URL jika ada, atau fallback berdasarkan skema (`https` → 443, `http` → 80).
    - Sekarang mendukung semua format URL: `http://host`, `https://host`, maupun `http://host:PORT`.

- **Refactor Lookup Hosting Provider (`WebsiteService.php`) — Berbasis Hasil Diagnostik Production**:
    - Melakukan uji diagnostik langsung di server production via `public/iptest.php` dan menemukan bahwa:
        - `ipwhois.app` (HTTPS/port 443) ✅ **bekerja normal** — HTTP 200 dalam ~0.5 detik.
        - `ip-api.com` (HTTP/port 80) ❌ **port 80 diblokir** oleh firewall server production — errno 110 (Connection timed out).
        - `ipinfo.io` (HTTPS/port 443) ❌ **timeout** di server production.
    - Berdasarkan temuan di atas, seluruh logika fallback multi-endpoint (`ip-api.com` dan `ipinfo.io`) **dihapus** dan kode disederhanakan menjadi satu endpoint tunggal: `ipwhois.app`.
    - Menambahkan mekanisme **retry 3x dengan exponential backoff** (2s → 4s) khusus untuk `ipwhois.app` agar tahan terhadap kegagalan sementara.
    - Timeout per percobaan ditetapkan **5 detik** (naik dari 3 detik sebelumnya) agar memberi ruang yang cukup mengingat respons server bisa mencapai ~0.5 detik.
    - Memindahkan logika lookup ke method terpisah `resolveIspProvider()` agar `getHostingInfo()` lebih bersih dan mudah diuji.
    - Menghapus blok `sleep(2)` manual di `SyncAllCommand.php` yang tidak lagi diperlukan karena throttling sudah ditangani di dalam `resolveIspProvider()`.
    - Menambahkan format log yang konsisten: `IP-API Error for [domain] [endpoint]: [pesan] (percobaan X/Y)`.

- **Pembaruan Notifikasi Hasil Sinkronisasi Batch**:
    - Mengganti notifikasi `alert()` native browser (yang sering diblokir browser modern) dengan modal dialog kustom `showSyncResult(total, success, failed)` yang global didefinisikan di `main.php`.
    - Desain modal baru menggunakan warna hijau/merah/amber yang representatif lengkap dengan statistik Total, Berhasil, dan Gagal.
    - Diterapkan secara seragam di halaman: Website Desa, Pimpinan, Eselon, PNS List, PPPK List, PPPK Paruh Waktu, dan Detail Unit Kerja.
    - Menghapus komponen `syncProgressContainer` (progress bar) pada halaman Website Desa agar antarmuka lebih ringkas dan langsung memunculkan modal di akhir.

- **Penghapusan Dependensi & Migrasi Alpine.js ke Flowbite**:
    - Menghapus pemuatan Alpine.js CDN dari layout utama `main.php` untuk memangkas dependensi library pihak ketiga dan meningkatkan kecepatan load.
    - Merefaktor **User Dropdown** agar menggunakan **Flowbite Dropdown** (`data-dropdown-toggle`) secara murni tanpa reaktivitas inline Alpine.js.
    - Merefaktor **Global Flash Messages** agar menggunakan komponen **Flowbite Dismiss** (`data-dismiss-target`) dikombinasikan dengan timer transisi opacity vanilla JS (auto-dismiss 5 detik).

- **Ekstraksi & Refactor JavaScript Helper Global (`sync-helper.js`)**:
    - Membuat berkas javascript pembantu global baru `public/js/sync-helper.js` untuk memusatkan logika AJAX request, visual spinner/loading status, pewarnaan badge hasil, dan visualisasi error modal.
    - Mengekstraksi fungsi penanganan sinkronisasi status TTE (`syncSingleBsreStatus`, `syncAllBsreStatus`) dan sinkronisasi data pegawai (`syncSinglePegawai`) dari file PHP agar tidak terduplikasi.
    - Memotong ratusan baris kode JavaScript duplikat yang sebelumnya disematkan secara inline di dalam berkas views: `detail.php`, `eselon_detail.php`, `pimpinan.php`, `pimpinan_desa.php`, `pns_list.php`, `pppk_list.php`, dan `pppk_pw_list.php`.
    - **Penyempurnaan Keandalan JS**: Menambahkan *conditional safety wrapper* pada pemanggilan fungsi-fungsi eksternal seperti `getJsStatusColor` dan `showGlobalError`. Jika terjadi kegagalan muat script penunjang di luar layout utama, helper akan otomatis menggunakan *fallback* aman (default colors / alert bawaan) tanpa memicu error Javascript di konsol browser.
- **Pemantauan Layanan Eksternal (Health Check) Dashboard**:
    - Menerapkan **Metode Caching Hibrida** pada `SystemHealthService` untuk menyimpan status layanan eksternal (cPanel, BSrE, Pegawai API) di cache internal selama 5 menit guna menghilangkan overhead koneksi luar pada pemuatan halaman dashboard.
    - Menambahkan **Fallback On-Demand**: Jika cache kosong atau kedaluwarsa, dashboard API akan memicu pembaruan instan dan memperbarui cache secara synchronous.
    - Membuat perintah CLI baru `health:check-cache` (`HealthCheckCacheCommand.php`) agar cron job di production dapat merefresh status cache secara periodik di background tanpa membebani akses browser user.
    - Menerapkan **Inisialisasi Dinamis Berbasis API**: Layout dashboard (`home/index.php`) kini merender status layanan secara dinamis dari looping output API `/api/health-check` tanpa hardcoded daftar layanan di JavaScript.
    - Menambahkan **Mock Status & Dev Badge**: Di lingkungan localhost/development, status layanan disimulasikan sebagai `UP` (Online) dan di-render secara visual menggunakan warna indigo modern dengan label `"Online (Dev)"` untuk mempermudah pengujian visual oleh developer tanpa memicu lag.
    - Menambahkan detail penjelasan status rinci server pada attribute HTML `title` sewaktu di-hover.
    - Memperbarui dokumentasi `README.md` pada bagian Otomatisasi (Cron Job) dengan menambahkan instruksi konfigurasi cron job berkala untuk command `health:check-cache`.


- **Filter Inisialisasi Choices.js**: Membatasi inisialisasi Choices.js global di `main.php` hanya pada elemen select `.choices-search` yang memiliki **10 atau lebih pilihan**. Dropdown dengan sedikit opsi akan tetap menggunakan gaya dropdown native browser yang lebih hemat sumber daya dan ramah pengguna di perangkat mobile. Serta menambahkan pengaman *null-check* dan verifikasi *tagName* (`tagName === 'SELECT'`) agar tidak memicu error JS jika class tersebut disematkan pada elemen non-select. Diterapkan juga batas filter minimal 10 pilihan pada seluruh inisialisasi Choices.js manual/lokal di halaman Pimpinan, Pimpinan Desa, Assistance Form, Helpdesk Public Form, monitoring Website OPD (`web_opd/index.php`), serta monitoring Website Desa Kelurahan (`web_desa_kelurahan/index.php`). Menerapkan juga class `.choices-search` pada select filter Unit Kerja di halaman monitoring PNS (`pns_list.php`) dan halaman pengelolaan Unit Kerja (`unit_kerja/manage.php`) agar terintegrasi otomatis secara aman. **Perbaikan Tombol Reset**: Menambahkan penanganan *fallback* pada fungsi pembersih filter (`reset-filters`) di halaman monitoring agar ikut mengosongkan nilai (`value = ''`) pada select native browser jika instansiasi Choices.js di-bypass. **Placeholder Dinamis**: Menambahkan logika cerdas yang otomatis mendeteksi teks pilihan pertama (seperti "SEMUA UNIT KERJA" -> menjadi "Cari Unit Kerja...") untuk dijadikan placeholder pencarian di kotak dropdown Choices.js agar tampilan lebih rapi dan kontekstual. **Optimasi Asset Redundan**: Menghapus pemuatan script dan stylesheet Choices.js yang duplikat/redundran pada berkas `assistance/form.php` karena sudah dimuat secara terpusat oleh layout induk.











## Pembaruan Visual & UI
- **Penyelarasan Kolom & Tombol Website Desa**:
    - Mengubah nama kolom table header dari `Hosting & Server` menjadi `hosting / server` (huruf kecil) agar lebih konsisten dengan penulisan tag visual lainnya.
    - Menghapus tombol **Sync Data** per baris (individual sync) dari kolom Aksi pada tabel Website Desa, menyisakan hanya tombol Edit. Alur sinkronisasi kini dipusatkan sepenuhnya menggunakan tombol batch sync di header.

- **Penyelarasan Tampilan & Warna Placeholder**:
    - Menerapkan pewarnaan placeholder abu-abu konsisten (`placeholder-slate-400 font-medium text-slate-800`) secara menyeluruh pada kolom masukan teks pencarian filter di halaman monitoring: Email Monitoring (`email/index.php`), Detail Eselon (`email/eselon_detail.php`), Pimpinan (`email/pimpinan.php`), Pimpinan Desa (`email/pimpinan_desa.php`), Log Audit (`audit_log/index.php`), Pengelolaan Unit Kerja (`unit_kerja/manage.php`), Website OPD (`web_opd/index.php`), dan Website Desa Kelurahan (`web_desa_kelurahan/index.php`) agar senada dengan modul global search.


- **Kustomisasi Tema Warna Flowbite (Slate/Gray)**:
    - Mendefinisikan ulang warna `primary` di `tailwind.config.js` dengan shade warna Slate agar seluruh komponen bawaan Flowbite (yang menggunakan warna primer biru) secara otomatis mengikuti bahasa desain dashboard yang berwarna abu-abu gelap/slate.

- **Refaktor Komponen Modal Berbasis Flowbite Modal API**:
    - Memigrasikan seluruh logika reaktivitas open/close modal pada berkas `components/modal.php` ke pustaka **Flowbite Modal JS API** resmi, menggantikan transisi manual kelas CSS. Backdrops modal kini didorong secara dinamis menggunakan parameter Flowbite terpadu.

- **Refaktor Mobile Sidebar menggunakan Flowbite Drawer JS API**:
    - Mengganti overlay custom dan event listener manual untuk sidebar mobile dengan **Flowbite Drawer JS API**, menyederhanakan kode transisi off-canvas, penanganan scroll body, serta penutupan otomatis panel drawer saat navigasi di klik pada layar sentuh.


- **Implementasi Komponen Flowbite (Tooltip & Toggle Switch)**:
    - Menggantikan tooltip native browser (`title="..."`) yang kaku pada seluruh tombol aksi tabel utama (Edit, Detail, Edit PK, Dikelola Kominfo) di halaman Website Desa, Website OPD, PNS List, PPPK List, PPPK PW List, dan Detail Email menggunakan **Flowbite Tooltip** yang interaktif dan beranimasi halus.
    - Mengubah elemen dropdown pilihan `dikelola_kominfo` (YA/TIDAK) di formulir Website Desa menjadi komponen **Flowbite Toggle Switch** (saklar geser) yang lebih intuitif, dilengkapi dengan input tersembunyi agar integrasi post request tetap kompatibel.


- **Penyelarasan Teks Donut Chart (ApexCharts)**:
    - Menambahkan reset ukuran font untuk `.apexcharts-datalabel-value` dan `.apexcharts-datalabel-label` di `input.css` untuk membatalkan paksaan ukuran besar (`!important`) yang didorong oleh plugin Flowbite, mengembalikan ukuran teks total di tengah donut chart ke ukuran ideal bawaan (16px untuk nilai dan 10px untuk label).


- **Integrasi Penuh Flowbite CSS & JS**:
    - Menginstal paket npm `flowbite` dan mengonfigurasikannya ke dalam berkas `tailwind.config.js` sebagai plugin.
    - Menambahkan path `node_modules/flowbite/**/*.js` ke opsi `content` Tailwind config agar compiler dapat mengenali dan menghasilkan class component Flowbite.
    - Memuat Flowbite JS bundle dari CDN secara global di layout utama `main.php` untuk mendukung keaktifan komponen interaktif.


---

# [9 Juli 2026]


## Pembaruan Visual & UI
- **Penyelarasan Desain Halaman Publik**:
    - Mengubah intensitas bayangan kartu (*card shadow*) dari `shadow-2xl` menjadi `shadow-xl shadow-slate-200/50` di seluruh halaman publik (Verifikasi Akun, Verifikasi PDF, Helpdesk Form, Helpdesk Success, dan Halaman Error) agar senada dengan estetika landing page.
    - Menyelaraskan teks hak cipta pada footer kartu agar menggunakan warna abu-abu yang lebih halus (`text-slate-400` menggantikan `text-slate-700` yang sebelumnya terlalu kontras).
    - Menambahkan komponen footer kartu secara konsisten pada halaman *Helpdesk Form* dan *Helpdesk Success*.
- **Perbaikan HTML Bug**:
    - Menghapus tag penutup `</div>` ganda yang redundan di bagian akhir file `public_success.php` untuk memastikan struktur HTML tervalidasi bersih.
- **Penyempurnaan Halaman Monitoring & Daftar (Desa, OPD, Pimpinan & Kepala Desa)**:
    - Mengintegrasikan Choices.js pada dropdown filter form (Tipe, Platform, Status, dan Status TTE) untuk memberikan indikator dropdown yang jelas dan visual yang seragam.
    - Menambahkan blok gaya CSS kustom untuk merapikan Choices.js: menyelaraskan tinggi dropdown (38px), warna border (`#e2e8f0`), ukuran teks (`text-sm`), dan padding agar persis sama dengan input pencarian teks serta tombol reset sehingga berada di satu baris horizontal yang rapi di seluruh halaman monitoring.
    - Menghapus kelas `overflow-hidden` pada pembungkus kartu utama (`bg-white rounded-lg`) di halaman Website Desa, Website OPD, dan formulir pengaduan publik (`helpdesk/public_form.php`) untuk membiarkan menu pilihan dropdown Choices.js melayang di atas konten secara alami (*overflow visible*) tanpa terpotong (*clipped*). Khusus halaman formulir pengaduan publik, ditambahkan pula kelas `rounded-t-2xl` pada header dan `rounded-b-2xl` pada footer untuk menjaga kebulatan sudut kartu tetap estetik.
    - Menetapkan lebar kolom **Status TTE** pada tabel pimpinan dan kepala desa menjadi **`w-48`** (192px) untuk menjaga konsistensi lebar kolom dan mencegah layout bergeser (*jiggling*) ketika status diperbarui secara dinamis (seperti saat tombol sinkronisasi TTE ditekan).
    - Mengembalikan pembungkus padding kontainer `p-6` yang sebelumnya tidak sengaja terhapus di halaman Website OPD.
    - Menyederhanakan badge status domain pada tabel website agar hanya memiliki 2 status utama (AKTIF - hijau dan NONAKTIF - merah) demi kesederhanaan visual.
    - Mengimplementasikan **Pencarian & Filter Instan Client-Side (JavaScript)** pada halaman Website Desa, Website OPD, Daftar Pimpinan, dan Daftar Kepala Desa: Seluruh pencarian teks dan filter dropdown dilakukan secara langsung di browser secara instan tanpa memicu muat ulang halaman (*zero page reload*). Khusus pimpinan dan kepala desa, kueri pencarian teks kini juga mencakup pencarian berdasarkan **Nama Unit Kerja / Nama Instansi**, serta menyesuaikan placeholder input pencarian agar berbunyi *"Cari nama, NIP, NIK, email, atau unit kerja..."*.
    - Menghubungkan URL ekspor PDF secara dinamis di mana tautan unduhan PDF otomatis menyesuaikan dengan parameter kueri filter aktif saat ini di layar.
    - Meningkatkan batas baris data per halaman (*per page*) dari 100 menjadi **200** baris data untuk memastikan seluruh data langsung tampil dalam satu halaman utuh tanpa membutuhkan navigasi halaman (pagination). Hapus filter Kecamatan untuk menyederhanakan antarmuka pencarian.

## Optimasi Performa & API
- **Pelacakan & Pemantauan Hosting Website Desa**:
    - Menambahkan migrasi database baru (`2026-07-09-233000_AddHostingFieldsToWebDesaKelurahan`) untuk menyediakan kolom `ip_address`, `hosting_provider`, dan `hosting_status` pada tabel `web_desa_kelurahan`.
    - Mengintegrasikan API Pelacak **IP-API** (`http://ip-api.com`) secara otomatis untuk melacak penyedia server/ISP hosting (contoh: Kominfo, Hostinger, Niagahoster) berdasarkan IP address domain website desa.
    - Mengimplementasikan sistem optimasi cashing/rate-limit API: server tidak akan memanggil API IP-API jika IP domain yang ter-resolve tidak berubah dari IP yang saat ini disimpan di database.
    - Membuat sistem **Uji Port Server (HTTP/HTTPS)** otomatis via `fsockopen` untuk mendeteksi apakah server hosting aktif/online secara real-time (diwakili oleh indikator dot hijau/merah di sebelah IP).
    - Memperbarui halaman utama monitoring desa dan halaman form edit desa untuk menampilkan informasi IP Address, nama ISP/Provider, serta status port aktif.
    - Memperbarui perintah sinkronisasi otomatis CLI `php spark sync:all` agar menyinkronkan data domain dan data hosting (IP, ISP, Port) sekaligus.
    - Menambahkan tombol sync per-baris (ikon `fa-sync`) di kolom Aksi pada tabel website desa, sehingga pengguna dapat menyinkronkan data per website secara individual tanpa perlu menjalankan batch sync keseluruhan.

## Perbaikan Bug
- **Tombol Sync Expiration Website Desa tidak berfungsi**:
    - Memperbaiki logic controller `sync_expiration`: sebelumnya mengembalikan `status: error` ketika tidak ada data baru yang perlu diperbarui (misalnya domain tidak dapat di-resolve dan IP tidak berubah), padahal seharusnya tetap mengembalikan `status: success` dengan data terbaru dari database. Kini controller selalu merespons sukses selama record website ditemukan.
    - Memperbaiki `startBatchSync()` di JavaScript: progress container (`#syncProgressContainer`) sebelumnya tidak pernah ditampilkan karena class `hidden` tidak dihapus, dan counter (`X/80`) tidak diperbarui. Kini progress bar dan counter diperbarui secara real-time saat proses batch sync berjalan.
    - Menambahkan tombol sync per-baris yang sebelumnya tidak ada di kolom Aksi, menjadi penyebab utama tombol sync tidak bisa diklik dari tabel.
- **Resolusi Pemblokiran Halaman (Session / Connection Lock)**:
    - Merombak total `SystemHealthService` untuk mem-bypass panggilan API eksternal saat berjalan di mode lokal/development (`env('CI_ENVIRONMENT') === 'development'`). Hal ini menyelesaikan masalah "sangat lama berpindah halaman" di localhost akibat server built-in PHP yang single-threaded tertahan oleh request health check.
    - Mengganti panggilan fungsi API penuh yang berat di `SystemHealthService` (seperti mengambil ratusan akun email cPanel atau mengambil detail pegawai) menjadi uji konektivitas port jaringan soket cepat (**`fsockopen`**) dengan batas waktu (*timeout*) 1.5 detik. Hal ini membuat status layanan di dashboard termuat instan baik di local maupun production.
- **Toleransi SSL di Localhost**:
    - Mengonfigurasi `PegawaiApi.php` agar secara dinamis menonaktifkan verifikasi SSL (`'verify' => false`) saat berjalan di lingkungan localhost/development untuk menghindari kegagalan cURL SSL saat otentikasi lokal.

---

# [8 Juli 2026]

## Fitur Baru
- **Filter & Pagination Halaman Audit Trail**:
    - Menambahkan form filter pada halaman audit trail dengan tiga parameter: aksi (`action`), entitas (`entity`), dan pencarian nama/username pengguna.
    - Data kini dipaginasi 50 baris per halaman menggunakan komponen pagination standar, menggantikan hard limit 200 data sebelumnya.
    - Badge kolom "Aksi" kini berwarna berbeda per jenis: DELETE=merah, UPDATE=biru, CREATE=hijau, LOGIN=ungu, LOGOUT=abu-abu.
    - `AuditLogModel` diperbarui dengan method `applyFilters()`, `getDistinctActions()`, dan `getDistinctEntities()`.
- **Pencatatan Audit Trail untuk Ekspor Laporan**:
    - Menambahkan pemanggilan `log_audit()` otomatis untuk mencatat aksi `EXPORT` setiap kali pengguna mengunduh atau mengantrekan laporan (PDF, Excel, CSV, ZIP) dari berbagai modul (Email, Website Desa, Website OPD, Log Layanan).
- **Pencatatan Audit Trail untuk Login & Logout**:
    - Menambahkan pencatatan audit otomatis dengan aksi `LOGIN` dan `LOGOUT` pada saat pengguna masuk dan keluar dari sistem untuk meningkatkan visibilitas keamanan sistem.
- **Halaman Beranda / Landing Page Publik Baru**:
    - Memindahkan rute utama `/` keluar dari filter `auth` agar dapat diakses oleh publik sebagai landing page resmi yang modern dan responsif.
    - Membuat view `home/landing.php` dengan Hero section yang elegan, 3 card aksi cepat (Verifikasi PDF, Helpdesk Layanan, dan Portal Login Admin), serta melengkapinya dengan **OpenGraph & Twitter Card meta tags** untuk memuat berkas **`meta.png`** saat tautan dibagikan.
    - Menyelaraskan teks judul utama dan judul halaman pada landing page menjadi **"Pemerintah Kabupaten Sinjai"** (sebelumnya hanya "Kabupaten Sinjai") agar konsisten dengan halaman publik lainnya.

    - Menambahkan rute `/dashboard` terproteksi sebagai portal utama bagi administrator yang telah login, lengkap dengan auto-redirection dari halaman landing page jika sesi login aktif.
    - Menyederhanakan halaman login (`auth/login.php`) dengan menghapus tautan eksternal "Verifikasi PDF" dan "Helpdesk" (karena sudah diakomodasi di landing page), lalu menambahkan tautan navigasi balik **"Kembali ke Beranda"** serta memberikan atribut **`autofocus`** pada input username untuk kemudahan pengisian form.






## Penambahan Data
- **Tambah Platform Baru — KOMINFO**:
    - Menambahkan platform `KOMINFO` ke tabel `platforms` melalui migration `2026-07-08-153748_AddKominfoPlatform.php`.
    - Platform ini kini tersedia sebagai pilihan di dropdown form edit Website Desa & Kelurahan serta filter halaman monitoring.

## Perbaikan Bug
- **KOMINFO tidak muncul di chart distribusi platform**:
    - Menambahkan `KOMINFO` ke array sort order di `WebsiteService::getDesaKelurahanPlatformStats()` (posisi 1/pertama).
    - Tanpa entri ini, platform dengan urutan tak terdefinisi berpotensi tidak dirender dengan benar di chart ApexCharts.
- **Urutan dropdown platform** — KOMINFO ditampilkan sebagai pilihan pertama di:
    - Filter halaman index Website Desa & Kelurahan
    - Form edit Website Desa & Kelurahan
- **Konsistensi Judul Halaman & Judul Besar (H1)**:
    - Menyelaraskan `<title>` dan judul besar `<h1>` pada beberapa halaman agar sesuai dengan nama menu di sidebar:
        - **PNS**: `'Daftar PNS'` -> `'PNS'`
        - **PPPK**: `'PPPK Penuh Waktu'` -> `'PPPK'`
        - **PPPK PW**: `'PPPK Paruh Waktu'` -> `'PPPK PW'`
        - **Website Desa dan Kelurahan**: `'Website Desa & Kelurahan'` -> `'Website Desa dan Kelurahan'`
        - **User Login**: `'Manajemen User' / 'Manajemen User Login'` -> `'User Login'`
        - **Unit Kerja**: `'Master Data Unit Kerja'` -> `'Unit Kerja'`
        - **Kotak Sampah**: `'Manajemen Sampah (Soft Deleted)' / 'Manajemen Sampah'` -> `'Kotak Sampah'`
        - **API Gateway**: `'API Gateway Documentation'` -> `'API Gateway'`
    - Menghapus subjudul statis (keterangan/deskripsi di bawah `<h1>`) di halaman **API Gateway**, **Audit Trail**, **Kotak Sampah**, **Tukar Data Akun**, dan **Riwayat Laporan** agar tampilan lebih bersih dan konsisten.
- **Penyelarasan Rute API Gateway**:
    - Mengubah rute halaman dokumentasi API Gateway dari `/api-docs` menjadi `/api-gateway` agar selaras dan konsisten dengan teks menu sidebar "API Gateway".
- **Penyelarasan Rute Halaman Sesuai Nama Menu**:
    - Mengubah rute-rute daftar pegawai dan audit agar sesuai dengan nama halamannya:
        - **PNS**: `email/pns_list` -> `/email/pns`
        - **PPPK**: `email/pppk_list` -> `/email/pppk`
        - **PPPK PW**: `email/pppk_pw_list` -> `/email/pppk-pw`
        - **Eselon**: `email/eselon_list` -> `/email/eselon`
        - **Audit Trail**: `audit_logs` -> `/audit-trail`
    - Menyesuaikan semua tautan navigasi di sidebar serta form action/reset URL di view `audit_log/index.php`.

- **Restrukturisasi & Pengamanan Rute Eksekusi Batch**:
    - Memindahkan rute `batch_execute_update` dan `batch_execute_create` ke dalam grup `/batch` menjadi `/batch/execute_update` dan `/batch/execute_create`.
    - Perubahan ini membuat rute eksekusi batch otomatis dilindungi oleh filter `role:admin,super_admin` untuk keamanan yang lebih baik.





---

# [7 Juli 2026]

## Perbaikan & Peningkatan
- **Responsive Layout Navbar (Topbar)**:
    - Merestruktur layout `header` di `app/Views/layouts/main.php` agar tidak meluap di layar mobile.
    - Search bar global **selalu tampil** di header pada semua ukuran layar (mobile & desktop).
    - Tombol **Verifikasi PDF** dan **Riwayat Laporan** disembunyikan di layar mobile (`hidden sm:flex`) dan dipindahkan ke dalam menu **User Dropdown** agar tetap dapat diakses. Di dropdown, keduanya hanya tampil pada layar mobile (`sm:hidden`) menggunakan divider tersendiri.
    - Info nama/role user di header disesuaikan ke `hidden md:flex` (tampil mulai tablet) dengan batas lebar `max-w-[120px] truncate` agar tidak meluap.
    - Info user di dalam dropdown menu kini **selalu tampil**, memastikan konsistensi di semua ukuran layar.
    - Menambahkan atribut `aria-label`, `aria-haspopup`, dan `aria-expanded` pada tombol-tombol header untuk aksesibilitas.
- **Perbaikan Bug JS Sidebar**:
    - Memperbaiki typo variabel `activeMenuValueValue` (tidak terdefinisi) menjadi `activeMenuValue` yang benar di dalam fungsi `toggleSubmenu()` pada `app/Views/layouts/main.php`. Bug ini menyebabkan error diam (*silent error*) saat state sidebar dicoba disimpan ke `localStorage`.


---

# [29 Juni 2026]


## Fitur Baru
- **Indikator & Filter Penggunaan Disk di Daftar Email**:
    - Menambahkan kolom **Penggunaan Disk** pada tabel daftar email utama (`app/Views/email/index.php`) berupa progress bar mini dan persentase yang menunjukkan sisa kuota penyimpanan email.
    - Progress bar dirancang dinamis dengan pewarnaan visual (Merah jika ≥ 85%, Jingga jika ≥ 70%, dan Slate gelap jika normal) konsisten dengan detail akun.
    - Menambahkan filter pencarian **Penggunaan Disk** di form atas untuk menyaring akun berstatus *Kritis* (≥ 85%) atau *Penuh* (≥ 95%).
    - Memperbarui `EmailService.php` dan `Email.php` controller untuk memproses parameter `disk_usage` dan melakukan filter query builder di database.
- **Statistik Top 10 OPD Teraktif Sertifikat TTE**:
    - Menambahkan tabel data statistik **Top 10 OPD Teraktif Sertifikat TTE** di bagian bawah halaman Dashboard utama (`app/Views/home/index.php`) dengan layout lebar penuh (*full-width card*).
    - Tabel menampilkan peringkat OPD berdasarkan persentase TTE aktif tertinggi dari seluruh akun berstatus wajib TTE (yang memiliki NIP, status pimpinan, atau terkait unit kerja).
    - Menambahkan klausul filter `HAVING COUNT(e.id) >= 5` untuk **mengecualikan OPD yang memiliki total akun wajib TTE di bawah 5**, menjaga relevansi peringkat.
    - Mengintegrasikan fungsi penggabungan (*roll-up*) data email sub-unit (seperti sekolah atau puskesmas) secara otomatis ke OPD induknya (seperti Dinas Pendidikan atau Dinas Kesehatan) agar persentase valid.
    - Menambahkan tautan (*hyperlink*) langsung pada nama OPD di tabel menuju halaman **Detail Unit Kerja** terkait untuk pemantauan instan.
    - Dilengkapi progress bar visual berwarna dinamis (hijau $\ge 85\%$, jingga $\ge 50\%$, abu-abu jika di bawahnya) serta informasi total wajib TTE dan jumlah aktif.
    - Memperbarui `DashboardService.php` untuk memproses perhitungan SQL ini dan membersihkan cache sistem secara otomatis.
- **Grafik Top 10 Persentase Penggunaan Disk Terbesar**:
    - Menambahkan widget grafik **Top 10 Persentase Penggunaan Disk Terbesar** menggunakan diagram batang horizontal (Horizontal Bar Chart) ApexCharts di halaman Dashboard utama (`app/Views/home/index.php`) secara bertumpuk (*stacked*) langsung di bawah tabel TTE teraktif.
    - Menampilkan 10 akun email dengan persentase penggunaan penyimpanan terbesar terhadap kapasitas kuotanya, diurutkan menurun (`diskusedpercent_float DESC`).
    - Mengintegrasikan filter pencarian untuk **mengecualikan seluruh email dengan kuota tak terbatas (unlimited)** agar grafik fokus pada akun berkapasitas berbatas.
    - Kategori bar menggunakan nama email lengkap secara utuh sebagai label visual pada sumbu diagram.
    - Menambahkan interaksi klik (**event listener**) pada batang diagram (bars) dan label teks alamat email untuk mengarahkan pengguna langsung ke halaman **Detail Email** terkait.
    - Tooltip interaktif kustom yang menampilkan informasi nama lengkap, alamat email lengkap, ukuran penyimpanan terpakai, dan persentase penggunaan.
    - Memproses data di `DashboardService.php` dengan pembagian bytes ke Megabytes.
    - Menambahkan dekorasi CSS kustom untuk memberikan penunjuk cursor pointer dan underline visual pada label yang dapat diklik.

## Perbaikan Bug
- **Sinkronisasi Jumlah Email Database vs cPanel**:
    - Menemukan akar masalah ketidaksinkronan: metode `syncFromCpanel()` di `SyncService.php` sebelumnya hanya melakukan *upsert* (tambah/perbarui) tanpa pernah menghapus akun yang sudah tidak ada di cPanel.
    - Menambahkan logika **Soft-Delete Sinkron**: setelah proses *upsert* selesai, sistem kini membandingkan seluruh daftar email aktif di database dengan daftar dari cPanel. Akun yang ada di database namun tidak ditemukan di cPanel akan otomatis di-*soft delete*.
    - Proses penghapusan dilakukan per batch 500 record untuk efisiensi query dan dicatat ke log sistem untuk keperluan audit.
    - Nilai kembalian `syncFromCpanel()` diperbarui untuk menyertakan informasi jumlah akun yang disinkronkan (`synced`) dan dihapus (`deleted`).

## Antarmuka & Konsistensi Desain
- **Pembersihan Menu Sidebar**:
    - Menghapus entri menu **Verifikasi PDF** dari sidebar agar navigasi samping lebih ringkas.
    - Tombol **Verifikasi PDF** tetap tersedia di bagian kanan atas navbar untuk akses cepat.
- **Penyelarasan Halaman Error Verifikasi Akun**:
    - Mendesain ulang `app/Views/email/error.php` menjadi halaman mandiri (*standalone centered card*) berlatar belakang `bg-slate-50` dengan header gelap `bg-slate-800`, selaras dengan desain `verify.php`, `verify_pdf.php`, dan `login.php`.
- **Penambahan Panel "Detail Kendala & Layanan" di Halaman Admin Helpdesk**:
    - Menambahkan kartu "Detail Kendala & Layanan" pada `app/Views/helpdesk/admin_detail.php` yang menampilkan **Kategori**, **Layanan Spesifik**, dan **Jenis Masalah** — informasi ini sebelumnya tidak ditampilkan di halaman detail.

## Panduan Pengembangan
- **Pembaruan `GEMINI.md`**:
    - Menambahkan aturan bahwa kompilasi CSS, pencatatan CHANGELOG, dan push hanya dijalankan saat ada instruksi eksplisit "push" dari pengguna.
    - Menambahkan catatan bahwa pengguna menjalankan `npm run dev` (*watch mode*) secara aktif sehingga build manual tidak diperlukan.

---

# [28 Juni 2026]

## Antarmuka & Konsistensi Desain
- **Halaman Verifikasi PDF**:
    - Menyederhanakan tampilan hasil verifikasi: menghapus status "Dokumen Telah Dimodifikasi", "Keutuhan Berkas", dan "Kepercayaan Sertifikat".
    - Mengubah label panel "Hasil Analisis" menjadi **"Hasil Verifikasi"**.
    - Menambahkan penyesuaian warna dinamis: hijau (*emerald*) jika terdeteksi TTE, jingga (*amber*) jika tidak ada TTE. Header utama tetap abu-abu gelap.
    - Mengubah tata letak Detail Penandatangan menjadi 1 kolom vertikal yang rapi.
    - Menambahkan fungsi `formatIndonesianDate` untuk menampilkan waktu TTE dalam zona waktu **WITA** (contoh: "27 Juni 2026, 18:36:42 WITA").
- **Halaman Helpdesk Publik**:
    - Mendesain ulang halaman formulir (`public_form.php`) dan sukses (`public_success.php`) menjadi halaman mandiri (*standalone centered card*) selaras dengan gaya halaman Verifikasi Akun.
    - Menyelaraskan gaya input form (`bg-white`, `rounded-lg`, warna label `text-slate-700`).
    - Memperlebar kartu formulir dari `max-w-2xl` menjadi `max-w-3xl`.
    - Mengubah status input **NIP / NIK** dari opsional menjadi wajib (*required*), beserta validasi server-side di `HelpdeskPublicController.php`.
- **Tombol Verifikasi PDF & Helpdesk**:
    - Menambahkan tombol Verifikasi PDF di navbar dan halaman login dengan struktur grid responsif.
    - Mengonfigurasi seluruh tautan publik agar terbuka di tab baru (`target="_blank"`).
- **Penyelarasan Meta & Judul**:
    - Menyatukan deskripsi OpenGraph, Twitter Card, dan deskripsi default di seluruh halaman publik menjadi satu format seragam.
    - Menyederhanakan judul halaman: Login → `Login`, Helpdesk → `Helpdesk`, Error Verifikasi → `Verifikasi Akun`.
- **Pembersihan Aset**:
    - Menghapus berkas spreadsheet sementara di folder `public/` (`batch_restore.csv`, `batch_restore.xlsx`, `restore_data.xlsx`).

## Fitur Baru
- **Batch Registrasi BSrE di Detail Unit Kerja**:
    - Menambahkan tombol "Register BSrE" pada halaman Detail Unit Kerja untuk mendaftarkan massal seluruh akun berstatus `NOT_REGISTERED` ke BSrE secara sekuensial via AJAX.
- **Registrasi BSrE Langsung di Detail Akun**:
    - Tombol "Daftarkan BSrE" muncul otomatis hanya jika status BSrE pegawai bernilai `NOT_REGISTERED`.
    - Setelah registrasi berhasil, status TTE otomatis di-sync tanpa memuat ulang halaman.
- **Validasi Pembuatan Akun Tunggal**:
    - Menambahkan pembersihan format NIK dan validasi keunikan NIK di database lokal pada `createSingleEmail`.
    - Tombol eksekusi otomatis terkunci jika NIK sudah terdaftar.
- **Kapitalisasi Nama Otomatis**:
    - Nama pegawai kini secara otomatis dikonversi ke huruf kapital (`mb_strtoupper`) di sisi server pada semua proses (tunggal, massal, pembaruan massal).
- **Logo & Favicon**:
    - Menambahkan logo daerah (`logo.png`) di sidebar dan halaman login.
    - Menetapkan `meta.png` sebagai gambar Open Graph utama.
- **Halaman Verifikasi PDF Publik** (`GET /verifikasi-pdf`):
    - Menyediakan halaman verifikasi publik mandiri yang dapat diakses tanpa otentikasi.
- **Endpoint BSrE**:
    - `POST /bsre/register` — pendaftaran user baru ke BSrE API v2.
    - `POST /bsre/verify` — verifikasi keaslian PDF ter-TTE, mendukung upload file langsung atau string Base64.
- **Penanganan Kesalahan BSrE API**:
    - Mengonfigurasi cURL agar tidak melempar eksepsi pada HTTP non-2xx sehingga pesan error rinci dari server BSrE dapat diteruskan ke frontend.

## Panduan Pengembangan
- **Pembaruan `GEMINI.md`**: Menyesuaikan nama proyek dari "PANRITA" menjadi "Sistem Identitas Digital".

---

# [25 Juni 2026]

## Panduan & Infrastruktur
- **Pembaruan `README.md`**: Memperbarui perintah Cron Job dengan *absolute path* PHP cPanel (`/opt/cpanel/ea-php83/root/usr/bin/php`) agar kompatibel dengan lingkungan cron production.

---

# [23 Juni 2026]

## Fitur Baru
- **Antrean Ekspor PDF Latar Belakang**:
    - Memindahkan proses *rendering* PDF besar ke antrean latar belakang (QueueWorker) untuk mengatasi *504 Gateway Timeout*.
    - Menambahkan tabel `export_histories` untuk mencatat status ekspor.
    - Menambahkan antarmuka "Riwayat Laporan" di sidebar untuk memantau status (PENDING, PROCESSING, COMPLETED) dan mengunduh PDF yang sudah siap.
    - Menambahkan perintah Spark `queue:clean-exports` untuk membersihkan riwayat dan file PDF yang berumur lebih dari 3 hari.
- **Sinkronisasi Pegawai per Unit Kerja via CLI** (`sync:pegawai-unit`):
    - Mendukung filter status ASN (contoh: PNS, PPPK).
    - Menggunakan fungsi batch yang sudah ada di `PegawaiSyncService`.
- **Tukar Data Akun (Swap)**:
    - Formulir swap data antar dua akun menggunakan dropdown dengan fitur pencarian (Choices.js).
    - Data yang ditukar: NIK, NIP, nama, gelar, tempat/tanggal lahir, jabatan, golongan, pangkat, unit kerja, eselon, status ASN, pimpinan, dan pensiun_at. Email tidak ikut ditukar.
    - Mencegah `Duplicate Entry` NIK/NIP saat swap dengan nilai sementara (`temp_`) sebelum update final.
    - Audit log `SWAP_DATA` dicatat setiap eksekusi.

## Perbaikan Bug
- **Halaman 404 pada Riwayat Laporan**: Memperbaiki rute `/reports/history` dan `/reports/download/(:num)` yang tidak bisa diakses karena terdaftar di dalam *group* rute `email`.
- **Fix `Undefined array key "hp"`** di `swapAccountData`: Menghapus field yang tidak ada di skema database.
- **Fix `Call to undefined function log_audit()`**: Menambahkan `require_once audit_helper.php` di `BaseController`.
- **Fix Swap Data Tidak Berubah**: Beralih dari `Model::update()` ke *Query Builder* langsung untuk mencegah update yang diblokir oleh CodeIgniter model *callbacks*.
- **Fix Filter `--asn=PNS` di CLI**: Menambahkan parsing fallback untuk format `--asn=PNS` (dengan tanda `=`).
- **Fix Badge Status Preview Batch**:
    - Menambahkan badge **Existing** (jingga) untuk NIK/NIP yang sudah ada di DB.
    - Menambahkan badge **Duplikat** (kuning) untuk NIK/NIP duplikat dalam satu batch.
    - Tombol Eksekusi dinonaktifkan selama ada baris berstatus Existing, Duplikat, atau Unavailable.

## Antarmuka & Desain
- **Standarisasi Tombol Kembali**: Menyeragamkan ukuran tombol kembali menjadi kotak simetris (`!w-10 !h-10 !p-0`) di semua halaman form.
- **Optimasi Formulir Tukar Data**: Mengganti dropdown statis ribuan email menjadi pencarian dinamis AJAX via `api/search` untuk mempercepat pemuatan halaman.

## Optimasi Antrean (Queue Worker)
- **Session Locking Fix**: Mengakhiri sesi PHP lebih awal (`session_write_close()`) agar request AJAX tidak memblokir antarmuka.
- **Bypass Command Helper**: Memanggil objek `QueueWorker` secara langsung untuk menghindari bug parsing opsi CLI di CodeIgniter.
- **Memory Limit Bypass**: Menaikkan batas memori menjadi 512MB pada `api_trigger_queue` khusus untuk kebutuhan mPDF.
- **Auto-Trigger Cerdas**: Menambahkan fitur auto-trigger pada halaman Riwayat Laporan jika masih terdapat pekerjaan berstatus PENDING atau PROCESSING.

## Refaktor
- **Generator Email Batch Create**: Urutan kandidat disederhanakan — base → tahun lahir → tanggal lahir → random 2 digit. Password suffix mengikuti urutan yang sama.
- **Retry Password Weak di Batch Create**: Backend otomatis mencoba kandidat password berikutnya jika cPanel menolak karena password lemah.

---

# [22 Juni 2026]

## Fitur Baru
- **Notifikasi Telegram saat Pembuatan Akun Email Baru**:
    - Notifikasi otomatis dikirim setelah akun berhasil dibuat via `EmailService::createSingleEmail()`.
    - Baris kosong (nama/jabatan/unit kerja) otomatis disembunyikan.
    - Notifikasi dibungkus `try-catch` terpisah agar kegagalan Telegram tidak mengganggu pembuatan akun.

## Refaktor
- **Diet Controller Website**: Memindahkan logika query agregasi statistik ke `WebsiteService.php`.
- **Format Notifikasi Telegram**: Baris yang nilainya kosong tidak dicetak sama sekali (tidak lagi menampilkan teks *fallback*). Berlaku untuk semua notifikasi.
- **Pembersihan Cache Otomatis**: Cache dashboard dibersihkan otomatis di akhir eksekusi `SyncAllCommand` dan saat antrean `QueueWorker` habis.

## Perbaikan Bug
- **Fix Tanggal Terakhir Sinkronisasi cPanel Tidak Berubah di Dashboard**:
    - `SyncAllCommand::syncCpanel()` lupa memanggil `saveLastSyncTime('last_sync_cpanel')`.
    - `DashboardService` tidak mengambil kunci `last_sync_cpanel` dari database.
    - View `index.php` masih menggunakan variabel `$last_sync_time` yang sudah usang.
- **Fix `Duplicate Entry` pada Sinkronisasi cPanel**: Menambahkan `->withDeleted()` pada pengecekan eksistensi agar akun yang di-*soft-delete* tidak di-*insert* ulang.
- **Fix `null` Error pada Notifikasi Kuota**: Sanitasi nilai `null` pada argumen `$name` di `TelegramMessageBuilder::addUserProfile()`.

## Optimasi Database
- **Migrasi Indeks Baru** (`2026-06-22-140700_AddMissingIndexes`):
    - `INDEX deleted_at_idx` pada tabel `emails` untuk mempercepat query *soft delete*.
    - *Composite index* `bsre_status_deleted_at_idx` pada tabel `emails` untuk dashboard TTE.
    - `INDEX status_idx` pada tabel `web_opd` dan `web_desa_kelurahan`.
    - `INDEX kecamatan_idx` pada tabel `web_desa_kelurahan` untuk filter.

## Standarisasi Lanjutan
- **Semua Notifikasi Telegram ke `TelegramMessageBuilder`**: Notifikasi Pensiun, Hapus Permanen, Batch Create/Update kini menggunakan builder terstandarisasi.
- **Audit Log Konsisten**: `log_audit()` ditambahkan di semua titik aksi kritis (CREATE, UPDATE, PENSIUN, BATCH_CREATE, BATCH_UPDATE).
- **Rate Limiting**: Filter `Throttle.php` dengan batas 120 request/menit per IP diterapkan pada endpoint pencarian dan seluruh `api/v1/*`.
- **Diet Controller `Email.php` & `EmailList.php`**: Logika bisnis `update_details()` dipindahkan ke `EmailService::updateProfileDetails()`.
- **Diet Controller `EmailApi.php`**: Berkurang dari 437 baris menjadi ~260 baris — murni sebagai *dispatcher* tipis.

---

# [16 Juni 2026]

## Fitur & Refaktor
- **Backup Database Otomatis** (`BackupCommand.php`):
    - Pencadangan database dengan kompresi GZIP.
    - Auto-cleanup file backup yang berumur lebih dari 7 hari.
    - Notifikasi Telegram jika eksekusi *mysqldump* gagal.
    - Parameter `--no-tablespaces` untuk mencegah error hak akses di cPanel.
- **Pembaruan Alur Eksekusi Antrean**: Pemanggilan `queue:work --stop-when-empty` dipindahkan ke dalam `sync.sh` untuk efisiensi.

## Perbaikan Bug
- **Fix Pengiriman Laporan TTE & Kuota**: Memisahkan `checkQuotaAlerts` dan `checkTteExpiredAlerts` menjadi dua Job independen yang dijadwalkan secara pasti.
- **Fix Typo Variabel**: `$e['nama']` diubah menjadi `$e['name']` pada builder pesan TTE untuk mencegah *crash* worker.
- **Fix HTTP 500 & Parse Error**: Memperbaiki sintaks *Closure* yang tidak kompatibel dengan PHP 8.1+.

---

# [11 Juni 2026]

## Perubahan Besar
- **Pemusnahan Enkripsi Hash (NIP/NIK)**:
    - Menghapus sepenuhnya enkripsi AES-256 dan *blind index* (`nip_hash`, `nik_hash`) dari seluruh tabel, model, layanan, dan API.
    - NIP dan NIK kini kembali menggunakan *plain text* dan pencarian menggunakan klausa `LIKE` biasa.
    - Migrasi untuk menghapus kolom `nip_hash` dan `nik_hash` secara permanen.

## Refaktor
- **Logika Notifikasi QueueWorker**: Merekam jenis tugas yang diproses di memori PHP dan memicu notifikasi Telegram tepat saat pekerja akan berhenti (*queue is empty*).

## Antarmuka & Pembersihan
- **Penyelarasan Judul Helpdesk**: Mengubah judul `HelpdeskAdminController` menjadi "Helpdesk Layanan".
- **Pembersihan File Debug**: Menghapus 22 skrip PHP sisa pengembangan dari `app/Commands`.
- **Pembersihan Environment Production**: Menghapus folder `tests/`, file `phpunit`, dan `.DS_Store`.

## Perbaikan Bug
- **Fix Dashboard TTE Count**: Kolom `unit_kerja_id` tidak terpanggil dalam query SELECT sehingga ribuan pegawai tanpa NIP disalahartikan sebagai "NON_TTE".
- **Cleanup Rute Sementara**: Menghapus rute, controller, dan view sementara `duplicate_nips` dan `ambiguous`.

---

# [10 Juni 2026]

## Perbaikan Bug
- **Fix 403 Forbidden pada Batch Update**: Mengganti payload dari `application/json` ke `multipart/form-data` (`FormData`) untuk mencegah pemblokiran ModSecurity (WAF).
- **Fix Queue Worker Crash (Laporan Telegram TTE)**: Mengoreksi klausul `LIKE` yang menggunakan tanda kutip ganda pada nama kolom sehingga menyebabkan error SQL `ANSI_QUOTES`.
- **Fix Sinkronisasi `status_asn_id`**: Menutup celah bug pada `processBatchUpdate` di mana tabel `pk` gagal mendapatkan `status_asn_id` baru.
- **Transaksi pada Batch Create**: Menambahkan proteksi *Database Transaction* — jika pembuatan akun di cPanel gagal, data di database lokal otomatis dibatalkan (*Rollback*).

## Refaktor
- **AlertService Terpusat**: Memindahkan fungsi notifikasi Telegram ke `AlertService`. Laporan dikirimkan hanya setelah tugas latar belakang benar-benar tuntas.
- **Notifikasi Darurat (CRITICAL ERROR)**: Notifikasi otomatis ke Telegram jika antrean tugas gagal permanen setelah 3 kali percobaan.
- **Refaktor Batch Update (`EmailBatchService`)**: Menghilangkan masalah *N+1 Query*, menerapkan *Database Transaction*, mengaktifkan sinkronisasi password ke cPanel secara *real-time*.

---

# [9 Juni 2026]

## Perbaikan Bug
- **Fix Batch Route 404 & GET Redirect**: Mengganti nama rute dan memperbarui `baseURL` ke HTTPS untuk mencegah pengalihan POST ke GET.

## Perluasan Layanan Helpdesk
- **Portal Bantuan Terpadu**: Mengalihkan fokus Helpdesk dari TTE saja menjadi portal bantuan untuk seluruh layanan (Website OPD, Email Resmi, TTE, Srikandi, Website Desa).
- **Formulir Publik Dinamis**: Implementasi *Cascading Dropdowns* — pengguna memilih Kategori → Layanan Spesifik → Jenis Kendala secara berurutan.
- **Otomasi Integrasi Admin**: Tiket yang diselesaikan otomatis dicatat ke Log Pendampingan dengan kategori dan layanan yang sesuai.
- **Fitur Manajemen Admin Helpdesk**: Menambahkan fitur hapus permohonan dengan konfirmasi dan audit trail.

## Reviu & Pengujian Batch
- **Dependency Injection `EmailBatchService`**: Memudahkan unit testing dengan *mock objects*.
- **Unit Test**: 6 *test cases* dan 24 *assertions* untuk logika `processBatchUpdate` dan `processBatchCreate`.

## Optimasi
- **Peningkatan Performa**: Pencarian Unit Kerja dipindahkan ke luar *looping* pada proses batch update.
- **Robust Error Reporting**: Pesan error lebih spesifik per baris data.
- **Normalisasi Data**: Perbandingan data lebih toleran terhadap perbedaan `null` vs string kosong.

---

# [8 Juni 2026]

## Perbaikan Pencarian & Keamanan Data
- **Normalisasi Query Pencarian**: Sistem secara otomatis membersihkan karakter non-numerik dari input NIK/NIP sebelum diproses.
- **Blind Index Search**: Pencarian NIK/NIP dialihkan ke pencocokan `nik_hash` dan `nip_hash`.
- **Pencarian Multi-Kriteria**: Pencarian Nama dan Email tetap berjalan paralel meskipun input berupa angka.
- **Perbaikan Dekripsi Tampilan**: NIK dan NIP tidak lagi tampil sebagai *hash* di halaman Detail Akun dan file Ekspor.

---

# [5 Juni 2026]

## Fitur Baru
- **Perintah CLI Sinkronisasi TTE Per Unit** (`php spark sync:tte-unit {unit_id}`):
    - Memproses data secara sekuensial dan sinkron tanpa antrean untuk umpan balik *real-time* di terminal.
    - Menyediakan validasi keberadaan ID Unit Kerja dan statistik (Berhasil/Gagal) setelah selesai.

---

# [4 Juni 2026]

## Keamanan & Infrastruktur
- **Enkripsi Data Sensitif & Blind Index**:
    - Enkripsi dua arah AES-256 untuk kolom `nik`, `nip`, dan `password` di `EmailModel.php`.
    - *Blind Index* SHA-256 pada `nik_hash` dan `nip_hash` untuk pencarian data terenkripsi tanpa dekripsi massal.
- **Sistem Antrean (Job Queue)**:
    - Migrasi sinkronisasi berat (cPanel, TTE, Data Pegawai) ke antrean latar belakang.
    - Penambahan `JobModel` dan tabel `jobs`.
    - `SyncAllCommand.php` mendispatch tugas dalam *chunk* kecil.
- **Pemantauan Kesehatan Sistem**:
    - `SystemHealthService` memantau konektivitas cPanel UAPI, BSrE API, dan Pegawai API.
    - Widget *real-time health check* di Dashboard utama.
- **Audit Trail**: Penambahan ringkasan statistik aksi dan entitas pada halaman Audit Log.
- **SEO & Metadata**: Implementasi meta tag dinamis (title, description, robots, canonical, Open Graph, Twitter Card) di seluruh halaman.

## Perbaikan Bug
- **Optimasi Verifikasi Publik**: Migrasi query ke *Blind Index* (`nik_hash`) dan perbaikan rute `/verifikasi`.
- **Integrasi Transaksi Database**: `transStart()` pada pembaruan profil untuk menjamin integritas data.
- **Keamanan AJAX**: Proteksi CSRF pada semua sinkronisasi massal berbasis AJAX.
- **Soft Delete Fix**: Memperbaiki kegagalan *restore* akun dari sampah.

---

# [26 Mei 2026]

## Integrasi & Optimasi Unit Kerja
- **Sinkronisasi ID Unit Eksternal**: Menambahkan kolom `api_unit_id` dan perintah Spark `sync:unit-api` untuk pemetaan otomatis.
- **Dukungan Hierarki API**: Endpoint `/api/v1/unit/{id}` mendukung pengambilan data rekursif termasuk sub-unit.
- **Filter Query Dinamis**: Dukungan parameter filter via URL pada API Gateway (`name`, `email`, `nip`, `nik`, `jabatan`, `bsre_status`, `api_unit_id`).
- **Pemeliharaan Data**: Perintah `maintenance:unit-duplicates` dan `maintenance:unit-uppercase` untuk standarisasi data unit kerja.

---

# [24 Mei 2026]

## Perbaikan Bug
- **Sinkronisasi API cPanel**: Memperbaiki error "Bad URL" dengan refaktor konstruksi URL yang lebih *robust*.
- **Koreksi Filter TTE**: Memastikan status `ISSUE`, `EXPIRED`, dll. hanya menampilkan akun wajib TTE. Menghilangkan "kebocoran data" akun NON_TTE ke kategori filter lain.

## Fitur Baru
- **API Gateway Login**: Otentikasi ganda — validasi ke API eksternal `apps.sinjaikab.go.id` dengan *fallback* ke password lokal.
- **Otomatisasi Akun Pensiun**: Penangguhan akses login cPanel instan + pembersihan data otomatis + penghapusan permanen setelah 30 hari.
- **Standarisasi Notifikasi Telegram**: Semua alert (Kuota, TTE, Pensiun) menyertakan Nama, NIP, Jabatan, dan Unit Kerja.

---

# [31 Maret 2026]

## Fitur Baru
- **Sinkronisasi Data Pegawai**: Sinkronisasi Jabatan, Pangkat, dan Golongan Ruang dari API Pegawai eksternal dalam satu operasi menggunakan NIP.
- **Perluasan Database**: Penambahan kolom `pangkat_nama` dan `pangkat_golruang` via migrasi baru.
- **Standarisasi Jabatan Pimpinan**: Migrasi data untuk menyesuaikan jabatan pimpinan secara otomatis. Sinkronisasi diatur untuk melewati update `jabatan` bagi akun `pimpinan`.

## Antarmuka
- **Halaman Detail Akun**: Menampilkan Pangkat dan Golongan secara terstruktur dengan visibilitas kondisional berdasarkan Status ASN.
- **Form Edit Profil**: Toggle visibilitas field secara *real-time* berdasarkan pilihan Status ASN.

---

# [26 Maret 2026]

## Arsitektur
- **Sistem Paginasi Terpusat**: Komponen reusable `app/Views/components/pagination.php` diterapkan di semua halaman daftar (Email, PNS, PPPK, Unit Kerja, Web Monitoring, Assistance). Menghapus lebih dari 300 baris HTML redundan.

---

# [5 Maret 2026]

## Dashboard & Analitik
- **Peningkatan Metrik**: Persentase pada kartu metrik Website. Semua kartu metrik dapat diklik langsung ke tampilan terfilter.
- **Peningkatan Legenda Grafik**: Persentase pada semua legenda grafik donut (TTE Status, ASN Status, Website Status).
- **Identitas Digital & QR Code**: QR Code di halaman Detail Akun muncul saat status TTE "ISSUE". Halaman verifikasi publik (`/verifikasi/{hash}`) menggunakan hash MD5 untuk obfuskasi URL.

## Antarmuka & Navigasi
- **Migrasi Vanilla JS**: Seluruh sistem navigasi sidebar dan submenu berhasil dimigrasikan dari Alpine.js ke Vanilla JavaScript murni. Menghilangkan *layout flickering* saat pemuatan halaman.
- **Pencarian Global**: Pencarian *real-time* di header untuk Email, Nama, NIP, dan NIK. Responsif di mobile.
- **Menu User di Topbar**: Memindahkan menu "Ganti Password" dan "Logout" dari sidebar ke dropdown di topbar.

## SEO & Privasi
- **Meta Robots**: Menambahkan `noindex, nofollow` ke layout utama, halaman login, semua halaman error, dan template ekspor PDF.
- **`robots.txt`**: Menonaktifkan pengindeksan semua bagian aplikasi.

## RBAC
- **Perluasan Hak Admin**: Admin kini dapat memicu sinkronisasi cPanel & TTE, mengakses Batch Operations, membuat/mengedit akun, dan memodifikasi informasi website.
- **Pembatasan Super Admin**: Operasi hapus, Master Data Unit Kerja, dan Log Layanan dibatasi hanya untuk Super Admin.

---

# [3 Maret 2026]

## Antarmuka
- **Halaman Error**: Mendesain ulang semua halaman error (`400`, `404`, `exception`, `error.php`) agar sesuai dengan estetika "Slate Clean Government".
- **PPPK Summary**: Menambahkan ringkasan status TTE yang dikelompokkan per unit kerja induk di halaman `pppk_list.php`.
- **Sidebar**: Menambahkan tombol toggle sidebar untuk desktop dengan penyimpanan status di `localStorage`.

## Perbaikan Bug
- **SQL Errors di `pppk_list.php`**: Memperbaiki error `Not unique table/alias`, `only_full_group_by`, dan `Duplicate column name 'id'`.
- **Query Builder State**: Mengisolasi query ringkasan ke instansi model terpisah agar tidak mereset state query utama.

---

# [2 Maret 2026]

## Fitur Baru
- **Menu Pegawai di Sidebar**: Submenu PNS, PPPK Penuh Waktu, dan PPPK Paruh Waktu.
- **Paginasi**: 100 record per halaman untuk daftar PNS dan PPPK.
- **Impor Excel (Batch)**: Dukungan XLSX via `PhpSpreadsheet` untuk Batch Create, Batch Update, dan Batch PK.
- **Batch Unit Kerja**: Impor Excel untuk membuat banyak Unit Kerja sekaligus.
- **Refaktor Controller Email**: Dipecah menjadi 4 controller spesifik — `Email.php`, `EmailList.php`, `EmailExport.php`, dan `EmailApi.php`.

## Ekspor PDF
- **Standarisasi Visual**: Semua template ekspor menggunakan estetika "Slate Clean Government" berbasis `Dompdf`.
- **Format Beragam**: Mendukung ekspor PDF, CSV, dan ZIP.

---

# [21 Mei 2026]

## Fitur Baru
- **Endpoint API PPPK**: Menambahkan `api_pppk_list` dan `api_pppk_pw_list` di `EmailApi.php`.
- **Optimasi Payload API**: Menambahkan `nik` ke respons API, menghapus `user`, `bsre_status`, dan join tabel `pk`.
- **Pemindahan Riwayat Sesi**: Riwayat sesi teknis dipindahkan dari `GEMINI.md` ke `CHANGELOG.md`.
