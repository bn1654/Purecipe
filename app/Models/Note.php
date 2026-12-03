<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['text', 'recipe_id'])]
class Note extends Model
{
    public $timestamps = false;


    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }
}