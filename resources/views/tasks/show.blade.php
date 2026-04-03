@extends('layouts.app')

@section('title', 'Просмотр задачи')

@section('content')
    <div class="header">
        <h1>Задача #{{ $task->id }}</h1>
        <a href="{{ route('tasks.index') }}" class="btn">К списку</a>
    </div>

    <p><strong>Название:</strong> {{ $task->title }}</p>
    <p>
        <strong>Статус:</strong>
        <span class="badge badge-{{ $task->status }}">
            {{ $statuses[$task->status] ?? $task->status }}
        </span>
    </p>
    <p><strong>Описание:</strong></p>
    <p>{{ $task->description ?: 'Без описания' }}</p>
    <p><strong>Создана:</strong> {{ $task->created_at->format('d.m.Y H:i') }}</p>
    <p><strong>Обновлена:</strong> {{ $task->updated_at->format('d.m.Y H:i') }}</p>

    <div class="actions">
        <a href="{{ route('tasks.edit', $task) }}" class="btn">Редактировать</a>
        <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Удалить задачу?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Удалить</button>
        </form>
    </div>
@endsection
