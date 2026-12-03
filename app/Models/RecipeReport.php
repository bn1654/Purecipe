<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $recipe_id
 * @property int $author_id
 * @property string $reason
 * @property int $status_id
 * @property Carbon $report_date
 */
#[Fillable(['recipe_id', 'author_id', 'reason', 'status_id', 'report_date'])]
class RecipeReport extends Model
{
    public $timestamps = false;


    protected function casts(): array
    {
        return [
            'report_date' => 'date',
        ];
    }


    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function status()
    {
        return $this->belongsTo(ReportStatus::class, 'status_id');
    }
}