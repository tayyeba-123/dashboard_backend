<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use App\Models\Comment;

class TaskController extends Controller
{
    public function index(Request $request) 
    {
        $user = auth()->user();
        
        if ($user->role === 'admin') {
            // Admin sees all tasks
            return Task::with(['users', 'comments', 'attachments', 'status'])->get();
        } else {
            // Regular users see only their assigned tasks
            return $user->tasks()->with(['users', 'comments', 'attachments', 'status'])->get();
        }
    }

    public function store(Request $request) 
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
            'status_id' => 'nullable|integer|exists:statuses,id',
        ]);

        // Set default status if not provided
        if (!isset($validated['status_id'])) {
            $validated['status_id'] = 1; // Open
        }

        $task = Task::create($validated);

        // If user is not admin, automatically assign the task to them
        if (auth()->user()->role !== 'admin') {
            $task->users()->attach(auth()->id());
        }

        return response()->json($task->load(['users', 'comments', 'attachments', 'status']), 201);
    }

    public function show($id) 
    {
        $task = Task::with(['users', 'comments.user', 'attachments', 'status'])->findOrFail($id);
        
        // Check if user has permission to view this task
        if (auth()->user()->role !== 'admin' && 
            !$task->users->contains(auth()->id())) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        return $task;
    }

    public function update(Request $request, $id) 
    {
        $task = Task::findOrFail($id);
        
        // Check if user has permission to update this task
        if (auth()->user()->role !== 'admin' && 
            !$task->users->contains(auth()->id())) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'sometimes|required|in:low,medium,high',
            'due_date' => 'nullable|date',
            'status_id' => 'sometimes|required|integer|exists:statuses,id',
        ]);
        
        $task->update($validated);
        
        return response()->json($task->load(['users', 'comments', 'attachments', 'status']));
    }

    public function destroy($id) 
    {
        $task = Task::findOrFail($id);
        
        // Only admins can delete tasks
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        $task->delete();
        return response()->json(['message' => 'Task deleted successfully']);
    }
}