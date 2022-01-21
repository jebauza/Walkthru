<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Parte;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Propaganistas\LaravelPhone\PhoneNumber;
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

        /* $parteIds = DB::table('partes')->pluck('identificador');
        $detallepartesInsert = $detallepartesInsert->groupBy('parte_id')
                                            ->map(function ($item, $key) {
                                                return ['parte_id' => $key];
                                            });

        $filtered = $detallepartesInsert->whereNotIn('parte_id', $parteIds);

        $prueba = $parteIds = DB::table('partes')->where('identificador',5184)->first(); */

        $phone = (string) PhoneNumber::make('622 783646')->ofCountry('ES');
        $phone = str_replace(" ", "", PhoneNumber::make($phone)->formatNational());

        dd($phone);


        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
