@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="page disabled" aria-disabled="true">‹ Sebelumnya</span>
        @else
            <a class="page" href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Sebelumnya</a>
        @endif
        @foreach (range(1, $paginator->lastPage()) as $p)
            @if ($p === $paginator->currentPage())
                <span class="page current" aria-current="page">{{ $p }}</span>
            @else
                <a class="page" href="{{ $paginator->url($p) }}">{{ $p }}</a>
            @endif
        @endforeach
        @if ($paginator->hasMorePages())
            <a class="page" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya ›</a>
        @else
            <span class="page disabled" aria-disabled="true">Berikutnya ›</span>
        @endif
    </nav>
@endif
