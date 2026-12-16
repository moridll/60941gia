@extends('layouts.app')

@section('title', 'Ошибка')

@section('content')
    {{-- Сообщение об ошибке уже выведено общим блоком флэш-сессии в layouts/app.blade.php --}}
    <h1 class="h4 mb-3">Ошибка</h1>
    <a href="/" class="btn btn-secondary">На главную</a>
@endsection
