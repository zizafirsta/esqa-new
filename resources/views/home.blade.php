@extends('layouts.app')
@section('content')
<section class="hero"><span class="tag" style="width:fit-content">Kampanye terbaru</span><h1>Cantik itu pas, mulai dari shade yang tepat.</h1><p>Temukan makeup ESQA dan cek kecocokan shade sebelum membeli.</p>
<div class="row"><a class="btn" href="{{ route('shop') }}">Shop Now</a><a class="btn o" href="{{ route('shade') }}">Find Your Shade</a></div></section>
<div class="cats">@foreach(['Face','Eyes','Cheeks','Lips','Bundles'] as $c)<a class="cat" href="{{ route('shop', ['g' => $c]) }}">{{ $c }}</a>@endforeach</div>
<h2>Best Sellers</h2><div class="grid">@foreach($best as $p)@include('partials.card', ['p' => $p])@endforeach</div><br>
<h2>New Arrivals</h2><div class="grid">@foreach($new as $p)@include('partials.card', ['p' => $p])@endforeach</div>
<div class="box"><h3>Kenapa percaya ESQA?</h3><div class="row"><span class="tag">Nomor BPOM di tiap shade</span><span class="tag">Kandungan transparan</span><span class="tag">Ulasan per shade</span><span class="tag">Checkout tanpa akun</span></div></div>
<h2>Ulasan Pilihan</h2>@forelse($reviews as $r)@include('partials.review', ['r' => $r])@empty<p class="mut">Belum ada ulasan.</p>@endforelse
<div class="box"><b>Belanja juga di toko resmi:</b> <a href="https://shopee.co.id/esqa.official" class="tag" target="_blank" rel="noopener">Shopee Official</a> <a href="https://www.tiktok.com/@esqa.official" class="tag" target="_blank" rel="noopener">TikTok</a></div>
@endsection
