<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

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

    /**
     * Votes (likes / dislikes) for this commentary.
     */
    public function likes()
    {
        return $this->belongsToMany(User::class, 'commentary_likes')
            ->withPivot('is_like');
    }

    /**
     * Rating shown on the site: likes minus dislikes.
     */
    public function getLikesBalanceAttribute(): int
    {
        if (array_key_exists('likes_up_count', $this->attributes) && array_key_exists('likes_down_count', $this->attributes)) {
            return (int) $this->attributes['likes_up_count'] - (int) $this->attributes['likes_down_count'];
        }

        return (int) DB::table('commentary_likes')
            ->where('commentary_id', $this->getKey())
            ->selectRaw('COALESCE(SUM(CASE WHEN is_like = 1 THEN 1 ELSE -1 END), 0) as balance')
            ->value('balance');
    }

    public function reports()
    {
        return $this->hasMany(CommentaryReport::class);
    }
}