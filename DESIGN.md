---
name: Sistem Identitas Digital Sinjai
description: Konsol operasional identitas digital, email dinas, dan tanda tangan elektronik Pemerintah Kabupaten Sinjai.
colors:
  slate-ink: "#0f172a"
  civic-slate: "#1e293b"
  steel-slate: "#334155"
  slate-muted: "#64748b"
  slate-border: "#e2e8f0"
  ledger-surface: "#f8fafc"
  paper-white: "#ffffff"
  status-success-fg: "#065f46"
  status-success-bg: "#d1fae5"
  status-info-fg: "#1e40af"
  status-info-bg: "#dbeafe"
  status-warning-fg: "#92400e"
  status-warning-bg: "#fffbeb"
  status-warning-border: "#fde68a"
  status-danger-fg: "#b91c1c"
  status-danger-bg: "#fee2e2"
  status-danger-solid: "#dc2626"
typography:
  display:
    fontFamily: "Inter, system-ui, sans-serif"
    fontSize: "1.5rem"
    fontWeight: 700
    lineHeight: 1.25
    letterSpacing: "-0.025em"
  headline:
    fontFamily: "Inter, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 700
    lineHeight: 1.3
    letterSpacing: "-0.025em"
  title:
    fontFamily: "Inter, system-ui, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 700
    lineHeight: 1.4
    letterSpacing: "-0.01em"
  body:
    fontFamily: "Inter, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.5
  label:
    fontFamily: "Inter, system-ui, sans-serif"
    fontSize: "0.625rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "0.08em"
  mono:
    fontFamily: "ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace"
    fontSize: "0.75rem"
    fontWeight: 500
    lineHeight: 1.4
rounded:
  sm: "4px"
  md: "8px"
  lg: "12px"
  xl: "16px"
  pill: "9999px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "16px"
  lg: "24px"
  xl: "32px"
components:
  button-primary:
    backgroundColor: "{colors.steel-slate}"
    textColor: "{colors.paper-white}"
    rounded: "{rounded.md}"
    padding: "8px 16px"
    typography: "{typography.title}"
  button-primary-hover:
    backgroundColor: "{colors.civic-slate}"
  button-secondary:
    backgroundColor: "{colors.paper-white}"
    textColor: "{colors.steel-slate}"
    rounded: "{rounded.md}"
    padding: "8px 16px"
    typography: "{typography.title}"
  button-danger:
    backgroundColor: "{colors.status-danger-solid}"
    textColor: "{colors.paper-white}"
    rounded: "{rounded.md}"
    padding: "8px 16px"
    typography: "{typography.title}"
  badge-success:
    backgroundColor: "{colors.status-success-bg}"
    textColor: "{colors.status-success-fg}"
    rounded: "{rounded.md}"
    padding: "2px 8px"
    typography: "{typography.label}"
  badge-info:
    backgroundColor: "{colors.status-info-bg}"
    textColor: "{colors.status-info-fg}"
    rounded: "{rounded.md}"
    padding: "2px 8px"
    typography: "{typography.label}"
  badge-warning:
    backgroundColor: "{colors.status-warning-bg}"
    textColor: "{colors.status-warning-fg}"
    rounded: "{rounded.md}"
    padding: "2px 8px"
    typography: "{typography.label}"
  badge-danger:
    backgroundColor: "{colors.status-danger-bg}"
    textColor: "{colors.status-danger-fg}"
    rounded: "{rounded.md}"
    padding: "2px 8px"
    typography: "{typography.label}"
  card-metric:
    backgroundColor: "{colors.paper-white}"
    textColor: "{colors.civic-slate}"
    rounded: "{rounded.xl}"
    padding: "24px"
---

# Design System: Sistem Identitas Digital Sinjai

## Overview
**Creative North Star: "The Civic Ledger"**

