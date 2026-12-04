@extends('layouts.portfolio-shell')

@section('title', 'Certificates — Arif Setiawan')
@section('description', 'Sertifikat dan pencapaian profesional Arif Setiawan.')
@section('aria_label', 'Sertifikat Arif Setiawan')

@section('content')
<div class="stage-grid">
  <div>
    <p class="stage-eyebrow">Certification · Professional Achievements</p>
    <h1 class="stage-title">
      <span class="stage-title-line stage-title-line--arrow">
        <span>Certificates</span>
        <svg class="stage-arrow" viewBox="0 0 80 14" fill="none" aria-hidden="true">
          <rect x="0" y="5.5" width="70" height="3" fill="currentColor" />
          <polygon points="69,1 80,7 69,13" fill="currentColor" />
        </svg>
      </span>
      <span class="stage-title-line">Sertifikasi &amp; Pencapaian</span>
    </h1>
    <p class="stage-desc">
      Koleksi sertifikat, pelatihan, dan pencapaian profesional yang mendukung kompetensi saya sebagai web developer.
    </p>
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
      <div class="iso-screen-card" style="display:grid;place-items:center;min-height:220px;">
        <img
          src="{{ asset('assets/certificates/certificate-badge.jpeg') }}"
          alt=""
          width="180"
          height="180"
          style="width:min(100%, 180px);height:auto;object-fit:contain;"
        >
      </div>
    </div>
  </div>
</div>

<div class="cards-grid-3d scene-3d">
  <article class="skill-card-3d" data-tilt-3d data-tilt-max="10">
    <div class="tilt-glare" aria-hidden="true"></div>
    <div class="skill-card-top depth-20">
      <span class="skill-cube-badge">
        <img src="{{ asset('assets/certificates/oracle-java-fundamentals.jpeg') }}" alt="Oracle Certified Foundations Associate Java" class="skill-logo-img" width="46" height="46">
      </span>
      <span class="skill-level-pill">Oracle Academy</span>
    </div>
    <h2 class="skill-card-title depth-35">Java Fundamentals</h2>
    <p class="skill-card-desc depth-10">Penghargaan penyelesaian kursus Oracle Academy untuk ARIF SETIAWAN.</p>
    <div class="skill-meter depth-20" aria-label="Tanggal penerbitan 21 Juli 2023">
      <div class="skill-meter-fill" style="width:100%"></div>
    </div>
    <p class="project-summary" style="margin-top:14px;">Diterbitkan 21 Juli 2023</p>
    <a href="{{ asset('assets/certificates/Oracle-Java-Fundamentals.pdf') }}" target="_blank" rel="noopener noreferrer" class="filter-pill" style="display:inline-flex;margin-top:10px;text-decoration:none;">Lihat Sertifikat &#8599;</a>
  </article>

  <article class="skill-card-3d" data-tilt-3d data-tilt-max="10">
    <div class="tilt-glare" aria-hidden="true"></div>
    <div class="skill-card-top depth-20">
      <span class="skill-cube-badge">
        <img src="{{ asset('assets/certificates/oracle-java-programming.jpeg') }}" alt="Logo Oracle Academy untuk sertifikat Java Programming" class="skill-logo-img" width="46" height="46">
      </span>
      <span class="skill-level-pill">Oracle Academy</span>
    </div>
    <h2 class="skill-card-title depth-35">Java Programming</h2>
    <p class="skill-card-desc depth-10">Award of Course Completion Oracle Academy untuk penyelesaian seluruh coursework.</p>
    <div class="skill-meter depth-20" aria-label="Tanggal penerbitan 1 Februari 2024">
      <div class="skill-meter-fill" style="width:100%"></div>
    </div>
    <p class="project-summary" style="margin-top:14px;">Diterbitkan 1 Februari 2024</p>
    <a href="{{ asset('assets/certificates/Oracle-Java-Programming.pdf') }}" target="_blank" rel="noopener noreferrer" class="filter-pill" style="display:inline-flex;margin-top:10px;text-decoration:none;">Lihat Sertifikat &#8599;</a>
  </article>
</div>
@endsection
