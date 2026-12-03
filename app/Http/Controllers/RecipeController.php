<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    /**
     * Search recipes with optional query, sorting and category filters.
     */
    public function search(Request $request): View
    {
        $q = trim((string) $request->string('q'));
        $sort = $request->string('sort')->toString() ?: 'p';

        $recipes = Recipe::query()
            ->published()
            ->search($q)
            ->sortBy($sort)
            ->with(['author', 'images', 'ingredients', 'categories'])
            ->withCount('commentaries')
            ->paginate(9)
            ->withQueryString();

        return view('pages::search', compact('recipes', 'q', 'sort'));
    }

    /**
     * Show the most liked recipes on the site.
     */
    public function popular(): View
    {
        $recipes = Recipe::query()
            ->published()
            ->orderByDesc('likes')
            ->with(['author', 'images', 'ingredients', 'categories'])
            ->withCount('commentaries')
            ->paginate(9);

        return view('pages::recipes.popular', compact('recipes'));
    }

    /**
     * Show the seasonal selection with an optional sort order.
     */
    public function seasonal(Request $request): View
    {
        $sort = $request->string('sort')->toString() ?: 'p';

        $recipes = Recipe::query()
            ->published()
            ->sortBy($sort)
            ->with(['author', 'images', 'ingredients', 'categories'])
            ->withCount('commentaries')
            ->paginate(9)
            ->withQueryString();

        return view('pages::recipes.seasonal', compact('recipes', 'sort'));
    }
}