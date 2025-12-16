<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobCompletionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'status',
        'rejection_reason',
        'submitted_at',
        'reviewed_at'
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime'
    ];

    // Relación con el trabajo
    public function job()
    {
        return $this->belongsTo(JobWorkspace::class, 'job_id');
    }
}
