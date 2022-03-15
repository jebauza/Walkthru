<?php

namespace App\Exports\Part;

use App\Models\Construction;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FullPartsExport implements WithDrawings, FromView, ShouldAutoSize, WithStyles
{
    protected $construction, $partDetails;

    public function __construct(Construction $construction, Collection $partDetails)
    {
        $this->construction = $construction;
        $this->partDetails = $partDetails;
    }

    public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        $drawing->setPath(public_path('/img/logo-bayseco.png'));
        $drawing->setHeight(60);
        $drawing->setCoordinates('B2');

        return $drawing;
    }

    public function view(): View
    {
        return view('exports.parts.fullParts', [
            'construction' => $this->construction,
            'partDetails' => $this->partDetails
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('B6:E10')
                ->getFont()
                ->setBold(true)
                ->setSize(12);
    }
}
