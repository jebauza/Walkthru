<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class DeployCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'launch:deploy';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This script is launched every time it is deployed.';

    public function handle(): void
    {
        Artisan::call('optimize:clear');
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('migrate');
        Artisan::call('view:clear');
        Artisan::call('route:clear');
        Artisan::call('clear-compiled');
        //Artisan::call('queue:restart');
        //Artisan::call('delete:temp_files');

        /* Artisan::call('migrate:refresh');
        Artisan::call('launch:import'); */

        $this->optimizeApp();
        $this->info('Scripts launched successfully');
    }

    private function optimizeApp(): void
    {
        try {
            if (config('app.env') === 'production') {
                // composer install --optimize-autoloader --no-dev
                Artisan::call('optimize');
                Artisan::call('config:cache');
                Artisan::call('route:cache');
            }
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            return;
        }

        $this->info('Ready app optimization');
    }
}
