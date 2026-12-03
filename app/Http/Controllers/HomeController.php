<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Show the home page with the latest published recipes.
     */
    public function index(): View
    {
        $recipes = Recipe::query()
            ->published()
            ->with(['author', 'images', 'ingredients', 'categories'])
            ->withCount('commentaries')
            ->orderByDesc('creation_date')
            ->limit(9)
            ->get();

        return view('pages::home', compact('recipes'));
    }
}