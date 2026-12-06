<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/comments',
    operationId: 'listComments',
    summary: 'Lister les commentaires',
    description: 'Consultation publique. Ordre de création décroissant, sans pagination.',
    security: [],
    tags: ['Commentaires'],
    parameters: [new OA\Parameter(name: 'post_id', description: 'Identifiant d’une publication existante.', in: 'query', schema: new OA\Schema(type: 'integer'), example: 1)],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Lister les commentaires — succès.',
            content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/CommentWithCount')),
        ),
        new OA\Response(response: 422, ref: '#/components/responses/Error422'),
    ],
)]
#[OA\Post(
    path: '/api/comments',
    operationId: 'createComment',
    summary: 'Créer un commentaire',
    description: 'Tout utilisateur connecté peut commenter ou répondre en indiquant comment_id.',
    security: [['bearerAuth' => []]],
    tags: ['Commentaires'],
    requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/CreateCommentRequest')),
    responses: [
        new OA\Response(
            response: 201,
            description: 'Créer un commentaire — succès.',
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(ref: '#/components/schemas/CommentResponse'),
                example: ['message' => 'Commentaire créé avec succès', 'comment' => Examples::COMMENT],
            ),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
        new OA\Response(response: 422, ref: '#/components/responses/Error422'),
    ],
)]
#[OA\Get(
    path: '/api/comments/{comment}',
    operationId: 'showComment',
    summary: 'Consulter un commentaire',
    description: 'Consultation publique. Inclut les réponses directes et leurs auteurs.',
    security: [],
    tags: ['Commentaires'],
    parameters: [new OA\Parameter(name: 'comment', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1)],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Consulter un commentaire — succès.',
            content: new OA\JsonContent(ref: '#/components/schemas/CommentDetails'),
        ),
        new OA\Response(response: 404, ref: '#/components/responses/Error404'),
    ],
)]
#[OA\Put(
    path: '/api/comments/{comment}',
    operationId: 'putComment',
    summary: 'Modifier un commentaire',
    description: 'Accessible au propriétaire et aux administrateurs. Seuls les champs fournis sont modifiés.',
    security: [['bearerAuth' => []]],
    tags: ['Commentaires'],
    parameters: [new OA\Parameter(name: 'comment', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1)],
    requestBody: new OA\RequestBody(required: false, content: new OA\JsonContent(ref: '#/components/schemas/UpdateCommentRequest')),
    responses: [
        new OA\Response(
            response: 200,
            description: 'Modifier un commentaire — succès.',
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(ref: '#/components/schemas/CommentResponse'),
                example: ['message' => 'Commentaire modifié avec succès', 'comment' => Examples::COMMENT],
            ),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
        new OA\Response(response: 403, ref: '#/components/responses/Error403'),
        new OA\Response(response: 404, ref: '#/components/responses/Error404'),
        new OA\Response(response: 422, ref: '#/components/responses/Error422'),
    ],
)]
#[OA\Patch(
    path: '/api/comments/{comment}',
    operationId: 'patchComment',
    summary: 'Modifier un commentaire',
    description: 'Accessible au propriétaire et aux administrateurs. Seuls les champs fournis sont modifiés.',
    security: [['bearerAuth' => []]],
    tags: ['Commentaires'],
    parameters: [new OA\Parameter(name: 'comment', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1)],
    requestBody: new OA\RequestBody(required: false, content: new OA\JsonContent(ref: '#/components/schemas/UpdateCommentRequest')),
    responses: [
        new OA\Response(
            response: 200,
            description: 'Modifier un commentaire — succès.',
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(ref: '#/components/schemas/CommentResponse'),
                example: ['message' => 'Commentaire modifié avec succès', 'comment' => Examples::COMMENT],
            ),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
        new OA\Response(response: 403, ref: '#/components/responses/Error403'),
        new OA\Response(response: 404, ref: '#/components/responses/Error404'),
        new OA\Response(response: 422, ref: '#/components/responses/Error422'),
    ],
)]
#[OA\Delete(
    path: '/api/comments/{comment}',
    operationId: 'deleteComment',
    summary: 'Supprimer un commentaire',
    description: 'Accessible au propriétaire et aux administrateurs. Les réponses descendantes sont également supprimées.',
    security: [['bearerAuth' => []]],
    tags: ['Commentaires'],
    parameters: [new OA\Parameter(name: 'comment', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1)],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Supprimer un commentaire — succès.',
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(ref: '#/components/schemas/Message'),
                example: ['message' => 'Commentaire supprimé avec succès'],
            ),
        ),
        new OA\Response(response: 401, ref: '#/components/responses/Error401'),
        new OA\Response(response: 403, ref: '#/components/responses/Error403'),
        new OA\Response(response: 404, ref: '#/components/responses/Error404'),
    ],
)]
final class Comments {}
