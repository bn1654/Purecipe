<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Image extends Model
{
    public $timestamps = false;

    protected $fillable = ['path'];


    /**
     * Resolve a public URL for the image.
     *
     * - absolute URLs are returned as-is;
     * - template/technical images living in public/media are served statically;
     * - uploaded images (stored outside the public dir) are streamed via the media route.
     */
    public function getUrlAttribute(): string
    {
        if (Str::startsWith($this->path, ['http://', 'https://'])) {
            return $this->path;
        }

        // Template/technical images living in the public directory.
        if (Str::startsWith($this->path, 'media/')) {
            $full = public_path($this->path);
            $version = is_file($full) ? @filemtime($full) : null;

            return asset($this->path).($version ? '?v='.$version : '');
        }

        // Uploaded images streamed through the media route.
        $full = storage_path('app/uploads/'.$this->path);
        $version = is_file($full) ? @filemtime($full) : null;

        return route('media.show', $this->path).($version ? '?v='.$version : '');
    }
}