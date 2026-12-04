## Iterasi 1: Home / Hero Section
# PRD — Website Portfolio Arif Setiawan

> Dokumen ini dipakai sebagai input **Kiro (spec-driven)**. Iterasi ini **hanya membuat Home/Hero**.
> Desain harus **identik** dengan gambar referensi; **hanya data/teks/foto yang diganti**.

---

## 1. Ringkasan

| | |
|---|---|
| **Produk** | Website portfolio pribadi untuk Web Developer (PHP & Laravel) |
| **Pemilik** | Arif Setiawan, S1 Sistem Informasi, Sawahlunto, Sumatera Barat |
| **Tujuan** | Menampilkan profil profesional ke rekruter/HRD dengan tampilan yang kuat di layar pertama |
| **Cakupan iterasi ini** | 1 halaman, 1 section: **Hero** (frame gelap + kartu terang + foto cutout) |
| **Referensi desain** | `design/hero-reference-landscape.jpg` (1308 × 736 px) |

### Tujuan iterasi 1
1. Hero tampil **sama persis** dengan referensi (layout, jarak, warna, font, ukuran, bayangan).
2. Seluruh konten teks diganti dengan data Arif (bagian 5).
3. Bisa dijalankan lokal dan siap di-deploy statis (GitHub Pages / Netlify).

### Di luar cakupan (JANGAN dibuat sekarang)
About, Skills, Projects, Experience, Certifications, Contact form, blog, backend, database, CMS, multi-bahasa, dark/light toggle. Link navigasi ke section itu tetap ada, tetapi sementara menuju anchor kosong (`#skills`, `#projects`, `#about`).

---

## 2. PENTING: orientasi gambar referensi

Gambar asli yang dikirim pemilik (`1.jpg`) **terputar 90° searah jarum jam**. File `hero-reference-landscape.jpg` sudah dikoreksi ke landscape dan **itulah satu-satunya acuan**. Semua koordinat di dokumen ini diukur pada kanvas **1308 × 736 px** dari gambar tersebut.

**Cara memakai referensi:** bangun halaman, lalu bandingkan dengan overlay pada viewport 1308 × 736 (lihat bagian 9, Acceptance Criteria).

---

## 3. Spesifikasi Desain (harus sama dengan referensi)

### 3.1 Tech stack (keputusan default)
- **HTML5 + CSS3 (custom properties) + JavaScript vanilla**, tanpa framework, tanpa build step wajib.
- Font: **Montserrat** (Google Fonts), bobot 300, 400, 500, 600, 700. Terlihat dari referensi sebagai Montserrat.
- Struktur folder:
  ```
  /index.html
  /css/style.css
  /js/main.js
  /assets/img/   (profile-cutout.png, avatar.png, bg textures)
  /assets/cv/CV_Arif_Setiawan.pdf
  /design/hero-reference-landscape.jpg
  ```
- Catatan: jika nanti ingin memakai Laravel Blade atau stack lain, hanya bagian 3.1 ini yang diubah; spesifikasi visual tetap sama.

### 3.2 Design tokens (diukur dari referensi)

| Token | Nilai |
|---|---|
| `--page-bg` | `#090909` (hitam, dengan tekstur sutra gelap samar) |
| `--frame-outer` | `#262626` |
| `--frame-inner` | `#4c4c4c` |
| `--card-bg` | `#e8e8e8` (dengan gradasi gelombang sutra sangat halus, `#f0f0f0` ↔ `#e0e0e0`) |
| `--ink` | `#0e0e0e` (judul dan teks pada kartu terang) |
| `--on-dark` | `#ffffff` (teks pada panel abu-abu), sekunder `#e9e9e9` |
| `--ring` | `#b8b8b8` (lingkaran besar di belakang foto) |
| `--deco-ring-light` | `#e8e8e8` / `#d0d0d0` (cincin dekoratif di tepi halaman) |
| `--deco-ring-dark` | `#202020` / `#242424` (cincin dekoratif gelap di tepi bawah) |
| Font | Montserrat |

### 3.3 Struktur layer (dari luar ke dalam), koordinat pada kanvas 1308 × 736

