<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\Support\Collection;

class FilterOptions
{
    /**
     * All categories ordered by name.
     *
     * @return Collection<int, Category>
     */
    public static function categories(): Collection
    {
        return Category::query()->orderBy('name')->get(['id', 'name']);
    }

    /**
     * Most frequently used ingredients (for suggestion chips).
     *
     * @return Collection<int, object>
     */
    public static function ingredientSuggestions(int $limit = 12): Collection
    {
        return Ingredient::query()
            ->select('ingredients.id', 'ingredients.name')
            ->selectRaw('COUNT(recipe_ingredients.id) as usage_count')
            ->join('recipe_ingredients', 'ingredients.id', '=', 'recipe_ingredients.ingredient_id')
            ->groupBy('ingredients.id', 'ingredients.name')
            ->orderByDesc('usage_count')
            ->limit($limit)
            ->get();
    }

    /**
     * All ingredients with id + name (for datalist and name->id mapping).
     *
     * @return Collection<int, Ingredient>
     */
    public static function allIngredients(): Collection
    {
        return Ingredient::query()->orderBy('name')->get(['id', 'name']);
    }
}