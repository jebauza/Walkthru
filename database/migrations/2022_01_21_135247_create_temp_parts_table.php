<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempPartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temp_parts', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('construction_id');
            $table->string('construction_code')->nullable();
            $table->date('date');

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('temp_pdetails', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tpart_id');
            $table->foreign('tpart_id')->references('id')->on('temp_parts')->onDelete('cascade');

            $table->bigInteger('employee_id');
            $table->string('employee_code')->nullable();
            $table->time('hours')->default('00:00:00');
            $table->text('comment')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::disableForeignKeyConstraints();

        Schema::dropIfExists('temp_pdetails');
        Schema::dropIfExists('temp_parts');

        Schema::enableForeignKeyConstraints();
    }
}
