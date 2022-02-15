<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;

class TruncateAndImportDBCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'launch:import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This script is launched for import DB';

    public function handle(): void
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');

        $limit = ini_get('memory_limit');
        ini_set('memory_limit', '134217728');

        $this->truncate();
        $this->importObras();
        $this->importTrabajadores();
        $this->importObraTrabajador();
        $this->importPartes();
        $this->importDetalleparte();

        ini_set('memory_limit', $limit);
        $this->info('Scripts import DB successfully');
    }

    private function truncate(): void
    {
        Schema::disableForeignKeyConstraints();

        try {
            DB::table('trabajadores')->truncate();
            DB::table('obras')->truncate();
            DB::table('partes')->truncate();
            DB::table('detalleparte')->truncate();
            DB::table('obra_trabajador')->truncate();

            $this->info('Ready table truncate');
        } catch (\Exception $e) {
            $this->error($e->getMessage());
        }

        Schema::enableForeignKeyConstraints();
        return;
    }

    // Obras
    private function importObras(): void
    {
        try {
            DB::beginTransaction();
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
            DB::commit();
            $this->info('Ready Obras import');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage());
        }
    }

    // Trabajadores
    private function importTrabajadores(): void
    {
        try {
            DB::beginTransaction();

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
                    'telefono' => $value['Telefono'],
                    'telefono1' => $value['Telefono1'],
                    'categoria' => $value['Categoria'],

                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach ($employeesInsert->chunk(1000) as $chunk) {
                DB::table('trabajadores')->insert($chunk->toArray());
            }

            DB::commit();
            $this->info('Ready Trabajadores import');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage());
        }
    }

    // Obra - Trabajador
    private function importObraTrabajador(): void
    {
        try {
            DB::beginTransaction();

            $obraTrabajadorInsert = collect([]);
            $data = DB::connection('sqlite_old_database')->table('trabajadores')->whereNotNull('Obra')->get();
            $obraWithManagerIds = [];
            foreach ($data as $key => $value) {
                $value = (array) $value;

                if (in_array((int) $value['Obra'], $obraWithManagerIds) == false) {
                    $obraTrabajadorInsert->push([
                        'obra_id' => (int) $value['Obra'],
                        'trabajador_id' => (int) $value['Identificador'],
                        'can_part' => true,

                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $obraWithManagerIds[] = (int) $value['Obra'];
                }
            }

            foreach ($obraTrabajadorInsert->chunk(1000) as $chunk) {
                DB::table('obra_trabajador')->insert($chunk->toArray());
            }

            DB::commit();
            $this->info('Ready Obra_Trabajador import');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage());
        }
    }

    // Partes
    private function importPartes(): void
    {
        try {
            DB::beginTransaction();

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

            DB::commit();
            $this->info('Ready Partes import');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage());
        }
    }

    // Detalleparte
    private function importDetalleparte(): void
    {
        try {
            DB::beginTransaction();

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

            foreach ($detallepartesInsert->chunk(1000) as $chunk) {
                DB::table('detalleparte')->insert($chunk->toArray());
            }

            DB::commit();
            $this->info('Ready Detalleparte import');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage());
        }
    }
}
