@extends('layouts.app')

@section('title', 'Новая задача')

@section('content')
    <h1>Новая задача</h1>
    @include('tasks._form', ['action' => '/tasks'])
@endsection
