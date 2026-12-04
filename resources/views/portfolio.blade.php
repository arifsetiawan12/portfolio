@extends('layouts.app')
@section('title', 'Portofolio')
@section('content')
<h1 class="page-title">Portofolio</h1>
<p class="page-sub">Beberapa proyek yang pernah saya kerjakan.</p>
<div class="grid">
    @foreach ([['Website Toko Online','Laravel'],['Company Profile','Blade + Tailwind'],['Sistem Absensi','Laravel + MySQL'],['Landing Page','HTML + CSS'],['Aplikasi Kasir','Laravel'],['Blog Pribadi','Laravel']] as [$judul,$tech])
        <article class="glass card">
            <div class="thumb"><i class="fa-regular fa-image"></i></div>
            <h3>{{ $judul }}</h3>
            <p>Deskripsi singkat proyek. Ganti dengan penjelasanmu.</p>
            <span class="tag">{{ $tech }}</span>
        </article>
    @endforeach
</div>
@endsection
