<?php

namespace App\Actions\Recipes;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Note;
use App\Models\Recipe;
use App\Models\RecipeStatus;
use App\Models\Step;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;

class CreateRecipe
{
    /**
     * Persist a new recipe with its categories, ingredients, steps and notes.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data, int $authorId): Recipe
    {
        return DB::transaction(function () use ($data, $authorId) {
            $statusId = RecipeStatus::where('name', RecipeStatus::PENDING)->value('id')
                ?? RecipeStatus::query()->value('id');

            $recipe = Recipe::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'author_id' => $authorId,
                'creation_date' => now()->toDateString(),
                'cooking_time' => $data['cooking_time'] ?? null,
                'status_id' => $statusId,
            ]);

            $this->syncCategories($recipe, (array) ($data['categories'] ?? []));
            $this->syncIngredients($recipe, (array) ($data['ingredients'] ?? []));
            $this->createSteps($recipe, (array) ($data['steps'] ?? []));
            $this->createNotes($recipe, (array) ($data['notes'] ?? []));

            return $recipe;
        });
    }

    /**
     * @param  array<int, string>  $names
     */
    private function syncCategories(Recipe $recipe, array $names): void
    {
        $names = array_values(array_filter(array_map('trim', $names)));

        if ($names === []) {
            return;
        }

        $ids = Category::whereIn('name', $names)->pluck('id')->all();

        if ($ids !== []) {
            $recipe->categories()->sync($ids);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     */
    private function syncIngredients(Recipe $recipe, array $rows): void
    {
        $sync = [];

        foreach ($rows as $row) {
            $name = trim((string) ($row['name'] ?? ''));

            if ($name === '') {
                continue;
            }

            $unitId = Unit::where('name', $row['unit'] ?? null)->value('id');

            $ingredient = Ingredient::firstOrCreate(
                ['name' => $name],
                ['default_unit_id' => $unitId]
            );

            $sync[$ingredient->id] = ['quantity' => (int) ($row['amount'] ?? 0)];
        }

        if ($sync !== []) {
            $recipe->ingredients()->sync($sync);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $steps
     */
    private function createSteps(Recipe $recipe, array $steps): void
    {
        foreach ($steps as $step) {
            $description = trim((string) ($step['description'] ?? ''));

            if ($description === '') {
                continue;
            }

            Step::create([
                'description' => $description,
                'recipe_id' => $recipe->id,
            ]);
        }
    }

    /**
     * @param  array<int, string>  $notes
     */
    private function createNotes(Recipe $recipe, array $notes): void
    {
        foreach ($notes as $text) {
            $text = trim((string) $text);

            if ($text === '') {
                continue;
            }

            Note::create([
                'text' => $text,
                'recipe_id' => $recipe->id,
            ]);
        }
    }
}