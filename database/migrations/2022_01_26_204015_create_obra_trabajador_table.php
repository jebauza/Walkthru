<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateObraTrabajadorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('obra_trabajador', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('obra_id');
            $table->foreign('obra_id')->references('identificador')->on('obras')->delete('cascade');

            $table->unsignedBigInteger('trabajador_id');
            $table->foreign('trabajador_id')->references('identificador')->on('trabajadores')->delete('cascade');

            $table->boolean('can_part')->defaul(false);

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
        Schema::dropIfExists('obra_trabajador');
    }
}
