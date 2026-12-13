<nav class="breadcrumb" aria-label="Lokasi halaman">
    <a href="{{ route('home') }}">Beranda</a>
    @foreach ($items as $label => $url)
        <span aria-hidden="true">›</span>
        @if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span aria-current="page">{{ $label }}</span>@endif
    @endforeach
</nav>
