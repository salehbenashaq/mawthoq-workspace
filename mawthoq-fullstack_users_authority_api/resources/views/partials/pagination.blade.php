@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="التنقل بين الصفحات">
        @if ($paginator->onFirstPage())
            <span class="page-link disabled" aria-disabled="true">السابق</span>
        @else
            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">السابق</a>
        @endif

        <span class="page-status">
            صفحة {{ $paginator->currentPage() }} من {{ $paginator->lastPage() }}
        </span>

        @if ($paginator->hasMorePages())
            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">التالي</a>
        @else
            <span class="page-link disabled" aria-disabled="true">التالي</span>
        @endif
    </nav>
@endif
