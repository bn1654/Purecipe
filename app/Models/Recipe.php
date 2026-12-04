<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property int $author_id
 * @property Carbon $creation_date
 * @property int|null $cooking_time
 * @property int $likes
 * @property int $status_id
 */
#[Fillable(['name', 'description', 'author_id', 'creation_date', 'cooking_time', 'status_id'])]
class Recipe extends Model
{
    public $timestamps = false;


    protected function casts(): array
    {
        return [
            'creation_date' => 'date',
        ];
    }


    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function status()
    {
        return $this->belongsTo(RecipeStatus::class, 'status_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'recipe_categories');
    }

    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class, 'recipe_ingredients')
            ->withPivot('quantity');
    }

    public function images()
    {
        return $this->belongsToMany(Image::class, 'recipe_images');
    }

    /**
     * Votes (likes / dislikes) for this recipe.
     */
    public function likes()
    {
        return $this->belongsToMany(User::class, 'likes')
            ->withPivot('is_like');
    }

    /**
     * Rating shown on the site: sum of likes minus dislikes.
     */
    public function getLikesBalanceAttribute(): int
    {
        if (array_key_exists('likes_up_count', $this->attributes) && array_key_exists('likes_down_count', $this->attributes)) {
            return (int) $this->attributes['likes_up_count'] - (int) $this->attributes['likes_down_count'];
        }

        return (int) DB::table('likes')
            ->where('recipe_id', $this->getKey())
            ->selectRaw('COALESCE(SUM(CASE WHEN is_like = 1 THEN 1 ELSE -1 END), 0) as balance')
            ->value('balance');
    }

    public function steps()
    {
        return $this->hasMany(Step::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function commentaries()
    {
        return $this->hasMany(Commentary::class);
    }

    public function reports()
    {
        return $this->hasMany(RecipeReport::class);
    }


    /* ===== Query Scopes ===== */

    /**
     * Only recipes with a "published" status.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->whereHas('status', fn (Builder $q) => $q->where('name', RecipeStatus::PUBLISHED));
    }

    /**
     * Search recipes by name or description.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }

    /**
     * Filter recipes that belong to any of the given category ids.
     *
     * @param  array<int, int|string>  $categoryIds
     */
    public function scopeInCategories(Builder $query, array $categoryIds): Builder
    {
        if ($categoryIds === []) {
            return $query;
        }

        return $query->whereHas('categories', fn (Builder $q) => $q->whereIn('categories.id', $categoryIds));
    }

    /**
     * Filter recipes that contain any of the given ingredient ids.
     *
     * @param  array<int, int|string>  $ingredientIds
     */
    public function scopeInIngredients(Builder $query, array $ingredientIds): Builder
    {
        if ($ingredientIds === []) {
            return $query;
        }

        return $query->whereHas('ingredients', fn (Builder $q) => $q->whereIn('ingredients.id', $ingredientIds));
    }

    /**
     * Order by the requested sort key ("p" = newest, "l" = most liked).
     */
    public function scopeSortBy(Builder $query, ?string $sort): Builder
    {
        if ($sort !== 'l') {
            return $query->orderByDesc('creation_date')->orderByDesc('id');
        }

        // Most liked = likes minus dislikes (see the "likes" pivot table).
        $balance = DB::table('likes')
            ->selectRaw('COALESCE(SUM(CASE WHEN is_like = 1 THEN 1 ELSE -1 END), 0)')
            ->whereColumn('likes.recipe_id', 'recipes.id');

        return $query->orderByDesc($balance);
    }
}