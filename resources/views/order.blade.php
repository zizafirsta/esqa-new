@extends('layouts.app')
@section('title', 'Pesanan '.$o->number)
@section('content')
<h1>Detail Pesanan</h1><div class="box"><p>No. pesanan: <b>{{ $o->number }}</b> · {{ $o->created_at->format('d/m/Y H:i') }}<br>Status: <span class="tag">{{ $o->status }}</span> · Pembayaran: <span class="tag">{{ $o->payment_status }}</span><br>No. resi: {{ $o->tracking ?: 'belum tersedia' }}</p>
<table>@foreach($o->items as $i)<tr><td>{{ $i->product_name }} – {{ $i->shade_name }} ×{{ $i->qty }}</td><td>{{ rp($i->price * $i->qty) }}</td></tr>@endforeach</table>
<p>{{ $o->shipping }}: {{ rp($o->shipping_cost) }}@if($o->discount) · Voucher {{ $o->voucher }}: -{{ rp($o->discount) }}@endif<br><b>Total: {{ rp($o->total) }}</b> ({{ $o->payment_method }})</p>
<p class="mut">Dikirim ke: {{ $o->name }}, {{ $o->address }}, {{ $o->district }}, {{ $o->city }}, {{ $o->province }} {{ $o->postal }}</p>
@if($o->status !== 'Dibatalkan' && !str_starts_with($o->payment_status, 'Lunas'))<div class="row"><form method="POST" action="{{ route('order.pay', $o->number) }}">@csrf<button class="btn">Simulasikan Pembayaran</button></form>
<form method="POST" action="{{ route('order.cancel', $o->number) }}" onsubmit="return confirm('Batalkan pesanan?')">@csrf<button class="btn o">Batalkan Pesanan</button></form></div>@endif
<p class="mut">Butuh bantuan? <a href="https://wa.me/{{ config('esqa.wa') }}">Hubungi kami via WhatsApp</a>.</p></div>
@endsection
