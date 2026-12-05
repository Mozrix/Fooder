@if ($paginator->hasPages())
    <div class="admin-pagination-footer">
        <div class="admin-pagination-info">
            Menampilkan <strong>{{ $paginator->firstItem() ?? 0 }} - {{ $paginator->lastItem() ?? 0 }}</strong> dari <strong>{{ $paginator->total() }}</strong> data
        </div>
        <div class="admin-pagination-controls">
            @if ($paginator->onFirstPage())
                <span class="admin-page-btn disabled" aria-disabled="true" aria-label="Halaman sebelumnya">
                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="admin-page-btn" rel="prev" aria-label="Halaman sebelumnya">
                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="admin-page-ellipsis">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="admin-page-btn active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="admin-page-btn" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="admin-page-btn" rel="next" aria-label="Halaman berikutnya">
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </a>
            @else
                <span class="admin-page-btn disabled" aria-disabled="true" aria-label="Halaman berikutnya">
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </span>
            @endif
        </div>
    </div>
@endif
