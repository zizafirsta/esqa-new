@extends('layouts.app')
@section('title', 'Pesanan '.$order->number)

@php
    $flow = ['Diproses', 'Dikirim', 'Selesai'];
    $pos = array_search($order->status, $flow, true);
@endphp

@section('content')
{{-- Tujuan layar: konfirmasi pesanan, bayar (simulasi), pantau status, dan beri ulasan. --}}
<div class="container narrow">
    @include('partials.checkout-steps', ['step' => 3])

    <div class="order-hero card">
        <p class="muted">Nomor pesanan</p>
        <p class="order-number">{{ $order->number }}</p>
        <p class="small muted">Simpan nomor ini. Pesanan bisa dibuka lagi dari menu <a href="{{ route('orders') }}">Pesanan</a>.</p>
        <div class="order-badges center">
            <span class="status status-{{ \Illuminate\Support\Str::slug($order->status) }}">{{ $order->status }}</span>
            <span class="status {{ $order->isPaid() ? 'status-selesai' : 'status-pending' }}">{{ $order->payment_status }}</span>
        </div>
    </div>

    @if ($order->status !== 'Dibatalkan')
        <ol class="timeline" aria-label="Status pesanan">
            @foreach ($flow as $i => $label)
                <li @class(['done' => $pos !== false && $i <= $pos])><span class="step-no">{{ $i + 1 }}</span>{{ $label }}</li>
            @endforeach
        </ol>
    @endif
    @if ($order->tracking)
        <p class="alert alert-info">Nomor resi: <strong>{{ $order->tracking }}</strong> ({{ $order->shipping_label }})</p>
    @endif

    @if ($order->canPay())
        <section class="card pay-box">
            <h2>Selesaikan Pembayaran</h2>
            <p>Metode: <strong>{{ $order->payment_label }}</strong></p>
            @if ($order->payment_method === 'va')
                <p>Nomor Virtual Account <em>(dummy)</em>: <strong class="mono">8808 {{ substr(preg_replace('/\D/', '', $order->number), -10) }}</strong></p>
            @else
                <div class="qr-dummy" aria-label="Kode QR contoh (dummy)">QR</div>
            @endif
            <p class="price-big">{{ rupiah($order->total) }}</p>
            <form action="{{ route('order.pay', $order) }}" method="POST">
                @csrf
                <button class="btn btn-primary btn-lg btn-block" type="submit">Bayar Sekarang (simulasi)</button>
            </form>
        </section>
    @endif

    <section class="card">
        <h2>Rincian Pesanan</h2>
        <ul class="summary-items">
            @foreach ($order->items as $item)
                <li>
                    <span>{{ $item->product_name }}<small>{{ $item->shade_name }} × {{ $item->qty }}</small></span>
                    <b>{{ rupiah($item->price * $item->qty) }}</b>
                    @if ($order->status !== 'Dibatalkan')
                        <a class="small" href="{{ route('product.show', $item->product_id) }}#tulis-ulasan">Tulis ulasan</a>
                    @endif
                </li>
            @endforeach
        </ul>
        <dl class="summary-dl">
            <div><dt>Subtotal</dt><dd>{{ rupiah($order->subtotal) }}</dd></div>
            @if ($order->promo_discount)<div class="discount"><dt>Hemat promo</dt><dd>−{{ rupiah($order->promo_discount) }}</dd></div>@endif
            @if ($order->discount)<div class="discount"><dt>Voucher {{ $order->voucher }}</dt><dd>−{{ rupiah($order->discount) }}</dd></div>@endif
            <div><dt>Ongkir · {{ $order->shipping_label }}</dt><dd>{{ $order->shipping_cost ? rupiah($order->shipping_cost) : 'Gratis' }}</dd></div>
            <div class="total"><dt>Total</dt><dd>{{ rupiah($order->total) }}</dd></div>
        </dl>
    </section>

    <section class="card">
        <h2>Dikirim ke</h2>
        <p><strong>{{ $order->name }}</strong> · {{ $order->phone }} · {{ $order->email }}</p>
        <p>{{ $order->address }}, Kec. {{ $order->district }}, {{ $order->city }}, {{ $order->province }} {{ $order->postal }}</p>
    </section>

    <div class="actions-row">
        <a href="{{ route('shop') }}" class="btn btn-outline">Lanjut Belanja</a>
        @if ($order->canCancel())
            <form action="{{ route('order.cancel', $order) }}" method="POST" data-confirm="Batalkan pesanan {{ $order->number }}?">
                @csrf
                <button class="btn btn-danger" type="submit">Batalkan Pesanan</button>
            </form>
        @endif
    </div>
</div>
@endsection
