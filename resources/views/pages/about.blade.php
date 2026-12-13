@extends('layouts.app')
@section('title', 'Tentang ESQA')

@section('content')
{{-- Tujuan layar: membangun kepercayaan terhadap merek (siapa ESQA, komitmen keamanan). --}}
<div class="container narrow">
    @include('partials.breadcrumb', ['items' => ['Tentang ESQA' => null]])
    <div class="page-head"><h1>Tentang ESQA</h1></div>
    <p class="lead">ESQA adalah merek kosmetik lokal Indonesia yang menghadirkan pilihan shade untuk beragam warna kulit.</p>
    <div class="about-grid">
        <div class="card">@include('partials.icon', ['name' => 'shield'])<h2 class="h3">Aman & transparan</h2><p>Nomor BPOM, kandungan, dan isi bersih ditampilkan di setiap produk <em>(data dummy pada prototipe)</em>.</p></div>
        <div class="card">@include('partials.icon', ['name' => 'palette'])<h2 class="h3">Shade inklusif</h2><p>Swatch konsisten dengan nama, tone, dan undertone untuk memudahkan memilih.</p></div>
        <div class="card">@include('partials.icon', ['name' => 'star'])<h2 class="h3">Ulasan jujur</h2><p>Ulasan dimoderasi dan diberi label Verified Purchase bagi pembeli.</p></div>
    </div>
    <p class="dummy-note">Halaman ini bagian dari prototipe tugas kuliah UX dan bukan situs resmi ESQA.</p>
    <div class="actions-row">
        <a href="{{ route('shop') }}" class="btn btn-primary">Mulai Belanja</a>
        <a href="{{ route('faq') }}" class="btn btn-outline">Baca FAQ</a>
    </div>
</div>
@endsection
