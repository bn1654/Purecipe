<?php

namespace App\Actions\Recipes;

use App\Models\Category;
use App\Models\Image;
use App\Models\Ingredient;
use App\Models\Note;
use App\Models\Recipe;
use App\Models\RecipeStatus;
use App\Models\Step;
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
            $statusId = RecipeStatus::where('name', RecipeStatus::PUBLISHED)->value('id')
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
            $this->syncImages($recipe, (array) ($data['image_paths'] ?? []));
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
     * Attach the dish photos to the recipe, creating the image rows.
     *
     * @param  array<int, string>  $paths
     */
    private function syncImages(Recipe $recipe, array $paths): void
    {
        $ids = [];

        foreach ($paths as $path) {
            $path = trim((string) $path);

            if ($path === '') {
                continue;
            }

            $ids[] = Image::create(['path' => $path])->id;
        }

        if ($ids !== []) {
            $recipe->images()->sync($ids);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     */
    private function syncIngredients(Recipe $recipe, array $rows): void
    {
        $sync = [];

        foreach ($rows as $row) {
            $id = (int) ($row['id'] ?? 0);

            if ($id <= 0) {
                // Backwards compatible fallback: resolve by name.
                $name = trim((string) ($row['name'] ?? ''));

                if ($name === '') {
                    continue;
                }

                $id = (int) Ingredient::where('name', $name)->value('id');
            }

            if ($id <= 0) {
                continue;
            }

            $sync[$id] = ['quantity' => (int) ($row['quantity'] ?? $row['amount'] ?? 0)];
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
            $title = trim((string) ($step['title'] ?? ''));
            $description = trim((string) ($step['description'] ?? ''));

            if ($title === '' && $description === '') {
                continue;
            }

            $text = match (true) {
                $title !== '' && $description !== '' => $title.'. '.$description,
                $description !== '' => $description,
                default => $title,
            };

            $imagePath = trim((string) ($step['image_path'] ?? ''));
            $imageId = $imagePath !== '' ? Image::create(['path' => $imagePath])->id : null;

            Step::create([
                'description' => mb_substr($text, 0, 255),
                'step_image_id' => $imageId,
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