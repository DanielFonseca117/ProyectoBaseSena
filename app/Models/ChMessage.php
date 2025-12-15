<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Chatify\Traits\UUID;

class ChMessage extends Model
{
    use UUID;

    protected $fillable = [
        'from_id',
        'to_id',
        'body',
        'attachment',
        'seen'
    ];

    protected $casts = [
        'seen' => 'boolean',
    ];

    /**
     * Relación con el usuario remitente
     */
    public function from()
    {
        return $this->belongsTo(User::class, 'from_id');
    }

    /**
     * Relación con el usuario destinatario
     */
    public function to()
    {
        return $this->belongsTo(User::class, 'to_id');
    }

    /**
     * Scope para mensajes no leídos
     */
    public function scopeUnread($query)
    {
        return $query->where('seen', false);
    }

    /**
     * Scope para mensajes entre dos usuarios
     */
    public function scopeBetweenUsers($query, $userId1, $userId2)
    {
        return $query->where(function($q) use ($userId1, $userId2) {
            $q->where('from_id', $userId1)->where('to_id', $userId2);
        })->orWhere(function($q) use ($userId1, $userId2) {
            $q->where('from_id', $userId2)->where('to_id', $userId1);
        });
    }
}
