<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Excel;
use App\Exports\Table\TempPartsTableExport;
use App\Exports\Table\TempPDetailsTableExport;

class ExportTableController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function tableCSV(Request $request)
    {
        $request->validate([
            'name' => 'required|in:temp_parts,temp_pdetails'
        ]);

        $path = config('bayseco.ftp_directory_app');
        $saveFile = false;

        if ($request->name == 'temp_parts') {
            $path .= '/temp_parts_' . now()->format('Y_m_d_H_i_s_v') .'.csv';
            $saveFile = (new TempPartsTableExport)->store($path, 'ftp', Excel::CSV, ['Content-Type' => 'text/csv']);
            // return (new TempPartsTableExport)->download('temp_parts.csv', Excel::CSV, ['Content-Type' => 'text/csv']);
        } else {
            $path .= '/temp_pdetails_' . now()->format('Y_m_d_H_i_s_v') .'.csv';
            $saveFile = (new TempPDetailsTableExport)->store($path, 'ftp', Excel::CSV, ['Content-Type' => 'text/csv']);
            // return (new TempPDetailsTableExport)->download('temp_pdetails.csv', Excel::CSV, ['Content-Type' => 'text/csv']);
        }

        return $saveFile ? "Archivo Guardado" : "Error no se guardo el archivo";
    }
}
