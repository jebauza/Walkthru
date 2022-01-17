<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConstructionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('constructions', function (Blueprint $table) {
            $table->id();

            $table->string('code');
            $table->bigInteger('client_id')->nullable();
            $table->string('name')->nullable();
            $table->date('start');
            $table->date('end')->nullable();
            $table->text('address')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('phone', 20)->nullable();

            $table->timestamps();
        });

        DB::transaction(function () {
            $constructionsInsert = collect([]);
            $data = DB::connection('sqlite_old_database')->table('obras')->orderBy('Identificador')->get();
            foreach ($data as $key => $value) {
                $value = (array) $value;
                $constructionsInsert->push([
                    'id' => $value['Identificador'],
                    'code' => $value['Codigo Obra'],
                    'client_id' => $value['Cliente'],
                    'name' => $value['Descripción'],
                    'start' => $value['Fecha Inicio'],
                    'end' => $value['Fecha Fin'],
                    'address' => $value['Direccion'],
                    'descripcion' => $value['Notas'],
                    'phone' => $value['Telefono'],
                ]);
            }

            foreach ($constructionsInsert->chunk(1000) as $chunk) {
                DB::table('constructions')->insert($chunk->toArray());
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
        Schema::dropIfExists('constructions');
    }
}
