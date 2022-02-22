<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToTempPartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temp_parts', function (Blueprint $table) {
            $table->string('status', 255)->default('created')->after('date')->comment("Can be: [created, reviewing, approved, canceled, approved_checked]");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temp_parts', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
