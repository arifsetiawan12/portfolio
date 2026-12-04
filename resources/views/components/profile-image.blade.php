@props(['size' => 'large', 'class' => ''])

@php
    $sizes = [
        'small' => 'w-20 h-20',
        'medium' => 'w-32 h-32',
        'large' => 'w-64 h-64',
        'xl' => 'w-96 h-96',
        'full' => 'w-full h-full'
    ];
    $sizeClass = $sizes[$size] ?? $sizes['large'];
@endphp

<div class="{{ $sizeClass }} {{ $class }} relative group">
    <div class="absolute inset-0 bg-gradient-to-br from-[#0077B6] to-[#023E8A] rounded-2xl opacity-20 blur-xl group-hover:opacity-30 transition-opacity"></div>
    <div class="relative {{ $sizeClass }} rounded-2xl overflow-hidden border-4 border-[#0077B6] shadow-2xl">
        <img src="{{ asset('images/profile/arif-setiawan.jpg') }}" 
             alt="Arif Setiawan, S.Kom" 
             class="w-full h-full object-cover"
             style="background: linear-gradient(135deg, #1a1a1a 0%, #0077B6 100%);">
    </div>
    <div class="absolute inset-0 rounded-2xl bg-gradient-to-t from-[#0077B6]/20 to-transparent pointer-events-none"></div>
</div>
