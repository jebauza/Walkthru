<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Database\Schema\Blueprint;
use Propaganistas\LaravelPhone\PhoneNumber;
use Illuminate\Database\Migrations\Migration;

class AddRoleIdToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id')->nullable()->after('id');
            $table->foreign('role_id')->references('id')->on('roles')->delete('set null');
        });

        Artisan::call('cache:clear');
        Artisan::call('config:clear');

        $users = config('bayseco.users');

        foreach ($users as $user) {
            $phone = isset($user['phone']) ? (string) PhoneNumber::make($user['phone'])->ofCountry('ES') : null;
            DB::table('users')
                ->updateOrInsert(
                    ['id' => $user['id'], 'role_id' => $user['role_id']],
                    ['name' => $user['name'], 'password' => Hash::make($user['password']), 'email' => $user['email'], 'phone' => $phone, 'created_at' => now(), 'updated_at' => now()]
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
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
    }
}
