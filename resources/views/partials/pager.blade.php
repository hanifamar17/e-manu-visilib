<div class="mt-6 flex items-center justify-between text-xs text-soft">
  <div>Hal <span class="text-ink">{{ $items->currentPage() }}</span>/<span class="text-ink">{{ max(1, $items->lastPage()) }}</span> &middot; <span class="text-ink">{{ $items->total() }}</span> data</div>
  <div class="flex gap-4 uppercase">
    @if ($items->onFirstPage())<span class="opacity-30 select-none">&larr; Prev</span>
    @else<a data-lock href="{{ $items->previousPageUrl() }}" class="hover:text-ink cursor-pointer touch-manipulation select-none">&larr; Prev</a>@endif
    @if ($items->hasMorePages())<a data-lock href="{{ $items->nextPageUrl() }}" class="hover:text-ink cursor-pointer touch-manipulation select-none">Next &rarr;</a>
    @else<span class="opacity-30 select-none">Next &rarr;</span>@endif
  </div>
</div>
