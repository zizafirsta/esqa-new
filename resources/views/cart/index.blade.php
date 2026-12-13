@extends('layouts.app')
@section('title', 'Keranjang')

@section('content')
{{-- Tujuan layar: memeriksa isi belanja, mengubah jumlah, lalu lanjut ke checkout. --}}
<div class="container">
    @include('partials.checkout-steps', ['step' => 1])
    <h1>Keranjang</h1>

    @if ($lines->isEmpty())
        <div class="empty-state">
            <p class="empty-emoji" aria-hidden="true">🛍️</p>
            <h2>Keranjangmu masih kosong</h2>
            <p>Yuk temukan shade yang cocok untukmu.</p>
            <a href="{{ route('shop') }}" class="btn btn-primary">Mulai Belanja</a>
        </div>
    @else
        <div class="cart-layout">
            <ul class="cart-list">
                @foreach ($lines as $line)
                    <li class="cart-item">
                        <span class="cart-swatch" style="background: {{ $line->shade->hex }}" aria-hidden="true">{{ $line->product->emoji }}</span>
                        <div class="cart-info">
                            <a href="{{ route('product.show', ['product' => $line->product, 'shade_id' => $line->shade->id]) }}" class="cart-name">{{ $line->product->name }}</a>
                            <p class="small">Shade: <strong>{{ $line->shade->name }}</strong></p>
                            <p class="price">
                                <strong>{{ rupiah($line->final_price) }}</strong>
                                @if ($line->final_price < $line->unit_price)<s>{{ rupiah($line->unit_price) }}</s>@endif
                            </p>
                        </div>
                        <form action="{{ route('cart.update', $line->shade->id) }}" method="POST" class="cart-qty" data-autosubmit>
                            @csrf @method('PATCH')
                            <label for="qty-{{ $line->shade->id }}" class="sr-only">Jumlah {{ $line->product->name }} {{ $line->shade->name }}</label>
                            <select id="qty-{{ $line->shade->id }}" name="qty">
                                @for ($i = 1; $i <= $line->max_qty; $i++)<option value="{{ $i }}" @selected($i === $line->qty)>{{ $i }}</option>@endfor
                            </select>
                            <noscript><button class="btn btn-ghost">Ubah</button></noscript>
                        </form>
                        <p class="cart-line-total">{{ rupiah($line->line_total) }}</p>
                        <form action="{{ route('cart.remove', $line->shade->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="icon-btn" type="submit" aria-label="Hapus {{ $line->product->name }} {{ $line->shade->name }}">@include('partials.icon', ['name' => 'trash', 'size' => 18])<span>Hapus</span></button>
                        </form>
                    </li>
                @endforeach
            </ul>

            <aside class="summary card" aria-label="Ringkasan belanja">
                <h2>Ringkasan</h2>
                <dl>
                    <div><dt>Subtotal</dt><dd>{{ rupiah($summary['subtotal']) }}</dd></div>
                    @if ($summary['promo_discount'])<div class="discount"><dt>Hemat promo</dt><dd>−{{ rupiah($summary['promo_discount']) }}</dd></div>@endif
                    <div class="total"><dt>Total sementara</dt><dd>{{ rupiah($summary['subtotal'] - $summary['promo_discount']) }}</dd></div>
                </dl>
                @php $gap = config('esqa.free_shipping_min') - ($summary['subtotal'] - $summary['promo_discount']); @endphp
                <p class="small {{ $gap > 0 ? 'muted' : 'ok' }}">
                    {{ $gap > 0 ? 'Tambah '.rupiah($gap).' lagi untuk gratis ongkir reguler.' : 'Kamu dapat gratis ongkir reguler!' }}
                </p>
                <p class="small muted">Voucher & ongkir dihitung di langkah berikutnya.</p>
                <a href="{{ route('checkout') }}" class="btn btn-primary btn-lg btn-block">Lanjut ke Checkout</a>
                <p class="small center muted">Tanpa perlu daftar akun</p>
                <a href="{{ route('shop') }}" class="btn btn-ghost btn-block">Lanjut Belanja</a>
            </aside>
        </div>
    @endif
</div>
@endsection
