<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A user's vote on a commentary.
 *
 * Composite primary key (user_id, commentary_id); use upserts / relations
 * rather than instance->save().
 *
 * @property int $user_id
 * @property int $commentary_id
 * @property bool $is_like
 */
class CommentaryLike extends Model
{
    public $timestamps = false;

    protected $table = 'commentary_likes';

    protected $fillable = ['user_id', 'commentary_id', 'is_like'];


    protected function casts(): array
    {
        return [
            'is_like' => 'boolean',
        ];
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function commentary()
    {
        return $this->belongsTo(Commentary::class);
    }
}