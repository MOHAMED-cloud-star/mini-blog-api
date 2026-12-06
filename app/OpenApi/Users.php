<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/users',
    operationId: 'listUsers',
    summary: 'Lister les utilisateurs',
    description: 'Administrateur uniquement.',
    security: [['bearerAuth' => []]],
    tags: ['Utilisateurs'],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Lister les utilisateurs — succès.',
            content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/User')),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
        new OA\Response(response: 403, ref: '#/components/responses/Error403'),
    ],
)]
#[OA\Post(
    path: '/api/users',
    operationId: 'createUser',
    summary: 'Créer un utilisateur',
    description: 'Administrateur uniquement. Le rôle par défaut est user.',
    security: [['bearerAuth' => []]],
    tags: ['Utilisateurs'],
    requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/CreateUserRequest')),
    responses: [
        new OA\Response(
            response: 201,
            description: 'Créer un utilisateur — succès.',
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(ref: '#/components/schemas/UserResponse'),
                example: ['message' => 'Utilisateur créé avec succès', 'user' => Examples::USER],
            ),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
        new OA\Response(response: 403, ref: '#/components/responses/Error403'),
        new OA\Response(response: 422, ref: '#/components/responses/Error422'),
    ],
)]
#[OA\Get(
    path: '/api/users/{user}',
    operationId: 'showUser',
    summary: 'Consulter un utilisateur',
    description: 'Accessible au propriétaire et aux administrateurs.',
    security: [['bearerAuth' => []]],
    tags: ['Utilisateurs'],
    parameters: [new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1)],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Consulter un utilisateur — succès.',
            content: new OA\JsonContent(ref: '#/components/schemas/User'),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
        new OA\Response(response: 403, ref: '#/components/responses/Error403'),
        new OA\Response(response: 404, ref: '#/components/responses/Error404'),
    ],
)]
#[OA\Put(
    path: '/api/users/{user}',
    operationId: 'putUser',
    summary: 'Modifier un utilisateur',
    description: 'Accessible au propriétaire et aux administrateurs. Seuls les champs fournis sont modifiés. Le rôle est réservé aux administrateurs. Confirmer tout nouveau mot de passe.',
    security: [['bearerAuth' => []]],
    tags: ['Utilisateurs'],
    parameters: [new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1)],
    requestBody: new OA\RequestBody(required: false, content: new OA\JsonContent(ref: '#/components/schemas/UpdateUserRequest')),
    responses: [
        new OA\Response(
            response: 200,
            description: 'Modifier un utilisateur — succès.',
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(ref: '#/components/schemas/UserResponse'),
                example: ['message' => 'Utilisateur modifié avec succès', 'user' => Examples::USER],
            ),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
        new OA\Response(response: 403, ref: '#/components/responses/Error403'),
        new OA\Response(response: 404, ref: '#/components/responses/Error404'),
        new OA\Response(response: 422, ref: '#/components/responses/Error422'),
    ],
)]
#[OA\Patch(
    path: '/api/users/{user}',
    operationId: 'patchUser',
    summary: 'Modifier un utilisateur',
    description: 'Accessible au propriétaire et aux administrateurs. Seuls les champs fournis sont modifiés. Le rôle est réservé aux administrateurs. Confirmer tout nouveau mot de passe.',
    security: [['bearerAuth' => []]],
    tags: ['Utilisateurs'],
    parameters: [new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1)],
    requestBody: new OA\RequestBody(required: false, content: new OA\JsonContent(ref: '#/components/schemas/UpdateUserRequest')),
    responses: [
        new OA\Response(
            response: 200,
            description: 'Modifier un utilisateur — succès.',
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(ref: '#/components/schemas/UserResponse'),
                example: ['message' => 'Utilisateur modifié avec succès', 'user' => Examples::USER],
            ),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
        new OA\Response(response: 403, ref: '#/components/responses/Error403'),
        new OA\Response(response: 404, ref: '#/components/responses/Error404'),
        new OA\Response(response: 422, ref: '#/components/responses/Error422'),
    ],
)]
#[OA\Delete(
    path: '/api/users/{user}',
    operationId: 'deleteUser',
    summary: 'Supprimer un utilisateur',
    description: 'Administrateur uniquement. Le compte doit être distinct du compte connecté et sans publication ni commentaire.',
    security: [['bearerAuth' => []]],
    tags: ['Utilisateurs'],
    parameters: [new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1)],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Supprimer un utilisateur — succès.',
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(ref: '#/components/schemas/Message'),
                example: ['message' => 'Utilisateur supprimé avec succès'],
            ),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
        new OA\Response(response: 403, ref: '#/components/responses/Error403'),
        new OA\Response(response: 404, ref: '#/components/responses/Error404'),
        new OA\Response(response: 409, ref: '#/components/responses/Error409'),
    ],
)]
final class Users {}
