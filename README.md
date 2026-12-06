# API REST Mini Blog

## 1. Présentation du projet

Mini Blog est une API REST développée avec Laravel dans le cadre d'un projet académique de Licence 3 Génie Logiciel.

Cette application permet de gérer des utilisateurs, des publications, des commentaires et des réponses aux commentaires à travers une architecture RESTful sécurisée.

Le projet repose sur un environnement conteneurisé avec Docker, PostgreSQL et Nginx.

## 2. Objectifs

- Concevoir et développer une API REST avec Laravel.
- Mettre en place une base de données relationnelle PostgreSQL.
- Utiliser les migrations et les relations Eloquent.
- Implémenter les opérations CRUD.
- Sécuriser les routes avec Laravel Sanctum.
- Gérer les rôles et les permissions.
- Tester les endpoints avec Postman.
- Utiliser Docker pour faciliter l'installation et la portabilité du projet.

## 3. Technologies utilisées

| Technologie | Version ou utilisation |
|---|---|
| Laravel | 13 |
| PHP | 8.5 |
| PostgreSQL | 17 |
| Nginx | Serveur web |
| Docker | Conteneurisation |
| Docker Compose | Orchestration des services |
| Laravel Sanctum | Authentification API |
| Eloquent ORM | Gestion des données |
| Composer | Gestion des dépendances PHP |
| Postman | Tests API |
| Git et GitHub | Gestion du code source |

## 4. Architecture du projet

```text
Client Postman
      |
      v
Nginx - Port 8081
      |
      v
Laravel / PHP-FPM
      |
      v
PostgreSQL - Port 5432
```

L'environnement Docker est composé de trois services :

- **app** : application Laravel exécutée avec PHP-FPM.
- **nginx** : serveur web chargé de recevoir les requêtes HTTP.
- **postgres** : serveur de base de données PostgreSQL.

Les données PostgreSQL sont conservées dans un volume Docker persistant.

## 5. Structure du projet

```text
mini-blog/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php
│   │       ├── UserController.php
│   │       ├── PostController.php
│   │       └── CommentController.php
│   └── Models/
│       ├── User.php
│       ├── Post.php
│       └── Comment.php
├── bootstrap/
├── config/
├── database/
│   └── migrations/
├── docker/
│   └── nginx/
│       └── default.conf
├── public/
├── routes/
│   ├── api.php
│   └── web.php
├── tests/
├── .env.example
├── .gitignore
├── compose.yaml
├── Dockerfile
├── composer.json
├── composer.lock
└── README.md
```

## 6. Modélisation de la base de données

### Table users

| Champ | Description |
|---|---|
| id | Identifiant unique |
| name | Nom de l'utilisateur |
| email | Adresse email unique |
| contact | Numéro de téléphone |
| localisation | Localisation |
| password | Mot de passe haché |
| role | Rôle admin ou user |
| email_verified_at | Date de vérification de l'email |
| remember_token | Jeton de mémorisation |
| created_at | Date de création |
| updated_at | Date de modification |

### Table posts

| Champ | Description |
|---|---|
| id | Identifiant de la publication |
| user_id | Identifiant de l'auteur |
| title | Titre |
| date | Date de publication |
| categorie | Catégorie |
| description | Contenu de la publication |
| image | Chemin de l'image principale |
| short_image | Chemin de la miniature |
| galerie | Tableau JSON des chemins d'images |
| created_at | Date de création |
| updated_at | Date de modification |

### Table comments

| Champ | Description |
|---|---|
| id | Identifiant du commentaire |
| user_id | Identifiant de l'auteur |
| post_id | Identifiant de la publication |
| comment_id | Identifiant du commentaire parent |
| date | Date du commentaire |
| message | Contenu du commentaire |
| image | Chemin d'une image facultative |
| type | Commentaire ou réponse |
| created_at | Date de création |
| updated_at | Date de modification |

### Relations Eloquent

| Modèle | Relation | Modèle associé |
|---|---|---|
| User | hasMany | Post |
| User | hasMany | Comment |
| Post | belongsTo | User |
| Post | hasMany | Comment |
| Comment | belongsTo | User |
| Comment | belongsTo | Post |
| Comment | belongsTo | Comment parent |
| Comment | hasMany | Réponses |

Un utilisateur peut créer plusieurs publications et commentaires. Une publication peut recevoir plusieurs commentaires. Un commentaire peut également recevoir plusieurs réponses.

## 7. Fonctionnalités

### Authentification

- Inscription d'un utilisateur.
- Connexion avec email et mot de passe.
- Génération de tokens Laravel Sanctum.
- Consultation du profil connecté.
- Déconnexion et révocation du token courant.

### Gestion des utilisateurs

- Consultation des utilisateurs.
- Création d'un utilisateur par un administrateur.
- Modification du profil.
- Gestion des rôles.
- Suppression sous réserve des contraintes d'intégrité.
- Protection contre l'élévation de privilèges.

### Gestion des publications

