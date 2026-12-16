@php($perPage = (int) ($perPage ?? request()->input('perpage', 5)))

@if ($paginator->hasPages())
    <p>
        {{-- Ссылка на предыдущую страницу --}}
        @if ($paginator->onFirstPage())
            <span>&laquo;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">&laquo; Назад</a>
        @endif

        {{-- Нумерованные ссылки на страницы --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span>{{ $element }}</span>
            @elseif (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <strong>{{ $page }}</strong>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Ссылка на следующую страницу --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">Далее &raquo;</a>
        @else
            <span>&raquo;</span>
        @endif
    </p>
@endif

{{-- Форма выбора количества элементов на странице --}}
<form method="GET" action="/{{ request()->path() }}">
    <label for="perpage">Записей на странице:</label>
    <select name="perpage" id="perpage">
        @foreach ([5, 10, 15, 25] as $option)
            <option value="{{ $option }}" @selected($perPage === $option)>
                {{ $option }}
            </option>
        @endforeach
    </select>
    <button type="submit">Применить</button>
</form>
