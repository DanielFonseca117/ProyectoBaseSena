<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkspaceNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'job_id',
        'related_user_id',
        'message',
        'data',
        'read',
        'read_at'
    ];

    protected $casts = [
        'data' => 'array',
        'read' => 'boolean',
        'read_at' => 'datetime'
    ];

    // Usuario que recibe la notificación
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Trabajo relacionado
    public function job()
    {
        return $this->belongsTo(JobWorkspace::class, 'job_id');
    }

    // Usuario relacionado (quien genera la notificación)
    public function relatedUser()
    {
        return $this->belongsTo(User::class, 'related_user_id');
    }

    // Marcar como leída
    public function markAsRead()
    {
        $this->update([
            'read' => true,
            'read_at' => now()
        ]);
    }
}
