@if ($paginator->hasPages())
<nav class="flex items-center justify-between px-4 py-3 border-t border-white/5" role="navigation">
    <p class="text-xs text-[#4a6a90]">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }} &middot; {{ $paginator->total() }} total</p>
    <div class="flex items-center gap-2">
        @if ($paginator->onFirstPage())
            <span class="p-1.5 text-[#1e3050]"><x-icon.chevron-left class="w-4 h-4" /></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="p-1.5 rounded text-[#8ab4d4] hover:text-white hover:bg-white/5"><x-icon.chevron-left class="w-4 h-4" /></a>
        @endif
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="p-1.5 rounded text-[#8ab4d4] hover:text-white hover:bg-white/5"><x-icon.chevron-right class="w-4 h-4" /></a>
        @else
            <span class="p-1.5 text-[#1e3050]"><x-icon.chevron-right class="w-4 h-4" /></span>
        @endif
    </div>
</nav>
@endif
