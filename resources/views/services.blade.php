@extends('layouts.app')
@section('title', 'Layanan')
@section('content')
<h1 class="page-title">Apa yang saya kerjakan</h1>
<p class="page-sub">Desain hebat membangun brand yang hebat.</p>
<div class="grid">
    @foreach ([['fa-pen-nib','Desain UI','Tampilan antarmuka yang bersih dan mudah dipakai.'],['fa-code','Pengembangan Web','Website dinamis dengan Laravel.'],['fa-mobile-screen','Web Responsif','Nyaman dibuka di HP maupun desktop.'],['fa-database','Database & API','Struktur data rapi dan aman.']] as [$ic,$t,$d])
        <div class="glass card" style="text-align:center">
            <i class="fa-solid {{ $ic }}" style="font-size:2.2rem;margin-bottom:14px"></i>
            <h3>{{ $t }}</h3><p>{{ $d }}</p>
        </div>
    @endforeach
</div>
@endsection
