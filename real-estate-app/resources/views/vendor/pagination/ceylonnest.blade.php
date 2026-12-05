@if ($paginator->hasPages())
    <nav class="pagination-nav" role="navigation" aria-label="Pagination Navigation">
        <div style="font-size:0.86rem; color:var(--text-muted);" class="tabular-nums">
            Showing <strong>{{ $paginator->firstItem() }}</strong> to <strong>{{ $paginator->lastItem() }}</strong>
            of <strong>{{ $paginator->total() }}</strong> listings
        </div>

        <ul class="pagination-list">
            @if ($paginator->onFirstPage())
                <li><span class="page-item-link disabled" aria-disabled="true">&lsaquo; Prev</span></li>
            @else
                <li><a class="page-item-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo; Prev</a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="page-item-link disabled">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span class="page-item-link active" aria-current="page">{{ $page }}</span></li>
                        @else
                            <li><a class="page-item-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li><a class="page-item-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Next &rsaquo;</a></li>
            @else
                <li><span class="page-item-link disabled" aria-disabled="true">Next &rsaquo;</span></li>
            @endif
        </ul>
    </nav>
@endif
