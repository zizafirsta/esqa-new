@extends('layouts.app')
@section('title', $filters['q'] ? 'Hasil pencarian “'.$filters['q'].'”' : 'Belanja')

@section('content')
{{-- Tujuan layar: menemukan produk yang sesuai lewat pencarian, filter, dan urutan. --}}
<div class="container">
    @include('partials.breadcrumb', ['items' => ['Belanja' => null]])

    <div class="page-head">
        <h1>
            @if ($filters['q']) Hasil untuk “{{ $filters['q'] }}”
            @elseif (!empty($filters['grp'])) Produk {{ $filters['grp'] }}
            @else Semua Produk @endif
        </h1>
        <p class="muted">{{ $products->total() }} produk ditemukan</p>
    </div>

    @if (count($history))
        <div class="history" aria-label="Pencarian terakhir">
            <span class="muted small">Pencarian terakhir:</span>
            @foreach ($history as $h)
                <a class="chip" href="{{ route('shop', ['q' => $h]) }}">{{ $h }}</a>
            @endforeach
            <form action="{{ route('shop.history.clear') }}" method="POST" class="inline">@csrf<button class="link-btn small" type="submit">Hapus riwayat</button></form>
        </div>
    @endif

    <div class="shop-layout">
        <aside class="filters" aria-label="Filter produk">
            <form method="GET" action="{{ route('shop') }}" data-autosubmit>
                @if ($filters['q'])<input type="hidden" name="q" value="{{ $filters['q'] }}">@endif
                <h2 class="filter-title">Filter</h2>

                <fieldset>
                    <legend>Kategori</legend>
                    <label class="radio"><input type="radio" name="grp" value="" @checked(empty($filters['grp']))> Semua</label>
                    @foreach ($groups as $g)
                        <label class="radio"><input type="radio" name="grp" value="{{ $g }}" @checked(($filters['grp'] ?? '') === $g)> {{ $g }}</label>
                    @endforeach
                </fieldset>

                <label class="field">
                    <span>Jenis produk</span>
                    <select name="category">
                        <option value="">Semua jenis</option>
                        @foreach ($categories as $c)<option value="{{ $c }}" @selected(($filters['category'] ?? '') === $c)>{{ $c }}</option>@endforeach
                    </select>
                </label>

                <label class="field">
                    <span>Harga maksimum</span>
                    <select name="max_price">
                        <option value="">Semua harga</option>
                        @foreach ([60000, 80000, 100000, 150000] as $p)<option value="{{ $p }}" @selected((int) ($filters['max_price'] ?? 0) === $p)>≤ {{ rupiah($p) }}</option>@endforeach
                    </select>
                </label>

                <label class="field">
                    <span>Warna kulit</span>
                    <select name="tone">
                        <option value="">Semua warna kulit</option>
                        @foreach (config('esqa.tones') as $key => $t)<option value="{{ $key }}" @selected(($filters['tone'] ?? '') === $key)>{{ $t['label'] }}</option>@endforeach
                    </select>
                </label>

                <div class="filter-actions">
                    <button class="btn btn-primary btn-block" type="submit">Terapkan Filter</button>
                    <a class="btn btn-ghost btn-block" href="{{ route('shop') }}">Reset</a>
                </div>
            </form>
        </aside>

        <section class="shop-results" aria-label="Daftar produk">
            <form method="GET" action="{{ route('shop') }}" class="sort-bar" data-autosubmit>
                @foreach (['q', 'grp', 'category', 'max_price', 'tone'] as $k)
                    @if (!empty($filters[$k]))<input type="hidden" name="{{ $k }}" value="{{ $filters[$k] }}">@endif
                @endforeach
                <label for="sort">Urutkan</label>
                <select id="sort" name="sort">
                    @foreach ($sorts as $key => $label)<option value="{{ $key }}" @selected($filters['sort'] === $key)>{{ $label }}</option>@endforeach
                </select>
                <noscript><button class="btn btn-outline" type="submit">Urutkan</button></noscript>
            </form>

            @if ($products->isEmpty())
                <div class="empty-state">
                    <p class="empty-emoji" aria-hidden="true">🔍</p>
                    <h2>Produk tidak ditemukan</h2>
                    <p>Coba kata kunci lain atau kurangi filter. Mungkin kamu suka produk berikut:</p>
                </div>
                <div class="product-grid">
                    @foreach ($alternatives as $product) @include('partials.product-card') @endforeach
                </div>
            @else
                <div class="product-grid">
                    @foreach ($products as $product) @include('partials.product-card') @endforeach
                </div>
                {{ $products->links('partials.pagination') }}
            @endif
        </section>
    </div>
</div>
@endsection