Sistem Identitas Digital Sinjai mengikuti prinsip buku besar pemerintahan: tenang, presisi, dan bebas dekorasi berlebih. Warna slate netral menopang navigasi, tombol utama, dan tipografi. Hijau, biru, kuning, dan merah muncul untuk status sertifikat, masa aktif domain, atau tindakan berisiko.

Operator harian dapat memindai angka dan identitas pegawai dengan cepat lewat kontras tinggi, label huruf kapital berjarak, dan layout stabil dari ponsel (`360px`) hingga desktop lebar. Antarmuka bebas teks gradien, efek neon, dan animasi mencolok di luar transisi halus serta dukungan `prefers-reduced-motion`.

**Key Characteristics:**
- Palet slate netral dengan aksen warna semantik yang ditahan.
- Border `1px`, kanvas `#f8fafc`, dan kartu putih membentuk hierarki padat dan lapang.
- Aksen tepi kiri `4px` pada kartu metrik memisahkan kategori angka di dashboard.
- Tipografi `Inter` untuk UI; monospace untuk NIP, NIK, email, token API, dan nomor tiket.

## Colors
Palet memakai skala slate Tailwind (`#f8fafc` hingga `#0f172a`) dan empat pasangan warna status.

### Primary & Neutral
- **Slate Ink** (`#0f172a`): bayangan gelap halus, sidebar terdalam, dan teks penekanan tertinggi.
- **Civic Slate** (`#1e293b`): `theme-color` browser, latar seleksi teks, status hover tombol utama, dan judul utama.
- **Steel Slate** (`#334155`): warna utama tombol aksi solid, outline sekunder, dan aksen garis kiri kartu metrik netral.
- **Slate Muted** (`#64748b`): teks pendukung, ikon netral, dan tombol tabel sebelum hover.
- **Slate Border** (`#e2e8f0`): batas kartu, input, pemisah baris, dan outline tombol tabel.
- **Ledger Surface** (`#f8fafc`): latar halaman, strip header kartu/tabel, dan kotak ringkasan netral.
- **Paper White** (`#ffffff`): permukaan kartu, modal, input aktif, dan tombol sekunder.

### Semantic Status
- **Status Success** (`#065f46` pada `#d1fae5`): sertifikat TTE aktif (`ISSUE`), domain/whitelist aktif, dan konfirmasi berhasil.
- **Status Info** (`#1e40af` pada `#dbeafe`): status baru (`NEW`), informasi netral-positif, dan indikator sumber layanan.
- **Status Warning** (`#92400e` pada `#fffbeb`, border `#fde68a`): peringatan non-destruktif, antrean tertunda, dan perhatian kuota/masa aktif.
- **Status Danger** (`#b91c1c` pada `#fee2e2`, solid `#dc2626`): status kedaluwarsa (`EXPIRED`), galat, dan tindakan hapus permanen.

### Named Rules
**The Quiet Slate Rule.** Tombol rutin, tautan navigasi, dan aksi tabel memakai keluarga slate. Pakai hijau, kuning, biru, dan merah khusus untuk status data atau aksi destruktif.

**The Matched-Hue Contrast Rule.** Pada permukaan berwarna (lencana info atau peringatan), teks sekunder memakai turunan rona gelap yang sama (`#1e40af` di atas `#dbeafe`, `#92400e` di atas `#fffbeb`), bukan abu netral atau kuning terang.

## Typography
**Display / Body / Label Fonts:** `Inter` (`system-ui, sans-serif`, bobot 400–700). **Mono Font:** `ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace` untuk NIP, NIK, nomor PK, token API, dan contoh payload JSON.

