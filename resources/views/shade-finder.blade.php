@extends('layouts.app')
@section('title', 'Shade Finder')

@section('content')
{{-- Tujuan layar: mendapatkan rekomendasi shade dalam ≤ 2 langkah (US-09). --}}
<div class="container narrow">
    @include('partials.breadcrumb', ['items' => ['Shade Finder' => null]])
    <div class="page-head center">
        <h1>Shade Finder</h1>
        <p class="lead">Jawab 2 pertanyaan, lalu lihat shade yang cocok beserta alasannya.</p>
    </div>

    @if ($profile)
        <div class="profile-bar">
            <span>Profil tersimpan: <strong>{{ config('esqa.tones.'.$profile['tone'].'.label') }}</strong> · <strong>{{ config('esqa.undertones.'.$profile['undertone'].'.label') }}</strong></span>
            <form action="{{ route('shade-finder.reset') }}" method="POST" class="inline">@csrf<button class="link-btn" type="submit">Hapus profil</button></form>
        </div>
    @endif

    <form method="GET" action="{{ route('shade-finder') }}" class="finder-form card">
        <fieldset class="finder-step">
            <legend><span class="step-no">1</span> Warna kulitmu (tone)</legend>
            <div class="option-grid four">
                @foreach (config('esqa.tones') as $key => $t)
                    <label class="option-card">
                        <input type="radio" name="tone" value="{{ $key }}" required @checked(($tone ?? $profile['tone'] ?? '') === $key)>
                        <span class="tone-dot" style="background: {{ $t['hex'] }}" aria-hidden="true"></span>
                        <strong>{{ $t['label'] }}</strong>
                        <small>{{ $t['hint'] }}</small>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <fieldset class="finder-step">
            <legend><span class="step-no">2</span> Undertone kulitmu</legend>
            <p class="muted small">Tips: lihat warna urat nadi di pergelangan tangan saat terkena cahaya alami.</p>
            <div class="option-grid three">
                @foreach (config('esqa.undertones') as $key => $u)
                    <label class="option-card">
                        <input type="radio" name="undertone" value="{{ $key }}" required @checked(($undertone ?? $profile['undertone'] ?? '') === $key)>
                        <strong>{{ $u['label'] }}</strong>
                        <small>{{ $u['hint'] }}</small>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <button type="submit" class="btn btn-primary btn-lg btn-block">Tampilkan Shade yang Cocok</button>
    </form>

    @if ($result)
        <section class="finder-result" id="hasil" aria-live="polite">
            <div class="section-head">
                <h2>Rekomendasi untuk kulit {{ config("esqa.tones.$tone.label") }} · {{ config("esqa.undertones.$undertone.label") }}</h2>
                <form action="{{ route('shade-finder.save') }}" method="POST">
                    @csrf
                    <input type="hidden" name="tone" value="{{ $tone }}">
                    <input type="hidden" name="undertone" value="{{ $undertone }}">
                    <button class="btn btn-outline" type="submit">@include('partials.icon', ['name' => 'heart', 'size' => 18]) Simpan Hasil</button>
                </form>
            </div>

            @if ($result['fallback'])
                <p class="alert alert-info">Belum ada shade yang sama persis untuk sebagian produk. Kami tampilkan shade dengan tone sama dan undertone berbeda sebagai alternatif terdekat.</p>
            @endif

            @foreach (['base' => 'Base makeup (foundation, cushion, concealer, bedak)', 'color' => 'Warna bibir & pipi'] as $key => $title)
                <h3 class="result-group">{{ $title }}</h3>
                @if ($result['groups'][$key]->isEmpty())
                    <p class="empty-inline">Belum ada shade untuk kombinasi ini.</p>
                @else
                    <ul class="result-list">
                        @foreach ($result['groups'][$key] as $item)
                            @php $s = $item['shade']; @endphp
                            <li class="result-item">
                                <span class="result-swatch" style="background: {{ $s->hex }}" aria-hidden="true"></span>
                                <div>
                                    <p class="result-name"><strong>{{ $s->name }}</strong> – {{ $s->product->name }}</p>
                                    <p class="small">{{ $item['reason'] }}</p>
                                    <p class="small muted">{{ rupiah($s->product->final_price) }} · {{ $s->stock > 0 ? 'Stok '.$s->stock : 'Habis' }}</p>
                                </div>
                                <a class="btn btn-primary" href="{{ route('product.show', ['product' => $s->product, 'shade_id' => $s->id]) }}">Lihat Produk</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            @endforeach
        </section>
    @endif
</div>
@endsection
