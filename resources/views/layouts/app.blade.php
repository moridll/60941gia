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
</p>
<hr>
@yield('content')
</body>
</html>
