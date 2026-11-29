@extends('layouts.app')
@section('content')
<h1>E-Gift Card</h1><form class="box" method="POST" action="{{ route('contact') }}">@csrf<input type="hidden" name="type" value="question">
<p class="mut">Simulasi: permintaan gift card tersimpan sebagai pesan ke admin (belum ada pembayaran).</p>
<label>Nominal</label><select name="body"><option>Gift Card Rp100.000</option><option>Gift Card Rp250.000</option><option>Gift Card Rp500.000</option></select>
<label>Email penerima</label><input type="email" name="email" required><br><br><button class="btn">Minta Gift Card</button></form>
@endsection
