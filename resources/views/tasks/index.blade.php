@extends('layouts.app')

@section('title', 'Список задач')

@section('content')
    <div class="header">
        <h1>Список задач</h1>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Новая задача</a>
    </div>

    <form method="GET" action="{{ route('tasks.index') }}" class="filters">
        <input
            type="text"
            name="search"
            placeholder="Поиск по названию"
            value="{{ $currentSearch }}"
        >
        <select name="status">
            <option value="">Все статусы</option>
            @foreach($statuses as $value => $label)
                <option value="{{ $value }}" @selected($currentStatus === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn">Применить</button>
    </form>

    @if($tasks->count())
        <table class="table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            @foreach($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->title }}</td>
                    <td>
                        <span class="badge badge-{{ $task->status }}">
                            {{ $statuses[$task->status] ?? $task->status }}
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('tasks.show', $task) }}" class="btn">Открыть</a>
                            <a href="{{ route('tasks.edit', $task) }}" class="btn">Редактировать</a>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Удалить задачу?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $tasks->links() }}
        </div>
    @else
        <p>Задач пока нет.</p>
    @endif
@endsection