- Création d'une publication.
- Consultation publique des publications.
- Consultation d'une publication précise.
- Modification d'une publication.
- Suppression d'une publication.
- Association automatique à l'utilisateur connecté.
- Gestion des références d'images et de la galerie.

### Gestion des commentaires

- Création d'un commentaire.
- Consultation des commentaires.
- Filtrage par publication.
- Réponse à un commentaire.
- Modification d'un commentaire.
- Suppression d'un commentaire.
- Vérification de l'appartenance du commentaire parent à la même publication.

## 8. Installation et démarrage

### Prérequis

- Git
- Docker Desktop ou Docker Engine
- Docker Compose
- Postman pour les tests API

### Cloner le dépôt

```bash
git clone https://github.com/MOHAMED-cloud-star/mini-blog-api.git
cd mini-blog-api
```

### Configurer les variables d'environnement

Sous Windows PowerShell :

```powershell
Copy-Item .env.example .env
```

Sous Linux ou macOS :

```bash
cp .env.example .env
```

Modifier le fichier `.env` et remplacer la valeur `CHANGE_ME` par un mot de passe PostgreSQL de développement choisi localement.

### Démarrer les conteneurs

```bash
docker compose up -d --build
```

### Installer les dépendances PHP

```bash
docker compose exec app composer install
```

### Générer la clé Laravel

```bash
docker compose exec app php artisan key:generate
```

### Exécuter les migrations

```bash
docker compose exec app php artisan migrate
```

### Vérifier les services

```bash
docker compose ps
```

### Afficher les routes API

```bash
docker compose exec app php artisan route:list --path=api
```

L'API est accessible à l'adresse :

```text
http://localhost:8081/api
```

## 9. Documentation des routes API

### Explorer l’API avec Swagger UI

OpenAPI décrit le contrat HTTP de Mini Blog. Swagger UI lit ce contrat et permet d’exécuter les requêtes depuis votre navigateur. Après l’installation Docker de la section 8, `composer install` a déjà installé L5-Swagger et ses dépendances dans le conteneur. Pour régénérer le document à partir des attributs PHP de `app/OpenApi`, lancez depuis la racine du projet

```powershell
docker compose exec app php artisan config:clear
docker compose exec app php artisan l5-swagger:generate
docker compose exec app php artisan route:list --except-vendor
```