1. **Page background**: hitam `#090909` + tekstur gelombang sutra gelap samar + **3 cincin dekoratif** terpotong di tepi viewport (lihat 3.4).
2. **Outer frame**: kotak rounded `x 62 to 1245, y 61 to 676` (lebar **1183**, tinggi **615**), radius ≈ **40px**, warna `--frame-outer`. Rasio ≈ 1.92 : 1.
3. **Inner panel**: `x 85 to 1222, y 81 to 654` (inset ≈ 22px dari outer), radius ≈ **32px**, warna `--frame-inner`.
4. **Light card**: `x 118 to 1185, y 150 to 564` (lebar **1067**, tinggi **414**), radius ≈ **30px**, warna `--card-bg`.
   - Jarak card ke tepi inner panel: kiri ≈ 33, kanan ≈ 37, **atas ≈ 69 (top strip)**, **bawah ≈ 90 (bottom strip)**.
5. **Foto cutout orang + lingkaran abu-abu** menjorok keluar kartu (lihat 3.6).
6. **Name tag** hitam menumpuk di atas foto (lihat 3.7).

### 3.4 Cincin dekoratif latar (di luar frame)
Cincin tebal (stroke ≈ 22–25px) yang **terpotong oleh tepi viewport**:
- **Kiri-atas**: terlihat di sudut kiri atas, putih keabuan (`#d0d0d0` / `#e8e8e8`), diameter luar ≈ 170px, pusat di sekitar `(−10, −20)`.
- **Kanan-tengah**: terlihat di tepi kanan, putih (`#e8e8e8`), pusat di sekitar `(1325, 295)`, diameter luar ≈ 120px (hanya separuh kiri terlihat).
- **Bawah-tengah**: terlihat di tepi bawah, abu sangat gelap (`#202020` / `#242424`), pusat di sekitar `(535, 745)`, diameter luar ≈ 150px.

### 3.5 Top strip (di atas kartu, di dalam inner panel; tinggi ≈ 69, center vertikal y ≈ 116)

| Elemen | Posisi / gaya |
|---|---|
| **Avatar bulat** | x 155 to 194, diameter ≈ 39px, foto profil kecil |
| **Handle** (`@handle`) | mulai x ≈ 207, baris atas (y ≈ 108), putih, Montserrat 13px / 600 |
| **Subjudul** | di bawah handle (y ≈ 123), putih `#e9e9e9`, Montserrat 12px / 400 |
| **Nav** (4 link, horizontal) | rentang x 542 to 863, center y ≈ 116, Montserrat **15px**, putih; link aktif **bold (700)**, lainnya regular (400); jarak antar link ≈ 25 to 30px |
| **Tombol "Get Started"** (outline) | x 970 to 1095, y 96 to 133 (≈ **125 × 37**), border **1.5px putih**, radius ≈ 10px, teks putih 14px / 600, transparan |

### 3.6 Light card: isi (semua x/y dari kanvas)

**Kolom kiri (teks):**

| Elemen | Posisi / gaya |
|---|---|
| **Label kecil** | x 160, y ≈ 201, Montserrat 14px / 500, `--ink` |
| **Judul 3 baris** | blok mulai x 160, baris ke-1 y ≈ 258 (center), jarak antar baris ≈ **62px** (line-height ≈ 1.3). Montserrat **700, ≈ 48px**, letter-spacing ≈ `-0.015em`, `--ink`. Lebar baris terpanjang ("Personal Branding") ≈ **455px** (sesuaikan font-size agar lebar ini cocok) |
| **Panah** (setelah kata baris 1) | garis hitam tebal ≈ 3px, panjang ≈ **80px** (x 407 to 490), center vertikal sejajar x-height baris 1, **ujung segitiga solid** kecil ≈ 10px menunjuk ke kanan; jarak dari kata ≈ 20px |
| **Paragraf** | x 160, y 428 to 468, **2 baris**, lebar maks ≈ **410px**, Montserrat **15px / 300**, line-height ≈ 19–20px, `--ink` |
| **Tombol utama** (hitam solid) | x 160 to 277, y 494 to 536 (≈ **117 × 42**), warna `#090909`, radius ≈ 12px, teks putih 15px / 500 center, **bayangan lembut** ke bawah (`0 10px 20px rgba(0,0,0,.25)`) |
| **Link sekunder** (teks biasa) | x ≈ 330 to 405, center y ≈ 516 (sejajar tombol), 15px / 500, `--ink`, tanpa garis bawah |

