<?php

namespace App\Exports\Part;

use Carbon\Carbon;
use App\Models\Parte;
use App\Models\Construction;
use App\Models\DetalleParte;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FullPartsExportCopy implements  FromCollection, WithMapping, WithHeadings, ShouldAutoSize, WithEvents,
{
    protected $construction, $partDetails;

    public function __construct(Construction $construction, Collection $partDetails)
    {
        $this->construction = $construction;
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
            $isParte ? (double) ($row->hr_trabajador ?? 0) : $row->floatHours,
            $isParte ? $row->concepto : $row->comment,
        ];
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {
        /* return [
            AfterSheet::class => [self::class, 'afterSheet']
        ]; */

        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->getDelegate()
                                ->getStyle('A1:W1')
                                ->getFont()
                                ->setBold(true);
                                // ->setSize(16)
                                // ->getColor()->setRGB('0000ff')

                $colors = ['fff28462','ffefe341','ff41efe5','fff84f56','ff48efb5'];
                $item = '';
                $colorIndex = -1;

                foreach ($this->partDetails as $key => $p)
                {
                    $isParte = $p instanceof DetalleParte;
                    $parte = $isParte ? $p->parte : $p->temp_part;
                    $construction = $parte ? $parte->construction : null;

                    if ($construction)
                    {
                        if ($item != $construction->descripcion) {
                            $item = $construction->descripcion;
                            $colorIndex = $colorIndex+1 < count($colors) ? $colorIndex+1 : 0;
                        }

                        $styleArray = [
                            'alignment' => [
                                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                            ],
                            'fill' => [
                                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                                'color' => ['argb' => $colors[$colorIndex]]
                            ],
                            'borders' => [
                                'allBorders' => [
                                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                    'color' => ['argb' => '000000'],
                                ],
                            ],
                        ];

                        $rowNumber = $key+2;
                        $event->sheet->getDelegate()
                                        ->getStyle("A$rowNumber:G$rowNumber")
                                        ->applyFromArray($styleArray);
                    }
                }

            },
        ];
    }

    /**
     * Method afterSheet
     *
     * @param AfterSheet $event [explicite description]
     *
     * @return void
     */
    public static function afterSheet(AfterSheet $event)
    {
        // Bold header
        $event->sheet->getDelegate()
                        ->getStyle('A1:W1')
                        ->getFont()
                        ->setBold(true);
    }
}
