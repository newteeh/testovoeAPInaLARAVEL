@extends('layout')

@section('content')
    <h1>Создать задачу</h1>
    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Заголовок</label>
            <input type="text" name="title"
                   class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title') }}">
            @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Статус</label>
            <select name="status" class="form-control">
                <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>В ожидании</option>
                <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Выполнено</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Сохранить</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Назад</a>
    </form>
@endsection
