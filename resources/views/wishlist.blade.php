@extends('layouts.app')
@section('content')
<h1>Wishlist</h1>
@forelse($products as $p)@if($loop->first)<div class="grid">@endif @include('partials.card', ['p' => $p]) @if($loop->last)</div>@endif
@empty<div class="box">Belum ada produk favorit. <a href="{{ route('shop') }}">Mulai belanja</a></div>@endforelse
@endsection
