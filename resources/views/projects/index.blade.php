@extends('layouts.app')

@section('title', 'Проекты')

@section('content')
    <h1>Проекты</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p><strong>{{ session('error') }}</strong></p>
    @endif

    <p>Всего: {{ $projects->count() }}</p>

    @if ($projects->isEmpty())
        <p>Проектов пока нет.</p>
    @else
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Описание</th>
                <th>Владелец</th>
                <th></th>
            </tr>
            @foreach ($projects as $project)
                <tr>
                    <td>{{ $project->id }}</td>
                    <td>{{ $project->name }}</td>
                    <td>{{ $project->description }}</td>
                    <td>{{ $project->owner?->name ?? '-' }}</td>
                    <td>
                        <a href="/projects/{{ $project->id }}">показать</a> |
                        <a href="/projects/destroy/{{ $project->id }}" onclick="return confirm('Удалить проект?')">Удалить</a>
                    </td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection
