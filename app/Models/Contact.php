<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'whatsapp_id',
        'phone',
        'name',
        'profile_name',
    ];

    /**
     * Un contacto tiene muchas conversaciones
     */
    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }
}