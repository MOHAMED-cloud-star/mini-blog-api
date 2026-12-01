<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'title',
    'date',
    'categorie',
    'description',
    'image',
    'short_image',
    'galerie'
])]
class Post extends Model
{
    /**
     * Conversion des attributs.
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'galerie' => 'array',
        ];
    }

    /**
     * Auteur de la publication.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Commentaires de la publication.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}