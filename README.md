# Sistem Identitas Digital Sinjai

Aplikasi manajemen identitas digital Pemerintah Kabupaten Sinjai berbasis CodeIgniter 4 dan Tailwind CSS untuk pengelolaan akun email institusi, sinkronisasi kepegawaian SIMPEG, dan jembatan tanda tangan elektronik BSrE.

## Fitur Utama

- Sinkronisasi akun email institusi dengan cPanel UAPI dan data kepegawaian SIMPEG
- Kategorisasi akun PNS, PPPK Penuh Waktu, PPPK Paruh Waktu, dan riwayat perjanjian kerja
- Layanan jembatan tanda tangan elektronik BSrE serta verifikasi identitas digital via kode QR
- Rekonsiliasi NIP, pencadangan basis data, dan antrean proses latar belakang via Spark CLI

## Prasyarat Sistem

- PHP 8.1 atau lebih baru dengan ekstensi `intl`, `mbstring`, `curl`, dan `mysqli`
- Composer 2
- Node.js 20 atau lebih baru dan npm
- MySQL 8.0 atau MariaDB 10.6

## Langkah Instalasi

```bash
composer install
npm install
cp env .env
php spark key:generate
php spark migrate
npm run build
```

## Perintah Operasional Utama

```bash
# Jalankan server pengembangan lokal
php spark serve

# Jalankan server aset Vite mode pengembangan
npm run dev

# Kompilasi aset produksi
npm run build

# Jalankan pengujian otomatis
composer test

# Sinkronkan seluruh data pegawai dan unit kerja
php spark sync:all

# Cocokkan NIP akun PNS dengan data SIMPEG
php spark sync:match-nip

# Cadangkan basis data
php spark db:backup
```
