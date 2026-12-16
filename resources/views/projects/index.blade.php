@extends('layouts.app')

@section('title', 'Проекты')

@section('content')
    <h1>Проекты</h1>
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
                    <td><a href="/projects/{{ $project->id }}">показать</a></td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection
