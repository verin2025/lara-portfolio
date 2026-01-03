@if ($paginator->hasPages())
    <div style="text-align: center; margin-top: 30px;">
        <div style="display: inline-flex; gap: 10px;">
            {{-- Previous Page Link --}}
            @if (!$paginator->onFirstPage())
                <a href="{{ $paginator->previousPageUrl() }}" style="padding: 8px 16px; background: #3b82f6; color: white; border-radius: 4px; text-decoration: none;">
                    ← Назад
                </a>
            @endif

            {{-- Page Numbers --}}
            @foreach ($elements as $element)
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span style="padding: 8px 12px; background: #1e40af; color: white; border-radius: 4px;">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" style="padding: 8px 12px; background: #e5e7eb; color: #374151; border-radius: 4px; text-decoration: none;">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" style="padding: 8px 16px; background: #3b82f6; color: white; border-radius: 4px; text-decoration: none;">
                    Вперед →
                </a>
            @endif
        </div>
    </div>
@endif