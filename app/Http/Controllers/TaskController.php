<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // ===== API =====
    public function index()
    {
        return Task::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
        ], [
            'title.required' => 'Введите название задачи',
        ]);

        $data['status'] = $data['status'] ? 1 : 0;

        $task = Task::create($data);

        if ($request->is('api/*')) {
            return response()->json($task, 201);
        }

        return redirect()->route('tasks.index');
    }

    public function show(Task $task)
    {
        return $task;
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => 'required|string',

        ], [
            'title.required' => 'Введите название задачи',

        ]);

        $data['status'] = $data['status'] ? 1 : 0;

        $task->update($data);

        if ($request->is('api/*')) {
            return response()->json($task);
        }

        return redirect()->route('tasks.index');
    }

    public function destroy(Request $request, Task $task)
    {
        $task->delete();

        if ($request->is('api/*')) {
            return response()->noContent();
        }

        return redirect()->route('tasks.index');
    }

    // ===== WEB =====
    public function webIndex()
    {
        $tasks = Task::orderBy('id', 'desc')->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function showWeb(Task $task)
    {
        return view('tasks.show', compact('task'));
    }
}
