@if ($paginator->hasPages())
    <nav class="product-pagination" aria-label="Product page navigation">

        {{-- Previous page --}}
        @if ($paginator->onFirstPage())
            <span class="product-page is-disabled">Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}#catalog" class="product-page" rel="prev">
                Previous
            </a>
        @endif

        {{-- Page numbers --}}
        @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
            @if ($page === $paginator->currentPage())
                <span class="product-page is-active" aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $url }}#catalog" class="product-page">{{ $page }}</a>
            @endif
        @endforeach

        {{-- Next page --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}#catalog" class="product-page" rel="next">
                Next
            </a>
        @else
            <span class="product-page is-disabled">Next</span>
        @endif

    </nav>
@endif
