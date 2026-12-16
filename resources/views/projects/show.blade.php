@extends('layouts.app')

@section('title', 'Проект #' . $project->id)

@section('content')
    <h1 class="h3 mb-3">Проект: {{ $project->name }}</h1>

    <div class="card mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">ID</dt>
                <dd class="col-sm-9">{{ $project->id }}</dd>

                <dt class="col-sm-3">Описание</dt>
                <dd class="col-sm-9">{{ $project->description ?? '-' }}</dd>

                <dt class="col-sm-3">Владелец</dt>
                <dd class="col-sm-9">{{ $project->owner?->name ?? '-' }} ({{ $project->owner?->email ?? '-' }})</dd>
            </dl>
        </div>
    </div>

    <h2 class="h5">Спринты проекта</h2>
    @if ($project->sprints->isEmpty())
        <p class="text-muted">Спринтов пока нет.</p>
    @else
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Начало</th>
                    <th>Окончание</th>
                    <th>Статус</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($project->sprints as $sprint)
                    <tr>
                        <td>{{ $sprint->id }}</td>
                        <td><a href="/sprints/{{ $sprint->id }}">{{ $sprint->name }}</a></td>
                        <td>{{ $sprint->start_date?->format('d.m.Y') }}</td>
                        <td>{{ $sprint->end_date?->format('d.m.Y') }}</td>
                        <td><span class="badge bg-secondary">{{ $sprint->status }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
