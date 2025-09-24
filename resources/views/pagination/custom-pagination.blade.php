@if ($paginator->hasPages())
    <div class="row my-4">
        <div class="col text-center">
            <div class="block-27">
                <ul>
                    <!-- Previous Page Link -->
                    @if ($paginator->onFirstPage())
                        <li><span>&lt;</span></li>
                    @else
                        <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev">&lt;</a></li>
                    @endif

                    <!-- Pagination Elements -->
                    @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active"><span>{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach

                    <!-- Next Page Link -->
                    @if ($paginator->hasMorePages())
                        <li><a href="{{ $paginator->nextPageUrl() }}" rel="next">&gt;</a></li>
                    @else
                        <li><span>&gt;</span></li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
@endif
