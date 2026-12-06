<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class SwaggerWorkflowTest extends TestCase
{
    public function test_public_authentication_is_rate_limited(): void
    {
        config(['cache.default' => 'array']);
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/login', [])->assertUnprocessable();
        }
        $this->postJson('/api/login', [])->assertTooManyRequests();
    }

    public function test_openapi_operations_match_application_routes_and_authentication(): void
    {
        $spec = json_decode(file_get_contents(storage_path('api-docs/api-docs.json')), true, flags: JSON_THROW_ON_ERROR);
        $documented = [];
        foreach ($spec['paths'] as $path => $operations) {
            foreach ($operations as $method => $operation) {
                $documented[strtoupper($method).' '.$path] = $operation['security'] ?? [];
            }
        }

        $expected = [];
        foreach (app('router')->getRoutes() as $route) {
            if (! str_starts_with($route->getActionName(), 'App\\Http\\Controllers\\') || ! str_starts_with($route->uri(), 'api/')) {
                continue;
            }
            foreach (array_diff($route->methods(), ['HEAD']) as $method) {
                $expected[$method.' /'.$route->uri()] = in_array('auth:sanctum', $route->gatherMiddleware(), true) ? [['bearerAuth' => []]] : [];
            }
        }
        ksort($documented);
        ksort($expected);
        $this->assertNotEmpty($expected);
        $this->assertSame($expected, $documented);
    }

    public function test_documented_bearer_workflow(): void
    {
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'database.connections.sqlite.url' => null, 'cache.default' => 'array']);
        $this->artisan('migrate')->assertSuccessful();

        $this->getJson('/api/posts')->assertOk()->assertExactJson([]);
        $this->getJson('/api/me')->assertUnauthorized();
        $this->postJson('/api/register', [])->assertUnprocessable()->assertJsonValidationErrors(['email', 'name', 'password']);
        $credentials = ['email' => 'lectrice@example.test', 'password' => 'ExempleFictif17'];
        $this->postJson('/api/login', $credentials)->assertUnauthorized();
        $this->getJson('/api/posts/1234')->assertNotFound();
        $registration = $this->postJson('/api/register', $credentials + [
            'name' => 'Lectrice',
            'password_confirmation' => $credentials['password'],
        ])->assertCreated()->assertJsonPath('user.role', 'user');
        $token = $this->postJson('/api/login', $credentials)->assertOk()->json('token');
        $this->withToken($token);
        $this->getJson('/api/me')->assertOk()->assertJsonPath('user.email', $credentials['email']);
        $this->getJson('/api/users')->assertForbidden();
        $this->patchJson('/api/users/'.$registration->json('user.id'), ['role' => 'admin'])->assertForbidden();

        $post = $this->postJson('/api/posts', ['title' => 'Visite', 'date' => '2026-12-06', 'categorie' => 'Campus', 'description' => 'Sortie pédagogique.'])->assertCreated()->json('post.id');
        $this->patchJson("/api/posts/{$post}", ['title' => 'Retour de visite'])->assertOk()->assertJsonPath('post.title', 'Retour de visite');
        $comment = ['post_id' => $post, 'message' => 'Merci', 'date' => '2026-12-06'];
        $parent = $this->postJson('/api/comments', $comment)->assertCreated()->assertJsonPath('comment.type', 'commentaire')->json('comment.id');
        $this->postJson('/api/comments', $comment + ['comment_id' => $parent])->assertCreated()->assertJsonPath('comment.type', 'reponse');
        $this->getJson("/api/comments/{$parent}")->assertOk()->assertJsonCount(1, 'replies');
        $this->postJson('/api/logout')->assertOk();
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/me')->assertUnauthorized();

        $reader = User::factory()->create();
        $this->withToken($reader->createToken('test')->plainTextToken);
        $this->patchJson("/api/posts/{$post}", ['title' => 'Autre titre'])->assertForbidden();
        $this->deleteJson("/api/comments/{$parent}")->assertForbidden();
        $this->app['auth']->forgetGuards();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->withToken($admin->createToken('test')->plainTextToken);
        $this->getJson('/api/users')->assertOk()->assertJsonCount(3);
        $this->deleteJson('/api/users/'.$registration->json('user.id'))->assertConflict();
    }
}
