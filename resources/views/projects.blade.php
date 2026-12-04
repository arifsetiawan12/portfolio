@extends('layouts.portfolio-shell')

@section('title', 'Projects — Arif Setiawan')
@section('description', 'Kumpulan 5 proyek nyata Arif Setiawan: Arsip Digital Kejaksaan Negeri Kota Sawahlunto, Corndog Website, Tiket Wahana Mobile, Tiket Konser Mobile, dan Rental Mobil Website.')
@section('aria_label', 'Proyek Portfolio Arif Setiawan')

@section('content')
@php
  $projects = [
    [
      'num' => '01',
      'title' => 'Arsip Digital Kejaksaan Negeri Kota Sawahlunto',
      'cat' => 'web',
      'type' => 'web',
      'catLabel' => 'Sistem Informasi · Web',
      'image' => 'assets/img/projects/arsip-kejari.jpg',
      'summary' => 'Sistem informasi kearsipan digital untuk mengelola, menelusuri, dan mengamankan dokumen perkara serta administrasi secara cepat dan terstruktur.',
      'tags' => ['PHP', 'Laravel', 'MySQL', 'Kearsipan'],
      'points' => [
        'Pencarian cepat berdasarkan nomor perkara atau nama dokumen.',
        'Klasifikasi kategori arsip (Pidum, Pidsus, Intelijen, Umum).',
        'Statistik total arsip, arsip bulanan, dan panel dokumen terbaru.',
      ],
      'repo' => 'https://github.com/arifsetiawan12',
    ],
    [
      'num' => '02',
      'title' => 'Corndog Website',
      'cat' => 'web',
      'type' => 'web',
      'catLabel' => 'Website Kuliner · Web',
      'image' => 'assets/img/projects/corndog-web.jpg',
      'summary' => 'Website pemesanan dan katalog produk CornDogKu yang menampilkan menu Original, Mozzarella, dan Jumbo Spicy lengkap dengan alur pesan langsung.',
      'tags' => ['HTML5', 'CSS3', 'JavaScript', 'Web UI'],
      'points' => [
        'Halaman landing ceria dengan hierarki menu dan harga yang jelas.',
        'Katalog varian produk unggulan (Original, Mozzarella, Jumbo Spicy).',
        'Tombol aksi pemesanan cepat dan navigasi lokasi/promo.',
      ],
      'repo' => 'https://github.com/arifsetiawan12',
    ],
    [
      'num' => '03',
      'title' => 'Aplikasi Mobile Pemesanan Tiket Wahana',
      'cat' => 'mobile',
      'type' => 'mobile',
      'catLabel' => 'Mobile App UI',
      'image' => 'assets/img/projects/tiket-wahana-mobile.jpg',
      'summary' => 'Aplikasi mobile untuk pencarian wahana, promo tiket terusan, pemilihan kategori (Air, Ekstrem, Keluarga), dan pemesanan tiket masuk.',
      'tags' => ['Mobile UI', 'Ticketing', 'E-Ticket', 'UX Flow'],
      'points' => [
        'Pencarian wahana & filter kategori Air, Ekstrem, dan Keluarga.',
        'Kartu promo tiket terusan semua wahana dengan harga transparan.',
        'Daftar wahana populer beserta rating pengunjung dan tarif tiket.',
      ],
      'repo' => 'https://github.com/arifsetiawan12',
    ],
    [
      'num' => '04',
      'title' => 'Aplikasi Mobile Pemesanan Tiket Konser',
      'cat' => 'mobile',
      'type' => 'mobile',
      'catLabel' => 'Mobile App UI',
      'image' => 'assets/img/projects/tiket-konser-mobile.jpg',
      'summary' => 'Aplikasi mobile pemesanan tiket festival musik & konser dengan tampilan tiket digital interaktif, status kuota terjual, dan jadwal konser terdekat.',
      'tags' => ['Mobile UI', 'Event Ticket', 'Dark Mode', 'UX'],
      'points' => [
        'Kartu tiket festival 3D modern dengan indikator persentase terjual.',
        'Daftar konser terdekat lintas kota (Sawahlunto, Padang, Bukittinggi).',
        'Navigasi bawah untuk Beranda, Tiket, Favorit, dan Profil pengguna.',
      ],
      'repo' => 'https://github.com/arifsetiawan12',
    ],
    [
      'num' => '05',
      'title' => 'Rental Mobil Website',
      'cat' => 'web',
      'type' => 'web',
      'catLabel' => 'Website Booking · Web',
      'image' => 'assets/img/projects/rental-mobil-web.jpg',
      'summary' => 'Platform web RentalGo untuk penyewaan mobil dengan form pencarian tanggal ambil/kembali, lokasi jemput, dan daftar armada beserta tarif harian.',
      'tags' => ['PHP', 'Laravel', 'MySQL', 'Booking'],
      'points' => [
        'Form pencarian cepat berdasarkan lokasi jemput, tanggal, dan tipe mobil.',
        'Etalase armada (Daihatsu Xenia, Honda Brio) lengkap dengan spesifikasi.',
        'Opsi sewa dengan atau tanpa sopir dengan harga harian transparan.',
      ],
      'repo' => 'https://github.com/arifsetiawan12',
    ],
  ];
@endphp

