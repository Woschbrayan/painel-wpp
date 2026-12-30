@props(['items'])
@if ($items->hasPages())
    <nav class="flex items-center justify-between gap-4 border-t border-stone-200 px-4 py-3" aria-label="{{ __('Page navigation') }}">
        @if ($items->onFirstPage())
            <span class="btn text-stone-400" aria-hidden="true">{{ __('Previous') }}</span>
        @else
            <a class="btn btn-secondary" href="{{ $items->previousPageUrl() }}" rel="prev">{{ __('Previous') }}</a>
        @endif
        <span class="text-sm text-stone-600">{{ __('Page :current of :last', ['current' => $items->currentPage(), 'last' => $items->lastPage()]) }}</span>
        @if ($items->hasMorePages())
            <a class="btn btn-secondary" href="{{ $items->nextPageUrl() }}" rel="next">{{ __('Next') }}</a>
        @else
            <span class="btn text-stone-400" aria-hidden="true">{{ __('Next') }}</span>
        @endif
    </nav>
@endif
