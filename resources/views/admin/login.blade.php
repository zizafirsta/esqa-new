@extends('layouts.app')
@section('content')
<h1>Admin</h1>@if(session('err'))<div class="alert er">{{ session('err') }}</div>@endif
<form class="box" method="POST" action="{{ route('admin.auth') }}" style="max-width:360px">@csrf<label>Password</label><input type="password" name="password" required autofocus><br><br><button class="btn">Masuk</button></form>
@endsection