### Hierarchy
- **Display** (`700`, `1.5rem` / 24px, `1.25`, `-0.025em`): judul halaman utama dan angka KPI di kartu ringkasan.
- **Headline** (`700`, `1.25rem` / 20px, `1.3`, `-0.025em`): judul halaman error, login, dan kartu identitas publik.
- **Title** (`700`, `0.75rem` / 12px, `1.4`, `-0.01em`): judul kartu, header modal, dan tombol utama (huruf kapital).
- **Body** (`400–500`, `0.875rem` / 14px, `1.5`): paragraf penjelasan, pesan galat, dan navigasi sidebar. Input dipaksa minimal `16px` pada viewport `<1024px`.
- **Label** (`700`, `0.625rem` / 10px, `1.2`, `0.08em`, uppercase): lencana status, label kolom, header tabel, footer paginasi, dan tombol tabel ringkas (`.btn-sm` / `.btn-xs`).
- **Mono** (`500`, `0.75rem` / 12px, `1.4`): NIP, NIK, ID tiket, URL endpoint, dan blok kode.

## Layout
- **Cangkang admin:** sidebar tetap di sisi kiri pada layar `lg` (`1024px+`) yang berubah menjadi drawer geser pada ponsel dan tablet.
- **Grid metrik & grafik:** memakai transisi `grid-cols-1` → `sm:grid-cols-2`/`sm:grid-cols-3` → `xl:grid-cols-4` (kartu metrik 4 kolom dan grafik berdampingan menunggu `xl` agar tidak sempit saat sidebar terbuka di `1024px`).
- **Tabel data:** bungkus tabel dalam container `overflow-x-auto` dengan header latar `#f8fafc` dan paginasi konsisten (`40×40px` target klik di `Pagers/slate.php`).
- **Halaman publik & autentikasi:** satu kartu utama terpusat (`max-w-md` hingga `max-w-3xl`) di atas kanvas `#f8fafc` dengan padding responsif (`p-5 sm:p-8` atau `p-6 sm:p-12`).
- **Ritme spasi:** `4px` (`xs`) antar ikon-teks rapat, `8px` (`sm`) antar kontrol sekelompok, `16px` (`md`) jarak grid rapat, `24px` (`lg`) padding kartu standar, dan `32px` (`xl`) jarak antar bagian besar.

## Elevation & Depth
Border `1px solid #e2e8f0` menopang struktur utama. Bayangan ambient halus muncul saat hover, dropdown, dan modal.

### Shadow Vocabulary
- **Subtle Rest (`shadow-sm`):** `0 1px 2px 0 rgb(0 0 0 / 0.05)` pada kartu dashboard dan tombol utama.
- **Ambient Hover (`shadow-lg` slate):** `0 10px 15px -3px rgb(226 232 240 / 0.5), 0 4px 6px -4px rgb(226 232 240 / 0.5)` saat pengguna mengarahkan kursor ke kartu metrik atau kartu pintu masuk landing.
- **Overlay Lift (`shadow-xl` / `shadow-2xl`):** untuk modal Flowbite, dropdown menu, dan kartu fokus halaman publik/error di atas backdrop `bg-slate-900/60 backdrop-blur-sm`.

## Shapes
- **Kartu utama & modal:** sudut lembut besar (`16px` / `rounded-2xl`) dengan border `#e2e8f0`.
- **Tombol, input, kotak ikon & kartu metrik ringkas:** sudut sedang (`8px` / `rounded-lg`) agar terasa tegas dan sejajar dalam grid.
- **Panel dalam & dropdown:** sudut menengah (`12px` / `rounded-xl`).
- **Lencana & indikator hitung:** `8px` (`rounded-lg`) untuk badge tabel atau pil penuh (`9999px`) untuk penghitung notifikasi dan ikon bundar.
- **Aksen tepi kiri kartu metrik:** garis `4px` di sisi kiri kartu (`border-l-4`) menandai kategori metrik lintas modul admin.

