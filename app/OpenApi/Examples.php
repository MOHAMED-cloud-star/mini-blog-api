<?php

namespace App\OpenApi;

final class Examples
{
    public const USER = [
        'id' => 1,
        'name' => 'Camille Martin',
        'email' => 'camille@example.test',
        'contact' => null,
        'localisation' => null,
        'role' => 'user',
        'email_verified_at' => null,
        'created_at' => '2026-12-06T00:00:00.000000Z',
        'updated_at' => '2026-12-06T00:00:00.000000Z',
    ];

    public const POST = [
        'id' => 1,
        'user_id' => 1,
        'title' => 'Carnet de terrain',
        'date' => '2026-12-06T00:00:00.000000Z',
        'categorie' => 'Campus',
        'description' => 'Compte rendu de la visite.',
        'image' => null,
        'short_image' => null,
        'galerie' => null,
        'created_at' => '2026-12-06T00:00:00.000000Z',
        'updated_at' => '2026-12-06T00:00:00.000000Z',
        'user' => ['id' => 1, 'name' => 'Camille Martin'],
    ];

    public const COMMENT = [
        'id' => 1,
        'user_id' => 1,
        'post_id' => 1,
        'comment_id' => null,
        'date' => '2026-12-06T00:00:00.000000Z',
        'message' => 'Merci pour ce récit.',
        'type' => 'commentaire',
        'image' => null,
        'created_at' => '2026-12-06T00:00:00.000000Z',
        'updated_at' => '2026-12-06T00:00:00.000000Z',
        'user' => ['id' => 1, 'name' => 'Camille Martin'],
        'post' => ['id' => 1, 'title' => 'Carnet de terrain'],
    ];
}
