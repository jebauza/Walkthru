<?php

namespace App\Exports\Table;

use App\Models\TempPart;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class TempPartsTableExport implements FromQuery, WithHeadings
{
    use Exportable;

    protected $columns;

    public function __construct()
    {
        $tableName = (new TempPart)->getTable();
        $this->columns = collect(DB::select("SHOW COLUMNS FROM $tableName"))->pluck('Field')->toArray();
    }

    public function query()
    {
        return TempPart::whereNull('copied_at')->orderBy('id');
    }

    public function headings(): array
    {
        return $this->columns;
    }
}
