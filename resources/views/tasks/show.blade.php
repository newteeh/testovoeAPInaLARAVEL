@extends('layout')

@section('content')
    <h1>Просмотр задачи</h1>

    <ul class="list-group mb-3">
        <li class="list-group-item"><strong>ID:</strong> {{ $task->id }}</li>
        <li class="list-group-item"><strong>Заголовок:</strong> {{ $task->title }}</li>
        <li class="list-group-item"><strong>Описание:</strong> {{ $task->description }}</li>
        <li class="list-group-item"><strong>Статус:</strong> {{ $task->status_text }}</li>
    </ul>

    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Назад</a>
@endsection
