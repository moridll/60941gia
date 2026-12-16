@extends('layouts.app')

@section('title', 'Проекты')

@section('content')
    <h1 class="h3 mb-3">Проекты</h1>

    <p class="text-muted">Всего: {{ $projects->count() }}</p>

    @if ($projects->isEmpty())
        <div class="alert alert-info">Проектов пока нет.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Описание</th>
                    <th>Владелец</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($projects as $project)
                    <tr>
                        <td>{{ $project->id }}</td>
                        <td><a href="/projects/{{ $project->id }}">{{ $project->name }}</a></td>
                        <td>{{ \Illuminate\Support\Str::limit($project->description, 60) }}</td>
                        <td>{{ $project->owner?->name ?? '-' }}</td>
                        <td class="text-end">
                            <a href="/projects/{{ $project->id }}" class="btn btn-sm btn-secondary">Показать</a>
                            <a href="/projects/destroy/{{ $project->id }}" class="btn btn-sm btn-danger"
                               onclick="return confirm('Удалить проект?')">Удалить</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
