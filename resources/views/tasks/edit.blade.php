@extends('layouts.app')

@section('title', 'Редактирование задачи')

@section('content')
    <div class="header">
        <h1>Редактирование задачи #{{ $task->id }}</h1>
    </div>

    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @method('PUT')
        @include('tasks._form', ['buttonText' => 'Обновить'])
    </form>
@endsection
