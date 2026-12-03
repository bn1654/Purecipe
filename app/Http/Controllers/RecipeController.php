<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ingredient;
use App\Support\FilterOptions;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    /**
     * Search recipes with query, category and ingredient filters plus sorting.
     */
    public function search(Request $request): View
    {
        $q = trim((string) $request->string('q'));
        $sort = $request->string('sort')->toString() ?: 'p';

        $categoryIds = $this->resolveIds(
            (array) $request->input('categories', []),
            (string) $request->input('category', ''),
            Category::class
        );

        $ingredientIds = $this->resolveIds(
            (array) $request->input('ingredients', []),
            (string) $request->input('ingredient', ''),
            Ingredient::class
        );

        return view('pages::search', [
            'q' => $q,
            'sort' => $sort,
            'categories' => FilterOptions::categories(),
            'ingredientSuggestions' => FilterOptions::ingredientSuggestions(),
            'allIngredients' => FilterOptions::allIngredients(),
            'selectedCategories' => $categoryIds,
            'selectedIngredients' => $ingredientIds,
            'categoryInput' => (string) $request->input('category', ''),
            'ingredientInput' => (string) $request->input('ingredient', ''),
        ]);
    }

    /**
     * Merge selected ids with an optional free-text name (from the autocomplete input).
     *
     * @param  array<int, mixed>  $ids
     * @return array<int, int>
     */
    private function resolveIds(array $ids, string $name, string $modelClass): array
    {
        $ids = array_values(array_filter(array_map('intval', $ids)));

        $name = trim($name);

        if ($name !== '') {
            $matchedId = $modelClass::query()->where('name', $name)->value('id');

            if ($matchedId) {
                $ids[] = (int) $matchedId;
            }
        }

        return array_values(array_unique($ids));
    }
}