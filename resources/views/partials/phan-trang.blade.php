@if ($paginator->hasPages())
    <nav class="thanh-phan-trang" role="navigation" aria-label="Phân trang danh sách">
        <div class="thanh-phan-trang__tom-tat">
            Hiển thị {{ $paginator->firstItem() }} - {{ $paginator->lastItem() }} / {{ $paginator->total() }} mục
        </div>

        <ul class="thanh-phan-trang__danh-sach">
            @if ($paginator->onFirstPage())
                <li><span class="nut-phan-trang nut-phan-trang--vo-hieu" aria-disabled="true">Trước</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" class="nut-phan-trang" rel="prev">Trước</a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="nut-phan-trang nut-phan-trang--cham">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <li><span class="nut-phan-trang nut-phan-trang--dang-chon" aria-current="page">{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}" class="nut-phan-trang">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" class="nut-phan-trang" rel="next">Sau</a></li>
            @else
                <li><span class="nut-phan-trang nut-phan-trang--vo-hieu" aria-disabled="true">Sau</span></li>
            @endif
        </ul>
    </nav>
@endif
