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
        $constructionsInsert = collect([]);
        $data = DB::connection('sqlite_old_database')->table('obras')->orderBy('Identificador')->get();
        foreach ($data as $key => $value) {
            $value = (array) $value;
            dd($value['Codigo Obra']);
            $constructionsInsert->push([
                'id' => $value['Identificador'],
                'code' => $value['Codigo Obra'],
                'client_id' => $value['Cliente'],
                'descripcion' => $value['Descripción'],
                'start' => $value['Fecha Inicio'],
                'end' => $value['Fecha Fin'],
                'address' => $value['Direccion'],
                'note' => $value['Notas'],
                'phone' => $value['Telefono'],
            ]);
        }
        dd($tables, $constructionsInsert);
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
