<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaController extends Controller
{
    /**
     * Serve uploaded images that live outside the public directory
     * (storage/app/uploads) so they never get committed to the repository.
     */
    public function show(string $path): BinaryFileResponse
    {
        $path = ltrim($path, '/');

        abort_if(str_contains($path, '..'), 404);

        $full = storage_path('app/uploads/'.$path);

        abort_unless(is_file($full), 404);

        return response()->file($full);
    }
}