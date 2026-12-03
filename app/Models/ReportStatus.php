<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportStatus extends Model
{
    public $timestamps = false;

    protected $fillable = ['name'];
}