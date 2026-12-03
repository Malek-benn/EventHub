<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function evenementsOrganises(): HasMany
    {
        return $this->hasMany(Evenement::class, 'organisateur_id');
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'user_id');
    }

    public function favoris(): HasMany
    {
        return $this->hasMany(Favori::class, 'user_id');
    }

    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class, 'user_id');
    }
}