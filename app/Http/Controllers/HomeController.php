<?php

namespace App\Http\Controllers;

use App\Support\FilterOptions;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Show the home page. The filter passes its selection to the search page,
     * while the recipe feed is rendered by a Livewire component.
     */
    public function index(): View
    {
        return view('pages::home', [
            'categories' => FilterOptions::categories(),
            'ingredientSuggestions' => FilterOptions::ingredientSuggestions(),
            'allIngredients' => FilterOptions::allIngredients(),
        ]);
    }
}