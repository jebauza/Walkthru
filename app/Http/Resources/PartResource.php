<?php

namespace App\Http\Resources;

use App\Models\Employee;
use App\Models\Parte;
use App\Models\TempPart;
use Illuminate\Http\Resources\Json\JsonResource;

class PartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    /**
     * @OA\Schema(
     *      schema="PartResource",
     *      @OA\Property(property="typeModel", type="string", example="TempPart", title="in:Parte,TempPart"),
     *      @OA\Property(property="isEditable", type="boolean", example=true),
     *      @OA\Property(property="id", type="integer", example=10090),
     *      @OA\Property(property="number", type="string", example=5, title="can null"),
     *      @OA\Property(property="constructionId", type="integer", example=460),
     *      @OA\Property(property="constructionName", type="string", example="Lluvia"),
     *      @OA\Property(property="date", type="string", example="2019-04-01 00:00:00"),
     *      @OA\Property(property="quantityEmployees", type="integer", example=10),
     *      @OA\Property(property="quantityHours", type="integer", example=62),
     *      @OA\Property(property="employees", type="array",
     *          @OA\Items(
     *              @OA\Property(property="id", type="integer", example=1321),
     *              @OA\Property(property="code", type="string", example="SOREM", title="can nullable"),
     *              @OA\Property(property="name", type="string", example="MIGUEL ANGEL SORRENTINO REBULL", title="can nullable"),
     *              @OA\Property(property="hours", type="double", example=5),
     *              @OA\Property(property="comment", type="string", example="Baja", title="can nullable"),
     *          )
     *      ),
     * )
     */
    public function toArray($request)
    {
        $item = $this->resource;
        $isParte = $item instanceof Parte;
        $construction = $item->construction ? $item->construction : null;

        $employees = [];
        $quantity_hours = 0;
        $quantityEmployees = 0;
        foreach (($isParte ? $item->detail_employees : $item->temp_pdetails) as $key => $p) {

            if ($isParte) {
                $employees[] = [
                    'id' => $p->getKey(),
                    'code' => $p->codigo,
                    'name' => $p->fullName,
                    'hours' => (double) ($p->pivot->hr_trabajador ?? 0),
                    'comment' => $p->pivot->concepto,
                ];
                $quantity_hours += (double) ($p->pivot->hr_trabajador ?? 0);
            } else {
                $employee = Employee::find($p->employee_id);
                $employees[] = [
                    'id' => $p->employee_id,
                    'code' => $p->employee_code,
                    'name' => $employee ? $employee->fullName : null,
                    'hours' => $p->floatHours,
                    'comment' => $p->comment,
                ];
                $quantity_hours += $p->floatHours;
            }

            $quantityEmployees++;
        }

        return [
            'typeModel' => $isParte ? 'Parte' : 'TempPart',
            'isEditable' => !$isParte,
            'id' => $isParte ? $item->identificador : $item->id,
            'number' => $isParte ? $item->numero : null,
            'constructionId' => $construction ? $construction->getKey() : null,
            'constructionName' => $construction ? $construction->descripcion : null,
            'date' => $isParte ? $item->fecha : $item->date,
            'quantityEmployees' => $quantityEmployees,
            'quantityHours' => $quantity_hours,
            'employees' => $employees,
        ];
    }

    /**
     * @OA\Schema(
     *      schema="PartResource",
     *      @OA\Property(property="typeModel", type="string", example="TempPart", title="in:Parte,TempPart"),
     *      @OA\Property(property="isEditable", type="boolean", example=true),
     *      @OA\Property(property="id", type="integer", example=10090),
     *      @OA\Property(property="number", type="string", example=5, title="can null"),
     *      @OA\Property(property="constructionId", type="integer", example=460),
     *      @OA\Property(property="constructionName", type="string", example="Lluvia"),
     *      @OA\Property(property="date", type="string", example="2019-04-01 00:00:00"),
     *      @OA\Property(property="quantityEmployees", type="integer", example=10),
     *      @OA\Property(property="quantityHours", type="integer", example=62),
     *      @OA\Property(property="employees", type="array",
     *          @OA\Items(
     *              @OA\Property(property="id", type="integer", example=1321),
     *              @OA\Property(property="code", type="string", example="SOREM", title="can nullable"),
     *              @OA\Property(property="name", type="string", example="MIGUEL ANGEL SORRENTINO REBULL", title="can nullable"),
     *              @OA\Property(property="hours", type="double", example=5),
     *              @OA\Property(property="comment", type="string", example="Baja", title="can nullable"),
     *          )
     *      ),
     * )
     */
}
