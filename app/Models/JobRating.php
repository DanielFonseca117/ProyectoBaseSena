<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobRating extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'rated_by',
        'rated_user',
        'rating',
        'comment'
    ];

    protected $casts = [
        'rating' => 'integer'
    ];

    // Relación con el trabajo
    public function job()
    {
        return $this->belongsTo(JobWorkspace::class, 'job_id');
    }

    // Usuario que califica
    public function rater()
    {
        return $this->belongsTo(User::class, 'rated_by');
    }

    // Usuario calificado
    public function ratedUser()
    {
        return $this->belongsTo(User::class, 'rated_user');
    }
}
