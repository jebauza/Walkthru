<?php

namespace App\Exports\Part;

use Carbon\Carbon;
use App\Models\Parte;
use App\Models\DetalleParte;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class FullPartsExport implements FromCollection, WithMapping, WithHeadings, ShouldAutoSize, WithEvents
{
    protected $partDetails;

    public function __construct(Collection $partDetails)
    {
        $this->partDetails = $partDetails;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->partDetails;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'COD. OBRA',
            'OBRA',
            'FECHA',
            'COD. EMPLEADO',
            'EMPLEADO',
            'HORAS',
            'DESCRIPCCION',
        ];
    }

    /**
     * @param mixed $row
     *
     * @return array
     */
    public function map($row): array
    {
        $isParte = $row instanceof DetalleParte;
        $parte = $isParte ? $row->parte : $row->temp_part;
        $construction = $parte ? $parte->construction : null;
        $employee = $row->employee;

        return [
            $construction ? $construction->codigo : null,
            $construction ? $construction->descripcion : null,
            $isParte ? (new Carbon($parte->fecha))->format('d/m/Y') : (new Carbon($parte->date))->format('d/m/Y'),

            $employee ? $employee->codigo : null,
            $employee ? $employee->fullName : null,
            $isParte ? (double) ($row->hr_trabajador ?? 0) : (int) ($row->hours ? date_format(date_create("2020-03-29 " . $row->hours), "G") : 0),
            $isParte ? $row->concepto : $row->comment,
        ];
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->getDelegate()
                                ->getStyle('A1:W1')
                                ->getFont()
                                ->setBold(true);
                                /* ->setSize(16)
                                ->getColor()->setRGB('0000ff') */

            },
        ];
    }
}
