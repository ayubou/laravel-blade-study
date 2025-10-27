<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\TaskRequest;

class TaskController extends Controller
{
    // 一覧
    public function index()
    {
        // DBからtasksを新しい順で全取得
        $tasks = Task::orderBy('created_at', 'desc')->get();
        // ビューに渡す
        return view('tasks.index', compact('tasks'));
    }

    // 新規作成
    public function store(TaskRequest $request)
    {
        Task::create($request->validated());
        return redirect()->route('tasks.index')->with('status', 'タスクを追加しました');
    }

    // 更新
    public function update(TaskRequest $request, Task $task)
    {
        $task->update($request->validated());
        return redirect()->route('tasks.index')->with('status', 'タスクを更新しました');
    }

    // 削除
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('status', 'タスクを削除しました');
    }
}
