<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\TempPart;
use Maatwebsite\Excel\Excel;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Exports\Table\TempPartsTableExport;
use App\Exports\Table\TempPDetailsTableExport;

class ExportPartsFTPCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'export:ftp_parts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This script is launched to copy the new parts of the app to a CSV on a ft server';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $limit = ini_get('memory_limit');
        ini_set('memory_limit', '134217728');

        try {
            DB::beginTransaction();

            $this->checkSavePart();
            $copiedParts = false;
            $copiedDetails = false;
            $now = now();

            $tempPartIds = TempPart::whereNull('copied_at')->pluck('id');

            if ($tempPartIds->count() > 0)
            {
                $path = config('bayseco.ftp_directory_app') . '/temp_parts_' . $now->format('Y_m_d_H_i_s_v') .'.csv';
                $copiedParts = (new TempPartsTableExport)->store($path, 'ftp', Excel::CSV, ['Content-Type' => 'text/csv']);

                $path = config('bayseco.ftp_directory_app') . '/temp_pdetails_' . $now->format('Y_m_d_H_i_s_v') .'.csv';
                $copiedDetails = (new TempPDetailsTableExport)->store($path, 'ftp', Excel::CSV, ['Content-Type' => 'text/csv']);

                if (!$copiedParts || !$copiedDetails) {
                    $this->deleteFiles($now->format('Y_m_d_H_i_s_v'));
                } else {
                    TempPart::whereIn('id', $tempPartIds)
                                ->whereNull('copied_at')
                                ->update(['copied_at' => $now->toDateTimeString()]);
                }
            }

            DB::commit();
            $this->info('Ready copy file');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->deleteFiles($now->format('Y_m_d_H_i_s_v'));
            $this->error($e->getMessage());
        }

        ini_set('memory_limit', $limit);
    }

    private function deleteFiles(String $idPath)
    {
        $files = Storage::disk('ftp')->files(config('bayseco.ftp_directory_app'));
        foreach ($files as $key => $fpath) {
            if (stripos($fpath, $idPath) !== false) {
                Storage::disk('ftp')->delete($fpath);
            }
        }
    }

    private function checkSavePart()
    {
        $tparts = TempPart::whereNotNull('copied_at')
                            ->whereNull('deleted_at')
                            ->get();

        $files = Storage::disk('ftp')->files(config('bayseco.ftp_directory_app'));
        $copiedGroup = $tparts->groupBy('copied_at')->keys()->toArray();

        foreach ($copiedGroup as $key => $copied) {
            $idPath = Carbon::createFromFormat('Y-m-d H:i:s', $copied)->format('Y_m_d_H_i_s');
            $exists = false;

            foreach ($files as $key => $fpath) {
                if (stripos($fpath, $idPath) !== false) {
                    $exists = true;
                }
            }

            if ($exists == false) {
                TempPart::where('copied_at', $copied)
                            ->whereNull('deleted_at')
                            ->delete();
            }
        }
    }

}
