<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Доска задач (Scrum)')</title>
</head>
<body>
<p>
    <a href="/projects">Проекты</a> |
    <a href="/sprints">Спринты</a> |
    <a href="/tasks">Задачи</a>
    @if (auth()->check())
        | <strong>{{ auth()->user()->name }}</strong>
        | <form method="POST" action="/logout" style="display:inline">
            @csrf
            <button type="submit">Выйти</button>
        </form>
    @else
        | <a href="/login">Войти</a>
    @endif
</p>
<hr>
@yield('content')
</body>
</html>
