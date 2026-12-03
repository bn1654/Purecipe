<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public $timestamps = false;

    protected $fillable = ['name'];


    public function recipes()
    {
        return $this->belongsToMany(Recipe::class, 'recipe_categories');
    }
}