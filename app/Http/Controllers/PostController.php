<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    /**
     * Afficher toutes les publications.
     */
    public function index(): JsonResponse
    {
        $posts = Post::with('user:id,name')
            ->withCount('comments')
            ->latest()
            ->get();

        return response()->json($posts, 200);
    }

    /**
     * Créer une publication.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date_format:Y-m-d',
            'categorie' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|string|max:255',
            'short_image' => 'nullable|string|max:255',
            'galerie' => 'nullable|array',
            'galerie.*' => 'required|string|max:255',
        ]);

        $post = $request->user()
            ->posts()
            ->create($validated);

        return response()->json([
            'message' => 'Publication créée avec succès',
            'post' => $post->load('user:id,name'),
        ], 201);
    }

    /**
     * Afficher une publication.
     */
    public function show(Post $post): JsonResponse
    {
        $post->load('user:id,name')
            ->loadCount('comments');

        return response()->json($post, 200);
    }

    /**
     * Modifier une publication.
     */
    public function update(
        Request $request,
        Post $post
    ): JsonResponse {
        abort_unless(
            $request->user()->role === 'admin'
            || $request->user()->id === $post->user_id,
            403
        );

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'date' => 'sometimes|required|date_format:Y-m-d',
            'categorie' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'image' => 'sometimes|nullable|string|max:255',
            'short_image' => 'sometimes|nullable|string|max:255',
            'galerie' => 'sometimes|nullable|array',
            'galerie.*' => 'required|string|max:255',
        ]);

        $post->update($validated);

        return response()->json([
            'message' => 'Publication modifiée avec succès',
            'post' => $post->fresh()->load('user:id,name'),
        ], 200);
    }

    /**
     * Supprimer une publication.
     */
    public function destroy(
        Request $request,
        Post $post
    ): JsonResponse {
        abort_unless(
            $request->user()->role === 'admin'
            || $request->user()->id === $post->user_id,
            403
        );

        $post->delete();

        return response()->json([
            'message' => 'Publication supprimée avec succès',
        ], 200);
    }
}