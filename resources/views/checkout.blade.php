@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<h1>Checkout</h1><div class="steps"><span class="on">1 Data</span><span class="on">2 Pengiriman</span><span class="on">3 Pembayaran</span></div>
<p class="mut">Tidak perlu akun — checkout sebagai tamu.</p>
<form class="two" method="POST" action="{{ route('checkout.store') }}" id="cof" data-quote="{{ route('quote') }}" novalidate>@csrf
<div>@foreach(['name' => ['Nama lengkap', 'text'], 'email' => ['Email', 'email'], 'phone' => ['No. telepon (08…)', 'tel'], 'address' => ['Alamat lengkap', 'text'], 'province' => ['Provinsi', 'text'], 'city' => ['Kota/Kabupaten', 'text'], 'district' => ['Kecamatan', 'text'], 'postal' => ['Kode pos', 'text']] as $k => [$l, $t])
<label>{{ $l }}</label><input name="{{ $k }}" type="{{ $t }}" value="{{ old($k) }}" required><div class="err">{{ $errors->first($k) }}</div>@endforeach
<label>Metode pengiriman</label><select name="shipping" id="ship">@foreach(config('esqa.shipping') as $k => [$n, $c])<option value="{{ $k }}" @selected(old('shipping') == $k)>{{ $n }} – {{ rp($c) }}</option>@endforeach</select>
<label>Metode pembayaran</label><select name="payment_method"><option>Transfer Bank</option><option>E-Wallet</option></select>
<label><input type="checkbox" name="tc" value="1" style="width:auto"> Saya setuju dengan <a href="{{ route('faq') }}" target="_blank">ketentuan ringkas & privasi</a></label><div class="err">{{ $errors->first('tc') }}</div></div>
<div class="box aside-sticky"><b>Ringkasan Pesanan</b>@foreach($items as $i)<p>{{ $i->product->name }} ({{ $i->shade->name }}) ×{{ $i->qty }}<br><span class="mut">{{ rp($i->product->final_price * $i->qty) }}</span></p>@endforeach
<div class="row"><input id="vc" name="voucher" placeholder="Kode voucher (ESQA10)" style="flex:1"><button type="button" class="btn sm" id="vbtn">Pakai</button></div><div id="sum"></div><button class="btn" style="width:100%;margin-top:10px">Place Order</button></div></form>
@endsection
