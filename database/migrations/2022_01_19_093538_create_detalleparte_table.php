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

            $table->unsignedBigInteger('parte_id')->nullable();
            $table->foreign('parte_id')->references('identificador')->on('partes');

            $table->unsignedBigInteger('empleado_id')->nullable();
            $table->foreign('empleado_id')->references('identificador')->on('trabajadores');

            $table->string('concepto')->nullable();
            $table->double('hr_cliente')->nullable();
            $table->double('hr_trabajador')->nullable();
            $table->integer('medicion')->nullable();

            $table->timestamps();
        });

        $limit = ini_get('memory_limit');
        ini_set('memory_limit', '-1');

        $parteIds = DB::table('partes')->pluck('identificador');
        $trabajadorIds = DB::table('trabajadores')->pluck('identificador');

        DB::transaction(function () use ($parteIds, $trabajadorIds){
            $detallepartesInsert = collect([]);
            $data = DB::connection('sqlite_old_database')->table('detalleparte')->orderBy('Id')->get();
            foreach ($data as $key => $value) {
                $value = (array) $value;
                $detallepartesInsert->push([
                    'id' => $value['Id'],
                    'parte_id' => ($value['IdParte'] == null) ? null : $parteIds->first(function ($val, $key) use ($value){return $val == (int) $value['IdParte'];}),
                    'empleado_id' => ($value['Empleado'] == null) ? null : $trabajadorIds->first(function ($val, $key) use ($value){return $val == (int) $value['Empleado'];}),
                    'concepto' => $value['Concepto'],
                    'hr_cliente' => $value['Hr Cliente'],
                    'hr_trabajador' => $value['Hr Trabajador'],
                    'medicion' => $value['Medición'],

                    'created_at' => $value['Fecha'] ?? now(),
                    'updated_at' => $value['Fecha'] ?? now(),
                ]);
            }

            $parteIds = DB::table('partes')->pluck('identificador');
            $groupByParteIds = $detallepartesInsert->groupBy('parte_id')
                                            ->map(function ($item, $key) {
                                                return ['parte_id' => $key];
                                            });

            $partesNotFound = $groupByParteIds->whereNotIn('parte_id', $parteIds);
            $detallepartesInsert = $detallepartesInsert->whereNotIn('parte_id', $partesNotFound);

            foreach ($detallepartesInsert->chunk(1000) as $chunk) {
                DB::table('detalleparte')->insert($chunk->toArray());
            }
        });

        ini_set('memory_limit', $limit);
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
