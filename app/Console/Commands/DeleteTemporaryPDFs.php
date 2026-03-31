<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DeleteTemporaryPDFs extends Command
{
    protected $signature = 'pdf:delete-temporary';

    protected $description = 'Delete temporary PDF files that are older than 1 minute';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $files = Storage::files('public/temp');

        foreach ($files as $file) {
            if (Storage::lastModified($file) < now()->subMinute()->getTimestamp()) {
                Storage::delete($file);
            }
        }
    }
}
