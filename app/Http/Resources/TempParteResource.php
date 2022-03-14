<?php

namespace App\Http\Resources;

use App\Models\Employee;
use App\Models\Construction;
use Illuminate\Http\Resources\Json\JsonResource;

class TempParteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    /**
     * @OA\Schema(
     *      schema="TempParteResource",
     *      @OA\Property(property="id", type="integer", example=161),
     *      @OA\Property(property="construction_id", type="integer", example=45),
     *      @OA\Property(property="construction_code", type="string", example="F001", title="nullable"),
     *      @OA\Property(property="construction_name", type="string", example="ACCIONA PALACIO DEL TEMPLE", title="nullable"),
     *      @OA\Property(property="date", type="string", example="2022-01-04 10:00:00"),
     *      @OA\Property(property="employees", type="array",
     *          @OA\Items(
     *              @OA\Property(property="id", type="integer", example=102),
     *              @OA\Property(property="name", type="string", example="ROLANDO ROGER TORREBLANCA LOPEZ", title="nullable"),
     *              @OA\Property(property="code", type="string", example="981", title="nullable"),
     *              @OA\Property(property="hours", type="double", example=8.5),
     *              @OA\Property(property="comment", type="string", example="Buen trabajador", title="nullable"),
     *          )
     *      ),
     * )
     */
    public function toArray($request)
    {
        $construction = Construction::where('identificador', $this->construction_id)->first();
        return [
            'id' => $this->id,
            'construction_id' => $this->construction_id,
            'construction_code' => $this->construction_code,
            'construction_name' => $construction ? $construction->descripcion : null,
            'date' => $this->date,
            'employees' => $this->temp_pdetails()
                                ->with('employee')
                                ->get()
                                ->map(function ($item, $key) {
                                    $empleyee = $item->employee;
                                    return [
                                        'id' => $item->employee_id,
                                        'name' => $empleyee ? $empleyee->fullName : null,
                                        'code' => $item->employee_code,
                                        'hours' => $item->floatHours,
                                        'comment' => $item->comment,
                                    ];
                                }),
        ];
    }
}
