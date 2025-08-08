@extends('layout')

@section('content')
    <h1>Редактировать задачу</h1>
    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Заголовок</label>
            <input type="text" name="title"
                   class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title', $task->title) }}">
            @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea name="description" class="form-control">{{ old('description', $task->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Статус</label>
            <select name="status" class="form-control">
                <option value="0" {{ old('status', $task->status) == 0 ? 'selected' : '' }}>В ожидании</option>
                <option value="1" {{ old('status', $task->status) == 1 ? 'selected' : '' }}>Выполнено</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Обновить</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Назад</a>
    </form>
@endsection
