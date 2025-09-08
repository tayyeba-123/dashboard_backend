<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $taskId)
    {
        $comment = Comment::create([
            'task_id' => $taskId,
            'user_id' => auth()->id(),
            'comment_text' => $request->comment_text,
        ]);

        return response()->json($comment, 201);
    }
}
