@extends('layouts.portfolio-shell')

@section('title', 'Attachments — Arif Setiawan')
@section('description', 'Ringkasan pengalaman magang Arif Setiawan dan dokumen CV untuk diunduh.')
@section('aria_label', 'Attachments Arif Setiawan')

@section('content')
<div class="stage-grid">
  <div>
    <p class="stage-eyebrow">Career Documents · Internship</p>
    <h1 class="stage-title">
      <span class="stage-title-line stage-title-line--arrow">
        <span>Attachments</span>
        <svg class="stage-arrow" viewBox="0 0 80 14" fill="none" aria-hidden="true">
          <rect x="0" y="5.5" width="70" height="3" fill="currentColor" />
          <polygon points="69,1 80,7 69,13" fill="currentColor" />
        </svg>
      </span>
    </h1>
    <p class="stage-desc">
      Ringkasan pengalaman magang dan CV sebagai dokumen pendukung untuk keperluan kerja.
    </p>
    <a href="{{ asset('assets/cv/CV_Arif_Setiawan.pdf') }}" class="btn-primary" download="CV_Arif_Setiawan.pdf">Download CV</a>
  </div>

  <div class="iso-stage scene-3d" aria-hidden="true">
    <div class="iso-device" data-tilt-3d data-tilt-max="12">
      <div class="tilt-glare"></div>
      <div class="iso-float-ring"></div>
      <div class="iso-topbar">
        <span class="iso-dot"></span>
        <span class="iso-dot"></span>
        <span class="iso-dot"></span>
      </div>
      <div class="iso-screen-card" style="display:grid;place-items:center;min-height:220px;">
        <span class="pillar-value">IT &amp; Administrasi</span>
      </div>
    </div>
  </div>
</div>

<div class="cards-grid-3d scene-3d">
  <article class="skill-card-3d" data-tilt-3d data-tilt-max="10">
    <div class="tilt-glare" aria-hidden="true"></div>
    <div class="skill-card-top depth-20">
      <span class="skill-level-pill">3 Bulan</span>
      <span class="skill-level-pill">Pengalaman Magang</span>
    </div>
    <h2 class="skill-card-title depth-35">Staf Magang – IT &amp; Administrasi</h2>
    <p class="skill-card-desc depth-10">UPTD Taman Budaya Sumatera Barat</p>
    <p class="project-summary" style="margin-top:14px;">
      Merancang dan mengembangkan sistem berbasis web, mengelola data administrasi, menyiapkan serta melakukan troubleshooting dasar PC, dan membantu dukungan digital untuk kegiatan instansi.
    </p>
  </article>

  <article class="skill-card-3d" data-tilt-3d data-tilt-max="10">
    <div class="tilt-glare" aria-hidden="true"></div>
    <div class="skill-card-top depth-20">
      <span class="skill-level-pill">Dokumen Pendukung</span>
    </div>
    <h2 class="skill-card-title depth-35">Curriculum Vitae</h2>
    <p class="skill-card-desc depth-10">CV berisi profil, pendidikan, keahlian, pengalaman magang, serta sertifikasi.</p>
    <a href="{{ asset('assets/cv/CV_Arif_Setiawan.pdf') }}" target="_blank" rel="noopener noreferrer" class="filter-pill" style="display:inline-flex;margin-top:14px;text-decoration:none;">Buka CV &#8599;</a>
  </article>
</div>

<section aria-labelledby="internship-gallery-title" style="margin-top:42px;">
  <p class="stage-eyebrow">Internship Gallery</p>
  <h2 id="internship-gallery-title" class="stage-title" style="font-size:clamp(28px, 4vw, 42px);">
    Dokumentasi Magang
  </h2>

  <div class="cards-grid-3d scene-3d">
    <article class="skill-card-3d" data-tilt-3d data-tilt-max="8">
      <div class="tilt-glare" aria-hidden="true"></div>
      <img
        src="{{ asset('assets/experience/internship-at-taman-budaya.jpeg') }}"
        alt="Arif Setiawan di area UPTD Taman Budaya Sumatera Barat"
        loading="lazy"
        style="display:block;width:100%;aspect-ratio:3/4;object-fit:cover;border-radius:14px;"
      >
      <h3 class="skill-card-title depth-35" style="margin-top:18px;">UPTD Taman Budaya</h3>
      <p class="skill-card-desc depth-10">Dokumentasi di lingkungan tempat magang.</p>
    </article>

    <article class="skill-card-3d" data-tilt-3d data-tilt-max="8">
      <div class="tilt-glare" aria-hidden="true"></div>
      <img
        src="{{ asset('assets/experience/internship-with-team.jpeg') }}"
        alt="Arif Setiawan bersama staf UPTD Taman Budaya Sumatera Barat"
        loading="lazy"
        style="display:block;width:100%;aspect-ratio:3/4;object-fit:cover;border-radius:14px;"
      >
      <h3 class="skill-card-title depth-35" style="margin-top:18px;">Bersama Tim</h3>
      <p class="skill-card-desc depth-10">Dokumentasi bersama staf UPTD Taman Budaya Sumatera Barat.</p>
    </article>

    <article class="skill-card-3d" data-tilt-3d data-tilt-max="8">
      <div class="tilt-glare" aria-hidden="true"></div>
      <img
        src="{{ asset('assets/experience/internship-office-operations.jpeg') }}"
        alt="Arif Setiawan membantu kegiatan operasional kantor"
        loading="lazy"
        style="display:block;width:100%;aspect-ratio:3/4;object-fit:cover;border-radius:14px;"
      >
      <h3 class="skill-card-title depth-35" style="margin-top:18px;">Dukungan Operasional</h3>
      <p class="skill-card-desc depth-10">Dokumentasi kegiatan dan dukungan operasional kantor.</p>
    </article>
  </div>
</section>
@endsection
