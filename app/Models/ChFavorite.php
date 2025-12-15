<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Chatify\Traits\UUID;

class ChFavorite extends Model
{
    use UUID;

    protected $fillable = [
        'user_id',
        'favorite_id'
    ];

    /**
     * Relación con el usuario que marca favorito
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relación con el usuario marcado como favorito
     */
    public function favorite()
    {
        return $this->belongsTo(User::class, 'favorite_id');
    }
}
