@extends('layouts.app')
@section('title', 'Keranjang')
@section('content')
<h1>Keranjang</h1>
@if($items->isEmpty())<div class="box">Keranjang masih kosong. <a class="btn sm" href="{{ route('shop') }}">Continue Shopping</a></div>
@else<div class="two"><table>@foreach($items as $i)<tr><td><span class="dot" style="display:inline-block;background:{{ $i->shade->hex }}"></span> <b>{{ $i->product->name }}</b><br><span class="shn" style="font-size:15px">Shade: {{ $i->shade->name }}</span>
@if($i->shade->stock < $i->qty)<br><span class="err">Stok tersisa {{ $i->shade->stock }}, kurangi jumlah / hapus</span>@endif</td><td>{{ rp($i->product->final_price) }}</td>
<td><form method="POST" action="{{ route('cart.update') }}">@csrf<input type="hidden" name="shade_id" value="{{ $i->shade->id }}"><input type="number" name="qty" min="1" max="10" value="{{ $i->qty }}" class="sm-in" onchange="this.form.submit()" aria-label="Jumlah"></form></td>
<td><form method="POST" action="{{ route('cart.remove') }}" onsubmit="return confirm('Hapus produk ini?')">@csrf<input type="hidden" name="shade_id" value="{{ $i->shade->id }}"><button class="btn sm o">Hapus</button></form></td></tr>@endforeach</table>
<div class="box"><b>Ringkasan</b><p>Subtotal: {{ rp($q['sub']) }}<br>Diskon promo: -{{ rp($q['promo']) }}</p><b>{{ rp($q['sub'] - $q['promo']) }}</b><p class="mut">Ongkir dihitung di checkout.</p>
<a class="btn" href="{{ route('checkout') }}">Proceed to Checkout</a> <a class="btn o" href="{{ route('shop') }}">Lanjut belanja</a></div></div>@endif
@endsection
