@extends('layouts.app')
@section('title', 'E-Gift Card')

@section('content')
{{-- Tujuan layar: memperkenalkan E-Gift Card (tampilan saja, belum dapat dibeli). --}}
<div class="container narrow">
    @include('partials.breadcrumb', ['items' => ['E-Gift Card' => null]])
    <div class="page-head"><h1>E-Gift Card</h1><p class="lead">Hadiah kecantikan untuk orang tersayang, dikirim lewat email.</p></div>
    <p class="alert alert-info">Fitur pembelian E-Gift Card belum tersedia di prototipe ini (hanya tampilan).</p>
    <div class="gift-grid">
        @foreach ([50000, 100000, 250000] as $value)
            <div class="gift-card">
                <span class="gift-logo">ESQA</span>
                <span class="gift-value">{{ rupiah($value) }}</span>
                <small>Berlaku 6 bulan</small>
            </div>
        @endforeach
    </div>
    <div class="actions-row">
        <button class="btn btn-primary" type="button" disabled aria-disabled="true">Beli E-Gift Card (segera hadir)</button>
        <a href="{{ route('shop') }}" class="btn btn-outline">Belanja Produk</a>
    </div>
</div>
@endsection
