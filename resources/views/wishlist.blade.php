@extends('layouts.app')
@section('title', 'Wishlist')

@section('content')
{{-- Tujuan layar: melihat kembali produk yang disimpan dan membukanya untuk dibeli. --}}
<div class="container">
    @include('partials.breadcrumb', ['items' => ['Wishlist' => null]])
    <div class="page-head">
        <h1>Wishlist</h1>
        <p class="muted">Disimpan selama sesi browser ini aktif.</p>
    </div>
    @if ($products->isEmpty())
        <div class="empty-state">
            <p class="empty-emoji" aria-hidden="true">💗</p>
            <h2>Belum ada produk favorit</h2>
            <p>Tekan “Simpan ke Wishlist” di halaman produk untuk menyimpannya di sini.</p>
            <a href="{{ route('shop') }}" class="btn btn-primary">Mulai Belanja</a>
        </div>
    @else
        <div class="product-grid">
            @foreach ($products as $product)
                <div class="wish-item">
                    @include('partials.product-card')
                    <form action="{{ route('wishlist.toggle', $product) }}" method="POST">
                        @csrf
                        <button class="btn btn-ghost btn-block" type="submit">@include('partials.icon', ['name' => 'trash', 'size' => 16]) Hapus dari Wishlist</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