**Kolom tengah-kanan (info, 3 baris tersusun vertikal):**
- Tiap baris: **kotak hitam solid 20 × 20px** (radius ≈ 3px, polos tanpa ikon) di x ≈ 698, lalu teks 2 baris di sebelah kanannya mulai x ≈ 740 (jarak ≈ 20px dari kotak).
- Center vertikal 3 baris: **y ≈ 256, 318, 379** (jarak ≈ 61px).
- Teks: Montserrat **11px / 500**, line-height ≈ 1.2, `--ink`, rata kiri.

**Kolom kanan (foto):**
- **Lingkaran abu-abu** (outline tebal, bukan fill): pusat ≈ `(1000, 345)`, diameter luar ≈ **320px**, tebal garis ≈ **25px**, warna `--ring`. Berada **di belakang** foto, sebagian tertutup badan.
- **Foto orang (PNG transparan, setengah badan, tangan bersilang, tersenyum):** membentang x ≈ 810 to 1140; kepala dimulai y ≈ 170 (di dalam kartu, di bawah tepi atas); badan **menjorok keluar bawah kartu** (melewati y 564) dan **terpotong oleh tepi bawah outer frame (y ≈ 675)**. Memiliki bayangan tipis di sisi kiri/bawah (`drop-shadow(0 10px 25px rgba(0,0,0,.25))`).
- Lapisan (z-index): card < ring < foto < name tag.

### 3.7 Name tag (kartu hitam di atas foto)
- Posisi: x 695 to 902, y 478 to 537 (≈ **207 × 59**), warna `#090909`, radius ≈ 14px, padding ≈ 9px.
- Isi: **avatar bulat 40px** di kiri (foto kecil), gap ≈ 12px, lalu 2 baris teks putih: **nama** 13px / 700, **peran** 12px / 400 (`#e9e9e9`).
- Berada **di atas foto** (menutupi sedikit lengan kiri orang di foto).

### 3.8 Bottom strip (di bawah kartu, di dalam inner panel; center vertikal y ≈ 609)

| Elemen | Posisi / gaya |
|---|---|
| **Label 1** (uppercase) | x 160, Montserrat 14px / 700, putih, huruf kapital, diakhiri titik dua |
| **Pill outline** | x 400 to 566, y 591 to 627 (≈ **166 × 36**), border 1.5px putih, radius ≈ 10px, teks putih 13px / 400 center, transparan |
| **Label 2** (uppercase) | x 698 (sejajar tepi kiri name tag), gaya sama dengan label 1 |

### 3.9 Interaksi (sederhana)
- Hover tombol hitam: naik 2px + bayangan sedikit lebih besar (transisi 200ms).
- Hover pill/outline: latar putih transparan 10%.
- Hover nav: opacity 0.7. Link aktif tetap bold.
- Animasi masuk halaman (opsional, halus): foto fade-up 400ms. **Tidak boleh mengubah layout akhir.**

---

## 4. Responsif

Referensi hanya **desktop 1308 × 736**. Aturan:

1. **Desktop ≥ 1024px**: layout sama persis dengan referensi. Skalakan secara proporsional (frame maks lebar 1183px, di tengah; gunakan `clamp()`/`vw` agar skala halus antara 1024 dan 1440+).
2. **Tablet 640–1023px** *(asumsi, bukan dari referensi)*: tetap satu frame; kartu menjadi 2 baris (teks di atas, foto di bawah); info 3 baris menjadi horizontal.
3. **Mobile < 640px** *(asumsi)*: nav menjadi tombol menu (hamburger) sederhana; kartu 1 kolom; foto di bawah teks, tetap menjorok keluar kartu; bottom strip menumpuk vertikal.
4. Tidak boleh ada scroll horizontal pada lebar mana pun.

---

## 5. Konten (data yang diganti)

Struktur teks sama; hanya isi yang berbeda. Semua teks disimpan di satu objek `content` pada `js/main.js` (atau atribut di HTML) agar mudah diubah.

