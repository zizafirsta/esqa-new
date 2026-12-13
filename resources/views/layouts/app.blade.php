<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'ESQA Cosmetics – temukan shade yang cocok dan belanja kosmetik dengan yakin.')">
    <title>@yield('title', 'Beranda') · ESQA Cosmetics</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="@yield('body_class')">
<a class="skip-link" href="#konten">Lewati ke konten utama</a>

<div class="announce" role="note">
    Pakai voucher <strong>ESQA10</strong> diskon 10% · Gratis ongkir reguler min. belanja {{ rupiah(config('esqa.free_shipping_min')) }}
</div>

<header class="site-header">
    <div class="container header-row">
        <a href="{{ route('home') }}" class="logo" aria-label="ESQA Cosmetics, ke Beranda">ESQA<span>Cosmetics</span></a>

        <form action="{{ route('shop') }}" method="GET" class="search" role="search">
            <label for="cari" class="sr-only">Cari produk</label>
            <input id="cari" type="search" name="q" value="{{ request('q') }}" list="saran-cari"
                   placeholder="Cari produk, mis. lip matte, foundation…" autocomplete="off">
            <datalist id="saran-cari">
                @foreach ($searchHistory as $h)<option value="{{ $h }}">@endforeach
                <option value="Foundation"><option value="Cushion"><option value="Eyeshadow"><option value="Lip Matte"><option value="Lip Tint">
            </datalist>
            <button type="submit" class="btn btn-primary btn-search">@include('partials.icon', ['name' => 'search', 'size' => 18])<span>Cari</span></button>
        </form>

        <nav class="main-nav" aria-label="Navigasi utama">
            <a href="{{ route('shop') }}" @class(['nav-item', 'active' => request()->routeIs('shop', 'product.*')])>@include('partials.icon', ['name' => 'shop'])<span>Belanja</span></a>
            <a href="{{ route('shade-finder') }}" @class(['nav-item', 'active' => request()->routeIs('shade-finder')])>@include('partials.icon', ['name' => 'palette'])<span>Shade Finder</span></a>
            <a href="{{ route('wishlist') }}" @class(['nav-item', 'active' => request()->routeIs('wishlist')])>@include('partials.icon', ['name' => 'heart'])<span>Wishlist</span>@if($wishlistCount)<b class="badge-count">{{ $wishlistCount }}</b>@endif</a>
            <a href="{{ route('orders') }}" @class(['nav-item', 'active' => request()->routeIs('orders', 'order.*')])>@include('partials.icon', ['name' => 'box'])<span>Pesanan</span></a>
            <a href="{{ route('cart') }}" @class(['nav-item', 'nav-cart', 'active' => request()->routeIs('cart', 'checkout')])>@include('partials.icon', ['name' => 'cart'])<span>Keranjang</span><b class="badge-count" data-cart-count @if(!$cartCount) hidden @endif>{{ $cartCount }}</b></a>
        </nav>
    </div>
    <nav class="cat-nav" aria-label="Kategori">
        <div class="container">
            <a href="{{ route('shop', ['grp' => 'Wajah']) }}">Wajah</a>
            <a href="{{ route('shop', ['grp' => 'Mata']) }}">Mata</a>
            <a href="{{ route('shop', ['grp' => 'Bibir']) }}">Bibir</a>
            <a href="{{ route('shop', ['sort' => 'terbaru']) }}">Produk Baru</a>
            <a href="{{ route('gift-card') }}">E-Gift Card</a>
            <a href="{{ route('faq') }}">Bantuan</a>
        </div>
    </nav>
</header>

<main id="konten" class="site-main">
    @include('partials.flash')
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <p class="logo logo-footer">ESQA<span>Cosmetics</span></p>
            <p class="muted">Kosmetik lokal untuk semua warna kulit Indonesia.</p>
            <p class="dummy-note">Prototipe tugas kuliah. Semua data produk, BPOM, halal, vegan, dan ulasan awal adalah <strong>dummy</strong>.</p>
        </div>
        <div>
            <h2 class="footer-title">Belanja</h2>
            <ul class="footer-links">
                <li><a href="{{ route('shop') }}">Semua Produk</a></li>
                <li><a href="{{ route('shade-finder') }}">Shade Finder</a></li>
                <li><a href="{{ route('orders') }}">Cek Pesanan</a></li>
                <li><a href="{{ route('gift-card') }}">E-Gift Card</a></li>
            </ul>
        </div>
        <div>
            <h2 class="footer-title">Bantuan</h2>
            <ul class="footer-links">
                <li><a href="{{ route('faq') }}">FAQ & Tanya Produk</a></li>
                <li><a href="{{ route('about') }}">Tentang ESQA</a></li>
                <li><a href="{{ route('admin.login') }}">Masuk Admin</a></li>
            </ul>
        </div>
        <div>
            <h2 class="footer-title">Toko & Media Sosial Resmi</h2>
            <ul class="footer-links">
                <li><a href="{{ config('esqa.links.shopee') }}" target="_blank" rel="noopener">Shopee ESQA Official</a></li>
                <li><a href="{{ config('esqa.links.instagram') }}" target="_blank" rel="noopener">Instagram</a></li>
                <li><a href="{{ config('esqa.links.tiktok') }}" target="_blank" rel="noopener">TikTok</a></li>
            </ul>
            <form action="{{ route('newsletter') }}" method="POST" class="newsletter">
                @csrf
                <label for="newsletter-email" class="footer-title">Info promo via email</label>
                <div class="inline-field">
                    <input id="newsletter-email" type="email" name="email" placeholder="nama@email.com" required value="{{ old('email') && $errors->newsletter->any() ? old('email') : '' }}">
                    <button class="btn btn-primary" type="submit">Daftar</button>
                </div>
                @error('email', 'newsletter')<p class="field-error">{{ $message }}</p>@enderror
            </form>
        </div>
    </div>
    <p class="container copyright">© {{ date('Y') }} ESQA Cosmetics – prototipe UX (bukan situs resmi).</p>
</footer>

@unless (request()->routeIs('cart', 'checkout'))
    {{-- FR-HELP-01: tidak tampil di keranjang & checkout. Posisi kiri-bawah agar tidak menutupi harga (US-05). --}}
    <a class="wa-widget" href="https://wa.me/{{ config('esqa.links.whatsapp') }}?text={{ urlencode('Halo Admin ESQA, saya mau tanya produk.') }}" target="_blank" rel="noopener" aria-label="Chat admin ESQA lewat WhatsApp">
        @include('partials.icon', ['name' => 'chat', 'size' => 20])<span>Tanya Admin</span>
    </a>
@endunless

<div class="toast" role="status" aria-live="polite" data-toast hidden></div>
</body>
</html>
