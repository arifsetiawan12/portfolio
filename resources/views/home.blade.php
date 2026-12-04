<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Arif Setiawan — IT Development (PHP &amp; Laravel)</title>
  <meta name="description" content="Portfolio Arif Setiawan, berasal dari Sawahlunto, Sumatera Barat dan berdomisili di Kota Bogor.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/hero.css') }}?v={{ filemtime(public_path('css/hero.css')) }}">
</head>
<body>
  <main class="hero-page" id="home">
    <!-- Decorative background silk texture & cropped viewport rings -->
    <div class="page-silk" aria-hidden="true"></div>
    <span class="deco-ring deco-ring--top-left" aria-hidden="true"></span>
    <span class="deco-ring deco-ring--right" aria-hidden="true"></span>
    <span class="deco-ring deco-ring--bottom" aria-hidden="true"></span>

    <section class="outer-frame" aria-label="Profil Arif Setiawan">
      <div class="inner-panel">
        <!-- Top Strip -->
        <header class="top-strip">
          <a href="/" class="brand-identity" aria-label="Beranda Arif Setiawan">
            <img
              class="brand-avatar"
              id="top-avatar"
              src="{{ asset('assets/img/avatar.png') }}"
              alt="Foto profil Arif Setiawan"
              width="39"
              height="39"
            >
            <div class="brand-meta">
              <span class="brand-handle" id="brand-handle">Arif Setiawan</span>
              <span class="brand-subtitle" id="brand-subtitle">IT Development</span>
            </div>
          </a>

          <nav class="main-nav" id="main-nav" aria-label="Navigasi utama">
            <ul class="nav-list" id="nav-list">
              <li><a href="/" class="nav-link is-active" aria-current="page">Home</a></li>
              <li><a href="/skills" class="nav-link">Skills</a></li>
              <li><a href="/projects" class="nav-link">Projects</a></li>
              <li><a href="/work-attachments" class="nav-link">Attachments</a></li>
              <li><a href="/about" class="nav-link">About</a></li>
            </ul>
          </nav>

          <div class="top-actions">
            <a
              href="mailto:arifsetiawanarif3073@gmail.com"
              class="btn-outline"
              id="header-cta"
            >Hire Me</a>

            <button
              type="button"
              class="nav-toggle"
              id="nav-toggle"
              aria-label="Buka menu navigasi"
              aria-expanded="false"
              aria-controls="mobile-menu"
            >
              <span class="nav-toggle-bar"></span>
              <span class="nav-toggle-bar"></span>
              <span class="nav-toggle-bar"></span>
            </button>
          </div>
        </header>

        <!-- Mobile Menu Dropdown (< 640px) -->
        <div class="mobile-menu" id="mobile-menu" hidden>
          <ul class="mobile-nav-list" id="mobile-nav-list"></ul>
          <a
            href="mailto:arifsetiawanarif3073@gmail.com"
            class="btn-outline mobile-cta"
            id="mobile-cta"
          >Hire Me</a>
        </div>

        <!-- Light Card -->
        <div class="light-card">
          <div class="light-card-bg" aria-hidden="true"></div>

          <!-- Left Column: Hero Text & CTAs -->
          <div class="hero-text-col">
            <p class="hero-eyebrow" id="hero-eyebrow">Open to Work · Fresh Graduate</p>

            <h1 class="hero-title">
              <span class="hero-title-line hero-title-line--arrow">
                <span id="hero-title-1">Halo, Saya</span>
                <svg class="hero-arrow" viewBox="0 0 80 14" fill="none" aria-hidden="true">
                  <rect x="0" y="5.5" width="70" height="3" fill="currentColor" />
                  <polygon points="69,1 80,7 69,13" fill="currentColor" />
                </svg>
              </span>
              <span class="hero-title-line" id="hero-title-2">Arif Setiawan</span>
              <span class="hero-title-line" id="hero-title-3">IT Development</span>
            </h1>

            <p class="hero-desc" id="hero-desc">
              Lulusan Sistem Informasi yang membangun aplikasi web dengan PHP, Laravel, dan MySQL. Teliti, analitis, dan cepat belajar.
            </p>

            <div class="hero-actions">
              <a href="/projects" class="btn-primary" id="hero-primary-cta">Lihat Proyek</a>
              <a
                href="{{ asset('assets/cv/CV_Arif_Setiawan.pdf') }}"
                class="link-secondary"
                id="hero-secondary-cta"
                download="CV_Arif_Setiawan.pdf"
              >Download CV</a>
            </div>
          </div>

          <!-- Middle-Right Column: 3 Info Items -->
          <ul class="hero-info-list" id="hero-info-list" aria-label="Ringkasan profil">
            <li class="hero-info-item">
              <span class="info-bullet" aria-hidden="true"></span>
              <span class="info-text">
                <span>Kota Bogor</span>
              </span>
            </li>
            <li class="hero-info-item">
              <span class="info-bullet" aria-hidden="true"></span>
              <span class="info-text">
                <span>S1 Sistem</span>
                <span>Informasi</span>
              </span>
            </li>
          </ul>

          <!-- Right Column: Ring + Cutout Photo + Name Tag -->
          <div class="hero-ring" aria-hidden="true"></div>

          <div class="hero-photo-wrap">
            <img
              class="hero-photo"
              id="hero-photo"
              src="{{ asset('assets/img/arif-setiawan-graduation.webp') }}"
              alt="Arif Setiawan mengenakan toga saat wisuda"
              width="330"
              height="484"
            >
          </div>
          <div class="hero-glass-split" aria-hidden="true"></div>

          <div class="name-tag">
            <img
              class="name-tag-avatar"
              id="nametag-avatar"
              src="{{ asset('assets/img/avatar.png') }}"
              alt="Avatar Arif Setiawan"
              width="40"
              height="40"
            >
            <div class="name-tag-text">
              <span class="name-tag-name" id="nametag-name">Arif Setiawan</span>
              <span class="name-tag-role" id="nametag-role">(IT Development)</span>
            </div>
          </div>
        </div>

        <!-- Bottom Strip -->
        <footer class="bottom-strip">
          <span class="bottom-label bottom-label--left" id="bottom-label-left">CONTACT:</span>
          <a
            href="mailto:arifsetiawanarif3073@gmail.com"
            class="pill-outline"
            id="bottom-pill"
          >arifsetiawanarif3073@gmail.com</a>
          <a
            href="https://wa.me/6282384996112"
            class="pill-outline pill-outline--whatsapp"
            target="_blank"
            rel="noopener noreferrer"
          >WhatsApp: 0823 8499 6112</a>
          <span class="bottom-label bottom-label--right" id="bottom-label-right">DEVELOPER:</span>
        </footer>
      </div>
    </section>
  </main>

  <script src="{{ asset('js/hero.js') }}"></script>
</body>
</html>
