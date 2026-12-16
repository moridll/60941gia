@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    @if (auth()->check())
        <h1>Привет, {{ auth()->user()->name }}!</h1>
        <p>Вы вошли в систему. Выйти можно по кнопке «Выйти» в шапке страницы.</p>
    @else
        <h1>Вход</h1>

        @if ($errors->any())
            <p><strong>Ошибки:</strong></p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <hr>
        @endif

        <form method="POST" action="/authenticate">
            @csrf

            <p>
                <label for="email">E-mail:</label><br>
                <input type="email" id="email" name="email" value="{{ old('email') }}">
            </p>

            <p>
                <label for="password">Пароль:</label><br>
                <input type="password" id="password" name="password">
            </p>

            <p>
                <label>
                    <input type="checkbox" name="remember" value="1">
                    Запомнить меня
                </label>
            </p>

            <p>
                <button type="submit">Войти</button>
            </p>
        </form>
    @endif
@endsection
