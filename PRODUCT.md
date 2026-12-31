# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Utama:** Admin dan Super Admin Diskominfo Pemerintah Kabupaten Sinjai yang mengelola akun email institusi (`@sinjaikab.go.id`), data pegawai, status sertifikat TTE BSrE, perjanjian kerja (PK), website OPD/desa/kelurahan, dan whitelist bridge TTE.
- **Sekunder (layanan mandiri):** Pegawai PPPK dan PPPK Paruh Waktu yang masuk ke Portal TTE PK untuk meninjau, menandatangani, dan mengunduh dokumen Perjanjian Kerja mereka.
- **Sekunder (publik):** Masyarakat atau instansi yang memindai QR verifikasi identitas/Plt, memeriksa keaslian PDF bertanda tangan elektronik, atau mengirim tiket helpdesk layanan.

## Product Purpose

Pusat kendali identitas digital Pemerintah Kabupaten Sinjai. Aplikasi ini menyatukan pengelolaan email dinas cPanel, sinkronisasi kepegawaian SIMPEG, pemantauan sertifikat TTE BSrE, penandatanganan PK, pemantauan domain OPD dan desa/kelurahan, serta verifikasi publik dokumen dan identitas pegawai dalam satu basis data.

Keberhasilan terukur saat akun email, jabatan, gelar, status TTE, dan kontrak kerja sinkron lintas sistem dengan jejak audit jelas, serta admin menerima peringatan Telegram tepat waktu untuk kejadian operasional dan keamanan.

## Positioning

Menggabungkan operasional cPanel UAPI, rekonsiliasi data SIMPEG (termasuk normalisasi gelar dan deteksi otomatis pensiun BUP), API Bridge TTE BSrE dengan whitelist IP/domain, dan verifikasi publik QR berbasis token acak dalam satu aplikasi lokal tanpa bergantung pada SaaS pihak ketiga.

## Operating Context

- **Lingkungan kerja:** Panel web internal berbahasa Indonesia yang digunakan pada desktop dan ponsel/tablet (termasuk inspeksi cepat status TTE di lapangan).
- **Integrasi aktif:** cPanel UAPI (`@sinjaikab.go.id`), API SIMPEG Kabupaten Sinjai (`data_pegawai`), API BSrE (verifikasi dan tanda tangan PDF), serta bot Telegram untuk notifikasi kejadian dan laporan sinkronisasi terjadwal.
- **Alur rutin:** Sinkronisasi harian (`--daily` TTE pimpinan), mingguan (`--weekly` cPanel dan masa aktif website), bulanan (`--monthly` data pegawai dan TTE pegawai), pembersihan otomatis kotak sampah (retensi 30 hari), pencadangan basis data, serta pemrosesan tiket helpdesk dan penandatanganan PK massal/satuan.

## Capabilities and Constraints

- **Stack teknis:** CodeIgniter 4.7.2 (PHP 8.1+), MySQL/MariaDB, Tailwind CSS 3.4.17, Flowbite, ApexCharts, Font Awesome 6.4.0, dan Spark CLI + queue worker (`default`).
- **Pembatasan akses:** Peran panel admin `super_admin` dan `admin`; autentikasi terpisah berbasis NIP, NIK, dan tanggal lahir untuk Portal TTE PK (dengan throttling).
- **Aturan data:** Sinkronisasi gelar dari SIMPEG mengisi kolom `gelar_depan`/`gelar_belakang` lokal yang kosong sehingga koreksi manual tetap utuh. Verifikasi publik memakai `verification_token` acak tanpa mengekspos NIK di URL atau QR.
- **Batas berkas:** Klien dan server membatasi verifikasi PDF publik maksimal `10 MB`. Bridge TTE menerima berkas hingga `25 MB`.
- **Konvensi bahasa:** Identifier kode berbahasa Inggris; antarmuka, dokumentasi, `CHANGELOG.md`, komentar kode, dan pesan commit berbahasa Indonesia.
- **Belum diputuskan:** Belum ada jadwal atau keputusan pembaruan otomatis untuk menyederhanakan pola `border-l-4` di kartu metrik atau standarisasi ulang label mikro `text-[8px]`/`text-[9px]`.

## Brand Commitments

- **Nama resmi:** Sistem Identitas Digital (Pemerintah Kabupaten Sinjai).
- **Nada suara:** Lugas, aktif, profesional pemerintahan, bebas slogan promosi dan bebas jargon berlebih (konsisten dengan prinsip `stop-slop` di antarmuka dan notifikasi Telegram).
- **Aset merek eksisting:** `public/logo.png` (ikon/favicon), `public/meta.png` (Open Graph `1640×924`), domain produksi `https://tte.sinjaikab.go.id`.

## Evidence on Hand

- `README.md`: ringkasan fitur utama, prasyarat, langkah instalasi, dan perintah Spark CLI.
- `app/Views/`: 34+ view publik, Portal PK, dan admin yang sudah diaudit aksesibilitas, metadata, teks, dan responsivitas.
- `app/Shared/Services/AlertService.php` & `app/Commands/`: laporan sinkronisasi dan notifikasi Telegram lengkap tanpa pemotongan daftar (split otomatis sesuai batas 4096 karakter).
- **Tidak ada (jangan difabrikasi):** testimoni pengguna, metrik SLA publik, atau benchmark pihak ketiga.

## Product Principles

1. **Sinkron tanpa merusak koreksi manual:** otomatisasi mengisi kekosongan dan melaporkan anomali tanpa menimpa suntingan operator.
2. **Keamanan default:** URL publik menyembunyikan NIK, sistem meng-escape input pengguna di HTML dan Telegram, serta dialog konfirmasi menyebut objek dan dampak aksi permanen.
3. **Sinyal tinggi, minim gangguan:** notifikasi dan peringatan memprioritaskan kejadian penting (tiket baru, perubahan akses, aksi permanen, laporan expired) tanpa membombardir operator.
4. **Siap dipakai di desktop maupun ponsel:** tabel, formulir, modal, dan halaman verifikasi tetap mudah dibaca dan dioperasikan pada layar `360px` ke atas.

## Accessibility & Inclusion

- Target sentuh ramah ponsel (`min-h-10` / padding ekstra pada tombol kecil dan tombol ikon di bawah breakpoint `sm`).
- CSS menetapkan ukuran input minimal `16px` pada layar di bawah `1024px` untuk mencegah auto-zoom browser mobile.
- Fokus keyboard (`focus-visible:ring-*`), `aria-label` pada tombol ikon, pesan galat tepat di bawah kolom terkait, `prefers-reduced-motion`, dan `rel="noopener noreferrer"` pada tautan eksternal tab baru.
