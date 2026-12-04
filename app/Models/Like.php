<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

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