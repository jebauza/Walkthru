<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->bigIncrements('identificador');

            $table->string('razon_social')->nullable();
            $table->string('nif')->nullable();
            $table->string('notas')->nullable();
            $table->string('direccion')->nullable();
            $table->string('poblacion')->nullable();
            $table->string('codigo_postal', 11)->nullable();
            $table->string('provincia')->nullable();
            $table->string('contacto')->nullable();
            $table->string('telefono')->nullable();
            $table->string('fax')->nullable();
            $table->string('email')->nullable();
            $table->string('web')->nullable();
            $table->string('codigo')->nullable();
            $table->string('direccfact')->nullable();
            $table->string('poblfact')->nullable();
            $table->string('cpfact', 11)->nullable();
            $table->string('provfact')->nullable();
            $table->string('campo1')->nullable();
            $table->string('movil')->nullable();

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
        Schema::dropIfExists('clientes');
    }
}
