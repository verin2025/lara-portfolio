@if ($paginator->hasPages())
    <nav style="display: flex; justify-content: center;">
        <ul style="display: flex; list-style: none; padding: 0; margin: 0; gap: 5px;">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li style="opacity: 0.5;">
                    <span style="display: block; padding: 8px 16px; background: #e5e7eb; color: #6b7280; border-radius: 6px; text-decoration: none; cursor: not-allowed;">
                        &laquo; Назад
                    </span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" style="display: block; padding: 8px 16px; background: #3b82f6; color: white; border-radius: 6px; text-decoration: none;">
                        &laquo; Назад
                    </a>
                </li>
            @endif

            {{-- Page Numbers --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li style="opacity: 0.5;">
                        <span style="display: block; padding: 8px 12px; background: #e5e7eb; color: #6b7280; border-radius: 6px;">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span style="display: block; padding: 8px 12px; background: #1e40af; color: white; border-radius: 6px; font-weight: bold;">{{ $page }}</span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}" style="display: block; padding: 8px 12px; background: #3b82f6; color: white; border-radius: 6px; text-decoration: none;">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" style="display: block; padding: 8px 16px; background: #3b82f6; color: white; border-radius: 6px; text-decoration: none;">
                        Вперед &raquo;
                    </a>
                </li>
            @else
                <li style="opacity: 0.5;">
                    <span style="display: block; padding: 8px 16px; background: #e5e7eb; color: #6b7280; border-radius: 6px; text-decoration: none; cursor: not-allowed;">
                        Вперед &raquo;
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif