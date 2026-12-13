@extends('layouts.app')
@section('title', 'Halaman tidak ditemukan')
@section('content')
<div class="container narrow">
    <div class="empty-state">
        <p class="empty-emoji" aria-hidden="true">🫥</p>
        <h1>Halaman tidak ditemukan</h1>
        <p>Tautan mungkin salah atau halaman sudah dipindahkan.</p>
        <div class="actions-row center"><a href="{{ route('home') }}" class="btn btn-primary">Ke Beranda</a><a href="{{ route('shop') }}" class="btn btn-outline">Lihat Produk</a></div>
    </div>
</div>
@endsection
