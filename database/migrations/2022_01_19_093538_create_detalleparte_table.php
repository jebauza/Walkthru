<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDetalleparteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('detalleparte', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('parte_id')->nullable();
            $table->bigInteger('empleado_id')->nullable();

            $table->string('concepto')->nullable();
            $table->double('hr_cliente')->nullable();
            $table->double('hr_trabajador')->nullable();
            $table->integer('medicion')->nullable();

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
        Schema::dropIfExists('detalleparte');
        Schema::enableForeignKeyConstraints();
    }
}