| Elemen | Referensi (diganti) | **Konten baru** |
|---|---|---|
| Handle (top strip) | `@BellArt_03` | `@arifsetiawan12` |
| Subjudul | `Member Ruang Edit Jilid 1` | `Web Developer · PHP & Laravel` |
| Nav (4 link) | Busines · **Webinar** · Portofolio · About | **Home** (aktif) · Skills · Projects · About |
| Tombol outline kanan atas | `Get Started` | `Hire Me` (menuju `mailto:arifsetiawanarif3073@gmail.com`) |
| Label kecil | `Webinar Special Anniv RE` | `Open to Work · Fresh Graduate` |
| Judul baris 1 (+ panah) | `Optimasi ——▶` | `Halo, Saya ——▶` |
| Judul baris 2 | `Visualisasi for` | `Arif Setiawan` |
| Judul baris 3 | `Personal Branding` | `Web Developer` |
| Paragraf | `"From Nobody to Somebody: Paham personal branding dari A - Z dalam 1 kali pertemuan eksklusif."` | `Lulusan Sistem Informasi yang membangun aplikasi web dengan PHP, Laravel, dan MySQL. Teliti, analitis, dan cepat belajar.` *(maks. 2 baris)* |
| Tombol hitam | `Daftar` | `Lihat Proyek` (scroll ke `#projects`; lebar tombol boleh sedikit melebar agar teks muat) |
| Link teks | `Learn More` | `Download CV` (mengunduh `assets/cv/CV_Arif_Setiawan.pdf`) |
| Info baris 1 | `Senin, 22 Sep 2024` | `Sawahlunto,` / `Sumatera Barat` |
| Info baris 2 | `09.00 - 10.30 WIB` | `S1 Sistem` / `Informasi` |
| Info baris 3 | `Zoom Meeting` | `3 Bulan` / `Magang IT` |
| Name tag: nama | `Defri Habibie` | `Arif Setiawan` |
| Name tag: peran | `(Founder Ruang Edit)` | `(Web Developer)` |
| Label bottom 1 | `BOOK YOUR TICKET:` | `CONTACT:` |
| Pill outline | `Created by BellArt` | `arifsetiawanarif3073@gmail.com` (link `mailto:`; lebar pill boleh menyesuaikan) |
| Label bottom 2 | `PEMATERI:` | `DEVELOPER:` |

Tautan eksternal (dipakai di footer/section berikutnya, belum ditampilkan di hero): LinkedIn `https://linkedin.com/in/setiawan-arif-577215423`, GitHub `https://github.com/arifsetiawan12`.

---

## 6. Aset yang dibutuhkan

| Aset | Spesifikasi | Status |
|---|---|---|
| `assets/img/profile-cutout.png` | Foto Arif **setengah badan, background transparan**, pose percaya diri/tangan bersilang, pakaian formal-kasual seperti referensi, rasio ≈ 330 × 505 px tampil (sediakan 2× → ± 660 × 1010) | **Pemilik harus menyediakan.** Gunakan foto baru dengan latar rapi, lalu hapus background (mis. remove.bg). Sebelum tersedia, pakai placeholder siluet agar layout tetap bisa diverifikasi. |
| `assets/img/avatar.png` | Crop bulat dari foto wajah, 80 × 80 px | Dari foto profil yang sudah ada |
| `assets/cv/CV_Arif_Setiawan.pdf` | CV terbaru | Sudah ada |
| Font Montserrat | Google Fonts atau self-host | Ambil sendiri |

Semua gambar dikompres (WebP/PNG teroptimasi), berukuran ringan, dan diberi atribut `alt`, `width`, `height`.

---

## 7. Requirements (format EARS untuk `requirements.md`)

