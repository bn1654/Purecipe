<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentaryStatus extends Model
{
    public const PUBLISHED = 'published';

    public const HIDDEN = 'hidden';

    public $timestamps = false;

    protected $fillable = ['name'];


    public function commentaries()
    {
        return $this->hasMany(Commentary::class, 'status_id');
    }
}