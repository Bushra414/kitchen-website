@if ($paginator->hasPages())
<nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="ebadah-pagination">
    <div class="ebadah-pagination-desktop">
        @if ($paginator->onFirstPage())
            <span class="ebadah-pg-btn ebadah-pg-btn--icon ebadah-pg-btn--disabled" aria-disabled="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="ebadah-pg-btn ebadah-pg-btn--icon" rel="prev">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </a>
        @endif

        <span class="ebadah-pg-info" style="margin: 0 0.75rem;">{{ __('Page') }} {{ $paginator->currentPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="ebadah-pg-btn ebadah-pg-btn--icon" rel="next">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </a>
        @else
            <span class="ebadah-pg-btn ebadah-pg-btn--icon ebadah-pg-btn--disabled" aria-disabled="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </span>
        @endif
    </div>
</nav>
@endif
