<?php
namespace App\Console\Commands;

use App\Models\Role;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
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
        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        Artisan::call('migrate');
        Artisan::call('view:clear');
        Artisan::call('route:clear');
        Artisan::call('clear-compiled');
        //Artisan::call('queue:restart');
        Artisan::call('delete:temp_files');

        // Artisan::call('migrate:fresh');

        $this->createUpdateRoles();
        $this->optimizeApp();
        $this->info('✅ ' . 'Scripts launched successfully');
    }

    /**
     * Method optimizeApp
     *
     * @return void
     */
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

        $this->info('✅ ' . 'Ready app optimization');
    }

    /**
     * Method createUpdateRoles
     *
     * @return void
     */
    private function createUpdateRoles(): void
    {
        try {
            DB::beginTransaction();
            $roles = config('bayseco.roles');

            $tableRole = Role::query()->getQuery()->from;
            foreach ($roles as $key => $role) {
                DB::table($tableRole)->updateOrInsert(
                    ['name' => $role['name']],
                    [
                        'id' => $role['id'],
                        'display_name' => $role['display_name'],
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                );
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('⭕ ' . $e->getMessage());
            return;
        }

        $this->info('✅ ' . 'Updated roles');
    }
}
