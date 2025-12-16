<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobWorkspace extends Model
{
    use HasFactory;

    protected $table = 'jobs_workspace';

    protected $fillable = [
        'client_id',
        'title',
        'description',
        'budget',
        'duration',
        'category',
        'skills',
        'status',
        'assigned_freelancer_id',
        'started_at',
        'completed_at'
    ];

    protected $casts = [
        'skills' => 'array',
        'budget' => 'decimal:2',
        'started_at' => 'datetime',
        'completed_at' => 'datetime'
    ];

    // Relación con el cliente
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    // Relación con el freelancer asignado
    public function assignedFreelancer()
    {
        return $this->belongsTo(User::class, 'assigned_freelancer_id');
    }

    // Propuestas recibidas
    public function proposals()
    {
        return $this->hasMany(Proposal::class, 'job_id');
    }

    // Propuestas pendientes
    public function pendingProposals()
    {
        return $this->hasMany(Proposal::class, 'job_id')->where('status', 'pending');
    }

    // Calificaciones
    public function ratings()
    {
        return $this->hasMany(JobRating::class, 'job_id');
    }

    // Solicitud de completación
    public function completionRequest()
    {
        return $this->hasOne(JobCompletionRequest::class, 'job_id')->latest();
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in-progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeForClient($query, $clientId)
    {
        return $query->where('client_id', $clientId);
    }

    public function scopeForFreelancer($query, $freelancerId)
    {
        return $query->where('assigned_freelancer_id', $freelancerId);
    }

    // Métodos auxiliares
    public function canReceiveProposals()
    {
        return $this->status === 'published';
    }

    public function assignToFreelancer($freelancerId)
    {
        $this->update([
            'assigned_freelancer_id' => $freelancerId,
            'status' => 'in-progress',
            'started_at' => now()
        ]);
    }

    public function markAsCompleted()
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now()
        ]);
    }
}
