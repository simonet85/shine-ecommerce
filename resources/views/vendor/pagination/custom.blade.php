@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="custom-pagination">
        {{-- Previous Page Link --}}
        <div class="pagination-left">
            @if ($paginator->onFirstPage())
                <span class="pagination-btn pagination-btn-disabled">
                    <i class="fas fa-chevron-left mr-2"></i>
                    Précédent
                </span>
            @else
                <button wire:click="previousPage" class="pagination-btn pagination-btn-prev">
                    <i class="fas fa-chevron-left mr-2"></i>
                    Précédent
                </button>
            @endif
        </div>

        {{-- Pagination Elements --}}
        <div class="pagination-center">
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="pagination-ellipsis">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="pagination-number pagination-number-active">{{ $page }}</span>
                        @else
                            <button wire:click="gotoPage({{ $page }})" class="pagination-number" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                {{ $page }}
                            </button>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        {{-- Next Page Link --}}
        <div class="pagination-right">
            @if ($paginator->hasMorePages())
                <button wire:click="nextPage" class="pagination-btn pagination-btn-next">
                    Suivant
                    <i class="fas fa-chevron-right ml-2"></i>
                </button>
            @else
                <span class="pagination-btn pagination-btn-disabled">
                    Suivant
                    <i class="fas fa-chevron-right ml-2"></i>
                </span>
            @endif
        </div>
    </nav>
@endif
