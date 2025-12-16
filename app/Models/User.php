<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'activo',
        'avatar',
        'active_status',
        'dark_mode',
        'messenger_color',
        // Settings
        'email_notifications',
        'push_notifications',
        'marketing_notifications',
        'profile_visible',
        'show_activity',
        'allow_messages',
        'language',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'active_status' => 'boolean',
            'dark_mode' => 'boolean',
            // Settings
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'marketing_notifications' => 'boolean',
            'profile_visible' => 'boolean',
            'show_activity' => 'boolean',
            'allow_messages' => 'boolean',
        ];
    }

    public function entradas(){
        return $this->hasMany(Entrada::class);
    }

    // Trabajos publicados (como cliente)
    public function publishedJobs()
    {
        return $this->hasMany(JobWorkspace::class, 'client_id');
    }

    // Trabajos asignados (como freelancer)
    public function assignedJobs()
    {
        return $this->hasMany(JobWorkspace::class, 'assigned_freelancer_id');
    }

    // Propuestas enviadas (como freelancer)
    public function proposals()
    {
        return $this->hasMany(Proposal::class, 'freelancer_id');
    }

    // Calificaciones recibidas
    public function ratingsReceived()
    {
        return $this->hasMany(JobRating::class, 'rated_user');
    }

    // Calificaciones dadas
    public function ratingsGiven()
    {
        return $this->hasMany(JobRating::class, 'rated_by');
    }

    // Promedio de calificaciones
    public function averageRating()
    {
        return $this->ratingsReceived()->avg('rating');
    }

    // Notificaciones de workspace
    public function workspaceNotifications()
    {
        return $this->hasMany(WorkspaceNotification::class, 'user_id');
    }
}
