<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['description', 'step_image_id', 'recipe_id'])]
class Step extends Model
{
    public $timestamps = false;


    public function stepImage()
    {
        return $this->belongsTo(Image::class, 'step_image_id');
    }

    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }
}