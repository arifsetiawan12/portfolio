<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Arif Setiawan — IT Development')</title>
  <meta name="description" content="@yield('description', 'Portfolio Arif Setiawan, berasal dari Sawahlunto, Sumatera Barat dan berdomisili di Kota Bogor.')">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/hero.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pages-3d.css') }}">
</head>
<body>
  <main class="hero-page hero-page--subpage">
    <div class="page-silk" aria-hidden="true"></div>
    <span class="deco-ring deco-ring--top-left" aria-hidden="true"></span>
    <span class="deco-ring deco-ring--right" aria-hidden="true"></span>
    <span class="deco-ring deco-ring--bottom" aria-hidden="true"></span>

    <section class="outer-frame outer-frame--subpage" aria-label="@yield('aria_label', 'Portfolio Arif Setiawan')">
      <div class="inner-panel inner-panel--subpage">
        <header class="top-strip top-strip--subpage">
          <a href="{{ route('home') }}" class="brand-identity" aria-label="Beranda Arif Setiawan">
            <img
              class="brand-avatar"
              src="{{ asset('assets/img/avatar.png') }}"
              alt="Foto profil Arif Setiawan"
              width="39"
              height="39"
            >
            <div class="brand-meta">
              <span class="brand-handle">Arif Setiawan</span>
              <span class="brand-subtitle">IT Development</span>
            </div>
          </a>

          <nav class="main-nav" aria-label="Navigasi utama">
            <ul class="nav-list">
              <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a></li>
              <li><a href="{{ route('skills') }}" class="nav-link {{ request()->routeIs('skills') ? 'is-active' : '' }}" @if(request()->routeIs('skills')) aria-current="page" @endif>Skills</a></li>
              <li><a href="{{ route('projects') }}" class="nav-link {{ request()->routeIs('projects') ? 'is-active' : '' }}" @if(request()->routeIs('projects')) aria-current="page" @endif>Projects</a></li>
              <li><a href="{{ route('certificates') }}" class="nav-link {{ request()->routeIs('certificates') ? 'is-active' : '' }}" @if(request()->routeIs('certificates')) aria-current="page" @endif>Certificates</a></li>
              <li><a href="{{ route('work-attachments') }}" class="nav-link {{ request()->routeIs('work-attachments') ? 'is-active' : '' }}" @if(request()->routeIs('work-attachments')) aria-current="page" @endif>
Attachments</a></li>
              <li><a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}" @if(request()->routeIs('about')) aria-current="page" @endif>About</a></li>
            </ul>
          </nav>

          <div class="top-actions">
            <a href="mailto:arifsetiawanarif3073@gmail.com" class="btn-outline" id="header-cta">Hire Me</a>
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

        <div class="mobile-menu" id="mobile-menu" hidden>
          <ul class="mobile-nav-list">
            <li><a href="{{ route('home') }}" class="nav-link">Home</a></li>
            <li><a href="{{ route('skills') }}" class="nav-link {{ request()->routeIs('skills') ? 'is-active' : '' }}">Skills</a></li>
            <li><a href="{{ route('projects') }}" class="nav-link {{ request()->routeIs('projects') ? 'is-active' : '' }}">Projects</a></li>
            <li><a href="{{ route('certificates') }}" class="nav-link {{ request()->routeIs('certificates') ? 'is-active' : '' }}">Certificates</a></li>
            <li><a href="{{ route('work-attachments') }}" class="nav-link {{ request()->routeIs('work-attachments') ? 'is-active' : '' }}">Attachments</a></li>
            <li><a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}">About</a></li>
          </ul>
          <a href="mailto:arifsetiawanarif3073@gmail.com" class="btn-outline mobile-cta">Hire Me</a>
        </div>

        <div class="light-card light-card--subpage">
          <div class="light-card-bg" aria-hidden="true"></div>
          <div class="subpage-content">
            @yield('content')
          </div>
        </div>

        <footer class="bottom-strip bottom-strip--subpage">
          <span class="bottom-label">CONTACT:</span>
          <a href="mailto:arifsetiawanarif3073@gmail.com" class="pill-outline">arifsetiawanarif3073@gmail.com</a>
          <a href="https://wa.me/6282384996112" target="_blank" rel="noopener noreferrer" class="pill-outline">WhatsApp: 0823 8499 6112</a>
          <div class="bottom-socials">
            <span class="bottom-label">DEVELOPER:</span>
            <a href="https://github.com/arifsetiawan12" target="_blank" rel="noopener noreferrer" class="bottom-social-link">GitHub</a>
            <a href="https://linkedin.com/in/setiawan-arif-577215423" target="_blank" rel="noopener noreferrer" class="bottom-social-link">LinkedIn</a>
          </div>
        </footer>
      </div>
    </section>
  </main>

  <script src="{{ asset('js/portfolio-3d.js') }}"></script>
</body>
</html>
