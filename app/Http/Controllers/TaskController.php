<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Task;          // ✅ Import Task model
use App\Models\User;          // ✅ If you use User in this controller
use App\Models\Comment;       // ✅ If you use Comment in this controller


class TaskController extends Controller
{
    public function index() {
        return Task::with(['users','comments','attachments','status'])->get();
    }

    public function store(Request $request) {
        $task = Task::create($request->all());
        return response()->json($task, 201);
    }

    public function show($id) {
        return Task::with(['users','comments','attachments','status'])->findOrFail($id);
    }

    public function update(Request $request, $id) {
        $task = Task::findOrFail($id);
        $task->update($request->all());
        return response()->json($task);
    }

    public function destroy($id) {
        Task::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}
