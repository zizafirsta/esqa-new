@extends('layouts.admin')
@section('title', 'Masuk')
@section('content')
<div class="container narrow-sm">
    <form action="{{ route('admin.login.post') }}" method="POST" class="card login-card" novalidate>
        @csrf
        <h1>Masuk Admin</h1>
        <p class="muted small">Gunakan password dari variabel <code>ADMIN_PASSWORD</code> di file <code>.env</code>.</p>
        <label class="field">
            <span>Password</span>
            <input type="password" name="password" autocomplete="current-password" required autofocus @error('password') aria-invalid="true" @enderror>
            @error('password')<span class="field-error">{{ $message }}</span>@enderror
        </label>
        <button class="btn btn-primary btn-block" type="submit">Masuk</button>
    </form>
</div>
@endsection
