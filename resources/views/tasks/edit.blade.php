@extends('layouts.app')

@section('title', 'Редактирование задачи #' . $task->id)

@section('content')
    <h1 class="h3 mb-3">Редактирование задачи: {{ $task->title }}</h1>
    <div class="card">
        <div class="card-body">
            @include('tasks._form', ['action' => '/tasks/update/' . $task->id])
        </div>
    </div>
@endsection
