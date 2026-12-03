<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeStatus extends Model
{
    public $timestamps = false;

    protected $fillable = ['name'];
}