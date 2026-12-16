@extends('layouts.app')

@section('title', 'Редактирование задачи #' . $task->id)

@section('content')
    <h1>Редактирование задачи: {{ $task->title }}</h1>
    @include('tasks._form', ['action' => '/tasks/update/' . $task->id])
@endsection
