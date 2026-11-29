@extends('layouts.app')
@section('content')
<h1>Riwayat Pesanan</h1><p class="mut">Pembelian sebagai tamu — riwayat tersimpan di sesi browser ini.</p>
@forelse($orders as $o)@if($loop->first)<table>@endif<tr><td><a href="{{ route('order.show', $o->number) }}"><b>{{ $o->number }}</b></a><br><span class="mut">{{ $o->created_at->format('d/m/Y H:i') }}</span></td><td>{{ rp($o->total) }}</td><td><span class="tag">{{ $o->status }}</span> <span class="tag">{{ $o->payment_status }}</span></td></tr>@if($loop->last)</table>@endif
@empty<div class="box">Belum ada pesanan.</div>@endforelse
@endsection
