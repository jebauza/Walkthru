<?php

namespace App\Mail\Part;

use Carbon\Carbon;
use App\Models\Parte;
use App\Models\Employee;
use App\Models\TempPart;
use App\Models\TempPDetail;
use App\Models\DetalleParte;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Part\FullPartsExport;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Queue\ShouldQueue;

class FullPartMailable extends Mailable
{
    use Queueable, SerializesModels;

    public $employee, $start, $end;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Employee $employee, Carbon $start, Carbon $end)
    {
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

        $constructionIds = $this->employee->constructionsCanMakePart->pluck('identificador')/* ->toArray() */;

        $tpDetails = TempPDetail::whereHas('temp_part', function (Builder $query) use ($constructionIds){
                                    $query->filterByAuthEmployee()
                                            ->filterConstructions($constructionIds)
                                            ->filterDateRange($this->start, $this->end);
                                })
                                ->with('temp_part','temp_part.construction','employee')
                                ->get();

        $pDetails = DetalleParte::whereHas('parte', function (Builder $query) use ($constructionIds){
                                    $query->filterByAuthEmployee()
                                            ->filterConstructions($constructionIds)
                                            ->filterDateRange($this->start, $this->end);
                                })
                                ->with('parte','parte.construction','employee')
                                ->get();

        $concatDetails = $tpDetails->concat($pDetails);

        $name = str_replace(" ", "_", $this->employee->fullName) . now()->format('d_m_Y_H_i_s_v') .'.csv';
        $path = config('bayseco.path_temp_foldre') . "/email/$name";

        if (Excel::store(new FullPartsExport($concatDetails), $path, 'local', \Maatwebsite\Excel\Excel::CSV) && Storage::disk('local')->exists($path)) {
            ini_set('memory_limit', $limit);
            return $this->subject("Partes de " . $this->employee->fullName . ".")
                        ->markdown('emails.parts.full', [
                                'employee' => $this->employee,
                            ])
                        ->attachFromStorageDisk('local', $path);
        }

        ini_set('memory_limit', $limit);
        throw new \Exception(__('Server failed.'));
    }
}