<div class="stage-grid">
  <div>
    <p class="stage-eyebrow">Portfolio Karya · 5 Proyek Nyata</p>
    <h1 class="stage-title">
      <span class="stage-title-line stage-title-line--arrow">
        <span>Proyek</span>
        <svg class="stage-arrow" viewBox="0 0 80 14" fill="none" aria-hidden="true">
          <rect x="0" y="5.5" width="70" height="3" fill="currentColor" />
          <polygon points="69,1 80,7 69,13" fill="currentColor" />
        </svg>
      </span>
      <span class="stage-title-line">Yang Pernah Dibuat</span>
    </h1>
    <p class="stage-desc">
      Menampilkan 5 aplikasi web dan mobile yang pernah saya bangun. Klik tombol <strong>Perbesar</strong> pada gambar untuk melihat tampilan penuh, atau klik kartu untuk membalik detailnya secara 3D.
    </p>

    <div class="filter-bar" data-filter-group=".project-flip-wrap" role="group" aria-label="Filter kategori proyek">
      <button type="button" class="filter-pill is-active" data-filter="all">Semua (5)</button>
      <button type="button" class="filter-pill" data-filter="web">Website (3)</button>
      <button type="button" class="filter-pill" data-filter="mobile">Aplikasi Mobile (2)</button>
    </div>
  </div>

  <div class="iso-stage scene-3d" aria-hidden="true">
    <div class="iso-device" data-tilt-3d data-tilt-max="14" data-tilt-base-rx="12" data-tilt-base-ry="-14">
      <div class="tilt-glare"></div>
      <div class="iso-float-ring"></div>
      <div class="iso-topbar">
        <span class="iso-dot"></span>
        <span class="iso-dot"></span>
        <span class="iso-dot"></span>
      </div>
      <div class="iso-screen-card">
        <img
          src="{{ asset('assets/img/projects/arsip-kejari.jpg') }}"
          alt="Preview Arsip Digital Kejaksaan Negeri Kota Sawahlunto"
          class="iso-screen-img"
        >
      </div>
      <div class="iso-float-chip">5 Real Projects · Web &amp; Mobile</div>
    </div>
  </div>
</div>

<div class="cards-grid-3d">
  @foreach($projects as $project)
    <div class="project-flip-wrap" data-category="{{ $project['cat'] }}">
      <article class="project-card-3d" data-flip-card data-tilt-3d data-tilt-max="7">
        <div class="project-face project-face--front">
          <div class="tilt-glare" aria-hidden="true"></div>
          <div class="project-preview-3d {{ $project['type'] === 'mobile' ? 'project-preview-3d--mobile' : '' }} depth-20">
            <span class="project-cat-badge">{{ $project['num'] }} · {{ $project['catLabel'] }}</span>
            @if($project['type'] === 'mobile')
              <div class="project-phone-frame">
                <img
                  src="{{ asset($project['image']) }}"
                  alt="Screenshot {{ $project['title'] }}"
                  class="project-preview-img"
                >
              </div>
            @else
              <img
                src="{{ asset($project['image']) }}"
                alt="Screenshot {{ $project['title'] }}"
                class="project-preview-img"
              >
            @endif
            <button
              type="button"
              class="project-zoom-btn"
              data-zoom-src="{{ asset($project['image']) }}"
              data-zoom-title="{{ $project['title'] }}"
              aria-label="Perbesar gambar {{ $project['title'] }}"
            >Perbesar ⤢</button>
          </div>

          <h2 class="project-title depth-35">{{ $project['title'] }}</h2>
          <p class="project-summary depth-10">{{ $project['summary'] }}</p>

          <div class="project-tags depth-20">
            @foreach($project['tags'] as $tag)
              <span class="project-tag">{{ $tag }}</span>
            @endforeach
          </div>

          <div class="project-footer-row depth-20">
            <span style="font-size:11.5px;font-weight:600;color:#4a4a4a;">Klik kartu</span>
            <button type="button" class="flip-btn" data-flip-trigger>Detail 3D ↻</button>
          </div>
        </div>

        <div class="project-face project-face--back">
          <span class="project-cat-badge" style="position:static;align-self:flex-start;">{{ $project['num'] }} · Fitur Utama</span>
          <h2 class="project-title" style="color:#fff;">{{ $project['title'] }}</h2>
          <ul class="project-back-list">
            @foreach($project['points'] as $point)
              <li>{{ $point }}</li>
            @endforeach
          </ul>
          <div class="project-back-actions">
            <button
              type="button"
              class="flip-btn"
              style="background:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.28);"
              data-zoom-src="{{ asset($project['image']) }}"
              data-zoom-title="{{ $project['title'] }}"
            >Lihat Gambar ⤢</button>
            <button type="button" class="flip-btn flip-btn--light" data-flip-trigger>Kembali ↺</button>
          </div>
        </div>
      </article>
    </div>
  @endforeach
</div>

<div class="project-lightbox" id="project-lightbox" role="dialog" aria-modal="true" aria-labelledby="lightbox-title" hidden>
  <div class="project-lightbox-dialog">
    <div class="project-lightbox-header">
      <h2 class="project-lightbox-title" id="lightbox-title">Preview Proyek</h2>
      <button type="button" class="project-lightbox-close" id="lightbox-close">Tutup ✕</button>
    </div>
    <img src="" alt="" class="project-lightbox-img" id="lightbox-img">
  </div>
</div>
@endsection
