@extends('layouts.app')

@section('title', 'Ошибка')

@section('content')
    <h1>Ошибка</h1>
    <p>{{ session('error', 'Неизвестная ошибка.') }}</p>
    <p><a href="/">На главную</a></p>
@endsection