## Components
- **Buttons** (`public/css/input.css`): huruf kapital tebal `tracking-widest`, sudut `8px`, `focus:ring-2 focus:ring-offset-2`, dan state `disabled:opacity-50`. Varian: solid slate (`.btn-solid`), outline putih (`.btn-outline`), danger merah (`.btn-solid-danger`), serta tombol aksi tabel ringkas (`.btn-table`, `.btn-table-danger`). Ukuran `.btn-xs` memakai `10px` dengan padding sentuh ekstra di ponsel (`py-2 sm:py-1`).
- **Badges** (`app/Views/components/badge.php`): label status kapital `10px` dengan varian baku `success`, `info`, `warning`, `danger`, dan `neutral`. Memakai kontras gelap senada di atas latar lembut.
- **Metric Cards** (`app/Views/components/card_metric.php` & modul dashboard): kartu putih `16px` atau `8px` berborder `#e2e8f0` (ditambah aksen `border-l-4` pada kartu KPI modul), ikon `40×40px` di kotak sudut `8px`, angka tebal `24px`, dan label kapital `11px`–`10px`.
- **Modals** (`app/Views/components/modal.php`): wrapper native Flowbite Modal API dengan ukuran `sm`–`full`, header `#f8fafc` berborder bawah, tombol tutup ramah sentuh (`p-2 -mr-1`) dengan `focus-visible:ring-2`, badan `overflow-y-auto`, dan fokus otomatis ke input pertama saat dibuka.
- **Sidebar & Navigation** (`app/Views/components/sidebar.php`): navigasi gelap slate dengan submenu akordeon, tombol toggle berindikator `aria-expanded` dan `focus-visible:ring-inset`, serta tautan aktif solid `bg-slate-700 text-white`.
- **Pagination** (`app/Views/components/pagination.php`): strip footer `#f8fafc` menampilkan rentang angka dengan pemisah ribuan Indonesia (`number_format(..., 0, ',', '.')`) dan tautan halaman ramah sentuh.
- **Head Meta Partial** (`app/Views/components/head_meta.php`): satu sumber metadata kanonis, Open Graph, Twitter Card, `theme-color` (`#1e293b`), favicon, local Tailwind CSS cache-busted, dan Font Awesome 6.4.0 ber-SRI.

## Do's and Don'ts

### Do:
- **Do** gunakan komponen baku (`badge.php`, `modal.php`, `pagination.php`, `head_meta.php`, kelas `.btn-*`) agar halaman baru langsung selaras.
- **Do** pertahankan `focus-visible:ring-*` pada setiap tombol tanpa outline default dan `aria-label` pada seluruh tombol ikon.
- **Do** pasang `rel="noopener noreferrer"` pada setiap tautan `target="_blank"` dan `esc(..., 'js')` pada handler inline.
- **Do** gunakan font `16px` minimal pada input di viewport `<1024px` dan bungkus tabel dalam `overflow-x-auto`.
- **Do** gunakan warna status dari pasangan baku (`#065f46/#d1fae5`, `#1e40af/#dbeafe`, `#92400e/#fffbeb`, `#b91c1c/#fee2e2`).
- **Do** pakai aksen `border-l-4` dengan radius seragam dalam satu baris kartu metrik di modul admin.

### Don't:
- **Don't** gunakan kelas warna Tailwind fiktif (seperti `slate-850`, `slate-650`, `amber-550`, `emerald-450`); gunakan skala baku Tailwind.
- **Don't** taruh teks abu netral atau warna kontras rendah (seperti `text-amber-500` di atas `bg-amber-50`) pada lencana berwarna.
- **Don't** gunakan `text-[9px]` atau lebih kecil untuk tombol aksi atau teks interaktif penting (minimal `10px` pada `.btn-xs`).
- **Don't** gunakan `outline-none` tanpa pengganti `focus-visible:ring-*`.
- **Don't** mencampur radius berbeda (misalnya `rounded-2xl` dan `rounded-lg`) pada kartu metrik yang berdampingan dalam satu grup.
- **Don't** menambahkan teks gradien, bayangan neon, atau animasi dekoratif yang mengabaikan `prefers-reduced-motion`.
