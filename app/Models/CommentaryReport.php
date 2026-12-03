<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $commentary_id
 * @property int $author_id
 * @property string $reason
 * @property int $status_id
 * @property Carbon $report_date
 */
#[Fillable(['commentary_id', 'author_id', 'reason', 'status_id', 'report_date'])]
class CommentaryReport extends Model
{
    public $timestamps = false;


    protected function casts(): array
    {
        return [
            'report_date' => 'date',
        ];
    }


    public function commentary()
    {
        return $this->belongsTo(Commentary::class);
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