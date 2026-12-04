@extends('layouts.app')
@section('title', 'Kontak')
@section('content')
<h1 class="page-title">Mari bekerja sama</h1>
<p class="page-sub">Desain hebat membangun brand yang hebat. Yuk buat sesuatu yang luar biasa!</p>
<div class="contact-grid">
    <div class="glass contact-list">
        <div><i class="fa-regular fa-user"></i><span>Arif Setiawan</span></div>
        <div>
            <i class="fa-brands fa-whatsapp"></i>
            <a class="contact-whatsapp" href="https://wa.me/6282384996112" target="_blank" rel="noopener noreferrer">
                WhatsApp: 0823 8499 6112
            </a>
        </div>
        <div><i class="fa-solid fa-envelope"></i><a href="mailto:arifsetiawanarif3073@gmail.com">arifsetiawanarif3073@gmail.com</a></div>
        <div><i class="fa-solid fa-location-dot"></i><span>Kota Bogor</span></div>
    </div>
    <form class="glass form" method="POST" action="#">
        @csrf
        <input type="text" name="nama" placeholder="Nama lengkap" required>
        <input type="email" name="email" placeholder="Email" required>
        <textarea name="pesan" rows="5" placeholder="Tulis pesanmu" required></textarea>
        <button class="btn" type="submit">Kirim pesan</button>
    </form>
</div>
@endsection
