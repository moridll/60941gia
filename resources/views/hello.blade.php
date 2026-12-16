@extends('layouts.app')

@section('title', 'Hello')

@section('content')
    <div class="alert alert-info">
        {{ $title }}
    </div>
@endsection
