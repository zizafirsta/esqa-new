@extends('layouts.app')
@section('title', 'Find Your Shade')
@section('content')
<h1>Find Your Shade</h1>
@if($saved && !$t)<p>Shade tersimpan: <a class="tag" href="{{ route('shade', ['tone' => $saved['tone'], 'under' => $saved['under']]) }}">{{ $saved['tone'] }} · {{ $saved['under'] }}</a></p>@endif
<div class="box"><b>1. Warna kulit</b><br>
@foreach(['light' => 'Light – cerah', 'medium' => 'Medium – sawo muda', 'tan' => 'Tan – sawo matang', 'deep' => 'Deep – gelap'] as $v => $l)<a class="opt {{ $t == $v ? 'on' : '' }}" href="{{ route('shade', ['tone' => $v, 'under' => $u]) }}">{{ $l }}</a>@endforeach
<br><br><b>2. Undertone</b> <span class="mut">Tip: urat nadi kehijauan = warm, kebiruan = cool, campuran = neutral. Perhiasan emas cocok = warm, perak = cool.</span><br>
@foreach(['warm' => 'Warm', 'cool' => 'Cool', 'neutral' => 'Neutral'] as $v => $l)<a class="opt {{ $u == $v ? 'on' : '' }}" href="{{ route('shade', ['tone' => $t, 'under' => $v]) }}">{{ $l }}</a>@endforeach
<p><a href="{{ route('shade') }}">Reset pilihan</a></p></div>
@if($t && $u)<h2>Rekomendasi untuk {{ $t }} · {{ $u }}</h2>
<form method="POST" action="{{ route('shade.save') }}">@csrf<input type="hidden" name="tone" value="{{ $t }}"><input type="hidden" name="under" value="{{ $u }}"><button class="btn sm o">Save My Shade</button></form>
<table>@forelse($match as $s)<tr><td><span class="dot" style="display:inline-block;background:{{ $s->hex }}"></span> <b>{{ $s->product->name }}</b> – {{ $s->name }}</td><td class="mut">Dipilih karena warna kulit {{ $t }} dan undertone {{ $u }} sama dengan shade ini</td><td><a class="btn sm" href="{{ route('product', [$s->product, 'shade' => $s->id]) }}">Lihat</a></td></tr>
@empty<tr><td>Belum ada shade yang tepat untuk kombinasi ini.</td></tr>@endforelse</table>
@if($near->count())<p class="mut">Alternatif (warna kulit sama, undertone berbeda): @foreach($near as $s)<a class="tag" href="{{ route('product', [$s->product, 'shade' => $s->id]) }}">{{ $s->product->name }} {{ $s->name }}</a> @endforeach</p>@endif
<p class="mut">⚠ Rekomendasi hanyalah panduan, bukan jaminan kecocokan di semua kondisi pencahayaan.</p>@endif
<h3>Galeri Shade</h3><div class="row">@foreach($gallery as $s)<span class="tag" title="{{ $s->tone }}/{{ $s->undertone }}"><span class="dot" style="display:inline-block;background:{{ $s->hex }}"></span> {{ $s->name }}</span>@endforeach</div>
@endsection
