@if ($paginator->hasPages())
    <style>
        .pagination {
            display: flex !important;
            justify-content: center !important;
            gap: 8px !important;
            list-style: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .pagination .page-item {
            display: inline-block !important;
            margin: 0 !important;
        }

        .pagination .page-link {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 40px !important;
            height: 40px !important;
            padding: 0 12px !important;
            border: none !important;
            border-radius: 8px !important;
            text-decoration: none !important;
            color: #1a202c !important;
            font-size: 16px !important;
            font-weight: 500 !important;
            line-height: 1 !important;
            background: transparent !important;
            transition: all 0.2s ease !important;
            box-shadow: none !important;
        }

        .pagination svg {
            width: 18px !important;
            height: 18px !important;
        }

        .pagination .page-item.active .page-link {
            background: #1a202c !important;
            color: white !important;
            border: none !important;
        }

        .pagination .page-link:hover {
            background: #f7fafc !important;
            color: #1a202c !important;
            border: none !important;
        }

        .pagination .page-item.active .page-link:hover {
            background: #1a202c !important;
            color: white !important;
        }

        .pagination .page-item.disabled .page-link {
            color: #cbd5e0 !important;
            cursor: not-allowed !important;
            background: transparent !important;
            border: none !important;
        }

        .pagination .page-item.disabled .page-link:hover {
            background: transparent !important;
        }
    </style>
    <nav>
        <ul class="pagination">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                    <span class="page-link" aria-hidden="true">&lsaquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true"><span class="page-link">{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                    <span class="page-link" aria-hidden="true">&rsaquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
