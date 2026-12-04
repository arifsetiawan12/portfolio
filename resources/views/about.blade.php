@extends('layouts.portfolio-shell')

@section('title', 'About — Arif Setiawan')
@section('description', 'Profil lengkap Arif Setiawan, berasal dari Sawahlunto, Sumatera Barat dan berdomisili di Kota Bogor.')
@section('aria_label', 'Tentang Arif Setiawan')

@section('content')
<div class="stage-grid">
  <div>
    <p class="stage-eyebrow">Profile · S1 Sistem Informasi</p>
    <h1 class="stage-title">
      <span class="stage-title-line stage-title-line--arrow">
        <span>Tentang</span>
        <svg class="stage-arrow" viewBox="0 0 80 14" fill="none" aria-hidden="true">
          <rect x="0" y="5.5" width="70" height="3" fill="currentColor" />
          <polygon points="69,1 80,7 69,13" fill="currentColor" />
        </svg>
      </span>
      <span class="stage-title-line">Arif Setiawan</span>
    </h1>
    <p class="stage-desc">
      Saya lulusan <strong>S1 Sistem Informasi Universitas Jayanusa</strong> di <strong>Kota Padang</strong>, berasal dari <strong>Sawahlunto, Sumatera Barat</strong>, dan saat ini berdomisili di <strong>Kota Bogor</strong>. Saya berfokus membangun aplikasi web menggunakan <strong>PHP, Laravel, dan MySQL</strong>, serta memiliki pengalaman magang selama <strong>3 bulan di bidang IT dan administrasi</strong>.
    </p>
    <div class="hero-actions" style="margin-top:22px;display:flex;align-items:center;gap:24px;flex-wrap:wrap;">
      <a href="{{ asset('assets/cv/CV_Arif_Setiawan.pdf') }}" class="btn-primary" style="min-width:140px;height:42px;padding:0 22px;border-radius:12px;font-size:14px;" download="CV_Arif_Setiawan.pdf">Download CV</a>
      <a href="mailto:arifsetiawanarif3073@gmail.com" class="link-secondary" style="font-size:14.5px;font-weight:600;">Hubungi via Email →</a>
    </div>
  </div>

  <div class="about-id-stage">
    <canvas id="about-3d-canvas" class="about-3d-backdrop" aria-hidden="true"></canvas>
    <article class="id-card-3d" data-flip-card data-tilt-3d data-tilt-max="12">
      <div class="id-face">
        <div class="tilt-glare" aria-hidden="true"></div>
        <div class="id-avatar-ring depth-35">
          <img src="{{ asset('assets/img/avatar.png') }}" alt="Foto Arif Setiawan" width="84" height="84">
        </div>
        <h2 class="id-name depth-20">Arif Setiawan</h2>
        <p class="id-role depth-10">IT Development</p>
        <span class="id-badge depth-20">Kota Bogor</span>
        <button type="button" class="flip-btn flip-btn--light depth-35" style="margin-top:6px;" data-flip-trigger>Balik Kartu Kontak ↻</button>
      </div>

      <div class="id-face id-face--back">
        <div>
          <span class="id-badge">Open to Work</span>
          <h2 class="id-name" style="margin-top:10px;">Terhubung Dengan Saya</h2>
        </div>
        <div class="id-contact-list">
          <a href="mailto:arifsetiawanarif3073@gmail.com" class="id-contact-link">✉ arifsetiawanarif3073@gmail.com</a>
          <a href="https://wa.me/6282384996112" target="_blank" rel="noopener noreferrer" class="id-contact-link">WhatsApp: 0823 8499 6112</a>
          <a href="https://github.com/arifsetiawan12" target="_blank" rel="noopener noreferrer" class="id-contact-link">⌘ github.com/arifsetiawan12</a>
          <a href="https://linkedin.com/in/setiawan-arif-577215423" target="_blank" rel="noopener noreferrer" class="id-contact-link">in linkedin.com/in/setiawan-arif-577215423</a>
        </div>
        <button type="button" class="flip-btn flip-btn--light" data-flip-trigger>Lihat Profil ↺</button>
      </div>
    </article>
  </div>
</div>

<div class="about-pillars scene-3d">
  <div class="pillar-card-3d" data-tilt-3d data-tilt-max="10">
    <div class="tilt-glare" aria-hidden="true"></div>
    <span class="pillar-value depth-20">S1</span>
    <span class="pillar-label depth-10">Sistem Informasi</span>
  </div>
  <div class="pillar-card-3d" data-tilt-3d data-tilt-max="10">
    <div class="tilt-glare" aria-hidden="true"></div>
    <span class="pillar-value depth-20">3 Bulan</span>
    <span class="pillar-label depth-10">Pengalaman Magang IT</span>
  </div>
  <div class="pillar-card-3d" data-tilt-3d data-tilt-max="10">
    <div class="tilt-glare" aria-hidden="true"></div>
    <span class="pillar-value depth-20">PHP / Laravel</span>
    <span class="pillar-label depth-10">Stack Pengembangan Utama</span>
  </div>
  <div class="pillar-card-3d" data-tilt-3d data-tilt-max="10">
    <div class="tilt-glare" aria-hidden="true"></div>
    <span class="pillar-value depth-20">Open</span>
    <span class="pillar-label depth-10">Siap Kerja &amp; Kolaborasi</span>
  </div>
</div>

<div class="timeline-grid-3d scene-3d">
  <article class="timeline-card-3d" data-tilt-3d data-tilt-max="8">
    <div class="tilt-glare" aria-hidden="true"></div>
    <span class="timeline-badge depth-20">PENDIDIKAN</span>
    <h2 class="timeline-title depth-35">S1 Sistem Informasi</h2>
    <p class="timeline-meta depth-10">Universitas Jayanusa · Kota Padang</p>
    <p class="timeline-desc depth-10">
      Menempuh pendidikan Sarjana Sistem Informasi dengan bekal pengembangan aplikasi web dan pengelolaan basis data.
    </p>
  </article>

  <article class="timeline-card-3d" data-tilt-3d data-tilt-max="8">
    <div class="tilt-glare" aria-hidden="true"></div>
    <span class="timeline-badge depth-20">PENGALAMAN</span>
    <h2 class="timeline-title depth-35">Staf Magang – IT &amp; Administrasi</h2>
    <p class="timeline-meta depth-10">UPTD Taman Budaya Sumatera Barat · 3 Bulan</p>
    <p class="timeline-desc depth-10">
      Mendukung sistem web dan pengelolaan data administrasi, melakukan penyiapan serta pemecahan masalah PC, membantu dukungan digital untuk kegiatan, dan berkoordinasi dengan tim.
    </p>
  </article>
</div>
@endsection
