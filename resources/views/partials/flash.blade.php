@if (session('success'))
    <div class="container"><div class="alert alert-success" role="status">@include('partials.icon', ['name' => 'check', 'size' => 18]) {{ session('success') }}</div></div>
@endif
@if (session('error'))
    <div class="container"><div class="alert alert-error" role="alert">@include('partials.icon', ['name' => 'x', 'size' => 18]) {{ session('error') }}</div></div>
@endif
