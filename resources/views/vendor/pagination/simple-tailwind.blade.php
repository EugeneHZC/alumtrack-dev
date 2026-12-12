@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex gap-2 items-center justify-between">

        @if ($paginator->onFirstPage())
            <span class="cursor-not-allowed">
                <span class="inline-flex items-center px-4 py-2 text-sm font-medium btn btn-secondary border border-gray-300 text-gray-500 w-fit leading-5 rounded-md pointer-events-none">
                    {!! __('pagination.previous') !!}
                </span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center px-4 py-2 text-sm font-medium btn btn-primary w-fit leading-5 rounded-md">
                {!! __('pagination.previous') !!}
            </a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center px-4 py-2 text-sm font-medium btn btn-primary w-fit leading-5 rounded-md">
                {!! __('pagination.next') !!}
            </a>
        @else
            <span class="cursor-not-allowed">
                <span class="inline-flex items-center px-4 py-2 text-sm font-medium btn btn-secondary border border-gray-300 text-gray-500 w-fit leading-5 rounded-md pointer-events-none">
                    {!! __('pagination.next') !!}
                </span>
            </span>
        @endif

    </nav>
@endif