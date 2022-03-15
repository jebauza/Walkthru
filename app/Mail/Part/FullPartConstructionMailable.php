<?php

namespace App\Mail\Part;

use Carbon\Carbon;
use App\Models\Employee;
use App\Models\TempPDetail;
use App\Models\DetalleParte;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Part\FullPartsExport;
use App\Models\Construction;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Queue\ShouldQueue;

class FullPartConstructionMailable extends Mailable
{
    use Queueable, SerializesModels;

    public $construction, $employee, $start, $end;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Construction $construction, Employee $employee, Carbon $start, Carbon $end)
    {
        $this->construction = $construction;
        $this->employee = $employee;
        $this->start = $start;
        $this->end = $end;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $limit = ini_get('memory_limit');
        ini_set('memory_limit', '-1');

        $constructionId = $this->construction->identificador;

        $tpDetails = TempPDetail::whereHas('temp_part', function (Builder $query) use ($constructionId){
                                    $query->filterConstruction($constructionId)
                                            ->filterDateRange($this->start, $this->end);
                                })
                                ->with('temp_part','temp_part.construction','employee')
                                ->get();

        $pDetails = DetalleParte::whereHas('parte', function (Builder $query) use ($constructionId){
                                    $query->filterConstruction($constructionId)
                                            ->filterDateRange($this->start, $this->end);
                                })
                                ->with('parte','parte.construction','employee')
                                ->get();

        $concatDetails = $tpDetails->concat($pDetails)->sortByDesc(function ($part, $key) {
            $isParte = $part instanceof DetalleParte;
            $date = $isParte ? $part->parte->fecha : $part->temp_part->date;

            return $date;
        });

        $name = str_replace(" ", "_", $this->employee->fullName) . now()->format(' (d_m_Y_H_i_s_v)') .'.xlsx';
        $path = config('bayseco.path_temp_folder') . "/email/$name";

        if (Excel::store(new FullPartsExport($this->construction, $concatDetails), $path, 'local', \Maatwebsite\Excel\Excel::XLSX) && Storage::disk('local')->exists($path)) {
            return $this->subject("Partes de " . $this->employee->fullName . ".")
                        ->markdown('emails.parts.full_part_construction', [
                            'employee' => $this->employee,
                            'construction' => $this->construction,
                        ])
                        ->attachFromStorageDisk('local', $path);
        }

        ini_set('memory_limit', $limit);
        throw new \Exception(__('Server failed.'));
    }
}
