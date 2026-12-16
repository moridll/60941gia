@extends('layouts.app')

@section('title', 'Спринты')

@section('content')
    <h1>Спринты</h1>
    <p>Всего: {{ $sprints->count() }}</p>

    @if ($sprints->isEmpty())
        <p>Спринтов пока нет.</p>
    @else
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Проект</th>
                <th>Начало</th>
                <th>Окончание</th>
                <th>Статус</th>
                <th></th>
            </tr>
            @foreach ($sprints as $sprint)
                <tr>
                    <td>{{ $sprint->id }}</td>
                    <td>{{ $sprint->name }}</td>
                    <td>{{ $sprint->project?->name ?? '-' }}</td>
                    <td>{{ $sprint->start_date?->format('d.m.Y') }}</td>
                    <td>{{ $sprint->end_date?->format('d.m.Y') }}</td>
                    <td>{{ $sprint->status }}</td>
                    <td><a href="/sprints/{{ $sprint->id }}">показать</a></td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection
