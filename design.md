# Design Document — Portfolio Hero Section (Iterasi 1)

## 1. Arsitektur Umum & Tech Stack
- **Stack**: HTML5, CSS3 (Custom Properties), JavaScript Vanilla (ES6+), tanpa framework atau build step.
- **Tipografi**: Google Fonts `Montserrat` (weights: 300, 400, 500, 600, 700) dengan fallback `system-ui, -apple-system, sans-serif`.
- **Struktur File**:
  - `index.html` — Markup semantik Hero section.
  - `css/style.css` — Design tokens, tekstur latar, cincin dekoratif, layout presisi 1308×736, transisi, dan media queries responsif.
  - `js/main.js` — Objek konfigurasi `content`, injeksi konten dinamis, smooth anchor scroll, dan toggle menu mobile.
  - `assets/img/avatar.png` — Crop wajah persegi/bulat 160×160 px (2× dari 40×40 px).
  - `assets/img/profile-cutout.png` — Foto cutout transparan (atau placeholder siluet 660×1010 px 2× sebelum foto final disediakan).
  - `assets/cv/CV_Arif_Setiawan.pdf` — Target unduhan CV.

---

## 2. Sistem Koordinat & Strategi Skala Desktop
Pada referensi kanvas **1308 × 736 px**, seluruh geometri diukur dalam satuan unit `--u`:

```css
--u: clamp(0.72px, min(0.0764526vw, 0.1358696vh), 1px);
```

- Pada viewport **1308 × 736 px**: `1308 * 0.0764526vw / 100 = 1.0000px` dan `736 * 0.1358696vh / 100 = 1.0000px` → `--u = 1px` persis (skala 1:1 terhadap kanvas referensi).
- Pada viewport **1024 px**: `--u ≈ 0.783px`, seluruh frame dan isinya mengecil secara proporsional tanpa merusak rasio.
- Pada viewport **1440 px – 1920 px**: `--u` tertahan pada maksimal `1px`, menjaga lebar `.outer-frame` maksimal `1183px` tepat di tengah layar.

---

## 3. Hierarki Layer & Geometri (Kanvas 1308 × 736 px)

| Layer | Elemen | Posisi / Ukuran (`1308×736`) | Gaya Visual | Z-Index |
|---|---|---|---|---|
| 0 | Page background (`.hero-page`) | `100vw × min-height 100vh` | `#090909` + gradien/tekstur gelombang sutra gelap | 0 |
| 1 | 3 Cincin dekoratif (`.deco-ring`) | Top-left `(-10,-20) Ø170`, Right `(1325,295) Ø120`, Bottom `(535,745) Ø150` | Stroke `22–25px`, terpotong tepi viewport | 1 |
| 2 | `.outer-frame` | `1183 × 615`, centered (`x:62..1245, y:61..676`) | `bg: #262626`, `radius: 40px`, `overflow: hidden` (memotong foto di tepi bawah) | 2 |
| 3 | `.inner-panel` | Inset `20px 23px 22px 23px` (`1137 × 573`, `x:85..1222, y:81..654`) | `bg: #4c4c4c`, `radius: 32px`, `overflow: visible` | 3 |
| 4 | `.top-strip` | Atas `.inner-panel`, tinggi `69px` (`y:81..150`) | Avatar `39px` (`x:155`), handle & subtitle (`x:207`), 4 nav links (`x:542..863`), tombol `Hire Me` (`125×37`, `x:970..1095`) | 4 |
| 5 | `.light-card` | `1067 × 414` (`left:33, top:69` relatif `.inner-panel`; `x:118..1185, y:150..564`) | `bg: #e8e8e8` + lapisan tekstur sutra `#f0f0f0`↔`#e0e0e0`, `radius: 30px` | 5 |
| 6 | `.hero-ring` | Center `(1000, 345)` kanvas (`left:882, top:195` relatif `.light-card`), `Ø320`, stroke `25px` | Border `#b8b8b8`, di belakang foto cutout | 6 |
| 7 | `.hero-photo-wrap` | `x:810..1140`, `y:170..676` (`left:692, top:20` relatif `.light-card`, lebar `330px`, tinggi `506px`) | PNG transparan + `drop-shadow(0 10px 25px rgba(0,0,0,.25))`, terpotong tepi bawah `.outer-frame` | 7 |
| 8 | `.name-tag` | `207 × 59` (`x:695..902, y:478..537`; `left:577, top:328` relatif `.light-card`) | `bg: #090909`, `radius: 14px`, `padding: 9px`, avatar `40px`, nama 13px/700, peran 12px/400 | 8 |
| 9 | `.bottom-strip` | Bawah `.light-card` (`y:564..654`, center `y:609`) | `CONTACT:` (`x:160`), pill email (`x:400`, height `36px`), `DEVELOPER:` (`x:698`) | 4 |

---

## 4. Konten Dinamis (`js/main.js`)
Objek `content` menyimpan seluruh string dan tautan agar mudah diperbarui tanpa menyentuh struktur HTML:
- `profile`: `handle`, `subtitle`, `avatarSrc`, `avatarAlt`, `cutoutSrc`, `cutoutAlt`, `name`, `role`
- `nav`: array item `{ label, href, active }` (`Home`, `Skills`, `Projects`, `About`)
- `headerCta`: `{ label: "Hire Me", href: "mailto:arifsetiawanarif3073@gmail.com" }`
- `hero`: `eyebrow`, `titleLine1`, `titleLine2`, `titleLine3`, `description`, `primaryCta`, `secondaryCta`
- `infoList`: array 3 item `[ { line1, line2 }, ... ]`
- `bottomStrip`: `leftLabel`, `pillLabel`, `pillHref`, `rightLabel`

---

## 5. Perilaku Responsif
1. **Desktop (`>= 1024px`)**: Layout presisi proporsional menggunakan unit `--u` (1:1 pada 1308×736).
2. **Tablet (`640px – 1023px`)**:
   - Frame tetap 1 kontainer dengan padding nyaman (`16px–24px`).
   - `.light-card` berubah menjadi flex/grid vertikal: kolom teks di atas, 3 item info tersusun horizontal (3 kolom), dan area foto + ring + name tag di bawah.
   - Foto tetap terpotong rapi di tepi bawah `.outer-frame`.
3. **Mobile (`< 640px`)**:
   - Navigasi desktop tersembunyi di balik tombol hamburger yang membuka panel menu dropdown aksesibel (`aria-expanded`, `Escape` untuk menutup).
   - Kartu 1 kolom; info tersusun rapi; foto berada di bagian bawah kartu dan tetap menjorok hingga tepi bawah `.outer-frame`.
   - `.bottom-strip` menumpuk vertikal secara rapi.
