@php($perPage = (int) ($perPage ?? request()->input('perpage', 5)))

@if ($paginator->hasPages())
    <nav aria-label="Страницы" class="mb-3">
        <ul class="pagination">

            {{-- Ссылка на предыдущую страницу --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">&laquo; Назад</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo; Назад</a>
                </li>
            @endif

            {{-- Нумерованные ссылки на страницы --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled">
                        <span class="page-link">{{ $element }}</span>
                    </li>
                @elseif (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Ссылка на следующую страницу --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Далее &raquo;</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">Далее &raquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif

{{-- Форма выбора количества элементов на странице --}}
<form method="GET" action="/{{ request()->path() }}" class="row g-2 align-items-end mb-3">
    <div class="col-auto">
        <label for="perpage" class="col-form-label">Записей на странице:</label>
        <select name="perpage" id="perpage" class="form-select">
            @foreach ([5, 10, 15, 25] as $option)
                <option value="{{ $option }}" @selected($perPage === $option)>
                    {{ $option }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Применить</button>
    </div>
</form>
