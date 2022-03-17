<?php

namespace App\Exports\Table;

use App\Models\TempPDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class TempPDetailsTableExport implements FromQuery, WithHeadings
{
    use Exportable;

    protected $columns;

    public function __construct()
    {
        $tableName = (new TempPDetail)->getTable();
        $this->columns = collect(DB::select("SHOW COLUMNS FROM $tableName"))->pluck('Field')->toArray();
    }

    public function query()
    {
        return TempPDetail::whereHas('temp_part', function (Builder $query){
                            $query->whereNull('copied_at');
                        })
                        ->orderBy('tpart_id');
    }

    public function headings(): array
    {
        return $this->columns;
    }
}