Ouvrez [Swagger UI](http://localhost:8081/api/documentation). Le [contrat OpenAPI JSON](storage/api-docs/api-docs.json) se consulte aussi directement dans le dépôt. Le serveur relatif utilise la même origine que l’interface.

1. Dans **Publications**, ouvrez `GET /api/posts`, puis **Try it out** et **Execute**. Une installation vide renvoie `[]`.
2. Dans **Authentification**, exécutez `POST /api/register` avec une adresse de test unique et un mot de passe de test confirmé. L’inscription renvoie un compte standard et un jeton. Pour tester la connexion, exécutez `POST /api/login` avec les mêmes identifiants.
3. Copiez la valeur de `token` dans la réponse de connexion. Cliquez sur **Authorize**, collez uniquement la valeur dans **bearerAuth**, validez puis fermez la fenêtre. Swagger UI ajoute le préfixe `Bearer` aux appels protégés.
4. Exécutez `GET /api/me`, créez une publication et réutilisez son identifiant pour la commenter. Pour répondre, fournissez également le `comment_id` d’un commentaire de cette publication. Les dates en entrée suivent le format `AAAA-MM-JJ`.
5. Avec ce compte, `GET /api/users` renvoie 403. Pour tester la liste avec succès, utilisez le jeton d’un compte administrateur de votre environnement de test.
6. Exécutez `POST /api/logout`, puis `GET /api/me` avec le même jeton pour observer le 401. **Authorize → Logout** efface ensuite la valeur conservée par l’interface. Chaque connexion crée un jeton distinct.

Utilisez une base de démonstration pour les écritures. Les identifiants des exemples sont fictifs. L’inscription et la connexion sont limitées par le middleware à cinq tentatives par minute. Les listes sont renvoyées en entier. Pour une modification de profil standard, omettez `role` et, si vous changez le mot de passe, fournissez aussi `password_confirmation`.

### Authentification

| Méthode | Route | Authentification |
|---|---|---|
| POST | /api/register | Non |
| POST | /api/login | Non |
| GET | /api/me | Oui |
| POST | /api/logout | Oui |

### Utilisateurs

| Méthode | Route | Autorisation |
|---|---|---|
| GET | /api/users | Administrateur |
| POST | /api/users | Administrateur |
| GET | /api/users/{id} | Propriétaire ou administrateur |
| PUT/PATCH | /api/users/{id} | Propriétaire ou administrateur |
| DELETE | /api/users/{id} | Administrateur |

### Publications

| Méthode | Route | Autorisation |
|---|---|---|
| GET | /api/posts | Public |
| POST | /api/posts | Utilisateur connecté |
| GET | /api/posts/{id} | Public |
| PUT/PATCH | /api/posts/{id} | Auteur ou administrateur |
| DELETE | /api/posts/{id} | Auteur ou administrateur |

### Commentaires

| Méthode | Route | Autorisation |
|---|---|---|
| GET | /api/comments | Public |
| POST | /api/comments | Utilisateur connecté |
| GET | /api/comments/{id} | Public |
| PUT/PATCH | /api/comments/{id} | Auteur ou administrateur |
| DELETE | /api/comments/{id} | Auteur ou administrateur |

## 10. Exemples d'utilisation avec Postman

### Variables de collection

| Variable | Description |
|---|---|
| base_url | http://localhost:8081/api |
| token | Token d'authentification |
| user_id | Identifiant de l'utilisateur |
| post_id | Identifiant de la publication |
| comment_id | Identifiant du commentaire |
| reply_id | Identifiant de la réponse |
| admin_token | Token administrateur |

### Inscription

```http
POST {{base_url}}/register
```

```json
{
    "name": "Utilisateur Exemple",
    "email": "exemple@miniblog.example",
    "contact": "0700000000",
    "localisation": "Abidjan",
    "password": "MotDePasseExemple123!",
    "password_confirmation": "MotDePasseExemple123!"
}
```

### Connexion

```http
POST {{base_url}}/login
```

```json
{
    "email": "exemple@miniblog.example",
    "password": "MotDePasseExemple123!"
}
```

### Création d'une publication

```http
POST {{base_url}}/posts
```

Authorization : Bearer Token

```json
{
    "title": "Introduction à Laravel",
    "date": "2026-11-30",
    "categorie": "Informatique",
    "description": "Ma première publication.",
    "image": "posts/laravel.jpg",
    "short_image": "posts/laravel-mini.jpg",
    "galerie": [
        "posts/image1.jpg",
        "posts/image2.jpg"
    ]
}
```

### Création d'un commentaire

```http
POST {{base_url}}/comments
```

Authorization : Bearer Token

```json
{
    "post_id": {{post_id}},
    "date": "2026-11-30",
    "message": "Très bonne publication."
}
```

## 11. Sécurité

Les mécanismes de sécurité implémentés comprennent :

- Authentification par token Laravel Sanctum.
- Hachage des mots de passe.
- Confirmation du mot de passe.
- Validation des données entrantes.
- Unicité des adresses email.
- Contrôle des rôles et des permissions.
- Protection contre l'élévation de privilèges.
- Vérification de la propriété des ressources.
- Limitation des tentatives sur les routes d'inscription et de connexion.
- Protection des fichiers de configuration sensibles.
- Gestion personnalisée des erreurs d'autorisation.

Le fichier `.env` réel n'est pas publié sur GitHub.

## 12. Codes de réponse HTTP

| Code | Signification |
|---|---|
| 200 | Requête réussie |
| 201 | Ressource créée |
| 401 | Authentification nécessaire |
| 403 | Accès interdit |
| 404 | Ressource introuvable |
| 409 | Conflit |
| 422 | Erreur de validation |
| 429 | Trop de requêtes |
| 500 | Erreur interne du serveur |

## 13. Tests et validation

Les tests fonctionnels ont été réalisés progressivement avec Postman.

| Fonctionnalité | État |
|---|---|
| Inscription | Validée |
| Connexion | Validée |
| Authentification Sanctum | Validée |
| Accès sans token | Validé |
| Modification du profil | Validée |
| Protection contre le changement de rôle | Validée |
| Restriction de la liste des utilisateurs | Validée |
| Restriction de création des utilisateurs | Validée |
| Restriction de suppression des utilisateurs | Validée |
| Création des publications | Validée |
| Consultation des publications | Validée |
| Modification des publications | Validée |
| Validation des champs obligatoires | Validée |
| Unicité des adresses email | Validée |
| Gestion complète des commentaires | Tests complémentaires nécessaires |
| Permissions administrateur | Tests complémentaires nécessaires |
| Déconnexion | Tests complémentaires nécessaires |

### Anomalies corrigées

| Identifiant | Description | Statut |
|---|---|---|
| BUG-001 | Erreur HTTP 500 au lieu de 401 lors d'un accès non authentifié | Corrigée |
| BUG-002 | Message HTTP 403 vide et exposition des détails techniques | Corrigée |

## 14. État du projet et perspectives

Les principales fonctionnalités prévues sont implémentées.

La validation fonctionnelle reste partielle. Des améliorations complémentaires pourront être apportées :

- Finalisation des tests fonctionnels et de sécurité.
- Mise en place de tests automatisés.
- Téléversement réel des images.
- Pagination des résultats.
- Recherche et filtrage avancés.
- Développement d'une interface utilisateur.

## 15. Arrêt de l'environnement

```bash
docker compose down
```

Cette commande arrête les services tout en conservant le volume PostgreSQL.

## 16. Auteur

**Soumahoro Mohamed Abdoul Razack**

- Formation : Licence 3 Génie Logiciel
- Projet : API REST Mini Blog
- Année académique : 2026-2027
- GitHub : [MOHAMED-cloud-star](https://github.com/MOHAMED-cloud-star)

---

Projet réalisé dans un cadre pédagogique pour l'apprentissage du développement d'API REST avec Laravel.