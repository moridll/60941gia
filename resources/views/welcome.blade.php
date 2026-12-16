@extends('layouts.app')

@section('title', 'Доска задач (Scrum)')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body text-center py-5">
                    <h1 class="h3 mb-3">Доска задач (Scrum)</h1>
                    <p class="lead text-muted mb-4">
                        Учебное приложение: проекты, спринты, задачи, метки и комментарии.
                    </p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <a href="/projects" class="btn btn-primary">Проекты</a>
                        <a href="/sprints" class="btn btn-outline-primary">Спринты</a>
                        <a href="/tasks" class="btn btn-outline-primary">Задачи</a>
                    </div>
                    <hr>
                    <p class="text-muted small mb-0">
                        Laravel {{ app()->version() }} · PostgreSQL · Bootstrap 5
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
