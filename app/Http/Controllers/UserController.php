<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Afficher tous les utilisateurs.
     */
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403);

        $users = User::all();

        return response()->json($users, 200);
    }

    /**
     * Créer un utilisateur.
     */
    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'contact' => 'nullable|string|max:30',
            'localisation' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'sometimes|in:admin,user',
        ]);

        $user = new User($validated);
        $user->role = $validated['role'] ?? 'user';
        $user->save();

        return response()->json([
            'message' => 'Utilisateur créé avec succès',
            'user' => $user->fresh(),
        ], 201);
    }

    /**
     * Afficher un utilisateur.
     */
    public function show(Request $request, User $user): JsonResponse
    {
        abort_unless(
            $request->user()->role === 'admin'
            || $request->user()->id === $user->id,
            403
        );

        return response()->json($user, 200);
    }

    /**
     * Modifier un utilisateur.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        abort_unless(
            $request->user()->role === 'admin'
            || $request->user()->id === $user->id,
            403
        );

        if ($request->has('role')
            && $request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Modification du rôle interdite',
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'contact' => 'sometimes|nullable|string|max:30',
            'localisation' => 'sometimes|nullable|string|max:255',
            'password' => 'sometimes|required|string|min:8|confirmed',
            'role' => 'sometimes|in:admin,user',
        ]);

        $user->fill($validated);

        if (isset($validated['role'])) {
            $user->role = $validated['role'];
        }

        $user->save();

        return response()->json([
            'message' => 'Utilisateur modifié avec succès',
            'user' => $user->fresh(),
        ], 200);
    }

    /**
     * Supprimer un utilisateur.
     */
    public function destroy(Request $request, User $user): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403);

        if ($request->user()->id === $user->id) {
            return response()->json([
                'message' => 'Vous ne pouvez pas supprimer votre propre compte',
            ], 403);
        }

        if ($user->posts()->exists()
            || $user->comments()->exists()) {
            return response()->json([
                'message' => 'Cet utilisateur possède des publications ou des commentaires',
            ], 409);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($user) {
            $user->tokens()->delete();
            $user->delete();
        });

        return response()->json([
            'message' => 'Utilisateur supprimé avec succès',
        ], 200);
    }
}