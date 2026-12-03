<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Support\Carbon;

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
}