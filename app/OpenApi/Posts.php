<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/posts',
    operationId: 'listPosts',
    summary: 'Lister les publications',
    description: 'Consultation publique. Ordre de création décroissant, sans pagination.',
    security: [],
    tags: ['Publications'],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Lister les publications — succès.',
            content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/PostWithCount')),
        ),
    ],
)]
#[OA\Post(
    path: '/api/posts',
    operationId: 'createPost',
    summary: 'Créer une publication',
    description: 'Tout utilisateur connecté peut publier en son nom.',
    security: [['bearerAuth' => []]],
    tags: ['Publications'],
    requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/CreatePostRequest')),
    responses: [
        new OA\Response(
            response: 201,
            description: 'Créer une publication — succès.',
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(ref: '#/components/schemas/PostResponse'),
                example: ['message' => 'Publication créée avec succès', 'post' => Examples::POST],
            ),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
        new OA\Response(response: 422, ref: '#/components/responses/Error422'),
    ],
)]
#[OA\Get(
    path: '/api/posts/{post}',
    operationId: 'showPost',
    summary: 'Consulter une publication',
    description: 'Consultation publique. Inclut l’auteur et le nombre de commentaires.',
    security: [],
    tags: ['Publications'],
    parameters: [new OA\Parameter(name: 'post', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1)],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Consulter une publication — succès.',
            content: new OA\JsonContent(ref: '#/components/schemas/PostWithCount'),
        ),
        new OA\Response(response: 404, ref: '#/components/responses/Error404'),
    ],
)]
#[OA\Put(
    path: '/api/posts/{post}',
    operationId: 'putPost',
    summary: 'Modifier une publication',
    description: 'Accessible au propriétaire et aux administrateurs. Seuls les champs fournis sont modifiés.',
    security: [['bearerAuth' => []]],
    tags: ['Publications'],
    parameters: [new OA\Parameter(name: 'post', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1)],
    requestBody: new OA\RequestBody(required: false, content: new OA\JsonContent(ref: '#/components/schemas/UpdatePostRequest')),
    responses: [
        new OA\Response(
            response: 200,
            description: 'Modifier une publication — succès.',
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(ref: '#/components/schemas/PostResponse'),
                example: ['message' => 'Publication modifiée avec succès', 'post' => Examples::POST],
            ),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
        new OA\Response(response: 403, ref: '#/components/responses/Error403'),
        new OA\Response(response: 404, ref: '#/components/responses/Error404'),
        new OA\Response(response: 422, ref: '#/components/responses/Error422'),
    ],
)]
#[OA\Patch(
    path: '/api/posts/{post}',
    operationId: 'patchPost',
    summary: 'Modifier une publication',
    description: 'Accessible au propriétaire et aux administrateurs. Seuls les champs fournis sont modifiés.',
    security: [['bearerAuth' => []]],
    tags: ['Publications'],
    parameters: [new OA\Parameter(name: 'post', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1)],
    requestBody: new OA\RequestBody(required: false, content: new OA\JsonContent(ref: '#/components/schemas/UpdatePostRequest')),
    responses: [
        new OA\Response(
            response: 200,
            description: 'Modifier une publication — succès.',
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(ref: '#/components/schemas/PostResponse'),
                example: ['message' => 'Publication modifiée avec succès', 'post' => Examples::POST],
            ),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
        new OA\Response(response: 403, ref: '#/components/responses/Error403'),
        new OA\Response(response: 404, ref: '#/components/responses/Error404'),
        new OA\Response(response: 422, ref: '#/components/responses/Error422'),
    ],
)]
#[OA\Delete(
    path: '/api/posts/{post}',
    operationId: 'deletePost',
    summary: 'Supprimer une publication',
    description: 'Accessible au propriétaire et aux administrateurs. La suppression entraîne celle des commentaires associés.',
    security: [['bearerAuth' => []]],
    tags: ['Publications'],
    parameters: [new OA\Parameter(name: 'post', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1)],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Supprimer une publication — succès.',
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(ref: '#/components/schemas/Message'),
                example: ['message' => 'Publication supprimée avec succès'],
            ),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
        new OA\Response(response: 403, ref: '#/components/responses/Error403'),
        new OA\Response(response: 404, ref: '#/components/responses/Error404'),
    ],
)]
final class Posts {}
