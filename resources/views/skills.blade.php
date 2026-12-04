@extends('layouts.portfolio-shell')

@section('title', 'Skills — Arif Setiawan')
@section('description', 'Keahlian teknis Arif Setiawan: PHP, Java, React, Laravel, Docker, MySQL, GitHub, REST API & JSON, dan Tailwind CSS.')
@section('aria_label', 'Keahlian Teknis Arif Setiawan')

@section('content')
@php
  $skills = [
    [
      'slug' => 'php',
      'logo' => 'assets/img/skills/php.png',
      'name' => 'PHP',
      'level' => 90,
      'cat' => 'backend',
      'desc' => 'Pengembangan aplikasi web server-side, OOP, autentikasi, pemrosesan form, dan integrasi database.',
    ],
    [
      'slug' => 'java',
      'logo' => 'assets/img/skills/java.png',
      'name' => 'Java',
      'level' => 80,
      'cat' => 'backend',
      'desc' => 'Pemrograman berorientasi objek (OOP), struktur data, logika backend, serta pengembangan aplikasi.',
    ],
    [
      'slug' => 'react',
      'logo' => 'assets/img/skills/react.png',
      'name' => 'React / React Native',
      'level' => 82,
      'cat' => 'frontend',
      'desc' => 'Membangun antarmuka komponen interaktif untuk aplikasi web dan mobile modern berbasis JavaScript.',
    ],
    [
      'slug' => 'laravel',
      'logo' => 'assets/img/skills/laravel.png',
      'name' => 'Laravel',
      'level' => 90,
      'cat' => 'backend',
      'desc' => 'Arsitektur MVC, Eloquent ORM, Blade templating, Migration, Middleware, dan sistem web terstruktur.',
    ],
    [
      'slug' => 'docker',
      'logo' => 'assets/img/skills/docker.png',
      'name' => 'Docker',
      'level' => 76,
      'cat' => 'tools',
      'desc' => 'Containerization environment pengembangan dan deployment aplikasi agar konsisten di berbagai mesin.',
    ],
    [
      'slug' => 'mysql',
      'logo' => 'assets/img/skills/mysql.jpg',
      'name' => 'MySQL',
      'level' => 86,
      'cat' => 'backend',
      'desc' => 'Perancangan skema database relasional, normalisasi tabel, query kompleks, dan integritas data.',
    ],
    [
      'slug' => 'github',
      'logo' => 'assets/img/skills/github.png',
      'name' => 'GitHub',
      'level' => 82,
      'cat' => 'tools',
      'desc' => 'Version control dengan Git, pengelolaan repository, branching workflow, dan kolaborasi tim.',
    ],
    [
      'slug' => 'rest-api',
      'logo' => 'assets/img/skills/rest-api.jpg',
      'name' => 'REST API & JSON',
      'level' => 84,
      'cat' => 'backend tools',
      'desc' => 'Perancangan endpoint RESTful, pertukaran data JSON, autentikasi token, dan integrasi client-server.',
    ],
    [
      'slug' => 'tailwind',
      'logo' => 'assets/img/skills/tailwind.jpg',
      'name' => 'Tailwind CSS',
      'level' => 85,
      'cat' => 'frontend',
      'desc' => 'Pembuatan UI modern dan responsif secara cepat dengan utility-first CSS yang konsisten.',
    ],
  ];
@endphp

<div class="stage-grid">
  <div>
    <p class="stage-eyebrow">Tech Stack · 9 Keahlian Utama</p>
    <h1 class="stage-title">
      <span class="stage-title-line stage-title-line--arrow">
        <span>Keahlian</span>
        <svg class="stage-arrow" viewBox="0 0 80 14" fill="none" aria-hidden="true">
          <rect x="0" y="5.5" width="70" height="3" fill="currentColor" />
          <polygon points="69,1 80,7 69,13" fill="currentColor" />
        </svg>
      </span>
      <span class="stage-title-line">Utama &amp; Tools</span>
    </h1>
    <p class="stage-desc">
      Teknologi yang saya gunakan dalam membangun aplikasi web, mobile, dan API. Putar bola 3D di sebelah kanan dan klik node teknologi untuk menyorot kartunya.
    </p>

    <div class="filter-bar" data-filter-group=".skill-card-3d" role="group" aria-label="Filter kategori keahlian">
      <button type="button" class="filter-pill is-active" data-filter="all">Semua (9)</button>
      <button type="button" class="filter-pill" data-filter="backend">Backend &amp; DB</button>
      <button type="button" class="filter-pill" data-filter="frontend">Frontend &amp; UI</button>
      <button type="button" class="filter-pill" data-filter="tools">Tools &amp; API</button>
    </div>
  </div>

  <div class="orb-stage" aria-label="Visualisasi 3D interaktif tech stack">
    <div class="orb-ring-deco" aria-hidden="true"></div>
    <canvas id="skills-3d-canvas" class="canvas-3d"></canvas>
    <span class="orb-caption">Drag untuk putar 3D · Klik node</span>
  </div>
</div>

<div class="cards-grid-3d scene-3d">
  @foreach($skills as $skill)
    <article
      class="skill-card-3d"
      data-tilt-3d
      data-tilt-max="10"
      data-skill="{{ $skill['slug'] }}"
      data-category="{{ $skill['cat'] }}"
    >
      <div class="tilt-glare" aria-hidden="true"></div>
      <div class="skill-card-top depth-20">
        <span class="skill-cube-badge">
          <img
            src="{{ asset($skill['logo']) }}"
            alt="Logo {{ $skill['name'] }}"
            class="skill-logo-img"
            width="46"
            height="46"
          >
        </span>
      </div>
      <h2 class="skill-card-title depth-35">{{ $skill['name'] }}</h2>
      <p class="skill-card-desc depth-10">{{ $skill['desc'] }}</p>
      <div class="skill-meter depth-20" aria-label="Tingkat kemahiran {{ $skill['level'] }}%">
        <div class="skill-meter-fill" style="width: {{ $skill['level'] }}%"></div>
      </div>
    </article>
  @endforeach
</div>
@endsection