1. **WHEN** halaman dibuka di viewport 1308 × 736, **THE SYSTEM SHALL** menampilkan hero dengan layout, posisi, dan ukuran sesuai bagian 3 (toleransi ± 4px per elemen).
2. **THE SYSTEM SHALL** memakai font Montserrat dan token warna pada bagian 3.2.
3. **THE SYSTEM SHALL** menampilkan seluruh teks sesuai tabel konten bagian 5, tanpa sisa teks referensi (BellArt, Webinar, Defri, Zoom, dll.).
4. **WHEN** pengunjung menekan "Lihat Proyek", **THE SYSTEM SHALL** menggulir mulus ke `#projects`.
5. **WHEN** pengunjung menekan "Download CV", **THE SYSTEM SHALL** mengunduh file PDF CV.
6. **WHEN** pengunjung menekan "Hire Me" atau pill email, **THE SYSTEM SHALL** membuka `mailto:arifsetiawanarif3073@gmail.com`.
7. **WHEN** lebar viewport berubah, **THE SYSTEM SHALL** menyesuaikan layout sesuai bagian 4 tanpa scroll horizontal.
8. **THE SYSTEM SHALL** menampilkan foto menjorok keluar kartu dan terpotong di tepi bawah frame luar, dengan urutan layer card < ring < foto < name tag.
9. **THE SYSTEM SHALL** memenuhi aksesibilitas dasar: HTML semantik (`header`, `nav`, `main`, `section`, `h1` hanya satu), `alt` pada gambar, fokus keyboard terlihat, kontras teks ≥ 4.5 : 1.
10. **THE SYSTEM SHALL** mendapat skor Lighthouse Performance ≥ 90 dan Accessibility ≥ 90 pada desktop.

---

## 8. Rencana tugas (untuk `tasks.md`)

1. Setup proyek: struktur folder, `index.html`, `css/style.css`, `js/main.js`, import font Montserrat, definisikan design tokens.
2. Background halaman + 3 cincin dekoratif + tekstur.
3. Outer frame, inner panel, light card (ukuran, radius, jarak).
4. Top strip: avatar, handle, nav, tombol "Hire Me".
5. Kolom teks kartu: label, judul 3 baris + panah, paragraf, tombol "Lihat Proyek", link "Download CV".
6. Kolom info 3 baris (kotak hitam + teks).
7. Foto cutout + lingkaran abu-abu + bayangan + pemotongan di tepi frame; name tag.
8. Bottom strip: 2 label + pill email.
9. Hover/transition, anchor scroll, link `mailto:`/unduh CV.
10. Responsif tablet/mobile (bagian 4).
11. Verifikasi visual terhadap referensi (bagian 9), perbaiki selisih; cek aksesibilitas & Lighthouse.

---

## 9. Acceptance Criteria: verifikasi kemiripan

1. Buka halaman pada viewport **1308 × 736**, ambil screenshot.
2. Letakkan di atas `hero-reference-landscape.jpg` (overlay 50% atau side-by-side). Posisi tepi frame, kartu, judul, tombol, name tag, dan lingkaran **harus berimpit dalam ± 4px**.
3. Warna latar frame/kartu/ring cocok dengan token (selisih ≤ 3% per kanal).
4. Lebar baris judul terpanjang ≈ 455px; panah ≈ 80px.
5. Tidak ada teks referensi lama yang tersisa; tidak ada scroll horizontal pada 1024, 1308, 1440, 1920 px.

Jika ada perbedaan, **referensi gambar menang atas angka di dokumen ini**. Angka diukur manual dan bisa meleset beberapa piksel.

---

## 10. Prompt siap tempel ke Kiro (Spec mode)

> Buatkan spec dan implementasi untuk **Hero section website portfolio** sesuai `PRD-portfolio-hero.md` dan gambar referensi `design/hero-reference-landscape.jpg`. Desain harus identik dengan referensi (layout, ukuran, warna, font Montserrat, bayangan, layer foto yang menjorok keluar kartu); hanya konten yang diganti sesuai tabel pada bagian 5. Stack: HTML, CSS, JavaScript vanilla tanpa framework. Hanya kerjakan Hero; jangan membuat section lain. Hasilkan `requirements.md` (format EARS), `design.md`, dan `tasks.md`, lalu kerjakan tasks satu per satu. Setelah selesai, bandingkan screenshot 1308 × 736 dengan referensi dan perbaiki selisih lebih dari 4px.

---

## 11. Keputusan terbuka (opsional diubah pemilik)
- Judul hero: `Halo, Saya ——▶ Arif Setiawan Web Developer` (bisa diganti kalimat lain dengan struktur 3 baris yang sama).
- Isi 3 info (lokasi, pendidikan, pengalaman) bisa diganti, mis. "Siap Onsite", "Open to Work".
- Bahasa UI: campuran Indonesia–Inggris seperti referensi; bisa diseragamkan.
