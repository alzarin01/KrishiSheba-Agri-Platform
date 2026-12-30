<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use League\Flysystem\Config;
use League\Flysystem\Local\LocalFilesystemAdapter;

/**
 * The public disk for a host that empties its disk on every restart (Render's free plan).
 * Files are used from the disk as always; a copy goes to the database, and uploads:restore puts them back on start.
 */
class KeptUploads extends LocalFilesystemAdapter
{
    public function write(string $path, string $contents, Config $config): void
    {
        parent::write($path, $contents, $config);
        $this->keep($path);
    }

    public function writeStream(string $path, $contents, Config $config): void
    {
        parent::writeStream($path, $contents, $config);
        $this->keep($path);
    }

    public function delete(string $path): void
    {
        parent::delete($path);
        DB::table('kept_uploads')->where('path', $path)->delete();
    }

    private function keep(string $path): void
    {
        DB::table('kept_uploads')->updateOrInsert(['path' => $path], ['content' => base64_encode($this->read($path)), 'created_at' => now()]);
    }
}
