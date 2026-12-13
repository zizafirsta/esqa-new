@extends('layouts.admin')
@section('title', 'Dasbor')

@section('content')
{{-- Tujuan layar: admin mengelola pesanan, moderasi ulasan, harga/promo, stok shade, dan membaca pesan. --}}
<div class="container">
    <h1>Panel Admin</h1>
    <div class="stat-grid">
        <div class="stat"><span>Total pesanan</span><strong>{{ $stats['orders'] }}</strong></div>
        <div class="stat"><span>Perlu diproses</span><strong>{{ $stats['processing'] }}</strong></div>
        <div class="stat"><span>Ulasan menunggu</span><strong>{{ $stats['pending_reviews'] }}</strong></div>
        <div class="stat"><span>Shade stok ≤ 5</span><strong>{{ $stats['low_stock'] }}</strong></div>
        <div class="stat"><span>Pesan masuk</span><strong>{{ $stats['messages'] }}</strong></div>
    </div>

    <nav class="tabs" aria-label="Menu admin">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('admin.dashboard', ['tab' => $key]) }}" @class(['tab', 'active' => $tab === $key]) @if($tab === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>

    @if ($errors->any())
        <div class="alert alert-error" role="alert">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    @switch($tab)
        @case('pesanan')
            @if ($orders->isEmpty())
                <p class="empty-inline">Belum ada pesanan.</p>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>No. Pesanan</th><th>Pembeli</th><th>Item</th><th>Total</th><th>Status · Bayar · Resi</th></tr></thead>
                        <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td><a href="{{ route('order.show', $order) }}" target="_blank" rel="noopener">{{ $order->number }}</a><br><small class="muted">{{ $order->created_at->translatedFormat('d M Y H:i') }}</small></td>
                                <td>{{ $order->name }}<br><small class="muted">{{ $order->phone }} · {{ $order->city }}</small></td>
                                <td><small>@foreach ($order->items as $it){{ $it->product_name }} ({{ $it->shade_name }}) ×{{ $it->qty }}<br>@endforeach</small></td>
                                <td>{{ rupiah($order->total) }}<br><small class="muted">{{ $order->payment_label }}</small></td>
                                <td>
                                    <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="admin-inline">
                                        @csrf @method('PATCH')
                                        <label class="sr-only" for="st-{{ $order->id }}">Status pesanan</label>
                                        <select id="st-{{ $order->id }}" name="status">@foreach (config('esqa.order_statuses') as $s)<option @selected($order->status === $s)>{{ $s }}</option>@endforeach</select>
                                        <label class="sr-only" for="ps-{{ $order->id }}">Status bayar</label>
                                        <select id="ps-{{ $order->id }}" name="payment_status">@foreach (config('esqa.payment_statuses') as $s)<option @selected($order->payment_status === $s)>{{ $s }}</option>@endforeach</select>
                                        <label class="sr-only" for="tr-{{ $order->id }}">Nomor resi</label>
                                        <input id="tr-{{ $order->id }}" name="tracking" value="{{ $order->tracking }}" placeholder="No. resi">
                                        <button class="btn btn-primary btn-sm" type="submit">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            @break

        @case('ulasan')
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Status</th><th>Produk · Shade</th><th>Ulasan</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @forelse ($reviews as $review)
                        <tr @class(['row-pending' => !$review->approved])>
                            <td>
                                <span class="status {{ $review->approved ? 'status-selesai' : 'status-pending' }}">{{ $review->approved ? 'Tampil' : 'Menunggu' }}</span>
                                @if ($review->verified)<br><span class="tag tag-verified">Verified</span>@endif
                                @if ($review->dummy)<br><span class="tag">Contoh</span>@endif
                            </td>
                            <td>{{ $review->product->name ?? '-' }}<br><small class="muted">{{ $review->shade_name }}</small></td>
                            <td><strong>{{ $review->reviewer }}</strong> · {{ $review->rating }}★<br>{{ $review->body }}</td>
                            <td class="nowrap">
                                @unless ($review->approved)
                                    <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" class="inline">@csrf<button class="btn btn-primary btn-sm" type="submit">Setujui</button></form>
                                @endunless
                                <form action="{{ route('admin.reviews.delete', $review) }}" method="POST" class="inline" data-confirm="Hapus ulasan dari {{ $review->reviewer }}?">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" type="submit">Hapus</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Belum ada ulasan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @break

        @case('harga')
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Produk</th><th>Harga normal</th><th>Harga promo (kosongkan bila tanpa promo)</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $product->name }}<br><small class="muted">{{ $product->grp }} · {{ $product->category }}</small></td>
                            <td colspan="3">
                                <form action="{{ route('admin.products.price', $product) }}" method="POST" class="admin-inline">
                                    @csrf @method('PATCH')
                                    <label class="sr-only" for="pr-{{ $product->id }}">Harga normal {{ $product->name }}</label>
                                    <input id="pr-{{ $product->id }}" type="number" name="price" min="1000" step="500" value="{{ $product->price }}" required>
                                    <label class="sr-only" for="pm-{{ $product->id }}">Harga promo {{ $product->name }}</label>
                                    <input id="pm-{{ $product->id }}" type="number" name="promo" min="0" step="500" value="{{ $product->promo }}" placeholder="Tanpa promo">
                                    <button class="btn btn-primary btn-sm" type="submit">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @break

        @case('stok')
            @foreach ($products as $product)
                <h2 class="h3">{{ $product->name }}</h2>
                <div class="stock-grid">
                    @foreach ($product->shades as $shade)
                        <form action="{{ route('admin.shades.stock', $shade) }}" method="POST" @class(['stock-card', 'low' => $shade->stock <= 5])>
                            @csrf @method('PATCH')
                            <span class="dot" style="background: {{ $shade->hex }}"></span>
                            <label for="sk-{{ $shade->id }}">{{ $shade->name }}</label>
                            <input id="sk-{{ $shade->id }}" type="number" name="stock" min="0" max="9999" value="{{ $shade->stock }}" required>
                            <button class="btn btn-primary btn-sm" type="submit">Simpan</button>
                        </form>
                    @endforeach
                </div>
            @endforeach
            @break

        @case('pesan')
            @forelse ($messages as $m)
                <article class="card msg">
                    <p><span class="tag">{{ $m->type === 'newsletter' ? 'Newsletter' : 'Pertanyaan' }}</span> <strong>{{ $m->email }}</strong> <small class="muted">{{ $m->created_at->translatedFormat('d M Y H:i') }}</small></p>
                    @if ($m->body)<p>{{ $m->body }}</p>@endif
                </article>
            @empty
                <p class="empty-inline">Belum ada pesan masuk.</p>
            @endforelse
            @break
    @endswitch
</div>
@endsection
