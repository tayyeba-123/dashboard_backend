<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;   // ✅ Only HasFactory is needed here

    protected $fillable = [
        'title',
        'description',
        'priority',
        'due_date',
        'status_id',
    ];

    public function users() {
        return $this->belongsToMany(User::class, 'task_assignments');
    }

    public function comments() {
        return $this->hasMany(Comment::class);
    }

    public function attachments() {
        return $this->hasMany(TaskAttachment::class);
    }

    public function history() {
        return $this->hasMany(TaskHistory::class);
    }

    public function status() {
        return $this->belongsTo(Status::class);
    }
}
