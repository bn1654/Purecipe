<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A user's vote on a recipe.
 *
 * Uses a composite primary key (user_id, recipe_id), so an Eloquent model
 * instance shouldn't be saved the usual way — use upserts / relations.
 *
 * @property int $user_id
 * @property int $recipe_id
 * @property bool $is_like
 */
class Like extends Model
{
    public $timestamps = false;

    protected $table = 'likes';

    protected $fillable = ['user_id', 'recipe_id', 'is_like'];


    protected function casts(): array
    {
        return [
            'is_like' => 'boolean',
        ];
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }
}