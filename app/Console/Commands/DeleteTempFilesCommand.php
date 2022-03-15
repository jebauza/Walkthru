<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class DeleteTempFilesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete:temp_files';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This script is started to remove all temporary files.';

    public function handle(): void
    {
        $deleteFiles = Storage::disk('local')->allFiles(config('bayseco.path_temp_folder'));
        /* foreach ($deleteFiles as $key => $pathFile) {
            Storage::disk('local')->delete($pathFile);
        } */

        Storage::disk('local')->deleteDirectory(config('bayseco.path_temp_folder'));

        $this->info('Deleted all temporary files successfully');
    }
}
