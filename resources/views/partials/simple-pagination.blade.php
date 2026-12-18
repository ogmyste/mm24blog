@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="join">
        @if ($paginator->onFirstPage())
            <button class="join-item btn btn-disabled" disabled aria-disabled="true">
                {!! __('pagination.previous') !!}
            </button>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="join-item btn" aria-label="{{ __('pagination.previous') }}">
                {!! __('pagination.previous') !!}
            </a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="join-item btn" aria-label="{{ __('pagination.next') }}">
                {!! __('pagination.next') !!}
            </a>
        @else
            <button class="join-item btn btn-disabled" disabled aria-disabled="true">
                {!! __('pagination.next') !!}
            </button>
        @endif
    </nav>
@endif
