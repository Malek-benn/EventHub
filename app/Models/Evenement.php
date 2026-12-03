<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Evenement extends Model
{
    protected $table = 'evenements';

    protected $fillable = [
        'titre',
        'description',
        'date',
        'lieu',
        'prix',
        'nombre_places',
        'categorie_id',
        'organisateur_id',
        'image',
    ];

    protected $casts = [
        'date' => 'datetime',
        'prix' => 'decimal:2',
    ];

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'categorie_id');
    }

    public function organisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organisateur_id');
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'evenement_id');
    }

    public function favoris(): HasMany
    {
        return $this->hasMany(Favori::class, 'evenement_id');
    }

    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class, 'evenement_id');
    }

    public function membresInscrits(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'inscriptions',
            'evenement_id',
            'user_id'
        )->withPivot('date_inscription')->withTimestamps();
    }
}