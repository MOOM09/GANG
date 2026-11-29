@if ($paginator->hasPages())
    <nav class="gang-pagination" role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        <div class="gang-pagination-summary">
            @if ($paginator->firstItem())
                {{ __('Showing :first–:last of :total', ['first' => $paginator->firstItem(), 'last' => $paginator->lastItem(), 'total' => $paginator->total()]) }}
            @endif
        </div>
        <div class="gang-pagination-links">
            @if ($paginator->onFirstPage())
                <span class="gang-page-control" aria-disabled="true">{{ __('Previous') }}</span>
            @else
                <a class="gang-page-control" rel="prev" href="{{ $paginator->previousPageUrl() }}">
                    <span aria-hidden="true">{{ app()->isLocale('ar') ? '→' : '←' }}</span> {{ __('Previous') }}
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="gang-page-control" aria-disabled="true">{{ $element }}</span>
                @else
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <span class="gang-page-number" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="gang-page-number" href="{{ $url }}" aria-label="{{ __('Page :number', ['number' => $page]) }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="gang-page-control" rel="next" href="{{ $paginator->nextPageUrl() }}">
                    {{ __('Next') }} <span aria-hidden="true">{{ app()->isLocale('ar') ? '←' : '→' }}</span>
                </a>
            @else
                <span class="gang-page-control" aria-disabled="true">{{ __('Next') }}</span>
            @endif
        </div>
    </nav>
@endif
