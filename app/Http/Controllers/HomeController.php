<?php

namespace App\Http\Controllers;

use App\Support\FilterOptions;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    
    public function index(): View
    {
        return view('pages::home', [
            'categories' => FilterOptions::categories(),
            'ingredientSuggestions' => FilterOptions::ingredientSuggestions(),
            'allIngredients' => FilterOptions::allIngredients(),
        ]);
    }
}