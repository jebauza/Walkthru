<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFirmasToTempObrasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('obras', function (Blueprint $table) {
            $table->string('firma1_email', 255)->nullable()->after('telefono');
            $table->string('firma1_telefono', 255)->nullable()->after('firma1_email');
            $table->string('firma2_email', 255)->nullable()->after('firma1_telefono');
            $table->string('firma2_telefono', 255)->nullable()->after('firma2_email');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('obras', function (Blueprint $table) {
            $table->dropColumn('firma2_telefono');
            $table->dropColumn('firma2_email');
            $table->dropColumn('firma1_telefono');
            $table->dropColumn('firma1_email');
        });
    }
}
