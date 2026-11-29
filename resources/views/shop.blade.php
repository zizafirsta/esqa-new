@extends('layouts.app')
@section('title', 'Shop – ESQA')
@section('content')
<h1>{{ request('g') ?: (request('q') ? 'Hasil: “'.request('q').'”' : 'Shop All') }}</h1>
<div class="shop"><form class="filters" method="GET" action="{{ route('shop') }}"><b>Filter</b><input type="hidden" name="q" value="{{ request('q') }}">
@php
$f = [
 'g' => ['Kategori', ['' => 'Semua', 'Face' => 'Face', 'Eyes' => 'Eyes', 'Cheeks' => 'Cheeks', 'Lips' => 'Lips', 'Bundles' => 'Bundles']],
 't' => ['Jenis produk', ['' => 'Semua'] + $types->mapWithKeys(fn($t) => [$t => $t])->all()],
 'max' => ['Harga maks', ['' => 'Semua', '50000' => '≤ Rp50.000', '75000' => '≤ Rp75.000', '100000' => '≤ Rp100.000']],
 'tone' => ['Warna kulit (shade)', ['' => 'Semua', 'light' => 'Light', 'medium' => 'Medium', 'tan' => 'Tan', 'deep' => 'Deep']],
 'sort' => ['Urutkan', ['' => 'Default', 'best' => 'Terlaris', 'pop' => 'Terpopuler', 'new' => 'Terbaru', 'lo' => 'Harga terendah', 'hi' => 'Harga tertinggi']],
];
@endphp
@foreach($f as $name => [$label, $opts])<label>{{ $label }}</label><select name="{{ $name }}" onchange="this.form.submit()">@foreach($opts as $v => $t)<option value="{{ $v }}" @selected((string) request($name) === (string) $v)>{{ $t }}</option>@endforeach</select>@endforeach
<p><a class="btn sm o" href="{{ route('shop') }}">Hapus semua filter</a></p></form>
<section><p class="mut">{{ $total }} produk ditemukan</p>
@if($total)<div class="grid">@foreach($products as $p)@include('partials.card', ['p' => $p])@endforeach</div>
<div class="pager">@if($products->previousPageUrl())<a class="btn sm o" href="{{ $products->previousPageUrl() }}">← Sebelumnya</a>@endif @if($products->nextPageUrl())<a class="btn sm" href="{{ $products->nextPageUrl() }}">Muat lebih banyak →</a>@endif</div>
@else<div class="box"><b>Produk tidak ditemukan.</b><p>Coba kata kunci lain atau hapus filter. Rekomendasi untukmu:</p><div class="grid">@foreach($alt as $p)@include('partials.card', ['p' => $p])@endforeach</div></div>@endif
</section></div>
@endsection
