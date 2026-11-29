<div class="card">@if($p->badge)<span class="badge">{{ $p->badge }}</span>@endif
<form method="POST" action="{{ route('wish.toggle', $p) }}" data-ajax class="hf">@csrf<button class="heart" aria-label="Wishlist">{{ in_array($p->id, session('wish', [])) ? '♥' : '♡' }}</button></form>
<a href="{{ route('product', $p) }}"><div class="img" style="background:{{ $p->shades->first()->hex }}55">{{ $p->emoji }}</div></a>
<div class="in"><a href="{{ route('product', $p) }}"><b>ESQA {{ $p->name }}</b></a><span class="mut">{{ $p->category }} · {{ $p->shades->count() }} shade</span>
<div class="dots">@foreach($p->shades->take(6) as $s)<span class="dot" style="background:{{ $s->hex }}" title="{{ $s->name }}"></span>@endforeach</div>
<div class="price">@if($p->promo)<span class="old">{{ rp($p->price) }}</span>@endif{{ rp($p->final_price) }} @if($p->promo)<span class="tag">-{{ $p->promo }}%</span>@endif</div>
<span class="mut">{{ $p->in_stock ? 'Tersedia' : 'Habis' }}</span>
<div class="row"><a class="btn sm o" href="{{ route('product', $p) }}">Quick View</a></div></div></div>
