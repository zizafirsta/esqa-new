<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin') · ESQA Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin">
<header class="site-header">
    <div class="container header-row admin-header">
        <a href="{{ route('admin.dashboard') }}" class="logo">ESQA<span>Admin</span></a>
        <div class="admin-actions">
            <a href="{{ route('home') }}" class="btn btn-ghost" target="_blank" rel="noopener">Lihat Toko</a>
            @if (session('is_admin'))
                <form action="{{ route('admin.logout') }}" method="POST">@csrf<button class="btn btn-outline" type="submit">Keluar</button></form>
            @endif
        </div>
    </div>
</header>
<main id="konten" class="site-main">
    @include('partials.flash')
    @yield('content')
</main>
</body>
</html>
