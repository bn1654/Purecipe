<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;

class UserController extends Controller
{
    /**
     * Show a user's public profile with their published recipes.
     */
    public function show(User $user): View
    {
        $user->load(['avatar']);

        $recipes = $user->recipes()
            ->with(['author', 'images', 'ingredients', 'categories'])
            ->withCount('commentaries')
            ->orderByDesc('creation_date')
            ->get();

        $username = $user->name;
        $registeredAt = $user->registration_date?->format('d-m-Y')
            ?? $user->created_at?->format('d-m-Y')
            ?? '—';
        $recipesCount = $recipes->count();

        return view('pages::user.profile', compact('user', 'recipes', 'username', 'registeredAt', 'recipesCount'));
    }
}