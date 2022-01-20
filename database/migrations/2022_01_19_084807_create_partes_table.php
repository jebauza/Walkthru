<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePartesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('partes', function (Blueprint $table) {
            $table->bigIncrements('identificador');

            $table->string('numero')->nullable();

            $table->unsignedBigInteger('obra_id');
            $table->foreign('obra_id')->references('identificador')->on('obras');

            $table->dateTime('fecha');
            $table->smallInteger('tipo')->nullable();
            $table->boolean('firma')->default(false);

            $table->timestamps();
        });

        DB::transaction(function () {
            $partesInsert = collect([]);
            $data = DB::connection('sqlite_old_database')->table('partes')->orderBy('Identificador')->get();
            foreach ($data as $key => $value) {
                $value = (array) $value;
                $partesInsert->push([
                    'identificador' => $value['Identificador'],
                    'numero' => $value['numero'],
                    'obra_id' => $value['Obra'],
                    'fecha' => $value['Fecha'],
                    'tipo' => $value['Tipo'],
                    'firma' => $value['Firma'],

                    'created_at' => $value['Fecha'] ?? now(),
                    'updated_at' => $value['UltimaModificacion'] ?? now(),
                ]);
            }

            foreach ($partesInsert->chunk(1000) as $chunk) {
                DB::table('partes')->insert($chunk->toArray());
            }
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
        Schema::dropIfExists('partes');
        Schema::enableForeignKeyConstraints();
    }
}
