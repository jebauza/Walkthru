<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateObraFirmanteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('obra_firmante', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('obra_id');
            $table->bigInteger('firmante_id');

            $table->timestamps();

            $table->unique(['obra_id', 'firmante_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('obra_firmante');
    }
}
