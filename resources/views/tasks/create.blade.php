@extends('layouts.app')

@section('title', 'Создание задачи')

@section('content')
    <div class="header">
        <h1>Создание задачи</h1>
    </div>

    <form action="{{ route('tasks.store') }}" method="POST">
        @include('tasks._form', ['buttonText' => 'Сохранить'])
    </form>
@endsection
