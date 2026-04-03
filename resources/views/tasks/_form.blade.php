@csrf

<div class="form-group">
    <label for="title">Название задачи</label>
    <input
        type="text"
        id="title"
        name="title"
        value="{{ old('title', $task->title ?? '') }}"
        required
    >
</div>

<div class="form-group">
    <label for="description">Описание</label>
    <textarea id="description" name="description" rows="5">{{ old('description', $task->description ?? '') }}</textarea>
</div>

<div class="form-group">
    <label for="status">Статус</label>
    <select id="status" name="status" required>
        @foreach($statuses as $value => $label)
            <option value="{{ $value }}" @selected(old('status', $task->status ?? 'new') === $value)>
                {{ $label }}
            </option>
        @endforeach
    </select>
</div>

<div class="actions">
    <button type="submit" class="btn btn-primary">{{ $buttonText }}</button>
    <a href="{{ route('tasks.index') }}" class="btn">Отмена</a>
</div>
