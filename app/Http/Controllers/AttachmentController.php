<?php

namespace App\Http\Controllers;

use App\Models\TaskAttachment;
use Illuminate\Http\Request;

class AttachmentController extends Controller
{
    public function store(Request $request, $taskId)
    {
        $file = $request->file('attachment');
        $path = $file->store('attachments', 'public');

        $attachment = TaskAttachment::create([
            'task_id'   => $taskId,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
        ]);

        return response()->json($attachment, 201);
    }
}
