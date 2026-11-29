@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<div class="row" style="justify-content:space-between"><h1>Admin Dashboard</h1><form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn sm o">Keluar</button></form></div>
<div class="row"><span class="tag">{{ $orders->count() }} pesanan terakhir</span><span class="tag">Omzet: {{ rp($revenue) }}</span><span class="tag">{{ $pending->count() }} ulasan menunggu</span><span class="tag">{{ $products->count() }} produk</span></div>
<h2>Pesanan</h2>@forelse($orders as $o)<form class="box row" method="POST" action="{{ route('admin.order', $o) }}">@csrf<div style="flex:1;min-width:160px"><a href="{{ route('order.show', $o->number) }}"><b>{{ $o->number }}</b></a><br><span class="mut">{{ $o->name }} · {{ rp($o->total) }}</span></div>
<select name="status" style="width:auto">@foreach(['Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'] as $s)<option @selected($o->status == $s)>{{ $s }}</option>@endforeach</select>
<select name="payment_status" style="width:auto">@foreach(['Menunggu pembayaran', 'Lunas', 'Lunas (simulasi)'] as $s)<option @selected($o->payment_status == $s)>{{ $s }}</option>@endforeach</select>
<input name="tracking" value="{{ $o->tracking }}" placeholder="No. resi" style="width:150px"><button class="btn sm">Simpan</button></form>@empty<p class="mut">Belum ada pesanan.</p>@endforelse
<h2>Moderasi Ulasan</h2>@forelse($pending as $r)<div class="box">@include('partials.review', ['r' => $r])<div class="row"><form method="POST" action="{{ route('admin.approve', $r) }}">@csrf<button class="btn sm">Tampilkan</button></form>
<form method="POST" action="{{ route('admin.review.delete', $r) }}">@csrf @method('DELETE')<button class="btn sm o">Hapus</button></form></div></div>@empty<p class="mut">Tidak ada ulasan menunggu.</p>@endforelse
<h2>Produk, Harga & Stok</h2>@foreach($products as $p)<div class="box"><form method="POST" action="{{ route('admin.product', $p) }}" class="row">@csrf<b style="flex:1">{{ $p->name }}</b>
<input name="price" type="number" value="{{ $p->price }}" style="width:120px" title="Harga"><input name="promo" type="number" value="{{ $p->promo }}" style="width:80px" title="Promo %"><button class="btn sm">Simpan harga</button></form>
<div class="row" style="margin-top:8px">@foreach($p->shades as $s)<form method="POST" action="{{ route('admin.shade', $s) }}" class="row">@csrf<span class="dot" style="background:{{ $s->hex }}"></span><span class="mut">{{ $s->name }}</span><input name="stock" type="number" value="{{ $s->stock }}" class="sm-in" onchange="this.form.submit()"></form>@endforeach</div></div>@endforeach
<h2>Pesan Masuk</h2><table>@forelse($messages as $m)<tr><td><span class="tag">{{ $m->type }}</span></td><td>{{ $m->email }}</td><td>{{ $m->body }}</td></tr>@empty<tr><td class="mut">Belum ada pesan.</td></tr>@endforelse</table>
@endsection
