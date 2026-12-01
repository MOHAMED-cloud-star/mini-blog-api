<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    /**
     * Afficher tous les commentaires.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'post_id' => 'sometimes|required|integer|exists:posts,id',
        ]);

        $query = Comment::with([
            'user:id,name',
            'post:id,title',
        ])->withCount('replies');

        if (isset($validated['post_id'])) {
            $query->where('post_id', $validated['post_id']);
        }

        $comments = $query->latest()->get();

        return response()->json($comments, 200);
    }

    /**
     * Créer un commentaire ou une réponse.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'post_id' => 'required|integer|exists:posts,id',
            'comment_id' => [
                'nullable',
                'integer',
                Rule::exists('comments', 'id')
                    ->where('post_id', $request->input('post_id')),
            ],
            'date' => 'required|date_format:Y-m-d',
            'message' => 'required|string',
            'image' => 'nullable|string|max:255',
        ]);

        $validated['type'] = isset($validated['comment_id'])
            ? 'reponse'
            : 'commentaire';

        $comment = $request->user()
            ->comments()
            ->create($validated);

        return response()->json([
            'message' => 'Commentaire créé avec succès',
            'comment' => $comment->fresh()->load([
                'user:id,name',
                'post:id,title',
            ]),
        ], 201);
    }

    /**
     * Afficher un commentaire.
     */
    public function show(Comment $comment): JsonResponse
    {
        $comment->load([
            'user:id,name',
            'post:id,title',
            'replies.user:id,name',
        ])->loadCount('replies');

        return response()->json($comment, 200);
    }

    /**
     * Modifier un commentaire.
     */
    public function update(
        Request $request,
        Comment $comment
    ): JsonResponse {
        abort_unless(
            $request->user()->role === 'admin'
            || $request->user()->id === $comment->user_id,
            403
        );

        $validated = $request->validate([
            'date' => 'sometimes|required|date_format:Y-m-d',
            'message' => 'sometimes|required|string',
            'image' => 'sometimes|nullable|string|max:255',
        ]);

        $comment->update($validated);

        return response()->json([
            'message' => 'Commentaire modifié avec succès',
            'comment' => $comment->fresh()->load([
                'user:id,name',
                'post:id,title',
            ]),
        ], 200);
    }

    /**
     * Supprimer un commentaire.
     */
    public function destroy(
        Request $request,
        Comment $comment
    ): JsonResponse {
        abort_unless(
            $request->user()->role === 'admin'
            || $request->user()->id === $comment->user_id,
            403
        );

        $comment->delete();

        return response()->json([
            'message' => 'Commentaire supprimé avec succès',
        ], 200);
    }
}