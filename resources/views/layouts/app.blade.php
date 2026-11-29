<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}"><title>@yield('title', 'ESQA Cosmetics')</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])</head>
<body data-flash="{{ session('ok') }}" data-err="{{ session('err') }}" data-suggest="{{ route('suggest') }}">
<div class="promo">Gratis ongkir reguler untuk belanja di atas Rp150.000 · Kode promo: <b>ESQA10</b></div>
<header><div class="bar">
<button class="menu-btn" data-menu aria-label="Menu">☰ Menu</button>
<a class="logo" href="{{ route('home') }}">ESQA</a>
<nav id="nav">
<a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') && !request('g') ? 'on' : '' }}">Shop All</a>
<div class="dd"><a href="{{ route('shop', ['g' => 'Face']) }}">Makeup ▾</a><div class="ddm">
@foreach(['Face','Eyes','Cheeks','Lips'] as $c)<a href="{{ route('shop', ['g' => $c]) }}">{{ $c }}</a>@endforeach</div></div>
<a href="{{ route('shop', ['sort' => 'best']) }}">Best Sellers</a>
<a href="{{ route('shop', ['g' => 'Bundles']) }}">Special Bundles</a>
<a href="{{ route('shade') }}" class="{{ request()->routeIs('shade') ? 'on' : '' }}">Find Your Shade</a>
<a href="{{ route('gift') }}">E-Gift Card</a><a href="{{ route('faq') }}">Bantuan</a>
</nav>
<div class="icons">
<form action="{{ route('shop') }}" class="sf"><input id="q" name="q" value="{{ request('q') }}" placeholder="Cari: blush, lip tint…" list="sug" autocomplete="off" aria-label="Cari produk">
<datalist id="sug">@foreach(session('hist', []) as $h)<option value="{{ $h }}">@endforeach</datalist><button aria-label="Cari">🔍 Cari</button></form>
<a href="{{ route('wish') }}">♡ Wishlist <b id="wc">{{ $wishCount ?: '' }}</b></a>
<a href="{{ route('orders') }}">👤 Pesanan</a>
<a href="{{ route('cart') }}">🛍 Keranjang <b id="cc">{{ $cartCount ?: '' }}</b></a>
</div></div></header>
<main>@yield('content')</main>
<footer><div class="fg">
<div><h4>ESQA</h4><p>Kosmetik lokal dengan fokus pada shade yang tepat dan informasi yang dapat dipercaya.</p><a href="{{ route('about') }}">Brand Story</a></div>
<div><h4>Bantuan</h4><a href="{{ route('faq') }}">FAQ</a><a href="{{ route('faq') }}">Kebijakan Pengiriman</a><a href="{{ route('faq') }}">Pengembalian</a><a href="{{ route('admin.login') }}">Admin</a></div>
<div><h4>Toko Resmi</h4><a href="https://shopee.co.id/esqa.official" target="_blank" rel="noopener">Shopee Official</a><a href="https://instagram.com/esqa.official" target="_blank" rel="noopener">Instagram</a><a href="https://www.tiktok.com/@esqa.official" target="_blank" rel="noopener">TikTok</a></div>
<div><h4>Newsletter</h4><form method="POST" action="{{ route('contact') }}">@csrf<input type="hidden" name="type" value="newsletter"><input type="email" name="email" required placeholder="Email kamu"><button class="btn sm">Daftar</button></form></div>
</div><p class="copy">© ESQA Cosmetics (proyek kuliah). Seluruh data adalah dummy.</p></footer>
@unless(request()->routeIs('cart', 'checkout'))<a id="wa" href="https://wa.me/{{ config('esqa.wa') }}" target="_blank" rel="noopener">💬 Chat Admin</a>@endunless
<div id="toast" role="status"></div>
</body></html>
