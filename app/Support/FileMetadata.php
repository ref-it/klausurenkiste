<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Throwable;

class FileMetadata
{
    /**
     * Remove author, location and similar metadata from a file in place.
     *
     * Needs exiftool. Without it, or if it cannot process the file, the file
     * is left unchanged and a warning is logged.
     */
    public static function strip(string $path): bool
    {
        try {
            $result = Process::timeout(30)->run([
                config()->string('app.exiftool_path'),
                '-all=',
                // Needed to display images correctly
                '-tagsfromfile', '@', '-Orientation', '-ICC_Profile',
                '-overwrite_original',
                $path,
            ]);
        } catch (Throwable $e) {
            Log::warning('Could not strip file metadata', ['error' => $e->getMessage()]);

            return false;
        }

        if ($result->failed()) {
            Log::warning('Could not strip file metadata', ['error' => trim($result->errorOutput())]);

            return false;
        }

        return true;
    }
}
