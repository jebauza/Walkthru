<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTrabajadoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trabajadores', function (Blueprint $table) {
            $table->bigIncrements('identificador');

            $table->string('codigo');
            $table->string('nombre');
            $table->string('apellidos');
            $table->date('fecha_nacimiento')->nullable();
            $table->string('dni', 20)->nullable();
            $table->date('caducidad_dni')->nullable();

            $table->timestamps();
        });

        DB::transaction(function () {
            $employeesInsert = collect([]);
            $data = DB::connection('sqlite_old_database')->table('trabajadores')->orderBy('Identificador')->get();
            foreach ($data as $key => $value) {
                $value = (array) $value;
                $employeesInsert->push([
                    'identificador' => $value['Identificador'],
                    'codigo' => $value['Codigo'],
                    'nombre' => $value['Nombre'],
                    'apellidos' => $value['Apellidos'],
                    'fecha_nacimiento' => $value['FechaNacimiento'],
                    'dni' => $value['DNI'],
                    'caducidad_dni' => $value['CaducidadDNI'],

                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach ($employeesInsert->chunk(1000) as $chunk) {
                DB::table('trabajadores')->insert($chunk->toArray());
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
        Schema::dropIfExists('trabajadores');
    }
}
