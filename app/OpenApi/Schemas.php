<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'User',
    type: 'object',
    required: ['id', 'name', 'email', 'email_verified_at', 'contact', 'localisation', 'role', 'created_at', 'updated_at'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Camille Martin', maxLength: 255),
        new OA\Property(property: 'email', type: 'string', example: 'camille@example.test', format: 'email', maxLength: 255, description: 'Adresse unique.'),
        new OA\Property(property: 'contact', type: 'string', example: '0102030405', maxLength: 30, nullable: true),
        new OA\Property(property: 'localisation', type: 'string', example: 'Abidjan', maxLength: 255, nullable: true),
        new OA\Property(property: 'role', type: 'string', example: 'user', enum: ['admin', 'user']),
        new OA\Property(property: 'email_verified_at', type: 'string', example: '2026-12-06T00:00:00.000000Z', format: 'date-time', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', example: '2026-12-06T00:00:00.000000Z', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', example: '2026-12-06T00:00:00.000000Z', format: 'date-time'),
    ],
)]
#[OA\Schema(
    schema: 'Author',
    type: 'object',
    required: ['id', 'name'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Camille Martin', maxLength: 255),
    ],
)]
#[OA\Schema(
    schema: 'PostSummary',
    type: 'object',
    required: ['id', 'title'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'title', type: 'string', example: 'Carnet de terrain', maxLength: 255),
    ],
)]
#[OA\Schema(
    schema: 'Post',
    type: 'object',
    required: ['id', 'user_id', 'title', 'date', 'categorie', 'description', 'created_at', 'updated_at', 'user'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'user_id', type: 'integer', example: 1),
        new OA\Property(property: 'title', type: 'string', example: 'Carnet de terrain', maxLength: 255),
        new OA\Property(property: 'date', type: 'string', example: '2026-12-06T00:00:00.000000Z', format: 'date-time'),
        new OA\Property(property: 'categorie', type: 'string', example: 'Campus', maxLength: 255),
        new OA\Property(property: 'description', type: 'string', example: 'Compte rendu de la visite.'),
        new OA\Property(property: 'image', type: 'string', example: 'couverture.jpg', maxLength: 255, nullable: true),
        new OA\Property(property: 'short_image', type: 'string', example: 'couverture.jpg', maxLength: 255, nullable: true),
        new OA\Property(property: 'galerie', oneOf: [
            new OA\Schema(type: 'array', nullable: true, items: new OA\Items(type: 'string', minLength: 1, maxLength: 255)),
            new OA\Schema(type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'string', minLength: 1, maxLength: 255)),
        ], example: ['campus.jpg']),
        new OA\Property(property: 'created_at', type: 'string', example: '2026-12-06T00:00:00.000000Z', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', example: '2026-12-06T00:00:00.000000Z', format: 'date-time'),
        new OA\Property(property: 'user', ref: '#/components/schemas/Author'),
    ],
)]
#[OA\Schema(
    schema: 'PostWithCount',
    type: 'object',
    required: ['comments_count'],
    allOf: [new OA\Schema(ref: '#/components/schemas/Post')],
    properties: [
        new OA\Property(property: 'comments_count', type: 'integer', example: 1),
    ],
)]
#[OA\Schema(
    schema: 'Comment',
    type: 'object',
    required: ['id', 'user_id', 'post_id', 'comment_id', 'date', 'message', 'image', 'type', 'created_at', 'updated_at', 'user'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'user_id', type: 'integer', example: 1),
        new OA\Property(property: 'post_id', type: 'integer', example: 1),
        new OA\Property(property: 'comment_id', type: 'integer', example: null, nullable: true, description: 'Commentaire parent de la même publication. Omettre ou envoyer null pour un commentaire principal.'),
        new OA\Property(property: 'date', type: 'string', example: '2026-12-06T00:00:00.000000Z', format: 'date-time'),
        new OA\Property(property: 'message', type: 'string', example: 'Merci pour ce récit.'),
        new OA\Property(property: 'image', type: 'string', example: 'couverture.jpg', maxLength: 255, nullable: true),
        new OA\Property(property: 'type', type: 'string', example: 'commentaire', enum: ['commentaire', 'reponse']),
        new OA\Property(property: 'created_at', type: 'string', example: '2026-12-06T00:00:00.000000Z', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', example: '2026-12-06T00:00:00.000000Z', format: 'date-time'),
        new OA\Property(property: 'user', ref: '#/components/schemas/Author'),
    ],
)]
#[OA\Schema(
    schema: 'CommentWithPost',
    type: 'object',
    required: ['post'],
    allOf: [new OA\Schema(ref: '#/components/schemas/Comment')],
    properties: [
        new OA\Property(property: 'post', ref: '#/components/schemas/PostSummary'),
    ],
)]
#[OA\Schema(
    schema: 'CommentWithCount',
    type: 'object',
    required: ['replies_count'],
    allOf: [new OA\Schema(ref: '#/components/schemas/CommentWithPost')],
    properties: [
        new OA\Property(property: 'replies_count', type: 'integer', example: 1),
    ],
)]
#[OA\Schema(
    schema: 'CommentDetails',
    type: 'object',
    required: ['replies'],
    allOf: [new OA\Schema(ref: '#/components/schemas/CommentWithCount')],
    properties: [
        new OA\Property(property: 'replies', type: 'array', items: new OA\Items(ref: '#/components/schemas/Comment')),
    ],
)]
#[OA\Schema(
    schema: 'RegisterRequest',
    type: 'object',
    required: ['name', 'email', 'password', 'password_confirmation'],
    properties: [
        new OA\Property(property: 'name', type: 'string', example: 'Camille Martin', maxLength: 255),
        new OA\Property(property: 'email', type: 'string', example: 'camille@example.test', format: 'email', maxLength: 255, description: 'Adresse unique.'),
        new OA\Property(property: 'contact', type: 'string', example: '0102030405', maxLength: 30, nullable: true),
        new OA\Property(property: 'localisation', type: 'string', example: 'Abidjan', maxLength: 255, nullable: true),
        new OA\Property(property: 'password', type: 'string', example: 'ExempleFictif17', format: 'password', writeOnly: true, minLength: 8),
        new OA\Property(property: 'password_confirmation', type: 'string', example: 'ExempleFictif17', format: 'password', writeOnly: true, minLength: 8, description: 'Répéter le mot de passe.'),
    ],
)]
#[OA\Schema(
    schema: 'CreateUserRequest',
    type: 'object',
    required: ['name', 'email', 'password', 'password_confirmation'],
    properties: [
        new OA\Property(property: 'name', type: 'string', example: 'Camille Martin', maxLength: 255),
        new OA\Property(property: 'email', type: 'string', example: 'camille@example.test', format: 'email', maxLength: 255, description: 'Adresse unique.'),
        new OA\Property(property: 'contact', type: 'string', example: '0102030405', maxLength: 30, nullable: true),
        new OA\Property(property: 'localisation', type: 'string', example: 'Abidjan', maxLength: 255, nullable: true),
        new OA\Property(property: 'password', type: 'string', example: 'ExempleFictif17', format: 'password', writeOnly: true, minLength: 8),
        new OA\Property(property: 'password_confirmation', type: 'string', example: 'ExempleFictif17', format: 'password', writeOnly: true, minLength: 8, description: 'Répéter le mot de passe.'),
        new OA\Property(property: 'role', type: 'string', example: 'user', enum: ['admin', 'user']),
    ],
)]
#[OA\Schema(
    schema: 'UpdateUserRequest',
    example: ['localisation' => 'Bouaké'],
    type: 'object',
    properties: [
        new OA\Property(property: 'name', type: 'string', example: 'Camille Martin', maxLength: 255),
        new OA\Property(property: 'email', type: 'string', example: 'camille@example.test', format: 'email', maxLength: 255, description: 'Adresse unique.'),
        new OA\Property(property: 'contact', type: 'string', example: '0102030405', maxLength: 30, nullable: true),
        new OA\Property(property: 'localisation', type: 'string', example: 'Abidjan', maxLength: 255, nullable: true),
        new OA\Property(property: 'password', type: 'string', example: 'ExempleFictif17', format: 'password', writeOnly: true, minLength: 8),
        new OA\Property(property: 'password_confirmation', type: 'string', example: 'ExempleFictif17', format: 'password', writeOnly: true, minLength: 8, description: 'Répéter le mot de passe.'),
        new OA\Property(property: 'role', type: 'string', example: 'user', enum: ['admin', 'user']),
    ],
)]
#[OA\Schema(
    schema: 'LoginRequest',
    type: 'object',
    required: ['email', 'password'],
    properties: [
        new OA\Property(property: 'email', type: 'string', example: 'camille@example.test', format: 'email'),
        new OA\Property(property: 'password', type: 'string', example: 'ExempleFictif17', format: 'password', writeOnly: true),
    ],
)]
#[OA\Schema(
    schema: 'CreatePostRequest',
    type: 'object',
    required: ['title', 'date', 'categorie', 'description'],
    properties: [
        new OA\Property(property: 'title', type: 'string', example: 'Carnet de terrain', maxLength: 255),
        new OA\Property(property: 'date', type: 'string', example: '2026-12-06', format: 'date'),
        new OA\Property(property: 'categorie', type: 'string', example: 'Campus', maxLength: 255),
        new OA\Property(property: 'description', type: 'string', example: 'Compte rendu de la visite.'),
        new OA\Property(property: 'image', type: 'string', example: 'couverture.jpg', maxLength: 255, nullable: true),
        new OA\Property(property: 'short_image', type: 'string', example: 'couverture.jpg', maxLength: 255, nullable: true),
        new OA\Property(property: 'galerie', oneOf: [
            new OA\Schema(type: 'array', nullable: true, items: new OA\Items(type: 'string', minLength: 1, maxLength: 255)),
            new OA\Schema(type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'string', minLength: 1, maxLength: 255)),
        ], example: ['campus.jpg']),
    ],
)]
#[OA\Schema(
    schema: 'UpdatePostRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'title', type: 'string', example: 'Carnet de terrain', maxLength: 255),
        new OA\Property(property: 'date', type: 'string', example: '2026-12-06', format: 'date'),
        new OA\Property(property: 'categorie', type: 'string', example: 'Campus', maxLength: 255),
        new OA\Property(property: 'description', type: 'string', example: 'Compte rendu de la visite.'),
        new OA\Property(property: 'image', type: 'string', example: 'couverture.jpg', maxLength: 255, nullable: true),
        new OA\Property(property: 'short_image', type: 'string', example: 'couverture.jpg', maxLength: 255, nullable: true),
        new OA\Property(property: 'galerie', oneOf: [
            new OA\Schema(type: 'array', nullable: true, items: new OA\Items(type: 'string', minLength: 1, maxLength: 255)),
            new OA\Schema(type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'string', minLength: 1, maxLength: 255)),
        ], example: ['campus.jpg']),
    ],
)]
#[OA\Schema(
    schema: 'CreateCommentRequest',
    example: ['post_id' => 1, 'date' => '2026-12-06', 'message' => 'Merci pour ce récit.'],
    type: 'object',
    required: ['post_id', 'date', 'message'],
    properties: [
        new OA\Property(property: 'post_id', type: 'integer', example: 1),
        new OA\Property(property: 'comment_id', type: 'integer', example: null, nullable: true, description: 'Commentaire parent de la même publication. Omettre ou envoyer null pour un commentaire principal.'),
        new OA\Property(property: 'date', type: 'string', example: '2026-12-06', format: 'date'),
        new OA\Property(property: 'message', type: 'string', example: 'Merci pour ce récit.'),
        new OA\Property(property: 'image', type: 'string', example: 'couverture.jpg', maxLength: 255, nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'UpdateCommentRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'date', type: 'string', example: '2026-12-06', format: 'date'),
        new OA\Property(property: 'message', type: 'string', example: 'Merci pour ce récit.'),
        new OA\Property(property: 'image', type: 'string', example: 'couverture.jpg', maxLength: 255, nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'AuthResponse',
    type: 'object',
    required: ['message', 'user', 'token', 'token_type'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Connexion réussie'),
        new OA\Property(property: 'user', ref: '#/components/schemas/User'),
        new OA\Property(property: 'token', type: 'string', example: '<jeton-fictif>'),
        new OA\Property(property: 'token_type', type: 'string', example: 'Bearer'),
    ],
)]
#[OA\Schema(
    schema: 'Profile',
    type: 'object',
    required: ['user'],
    properties: [
        new OA\Property(property: 'user', ref: '#/components/schemas/User'),
    ],
)]
#[OA\Schema(
    schema: 'Message',
    type: 'object',
    required: ['message'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Déconnexion réussie'),
    ],
)]
#[OA\Schema(
    schema: 'ValidationError',
    type: 'object',
    required: ['message', 'errors'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'The date field is required.'),
        new OA\Property(property: 'errors', type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'array', items: new OA\Items(type: 'string')), example: ['date' => ['The date field is required.']]),
    ],
)]
#[OA\Schema(
    schema: 'UserResponse',
    type: 'object',
    required: ['message', 'user'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Utilisateur créé avec succès'),
        new OA\Property(property: 'user', ref: '#/components/schemas/User'),
    ],
)]
#[OA\Schema(
    schema: 'PostResponse',
    type: 'object',
    required: ['message', 'post'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Publication créée avec succès'),
        new OA\Property(property: 'post', ref: '#/components/schemas/Post'),
    ],
)]
#[OA\Schema(
    schema: 'CommentResponse',
    type: 'object',
    required: ['message', 'comment'],
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Commentaire créé avec succès'),
        new OA\Property(property: 'comment', ref: '#/components/schemas/CommentWithPost'),
    ],
)]
final class Schemas {}
