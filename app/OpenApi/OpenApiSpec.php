<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'API REST Mini Blog',
    description: 'Projet académique de Licence 3 Génie Logiciel. Les publications et commentaires sont consultables publiquement. Les opérations d’écriture utilisent un jeton personnel Laravel Sanctum.',
    contact: new OA\Contact(name: 'Soumahoro Mohamed Abdoul Razack', url: 'https://github.com/MOHAMED-cloud-star/mini-blog-api'),
)]
#[OA\Server(url: '/', description: 'Serveur courant')]
#[OA\SecurityScheme(securityScheme: 'bearerAuth', type: 'http', scheme: 'bearer', bearerFormat: 'Sanctum')]
#[OA\Tag(name: 'Authentification')]
#[OA\Tag(name: 'Utilisateurs')]
#[OA\Tag(name: 'Publications')]
#[OA\Tag(name: 'Commentaires')]
final class OpenApiSpec {}
