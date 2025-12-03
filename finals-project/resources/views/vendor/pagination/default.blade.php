@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" style="display:flex;gap:0.35rem;align-items:center;flex-wrap:wrap;">
        {{-- First Page Link --}}
        @if ($paginator->onFirstPage())
            <span style="opacity:0.45;cursor:not-allowed;">First</span>
        @else
            <a href="{{ $paginator->url(1) }}" rel="first" style="padding:0.3rem 0.65rem;border-radius:999px;background:rgba(255,255,255,0.06);border:1px solid rgba(148,163,184,0.2);text-decoration:none;color:inherit;">First</a>
        @endif

        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span style="opacity:0.45;cursor:not-allowed;">Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" style="padding:0.3rem 0.65rem;border-radius:999px;background:rgba(255,255,255,0.06);border:1px solid rgba(148,163,184,0.2);text-decoration:none;color:inherit;">Previous</a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span style="opacity:0.6;padding:0.3rem 0.65rem;">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" style="padding:0.3rem 0.65rem;border-radius:999px;background:rgba(255,255,255,0.12);border:1px solid rgba(148,163,184,0.35);font-weight:600;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="padding:0.3rem 0.65rem;border-radius:999px;background:rgba(255,255,255,0.06);border:1px solid rgba(148,163,184,0.2);text-decoration:none;color:inherit;">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" style="padding:0.3rem 0.65rem;border-radius:999px;background:rgba(255,255,255,0.06);border:1px solid rgba(148,163,184,0.2);text-decoration:none;color:inherit;">Next</a>
        @else
            <span style="opacity:0.45;cursor:not-allowed;">Next</span>
        @endif

        {{-- Last Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->url($paginator->lastPage()) }}" rel="last" style="padding:0.3rem 0.65rem;border-radius:999px;background:rgba(255,255,255,0.06);border:1px solid rgba(148,163,184,0.2);text-decoration:none;color:inherit;">Last</a>
        @else
            <span style="opacity:0.45;cursor:not-allowed;">Last</span>
        @endif
    </nav>
@endif
