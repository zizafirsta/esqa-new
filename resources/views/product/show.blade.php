@extends('layouts.app')
@section('title', $product->name)

@php
    $shadeData = $product->shades->map(fn ($s) => [
        'id' => $s->id, 'name' => $s->name, 'hex' => $s->hex,
        'tone' => $s->tone_label, 'undertone' => $s->undertone_label,
        'stock' => $s->stock, 'bpom' => $s->bpom,
        'max' => min(config('esqa.max_qty_per_shade'), $s->stock),
        'match' => $profile && $s->tone === $profile['tone'] && $s->undertone === $profile['undertone'],
    ])->values();
    $avg = $product->rating_avg ? number_format($product->rating_avg, 1, ',', '') : '–';
    $total = max(1, $product->reviews_count);
@endphp

@section('content')
{{-- Tujuan layar (Moment of Truth): pembeli yakin "shade ini cocok & produk ini terpercaya", lalu menambah ke keranjang. --}}
<div class="container">
    @include('partials.breadcrumb', ['items' => ['Belanja' => route('shop'), $product->grp => route('shop', ['grp' => $product->grp]), $product->name => null]])

    <div class="product-layout" data-product data-shades='@json($shadeData)'>
        <div class="product-media">
            <div class="product-hero" data-preview style="--tint: {{ $selected->hex }}">
                <span class="hero-emoji" aria-hidden="true">{{ $product->emoji }}</span>
                <span class="preview-chip" data-preview-chip style="background: {{ $selected->hex }}"></span>
            </div>
            <p class="muted small center">Warna pratinjau mengikuti shade terpilih. Hasil di kulit dapat sedikit berbeda.</p>
        </div>

        <div class="product-info">
            <p class="card-cat">{{ $product->grp }} · {{ $product->category }}</p>
            <h1 class="product-title">{{ $product->name }}</h1>
            <a href="#ulasan" class="rating-link">
                @include('partials.stars', ['rating' => $product->rating_avg])
                <span><strong>{{ $avg }}</strong> · {{ $product->reviews_count }} ulasan · {{ number_format($product->sold, 0, ',', '.') }} terjual</span>
            </a>

            <div class="price-box">
                <strong class="price-big">{{ rupiah($product->final_price) }}</strong>
                @if ($product->hasPromo())
                    <s>{{ rupiah($product->price) }}</s><span class="badge badge-off">Hemat {{ $product->discount_percent }}%</span>
                @endif
            </div>

            <ul class="trust-badges" aria-label="Informasi keamanan produk">
                <li>@include('partials.icon', ['name' => 'shield', 'size' => 18]) BPOM: <strong data-bpom>{{ $selected->bpom }}</strong> <em>(dummy)</em></li>
                @if ($product->is_halal)<li>@include('partials.icon', ['name' => 'check', 'size' => 18]) Halal <em>(dummy)</em></li>@endif
                @if ($product->is_vegan)<li>@include('partials.icon', ['name' => 'leaf', 'size' => 18]) Vegan <em>(dummy)</em></li>@endif
                <li>Isi bersih: {{ $product->net_weight }}</li>
            </ul>

            <section class="shade-picker" aria-labelledby="judul-shade">
                <h2 id="judul-shade" class="sr-only">Pilih shade</h2>
                <p class="shade-label">Shade: <strong class="shade-name" data-shade-name>{{ $selected->name }}</strong></p>
                <p class="shade-meta">
                    Tone <span data-shade-tone>{{ $selected->tone_label }}</span> ·
                    Undertone <span data-shade-undertone>{{ $selected->undertone_label }}</span> ·
                    <span data-shade-stock>{{ $selected->stock > 0 ? 'Stok '.$selected->stock : 'Habis' }}</span>
                </p>
                <div class="swatches" role="radiogroup" aria-label="Pilihan shade">
                    @foreach ($product->shades as $s)
                        @php $match = $profile && $s->tone === $profile['tone'] && $s->undertone === $profile['undertone']; @endphp
                        <button type="button" role="radio" class="swatch @if($s->stock < 1) is-out @endif"
                                aria-checked="{{ $s->id === $selected->id ? 'true' : 'false' }}"
                                aria-label="{{ $s->name }}{{ $s->stock < 1 ? ', habis' : '' }}{{ $match ? ', cocok untukmu' : '' }}"
                                data-shade-id="{{ $s->id }}" style="--sw: {{ $s->hex }}">
                            <span class="swatch-dot"></span>
                            <span class="swatch-text">{{ $s->name }}</span>
                            @if ($match)<span class="swatch-match">Cocok untukmu</span>@endif
                        </button>
                    @endforeach
                </div>
                @unless ($profile)
                    <p class="small">Belum tahu shade-mu? <a href="{{ route('shade-finder') }}">Coba Shade Finder (2 langkah)</a></p>
                @endunless
            </section>

            <form action="{{ route('cart.add') }}" method="POST" class="buy-box" data-add-to-cart data-cart-url="{{ route('cart') }}">
                @csrf
                <input type="hidden" name="shade_id" value="{{ $selected->id }}" data-shade-input>
                <label class="qty-field">
                    <span>Jumlah</span>
                    <span class="qty-stepper" data-stepper>
                        <button type="button" data-step="-1" aria-label="Kurangi jumlah">−</button>
                        <input type="number" name="qty" value="1" min="1" max="{{ max(1, min(10, $selected->stock)) }}" inputmode="numeric" data-qty>
                        <button type="button" data-step="1" aria-label="Tambah jumlah">+</button>
                    </span>
                    <small class="muted">Maks. 10 per shade</small>
                </label>
                <div class="buy-actions">
                    <button type="submit" class="btn btn-primary btn-lg" data-add-btn @disabled($selected->stock < 1)>
                        @include('partials.icon', ['name' => 'cart', 'size' => 20]) <span data-add-label>{{ $selected->stock < 1 ? 'Shade Habis' : 'Tambah ke Keranjang' }}</span>
                    </button>
                </div>
            </form>
            <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="wish-form">
                @csrf
                <button type="submit" class="btn btn-outline" aria-pressed="{{ $inWishlist ? 'true' : 'false' }}">
                    @include('partials.icon', ['name' => 'heart', 'size' => 18]) {{ $inWishlist ? 'Tersimpan di Wishlist' : 'Simpan ke Wishlist' }}
                </button>
            </form>

            {{-- US-08: alternatif saat shade habis --}}
            <div class="out-note" data-out-note @if($selected->stock > 0) hidden @endif>
                <strong>Shade ini sedang habis.</strong> Pilih shade lain atau cek di
                <a href="{{ config('esqa.links.shopee') }}" target="_blank" rel="noopener">Shopee ESQA Official ›</a>
            </div>

            <ul class="perks">
                <li>@include('partials.icon', ['name' => 'truck', 'size' => 18]) Gratis ongkir reguler min. {{ rupiah(config('esqa.free_shipping_min')) }}</li>
                <li>@include('partials.icon', ['name' => 'user', 'size' => 18]) Checkout tanpa daftar akun</li>
            </ul>
        </div>
    </div>

    <section class="details" aria-label="Detail produk">
        <p class="lead">{{ $product->description }}</p>
        <div class="detail-grid">
            <details open><summary>Kandungan</summary><p>{{ $product->ingredients }}</p></details>
            <details open><summary>Manfaat</summary><p>{{ $product->benefits }}</p></details>
            <details open><summary>Cara Pakai</summary><p>{{ $product->tips }}</p></details>
            <details open><summary>Isi Bersih & Izin</summary><p>{{ $product->net_weight }} · BPOM per shade tercantum di atas <em>(dummy)</em>.</p></details>
        </div>
    </section>

    <section id="ulasan" class="reviews" aria-labelledby="judul-ulasan">
        <h2 id="judul-ulasan">Ulasan Pembeli</h2>
        <div class="review-layout">
            <div class="review-summary">
                <p class="avg-big">{{ $avg }}<small>/5</small></p>
                @include('partials.stars', ['rating' => $product->rating_avg])
                <p class="muted">{{ $product->reviews_count }} ulasan</p>
                <ul class="dist" aria-label="Distribusi rating">
                    @for ($i = 5; $i >= 1; $i--)
                        @php $n = $distribution[$i] ?? 0; @endphp
                        <li><span>{{ $i }}★</span><span class="bar"><span style="width: {{ round($n / $total * 100) }}%"></span></span><span>{{ $n }}</span></li>
                    @endfor
                </ul>
                <a href="#tulis-ulasan" class="btn btn-outline btn-block">Tulis Ulasan</a>
            </div>

            <div class="review-list">
                <form method="GET" action="{{ route('product.show', $product) }}#ulasan" class="review-filters" data-autosubmit>
                    <label>Shade
                        <select name="shade">
                            <option value="">Semua shade</option>
                            @foreach ($product->shades as $s)<option @selected(($filters['shade'] ?? '') === $s->name)>{{ $s->name }}</option>@endforeach
                        </select>
                    </label>
                    <label>Rating
                        <select name="rating">
                            <option value="">Semua rating</option>
                            @for ($i = 5; $i >= 1; $i--)<option value="{{ $i }}" @selected((int) ($filters['rating'] ?? 0) === $i)>{{ $i }} bintang</option>@endfor
                        </select>
                    </label>
                    <label>Urutkan
                        <select name="sort">
                            @foreach ($reviewSorts as $k => $l)<option value="{{ $k }}" @selected($filters['sort'] === $k)>{{ $l }}</option>@endforeach
                        </select>
                    </label>
                    <noscript><button class="btn btn-outline">Terapkan</button></noscript>
                </form>

                @forelse ($reviews as $review)
                    <article class="review-item">
                        <header>
                            @include('partials.stars', ['rating' => $review->rating])
                            <strong>{{ $review->reviewer }}</strong>
                            @if ($review->verified)<span class="tag tag-verified">Verified Purchase</span>@endif
                            @if ($review->dummy)<span class="tag">Ulasan contoh</span>@endif
                        </header>
                        <p class="review-shade">Shade: <strong>{{ $review->shade_name }}</strong> · {{ $review->created_at->translatedFormat('d M Y') }}</p>
                        <p>{{ $review->body }}</p>
                    </article>
                @empty
                    <p class="empty-inline">Belum ada ulasan untuk filter ini.</p>
                @endforelse
            </div>
        </div>

        <form id="tulis-ulasan" action="{{ route('product.review', $product) }}" method="POST" class="review-form card" novalidate>
            @csrf
            <h3>Tulis Ulasan</h3>
            <p class="muted small">Ulasan tampil setelah disetujui admin. Pembeli yang memesan produk ini otomatis mendapat label “Verified Purchase”.</p>
            @php $rb = $errors->review; @endphp
            <div class="form-grid">
                <label class="field">
                    <span>Nama <small>(maks. 40 karakter)</small></span>
                    <input name="reviewer" maxlength="40" value="{{ old('reviewer') }}" required @if($rb->has('reviewer')) aria-invalid="true" @endif>
                    @if ($rb->has('reviewer'))<span class="field-error">{{ $rb->first('reviewer') }}</span>@endif
                </label>
                <label class="field">
                    <span>Shade yang kamu pakai</span>
                    <select name="shade_name" required>
                        <option value="">Pilih shade</option>
                        @foreach ($product->shades as $s)<option @selected(old('shade_name') === $s->name)>{{ $s->name }}</option>@endforeach
                    </select>
                    @if ($rb->has('shade_name'))<span class="field-error">{{ $rb->first('shade_name') }}</span>@endif
                </label>
            </div>
            <fieldset class="rating-input">
                <legend>Rating</legend>
                @for ($i = 5; $i >= 1; $i--)
                    <input type="radio" id="rate{{ $i }}" name="rating" value="{{ $i }}" @checked((int) old('rating') === $i)>
                    <label for="rate{{ $i }}" title="{{ $i }} bintang"><span class="sr-only">{{ $i }} bintang</span>★</label>
                @endfor
            </fieldset>
            @if ($rb->has('rating'))<span class="field-error">{{ $rb->first('rating') }}</span>@endif
            <label class="field">
                <span>Ulasan <small>(5–500 karakter)</small></span>
                <textarea name="body" rows="4" minlength="5" maxlength="500" required data-counter>{{ old('body') }}</textarea>
                <small class="muted" data-counter-out>0/500</small>
                @if ($rb->has('body'))<span class="field-error">{{ $rb->first('body') }}</span>@endif
            </label>
            <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
        </form>
    </section>

    @if ($related->isNotEmpty())
        <section class="section">
            <div class="section-head"><h2>Produk {{ $product->grp }} Lainnya</h2></div>
            <div class="product-grid">
                @foreach ($related as $product) @include('partials.product-card') @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
