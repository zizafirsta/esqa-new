@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
{{-- Tujuan layar: menemukan pesanan yang dibuat di sesi ini untuk membayar, membatalkan, atau melacak. --}}
<div class="container narrow">
    @include('partials.breadcrumb', ['items' => ['Pesanan' => null]])
    <div class="page-head">
        <h1>Pesanan Saya</h1>
        <p class="muted">Pesanan yang dibuat di browser ini (tanpa akun).</p>
    </div>
    @if ($orders->isEmpty())
        <div class="empty-state">
            <p class="empty-emoji" aria-hidden="true">📦</p>
            <h2>Belum ada pesanan</h2>
            <p>Pesanan akan muncul di sini setelah kamu checkout.</p>
            <a href="{{ route('shop') }}" class="btn btn-primary">Mulai Belanja</a>
        </div>
    @else
        <ul class="order-list">
            @foreach ($orders as $order)
                <li class="order-row card">
                    <div>
                        <p class="order-no">{{ $order->number }}</p>
                        <p class="small muted">{{ $order->created_at->translatedFormat('d M Y, H:i') }} · {{ $order->items_count }} item</p>
                    </div>
                    <div class="order-badges">
                        <span class="status status-{{ \Illuminate\Support\Str::slug($order->status) }}">{{ $order->status }}</span>
                        <span class="status {{ $order->isPaid() ? 'status-selesai' : 'status-pending' }}">{{ $order->payment_status }}</span>
                    </div>
                    <p class="order-total">{{ rupiah($order->total) }}</p>
                    <a href="{{ route('order.show', $order) }}" class="btn btn-outline">Lihat Detail</a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
