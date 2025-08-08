@extends('layout')

@section('content')
    <h1>Список задач</h1>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary mb-3">Добавить задачу</a>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Заголовок</th>
            <th>Описание</th>
            <th>Статус</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($tasks as $task)
            <tr>
                <td>{{ $task->id }}</td>
                <td>{{ $task->title }}</td>
                <td>{{ $task->description }}</td>
                <td>{{ $task->status_text }}</td>
                <td>
                    <a href="{{ route('tasks.show', $task) }}" class="btn btn-info btn-sm">Просмотр</a>
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm">Редактировать</a>
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Нет задач</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
