<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MyTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function test_example()
    {
        /* $tables = DB::connection('sqlite_old_database')->select('SELECT name FROM sqlite_master WHERE type = "table"');
        foreach ($tables as $key => $t) {
            DB::connection('sqlite_old_database')->unprepared("DROP TABLE ". $t->name .";");
        }

        $sql = file_get_contents(database_path('baysecoDB.sql'));
        DB::connection('sqlite_old_database')->unprepared($sql); */
        //dd(DB::connection('sqlite_old_database')->select('SELECT name FROM sqlite_master WHERE type = "table"'));

        //$usersDB = DB::connection('sqlite_old_database')->table('obras')->get()->first();
        $detallepartesInsert = collect([]);
        $data = DB::connection('sqlite_old_database')->table('detalleparte')->orderBy('Id')->get();
        foreach ($data as $key => $value) {
            $value = (array) $value;
            $detallepartesInsert->push([
                'id' => $value['Id'],
                'parte_id' => $value['IdParte'],
                'empleado_id' => $value['Empleado'],
                'concepto' => $value['Concepto'],
                'hr_cliente' => $value['Hr Cliente'],
                'hr_trabajador' => $value['Hr Trabajador'],
                'medicion' => $value['Medición'],

                'created_at' => $value['Fecha'] ?? now(),
                'updated_at' => $value['Fecha'] ?? now(),
            ]);
        }

        /* foreach ($detallepartesInsert->chunk(1000) as $chunk) {
            DB::table('detalleparte')->insert($chunk->toArray());
        } */

        $parteIds = DB::table('partes')->pluck('identificador');
        $detallepartesInsert = $detallepartesInsert->groupBy('parte_id')
                                            ->map(function ($item, $key) {
                                                return ['parte_id' => $key];
                                            });

        $filtered = $detallepartesInsert->whereNotIn('parte_id', $parteIds);

        $prueba = $parteIds = DB::table('partes')->where('identificador',5184)->first();
        dd($filtered,$filtered->count(), $prueba);
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
