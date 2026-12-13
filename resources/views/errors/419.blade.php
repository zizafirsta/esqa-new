@extends('layouts.app')
@section('title', 'Sesi berakhir')
@section('content')
<div class="container narrow">
    <div class="empty-state">
        <h1>Sesi halaman sudah berakhir</h1>
        <p>Muat ulang halaman lalu coba lagi.</p>
        <a href="{{ url()->previous() }}" class="btn btn-primary">Kembali</a>
    </div>
</div>
@endsection
