<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeStatus extends Model
{
    public const PUBLISHED = 'published';

    public const PENDING = 'pending';

    public const REJECTED = 'rejected';

    public const DELETED = 'deleted';

    public $timestamps = false;

    protected $fillable = ['name'];


    public function recipes()
    {
        return $this->hasMany(Recipe::class, 'status_id');
    }
}