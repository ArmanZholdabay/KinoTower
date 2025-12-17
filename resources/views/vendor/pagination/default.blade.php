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

        .pagination li {
            display: inline-block !important;
            margin: 0 !important;
        }

        .pagination a,
        .pagination span {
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
        }

        .pagination svg {
            width: 18px !important;
            height: 18px !important;
        }

        .pagination .active span {
            background: #1a202c !important;
            color: white !important;
        }

        .pagination a:hover {
            background: #f7fafc !important;
            color: #1a202c !important;
        }

        .pagination .active a:hover,
        .pagination .active span:hover {
            background: #1a202c !important;
            color: white !important;
        }

        .pagination .disabled span {
            color: #cbd5e0 !important;
            cursor: not-allowed !important;
            background: transparent !important;
        }

        .pagination .disabled span:hover {
            background: transparent !important;
        }
    </style>
    <nav>
        <ul class="pagination">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                    <span aria-hidden="true">@lang('pagination.previous')</span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">@lang('pagination.previous')</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="disabled" aria-disabled="true"><span>{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active" aria-current="page"><span>{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">@lang('pagination.next')</a>
                </li>
            @else
                <li class="disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                    <span aria-hidden="true">@lang('pagination.next')</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
