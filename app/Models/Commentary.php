<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $author_id
 * @property int $recipe_id
 * @property Carbon $publish_date
 * @property string $text
 * @property int $likes
 * @property int $dislikes
 * @property int $status_id
 */
#[Fillable(['author_id', 'recipe_id', 'publish_date', 'text', 'status_id'])]
class Commentary extends Model
{
    public $timestamps = false;


    protected function casts(): array
    {
        return [
            'publish_date' => 'date',
        ];
    }


    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }

    public function status()
    {
        return $this->belongsTo(CommentaryStatus::class, 'status_id');
    }

    public function reports()
    {
        return $this->hasMany(CommentaryReport::class);
    }
}