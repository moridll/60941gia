@extends('layouts.app')

@section('title', 'Задача #' . $task->id)

@section('content')
    <h1>Задача: {{ $task->title }}</h1>
    <p>ID: {{ $task->id }}</p>
    <p>Описание: {{ $task->description }}</p>
    <p>Проект: {{ $task->project?->name ?? '-' }}</p>
    <p>Спринт: {{ $task->sprint?->name ?? 'бэклог (без спринта)' }}</p>
    <p>Статус: {{ $task->status?->name ?? '-' }}</p>
    <p>Тип: {{ $task->type?->name ?? '-' }}</p>
    <p>Исполнитель: {{ $task->assignee?->name ?? 'не назначен' }}</p>
    <p>Автор: {{ $task->creator?->name ?? '-' }}</p>
    <p>Приоритет: {{ $task->priority }}</p>
    <p>Story points: {{ $task->story_points ?? '-' }}</p>
    <p>Дедлайн: {{ $task->due_date?->format('d.m.Y') ?? '-' }}</p>

    <h2>Метки задачи</h2>
    @if ($task->labels->isEmpty())
        <p>Меток нет.</p>
    @else
        <ul>
            @foreach ($task->labels as $label)
                <li>{{ $label->name }}</li>
            @endforeach
        </ul>
    @endif

    <h2>Комментарии</h2>
    @if ($task->comments->isEmpty())
        <p>Комментариев нет.</p>
    @else
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Автор</th>
                <th>Текст</th>
                <th>Дата</th>
            </tr>
            @foreach ($task->comments as $comment)
                <tr>
                    <td>{{ $comment->id }}</td>
                    <td>{{ $comment->user?->name ?? '-' }}</td>
                    <td>{{ $comment->body }}</td>
                    <td>{{ $comment->created_at?->format('d.m.Y H:i') }}</td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection
