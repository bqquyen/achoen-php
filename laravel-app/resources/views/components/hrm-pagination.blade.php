@props(['rows'])
@if($rows->hasPages())
<nav class="hrm-pagination" aria-label="Phân trang">
    @if($rows->onFirstPage())<span aria-disabled="true">‹ Trước</span>@else<a href="{{ $rows->previousPageUrl() }}">‹ Trước</a>@endif
    @foreach(range(max(1, $rows->currentPage() - 2), min($rows->lastPage(), $rows->currentPage() + 2)) as $page)
        @if($page === $rows->currentPage())<span class="current" aria-current="page">{{ $page }}</span>
        @else<a href="{{ $rows->url($page) }}">{{ $page }}</a>@endif
    @endforeach
    @if($rows->hasMorePages())<a href="{{ $rows->nextPageUrl() }}">Sau ›</a>@else<span aria-disabled="true">Sau ›</span>@endif
</nav>
@endif
