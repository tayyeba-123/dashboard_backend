<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function assign(Request $request, $taskId)
    {
        $task = Task::findOrFail($taskId);
        $task->users()->sync($request->user_ids); // Assign multiple users
        return response()->json(['message' => 'Users assigned successfully']);
    }

    public function getUsers()
    {
        return response()->json(\App\Models\User::all());
    }

    public function analytics()
    {
        return response()->json([
            'total_tasks' => \App\Models\Task::count(),
            'completed'   => \App\Models\Task::whereHas('status', fn($q) => $q->where('name','Completed'))->count(),
            'pending'     => \App\Models\Task::whereHas('status', fn($q) => $q->where('name','Open'))->count(),
        ]);
    }
}
