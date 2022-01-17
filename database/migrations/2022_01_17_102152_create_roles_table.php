<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();

            $table->string('name')->unique();
            $table->string('display_name')->unique();

            $table->timestamps();
        });

        Artisan::call('cache:clear');
        Artisan::call('config:clear');

        $roles = config('bayseco.roles');

        foreach ($roles as $role) {
            DB::table('roles')
                ->updateOrInsert(
                    ['id' => $role['id'], 'name' => $role['name']],
                    ['display_name' => $role['display_name'], 'created_at' => now(), 'updated_at' => now()]
                );
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('roles');
    }
}
