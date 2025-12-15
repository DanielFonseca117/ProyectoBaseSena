<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'freelancer_id',
        'rate',
        'cover_letter',
        'status'
    ];

    protected $casts = [
        'rate' => 'decimal:2'
    ];

    // Relación con el trabajo
    public function job()
    {
        return $this->belongsTo(JobWorkspace::class, 'job_id');
    }

    // Relación con el freelancer
    public function freelancer()
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeForFreelancer($query, $freelancerId)
    {
        return $query->where('freelancer_id', $freelancerId);
    }

    public function scopeForJob($query, $jobId)
    {
        return $query->where('job_id', $jobId);
    }

    // Métodos auxiliares
    public function accept()
    {
        // Rechazar todas las demás propuestas del mismo trabajo
        self::where('job_id', $this->job_id)
            ->where('id', '!=', $this->id)
            ->update(['status' => 'rejected']);

        // Aceptar esta propuesta
        $this->update(['status' => 'accepted']);

        // Asignar el trabajo al freelancer
        $this->job->assignToFreelancer($this->freelancer_id);
    }

    public function reject()
    {
        $this->update(['status' => 'rejected']);
    }
}
