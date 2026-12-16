@extends('layouts.app')

@section('title', 'Метка #' . $label->id)

@section('content')
    <h1>Метка: {{ $label->name }}</h1>
    <p>ID: {{ $label->id }}</p>
    <p>Цвет: {{ $label->color ?? '-' }}</p>

    <h2>Задачи с этой меткой</h2>
    @if ($label->tasks->isEmpty())
        <p>Задач с этой меткой нет.</p>
    @else
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Заголовок</th>
                <th>Спринт</th>
                <th>Статус</th>
            </tr>
            @foreach ($label->tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td><a href="/tasks/{{ $task->id }}">{{ $task->title }}</a></td>
                    <td>{{ $task->sprint?->name ?? 'бэклог' }}</td>
                    <td>{{ $task->status?->name ?? '-' }}</td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection
