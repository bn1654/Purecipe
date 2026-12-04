<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Support\Carbon;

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