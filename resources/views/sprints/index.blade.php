@extends('layouts.app')

@section('title', 'Спринты')

@section('content')
    <h1 class="h3 mb-3">Спринты</h1>

    <p class="text-muted">Всего: {{ $sprints->count() }}</p>

    @if ($sprints->isEmpty())
        <div class="alert alert-info">Спринтов пока нет.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Проект</th>
                    <th>Начало</th>
                    <th>Окончание</th>
                    <th>Статус</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($sprints as $sprint)
                    <tr>
                        <td>{{ $sprint->id }}</td>
                        <td><a href="/sprints/{{ $sprint->id }}">{{ $sprint->name }}</a></td>
                        <td>{{ $sprint->project?->name ?? '-' }}</td>
                        <td>{{ $sprint->start_date?->format('d.m.Y') }}</td>
                        <td>{{ $sprint->end_date?->format('d.m.Y') }}</td>
                        <td><span class="badge bg-secondary">{{ $sprint->status }}</span></td>
                        <td class="text-end">
                            <a href="/sprints/{{ $sprint->id }}" class="btn btn-sm btn-secondary">Показать</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
