@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
{{-- Tujuan layar: meyakinkan pengunjung (bukti sosial + BPOM) lalu mengarahkan ke Belanja atau Shade Finder. --}}
<section class="hero">
    <div class="container hero-grid">
        <div>
            <p class="eyebrow">Kosmetik lokal · BPOM terdaftar (dummy)</p>
            <h1>Temukan shade yang pas, belanja dengan yakin.</h1>
            <p class="lead">Lihat swatch, nomor BPOM, kandungan, dan ulasan pembeli sebelum membeli. Checkout cepat tanpa perlu daftar akun.</p>
            <div class="hero-cta">
                <a href="{{ route('shade-finder') }}" class="btn btn-primary btn-lg">@include('partials.icon', ['name' => 'palette', 'size' => 20]) Cari Shade-ku</a>
                <a href="{{ route('shop') }}" class="btn btn-outline btn-lg">Belanja Sekarang</a>
            </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
            <div class="hero-swatches">
                @foreach (['#F2D4BE', '#E2B790', '#D9A97C', '#C48D5E', '#A9714A', '#82543A'] as $hex)<span style="background: {{ $hex }}"></span>@endforeach
            </div>
            <p>Shade untuk kulit <strong>light</strong> hingga <strong>deep</strong></p>
        </div>
    </div>
</section>

<section class="trust-strip" aria-label="Alasan belanja di ESQA">
    <div class="container trust-grid">
        <div>@include('partials.icon', ['name' => 'shield'])<p><strong>BPOM per shade</strong><span>Nomor izin tampil di tiap shade</span></p></div>
        <div>@include('partials.icon', ['name' => 'star'])<p><strong>Ulasan pembeli</strong><span>Dimoderasi & berlabel jelas</span></p></div>
        <div>@include('partials.icon', ['name' => 'user'])<p><strong>Tanpa login</strong><span>Checkout tamu ≤ 3 menit</span></p></div>
        <div>@include('partials.icon', ['name' => 'truck'])<p><strong>Gratis ongkir</strong><span>Reguler min. {{ rupiah(config('esqa.free_shipping_min')) }}</span></p></div>
    </div>
</section>

<section class="section container">
    <div class="section-head">
        <h2>Belanja per Kategori</h2>
    </div>
    <div class="category-grid">
        @foreach (['Wajah' => ['🧴', 'Foundation, cushion, concealer, bedak, blush'], 'Mata' => ['🎨', 'Eyeshadow, eyeliner, mascara'], 'Bibir' => ['💄', 'Lip matte, lip tint, lip cream']] as $grp => [$emoji, $desc])
            <a href="{{ route('shop', ['grp' => $grp]) }}" class="category-card">
                <span class="cat-emoji" aria-hidden="true">{{ $emoji }}</span>
                <span class="cat-text"><strong>{{ $grp }}</strong><small>{{ $desc }}</small><small>{{ $groups[$grp] ?? 0 }} produk</small></span>
                <span class="cat-go">Lihat produk ›</span>
            </a>
        @endforeach
    </div>
</section>

<section class="section container">
    <div class="section-head">
        <h2>Terlaris Minggu Ini</h2>
        <a href="{{ route('shop', ['sort' => 'terlaris']) }}" class="link-more">Lihat semua ›</a>
    </div>
    <div class="product-grid">
        @foreach ($bestSellers as $product)
            @include('partials.product-card')
        @endforeach
    </div>
</section>

<section class="finder-band">
    <div class="container finder-band-inner">
        <div>
            <h2>Bingung pilih shade?</h2>
            <p>Jawab 2 pertanyaan (warna kulit & undertone), kami tunjukkan shade yang paling cocok beserta alasannya.</p>
        </div>
        <a href="{{ route('shade-finder') }}" class="btn btn-light btn-lg">Coba Shade Finder</a>
    </div>
</section>

<section class="section container">
    <div class="section-head">
        <h2>Kata Pembeli</h2>
        <span class="muted small">Ulasan berlabel “Ulasan contoh” adalah data dummy</span>
    </div>
    <div class="review-cards">
        @foreach ($reviews as $review)
            <figure class="review-card">
                @include('partials.stars', ['rating' => $review->rating])
                <blockquote>“{{ $review->body }}”</blockquote>
                <figcaption>
                    <strong>{{ $review->reviewer }}</strong> · {{ $review->product->name }} – {{ $review->shade_name }}
                    @if ($review->verified)<span class="tag tag-verified">Verified Purchase</span>@elseif ($review->dummy)<span class="tag">Ulasan contoh</span>@endif
                </figcaption>
            </figure>
        @endforeach
    </div>
</section>

<section class="section container">
    <div class="section-head">
        <h2>Produk Terbaru</h2>
        <a href="{{ route('shop', ['sort' => 'terbaru']) }}" class="link-more">Lihat semua ›</a>
    </div>
    <div class="product-grid">
        @foreach ($newest as $product)
            @include('partials.product-card')
        @endforeach
    </div>
</section>
@endsection
