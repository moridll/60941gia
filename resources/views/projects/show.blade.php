@extends('layouts.app')

@section('title', 'Проект #' . $project->id)

@section('content')
    <h1>Проект: {{ $project->name }}</h1>
    <p>ID: {{ $project->id }}</p>
    <p>Описание: {{ $project->description }}</p>
    <p>Владелец: {{ $project->owner?->name ?? '-' }} ({{ $project->owner?->email ?? '-' }})</p>

    <h2>Спринты проекта</h2>
    @if ($project->sprints->isEmpty())
        <p>Спринтов пока нет.</p>
    @else
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Начало</th>
                <th>Окончание</th>
                <th>Статус</th>
            </tr>
            @foreach ($project->sprints as $sprint)
                <tr>
                    <td>{{ $sprint->id }}</td>
                    <td>{{ $sprint->name }}</td>
                    <td>{{ $sprint->start_date?->format('d.m.Y') }}</td>
                    <td>{{ $sprint->end_date?->format('d.m.Y') }}</td>
                    <td>{{ $sprint->status }}</td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection
