<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portfolio') | {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
    @stack('styles')
</head>
<body>
    <button class="menu-toggle" id="menuToggle" aria-label="Buka menu"><i class="fa-solid fa-bars"></i></button>
    <div class="backdrop" id="backdrop"></div>

    @include('partials.sidebar')

    <main class="main">
        @yield('content')
    </main>

    <script>
        const sb = document.getElementById('sidebar'), bd = document.getElementById('backdrop');
        function toggleMenu(){ sb.classList.toggle('open'); bd.classList.toggle('show'); }
        document.getElementById('menuToggle').addEventListener('click', toggleMenu);
        bd.addEventListener('click', toggleMenu);
    </script>
    @stack('scripts')
</body>
</html>
