<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    public const ADMIN = 'admin';

    public const USER = 'user';

    public $timestamps = false;

    protected $fillable = ['name'];


    public function users()
    {
        return $this->hasMany(User::class);
    }
}