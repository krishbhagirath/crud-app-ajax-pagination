@if ($paginator->hasPages())
    <nav style="margin-top: 20px; text-align: center;">
        <ul style="list-style: none; padding: 5px; display: inline-flex; gap: 20px;">

            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li>
                    <span style="padding: 8px 12px; background: #dee2e6; color: #6c757d; border-radius: 5px;">&lsaquo;</span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}"
                       style="padding: 8px 12px; background: #007bff; color: white; border-radius: 5px; text-decoration: none;">
                        &lsaquo;
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)

                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li>
                        <span style="padding: 8px 12px; background: #f1f1f1; color: #6c757d; border-radius: 5px;">{{ $element }}</span>
                    </li>
                @endif

                {{-- Page Numbers --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span style="padding: 8px 12px; background: #343a40; color: white; border-radius: 5px;">{{ $page }}</span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}"
                                   style="padding: 8px 12px; background: #007bff; color: white; border-radius: 5px; text-decoration: none;">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}"
                       style="padding: 8px 12px; background: #007bff; color: white; border-radius: 5px; text-decoration: none;">
                        &rsaquo;
                    </a>
                </li>
            @else
                <li>
                    <span style="padding: 8px 12px; background: #dee2e6; color: #6c757d; border-radius: 5px;">&rsaquo;</span>
                </li>
            @endif

        </ul>
    </nav>
@endif
