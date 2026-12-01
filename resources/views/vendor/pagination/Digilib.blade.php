@if ($paginator->hasPages())
<div class="pg-wrap">
    <div class="pg-info">Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} akun</div>

    {{-- Prev --}}
    @if ($paginator->onFirstPage())
        <div class="pg-btn disabled">‹</div>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" class="pg-btn">‹</a>
    @endif

    {{-- Pages --}}
    @foreach ($elements as $element)
        @if (is_string($element))
            <div class="pg-dots">…</div>
        @endif
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <div class="pg-btn active">{{ $page }}</div>
                @else
                    <a href="{{ $url }}" class="pg-btn">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="pg-btn">›</a>
    @else
        <div class="pg-btn disabled">›</div>
    @endif
</div>
@endif