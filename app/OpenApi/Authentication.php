<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Post(
    path: '/api/register',
    operationId: 'register',
    summary: 'Inscrire un utilisateur',
    description: 'Crée un compte standard et délivre un jeton personnel. Accès public.',
    security: [],
    tags: ['Authentification'],
    requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/RegisterRequest')),
    responses: [
        new OA\Response(
            response: 201,
            description: 'Inscrire un utilisateur — succès.',
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(ref: '#/components/schemas/AuthResponse'),
                example: ['message' => 'Inscription réussie', 'user' => Examples::USER, 'token' => '<jeton-fictif>', 'token_type' => 'Bearer'],
            ),
        ),
        new OA\Response(response: 422, ref: '#/components/responses/Error422'),
        new OA\Response(response: 429, ref: '#/components/responses/Error429'),
    ],
)]
#[OA\Post(
    path: '/api/login',
    operationId: 'login',
    summary: 'Se connecter',
    description: 'Vérifie les identifiants et délivre un nouveau jeton personnel. Accès public.',
    security: [],
    tags: ['Authentification'],
    requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/LoginRequest')),
    responses: [
        new OA\Response(
            response: 200,
            description: 'Se connecter — succès.',
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(ref: '#/components/schemas/AuthResponse'),
                example: ['message' => 'Connexion réussie', 'user' => Examples::USER, 'token' => '<jeton-fictif>', 'token_type' => 'Bearer'],
            ),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/LoginDenied'),
        new OA\Response(response: 422, ref: '#/components/responses/Error422'),
        new OA\Response(response: 429, ref: '#/components/responses/Error429'),
    ],
)]
#[OA\Get(
    path: '/api/me',
    operationId: 'me',
    summary: 'Consulter son profil',
    description: 'Renvoie le compte associé au jeton courant.',
    security: [['bearerAuth' => []]],
    tags: ['Authentification'],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Consulter son profil — succès.',
            content: new OA\JsonContent(ref: '#/components/schemas/Profile'),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
    ],
)]
#[OA\Post(
    path: '/api/logout',
    operationId: 'logout',
    summary: 'Se déconnecter',
    description: 'Révoque le jeton utilisé pour cette requête.',
    security: [['bearerAuth' => []]],
    tags: ['Authentification'],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Se déconnecter — succès.',
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(ref: '#/components/schemas/Message'),
                example: ['message' => 'Déconnexion réussie'],
            ),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
    ],
)]
final class Authentication {}
