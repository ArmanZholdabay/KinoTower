@if ($paginator->hasPages())
<style>
    .custom-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .custom-pagination-item {
        display: inline-block;
    }

    .custom-pagination-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 0 12px;
        border: none;
        border-radius: 12px;
        text-decoration: none;
        color: #1e3a5f;
        font-size: 15px;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(74, 144, 226, 0.1);
    }

    .custom-pagination-link:hover {
        background: linear-gradient(135deg, #4a90e2 0%, #1e3a5f 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(74, 144, 226, 0.3);
    }

    .custom-pagination-item.active .custom-pagination-link {
        background: linear-gradient(135deg, #4a90e2 0%, #1e3a5f 100%);
        color: white;
        box-shadow: 0 4px 16px rgba(74, 144, 226, 0.4);
    }

    .custom-pagination-item.active .custom-pagination-link:hover {
        background: linear-gradient(135deg, #1e3a5f 0%, #0f2942 100%);
        transform: translateY(-2px);
    }

    .custom-pagination-item.disabled .custom-pagination-link {
        color: #cbd5e0;
        cursor: not-allowed;
        pointer-events: none;
        background: rgba(255, 255, 255, 0.5);
        box-shadow: none;
    }

    .custom-pagination-arrow {
        width: 20px;
        height: 20px;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
    }
</style>

<nav>
    <ul class="custom-pagination">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <li class="custom-pagination-item disabled">
                <span class="custom-pagination-link">
                    <svg class="custom-pagination-arrow" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </span>
            </li>
        @else
            <li class="custom-pagination-item">
                <a href="{{ $paginator->previousPageUrl() }}" class="custom-pagination-link" rel="prev">
                    <svg class="custom-pagination-arrow" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </a>
            </li>
        @endif

        {{-- Pages --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <li class="custom-pagination-item disabled">
                    <span class="custom-pagination-link">{{ $element }}</span>
                </li>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="custom-pagination-item active">
                            <span class="custom-pagination-link">{{ $page }}</span>
                        </li>
                    @else
                        <li class="custom-pagination-item">
                            <a href="{{ $url }}" class="custom-pagination-link">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <li class="custom-pagination-item">
                <a href="{{ $paginator->nextPageUrl() }}" class="custom-pagination-link" rel="next">
                    <svg class="custom-pagination-arrow" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                </a>
            </li>
        @else
            <li class="custom-pagination-item disabled">
                <span class="custom-pagination-link">
                    <svg class="custom-pagination-arrow" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                </span>
            </li>
        @endif
    </ul>
</nav>
@endif

