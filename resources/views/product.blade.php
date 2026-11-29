@extends('layouts.app')
@section('title', 'ESQA '.$p->name)
@section('content')
<div class="pd" id="pdp"><div class="img" id="pimg" style="background:{{ $shade->hex }}66">{{ $p->emoji }}<span id="pdot" style="display:block;width:80px;height:80px;border-radius:50%;background:{{ $shade->hex }};margin-top:-10px;border:3px solid #fff"></span></div>
<div><span class="tag">{{ $p->category }}</span><h1>ESQA {{ $p->name }}</h1>
<div>@if($count)⭐ {{ number_format($avg, 1) }} ({{ $count }} ulasan)@else<span class="mut">Belum ada ulasan</span>@endif</div>
<div class="price" style="font-size:22px">@if($p->promo)<span class="old">{{ rp($p->price) }}</span>@endif{{ rp($p->final_price) }} @if($p->promo)<span class="tag">-{{ $p->promo }}%</span>@endif</div>
<p class="mut">Stok: <span id="stk">{{ $shade->stock > 0 ? 'Tersedia ('.$shade->stock.')' : 'Shade ini habis' }}</span> · Isi bersih: {{ $p->net_weight }}</p>
<div class="shn">Shade: <span id="shn">{{ $shade->name }}</span></div><div class="mut" id="shm">Warna kulit: {{ $shade->tone }} · Undertone: {{ $shade->undertone }}</div>
<div class="sw">@foreach($p->shades as $s)<a class="swb {{ $s->id == $shade->id ? 'on' : '' }} {{ $s->stock < 1 ? 'x' : '' }}" style="background:{{ $s->hex }}" title="{{ $s->name }}{{ $s->stock < 1 ? ' (habis)' : '' }}" aria-label="{{ $s->name }}"
 href="{{ route('product', [$p, 'shade' => $s->id]) }}" data-swatch data-id="{{ $s->id }}" data-name="{{ $s->name }}" data-hex="{{ $s->hex }}" data-meta="Warna kulit: {{ $s->tone }} · Undertone: {{ $s->undertone }}" data-stock="{{ $s->stock }}" data-bpom="{{ $s->bpom }}"></a>@endforeach</div>
<a href="{{ route('shade') }}" class="mut">Belum tahu shade yang cocok? Bantu saya memilih →</a>
<form method="POST" action="{{ route('cart.add') }}" data-ajax class="row" style="margin-top:12px">@csrf<input type="hidden" name="shade_id" id="shade_id" value="{{ $shade->id }}">
<input type="number" name="qty" min="1" max="10" value="1" class="sm-in" aria-label="Jumlah"><button class="btn" id="addbtn" @disabled($shade->stock < 1)>Add to Cart</button></form>
<div class="row" style="margin-top:8px"><form method="POST" action="{{ route('wish.toggle', $p) }}" data-ajax>@csrf<button class="btn o">{{ in_array($p->id, session('wish', [])) ? '♥ Di wishlist' : '♡ Wishlist' }}</button></form><button class="btn o" data-share>Bagikan</button></div>
<div class="box"><b>Informasi & Kepercayaan</b><p><b>BPOM:</b> <span id="bpom">{{ $shade->bpom }}</span><br><b>Sertifikasi:</b> @if($p->is_halal)<span class="tag">Halal (dummy)</span>@endif @if($p->is_vegan)<span class="tag">Vegan (dummy)</span>@endif<br>
<b>Kandungan:</b> {{ $p->ingredients }}<br><b>Manfaat:</b> {{ $p->benefits }}<br><b>Cara pakai:</b> {{ $p->tips }}<br><b>Keaslian:</b> Produk asli hanya dari toko resmi ESQA.</p></div>
<details><summary>Pengembalian & Penukaran</summary><p class="mut">Maks. 7 hari dengan video unboxing (lihat <a href="{{ route('faq') }}">FAQ</a>).</p></details>
<details><summary>Beli di marketplace resmi</summary><p><a class="tag" href="https://shopee.co.id/esqa.official" target="_blank" rel="noopener">Shopee Official</a></p></details></div></div>
<h2>Ulasan Pembeli</h2>
<div class="two"><div>@if($count)<p>@for($i = 5; $i >= 1; $i--)<span class="tag">{{ $i }}★ {{ $dist[$i] ?? 0 }}</span> @endfor</p>@endif
<form method="GET" class="row"><select name="rshade" onchange="this.form.submit()" style="width:auto"><option value="">Semua shade</option>@foreach($p->shades as $s)<option @selected(request('rshade') == $s->name)>{{ $s->name }}</option>@endforeach</select>
<select name="rrate" onchange="this.form.submit()" style="width:auto"><option value="">Semua rating</option>@for($i = 5; $i >= 1; $i--)<option value="{{ $i }}" @selected(request('rrate') == $i)>{{ $i }}★</option>@endfor</select>
<select name="rsort" onchange="this.form.submit()" style="width:auto"><option value="">Terbaru</option><option value="high" @selected(request('rsort') == 'high')>Rating tertinggi</option><option value="low" @selected(request('rsort') == 'low')>Rating terendah</option></select></form>
@forelse($reviews as $r)@include('partials.review', ['r' => $r])@empty<p class="mut">Belum ada ulasan yang cocok.</p>@endforelse</div>
<form class="box aside-sticky" method="POST" action="{{ route('review.store', $p) }}">@csrf<b>Tulis ulasan</b>
<label>Shade</label><select name="shade_name">@foreach($p->shades as $s)<option>{{ $s->name }}</option>@endforeach</select>
<label>Rating</label><select name="rating">@for($i = 5; $i >= 1; $i--)<option>{{ $i }}</option>@endfor</select>
<label>Nama</label><input name="reviewer" value="{{ old('reviewer') }}" required maxlength="40">@error('reviewer')<div class="err">{{ $message }}</div>@enderror
<label>Ulasan</label><textarea name="body" required minlength="5" maxlength="500">{{ old('body') }}</textarea>@error('body')<div class="err">{{ $message }}</div>@enderror
<p class="mut">Ulasan baru dimoderasi admin dulu. Pembeli yang pernah memesan produk ini mendapat tanda “Verified Purchase”.</p><button class="btn">Kirim</button></form></div>
@if($recent->count())<h2>Baru Dilihat</h2><div class="grid">@foreach($recent as $x)@include('partials.card', ['p' => $x])@endforeach</div>@endif
<h2>Produk Terkait</h2><div class="grid">@foreach($related as $x)@include('partials.card', ['p' => $x])@endforeach</div>
@endsection
