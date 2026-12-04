<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Image extends Model
{
    public $timestamps = false;

    protected $fillable = ['path'];

    public function getUrlAttribute(): string
    {
        if (Str::startsWith($this->path, ['http://', 'https://'])) {
            return $this->path;
        }

        if (Str::startsWith($this->path, 'media/')) {
            $full = public_path($this->path);
            $version = is_file($full) ? @filemtime($full) : null;

            return asset($this->path).($version ? '?v='.$version : '');
        }

        $full = storage_path('app/uploads/'.$this->path);
        $version = is_file($full) ? @filemtime($full) : null;

        return route('media.show', $this->path).($version ? '?v='.$version : '');
    }
}