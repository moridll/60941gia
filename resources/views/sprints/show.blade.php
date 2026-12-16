@extends('layouts.app')

@section('title', 'Спринт #' . $sprint->id)

@section('content')
    <h1>Спринт: {{ $sprint->name }}</h1>
    <p>ID: {{ $sprint->id }}</p>
    <p>Проект: {{ $sprint->project?->name ?? '-' }}</p>
    <p>Начало: {{ $sprint->start_date?->format('d.m.Y') }}</p>
    <p>Окончание: {{ $sprint->end_date?->format('d.m.Y') }}</p>
    <p>Статус: {{ $sprint->status }}</p>

    <h2>Задачи спринта</h2>
    @if ($sprint->tasks->isEmpty())
        <p>Задач пока нет.</p>
    @else
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Заголовок</th>
                <th>Статус</th>
                <th>Исполнитель</th>
                <th></th>
            </tr>
            @foreach ($sprint->tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->status?->name ?? '-' }}</td>
                    <td>{{ $task->assignee?->name ?? '-' }}</td>
                    <td><a href="/tasks/{{ $task->id }}">показать</a></td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection
