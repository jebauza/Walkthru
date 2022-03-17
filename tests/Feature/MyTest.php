<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Parte;
use App\Models\Employee;
use App\Models\TempPart;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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


        // dd(DB::connection('sqlite_old_database')->select('SELECT name FROM sqlite_master WHERE type = "table"'));

        // $employees = DB::connection('sqlite_old_database')->table('trabajadores')->whereNotNull('Obra')->get();


        /* $parteIds = DB::table('partes')->pluck('identificador');
        $detallepartesInsert = $detallepartesInsert->groupBy('parte_id')
                                            ->map(function ($item, $key) {
                                                return ['parte_id' => $key];
                                            });

        $filtered = $detallepartesInsert->whereNotIn('parte_id', $parteIds);

        $prueba = $parteIds = DB::table('partes')->where('identificador',5184)->first(); */

        // dd($usersDB);

        // $files = Storage::disk('ftp')->files(config('bayseco.ftp_directory_app'));

        /* foreach ($files as $key => $fpath) {
            Storage::disk('ftp')->delete($fpath);
        } */
        //Storage::disk('ftp')->delete($directories);*
        // dd($files, Storage::disk('ftp')->files(config('bayseco.ftp_directory_app')));

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
