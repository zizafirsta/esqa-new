<div class="box"><b>{{ $r->reviewer }}</b> @if($r->verified)<span class="tag ok">✓ Verified Purchase</span>@endif @if($r->dummy)<span class="tag">Ulasan contoh</span>@endif
<span class="mut">{{ $r->created_at->format('d/m/Y') }} · Shade: {{ $r->shade_name }}@isset($r->product) · {{ $r->product->name }}@endisset</span>
<div>{{ str_repeat('⭐', $r->rating) }}</div><p>{{ $r->body }}</p></div>
