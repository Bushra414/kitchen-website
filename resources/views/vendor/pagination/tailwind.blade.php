@if ($paginator->hasPages())
<nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="ebadah-pagination">

    {{-- Mobile: simple previous/next --}}
    <div class="ebadah-pagination-mobile">
        @if ($paginator->onFirstPage())
            <span class="ebadah-pg-btn ebadah-pg-btn--disabled" aria-disabled="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
                {{ __('Previous') }}
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="ebadah-pg-btn" rel="prev">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
                {{ __('Previous') }}
            </a>
        @endif

        <span class="ebadah-pg-info">
            {{ __('Page') }} <strong>{{ $paginator->currentPage() }}</strong> {{ __('of') }} <strong>{{ $paginator->lastPage() }}</strong>
        </span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="ebadah-pg-btn" rel="next">
                {{ __('Next') }}
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </a>
        @else
            <span class="ebadah-pg-btn ebadah-pg-btn--disabled" aria-disabled="true">
                {{ __('Next') }}
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </span>
        @endif
    </div>

    {{-- Desktop: full paginator --}}
    <div class="ebadah-pagination-desktop">

        {{-- Prev Arrow --}}
        @if ($paginator->onFirstPage())
            <span class="ebadah-pg-btn ebadah-pg-btn--icon ebadah-pg-btn--disabled" aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="ebadah-pg-btn ebadah-pg-btn--icon" rel="prev" aria-label="{{ __('pagination.previous') }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </a>
        @endif

        {{-- Page Numbers --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="ebadah-pg-ellipsis" aria-hidden="true">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="ebadah-pg-num ebadah-pg-num--active" aria-current="page" aria-label="{{ __('pagination.current') }}, {{ __('page') }} {{ $page }}">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="ebadah-pg-num" aria-label="{{ __('Go to page') }} {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Arrow --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="ebadah-pg-btn ebadah-pg-btn--icon" rel="next" aria-label="{{ __('pagination.next') }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </a>
        @else
            <span class="ebadah-pg-btn ebadah-pg-btn--icon ebadah-pg-btn--disabled" aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </span>
        @endif

        {{-- Page count info --}}
        <span class="ebadah-pg-info" style="margin-left: 1rem;">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ number_format($paginator->total()) }}
        </span>

    </div>

</nav>
@endif
