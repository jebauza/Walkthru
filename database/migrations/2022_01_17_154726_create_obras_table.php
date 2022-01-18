<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObrasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('obras', function (Blueprint $table) {
            $table->bigIncrements('identificador');

            $table->string('codigo');
            $table->string('descripcion')->nullable();
            $table->bigInteger('cliente_id')->nullable();
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->text('direccion')->nullable();
            $table->text('notas')->nullable();
            $table->string('telefono', 20)->nullable();

            $table->timestamps();
        });

        DB::transaction(function () {
            $constructionsInsert = collect([]);
            $data = DB::connection('sqlite_old_database')->table('obras')->orderBy('Identificador')->get();
            foreach ($data as $key => $value) {
                $value = (array) $value;
                $constructionsInsert->push([
                    'identificador' => $value['Identificador'],
                    'codigo' => $value['Codigo Obra'],
                    'descripcion' => $value['Descripción'],
                    'cliente_id' => $value['Cliente'],
                    'fecha_inicio' => $value['Fecha Inicio'],
                    'fecha_fin' => $value['Fecha Fin'],
                    'direccion' => $value['Direccion'],
                    'notas' => $value['Notas'],
                    'telefono' => $value['Telefono'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach ($constructionsInsert->chunk(1000) as $chunk) {
                DB::table('obras')->insert($chunk->toArray());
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
        Schema::dropIfExists('obras');
    }
}
