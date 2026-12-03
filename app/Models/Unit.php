<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    public $timestamps = false;

    protected $fillable = ['name'];


    public function ingredients()
    {
        return $this->hasMany(Ingredient::class, 'default_unit_id');
    }
}