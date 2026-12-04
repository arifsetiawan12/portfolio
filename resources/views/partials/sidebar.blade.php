@php
    $menus = [
        ['route' => 'home',       'label' => 'Beranda',    'icon' => 'fa-house'],
        ['route' => 'about',      'label' => 'Tentang',    'icon' => 'fa-user'],
        ['route' => 'portfolio',  'label' => 'Portofolio', 'icon' => 'fa-briefcase'],
        ['route' => 'certificates','label' => 'Sertifikat', 'icon' => 'fa-award'],
        ['route' => 'services',   'label' => 'Layanan',    'icon' => 'fa-gears'],
        ['route' => 'skills',     'label' => 'Keahlian',   'icon' => 'fa-code'],
        ['route' => 'experience', 'label' => 'Pengalaman', 'icon' => 'fa-clock-rotate-left'],
        ['route' => 'education',  'label' => 'Pendidikan', 'icon' => 'fa-graduation-cap'],
        ['route' => 'contact',    'label' => 'Kontak',     'icon' => 'fa-envelope'],
    ];
@endphp
<aside class="sidebar" id="sidebar">
    <div class="brand">{{ config('app.name') }}</div>
    <nav>
        @foreach ($menus as $m)
            <a href="{{ route($m['route']) }}" class="{{ request()->routeIs($m['route']) ? 'active' : '' }}">
                <i class="fa-solid {{ $m['icon'] }}"></i><span>{{ $m['label'] }}</span>
            </a>
        @endforeach
    </nav>
</aside>
