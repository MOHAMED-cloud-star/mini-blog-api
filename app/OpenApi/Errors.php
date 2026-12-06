<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Response(
    response: 'Error401',
    description: 'Jeton absent, invalide ou révoqué.',
    content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'message', type: 'string', example: 'Unauthenticated.')]),
)]
#[OA\Response(
    response: 'Error403',
    description: 'Permission insuffisante.',
    content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'message', type: 'string', example: 'Vous ne disposez pas des permissions nécessaires.')]),
)]
#[OA\Response(
    response: 'Error404',
    description: 'Ressource introuvable.',
    content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'message', type: 'string', example: 'Ressource introuvable.')]),
)]
#[OA\Response(
    response: 'Error409',
    description: 'Cet utilisateur possède des publications ou des commentaires.',
    content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'message', type: 'string', example: 'Cet utilisateur possède des publications ou des commentaires.')]),
)]
#[OA\Response(
    response: 'Error422',
    description: 'Données invalides.',
    content: new OA\JsonContent(ref: '#/components/schemas/ValidationError'),
)]
#[OA\Response(
    response: 'Error429',
    description: 'Limite de cinq tentatives par minute atteinte.',
    content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'message', type: 'string', example: 'Too Many Attempts.')]),
)]
#[OA\Response(
    response: 'LoginDenied',
    description: 'Email ou mot de passe incorrect',
    content: new OA\JsonContent(type: 'object', properties: [new OA\Property(property: 'message', type: 'string', example: 'Email ou mot de passe incorrect')]),
)]
final class Errors {}
