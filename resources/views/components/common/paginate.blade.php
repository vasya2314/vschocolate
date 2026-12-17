@props(['data'])
<div class="flex flex-wrap items-center justify-between gap-2 border-t border-gray-200 bg-white px-4 py-3 text-sm text-gray-600">
    <span>Показано {{ $data->firstItem() }}–{{ $data->lastItem() }} из {{ $data->total() }}</span>
    @if($data->hasPages())
        <nav aria-label="Страницы" class="flex gap-1">
            @if(!$data->onFirstPage())
                <a class="page-link" href="{{ $data->previousPageUrl() }}" aria-label="Назад"><i class="bi bi-chevron-left"></i></a>
            @endif
            @foreach($data->getUrlRange(max(1, $data->currentPage()-2), min($data->lastPage(), $data->currentPage()+2)) as $page => $url)
                <a class="page-link" @if($data->currentPage() === $page) aria-current="page" @endif href="{{ $url }}">{{ $page }}</a>
            @endforeach
            @if($data->hasMorePages())
                <a class="page-link" href="{{ $data->nextPageUrl() }}" aria-label="Вперёд"><i class="bi bi-chevron-right"></i></a>
            @endif
        </nav>
    @endif
</div>
