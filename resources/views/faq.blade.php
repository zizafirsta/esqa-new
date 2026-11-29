@extends('layouts.app')
@section('title', 'Pusat Bantuan')
@section('content')
<h1>Pusat Bantuan</h1><input placeholder="Cari jawaban…" data-filter>
@foreach($faq as [$q, $a])<details><summary>{{ $q }}</summary><p>{{ $a }}</p></details>@endforeach
<div class="two" style="margin-top:20px"><div class="box"><b>Hubungi kami</b><p>WhatsApp: 0812-3456-7890 · Email: cs@esqa-demo.id · Senin–Sabtu 09.00–17.00 WIB</p></div>
<form class="box" method="POST" action="{{ route('contact') }}">@csrf<b>Kirim keluhan / pertanyaan</b><select name="type"><option value="question">Pertanyaan</option><option value="complaint">Keluhan</option></select>
<input type="email" name="email" required placeholder="Email" value="{{ old('email') }}"><div class="err">{{ $errors->first('email') }}</div><textarea name="body" required placeholder="Pesan"></textarea><button class="btn sm">Kirim</button></form></div>
@endsection
