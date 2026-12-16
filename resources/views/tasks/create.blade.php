@extends('layouts.app')

@section('title', 'Новая задача')

@section('content')
    <h1 class="h3 mb-3">Новая задача</h1>
    <div class="card">
        <div class="card-body">
            @include('tasks._form', ['action' => '/tasks'])
        </div>
    </div>
@endsection
