<?php

namespace App\Http\Resources;

use App\Models\Parte;
use App\Models\TempPart;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ParteCollectionPaginateResource extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'total' => $this->total(),
            'lastPage' => $this->lastPage(),
            'perPage' => $this->perPage(),
            'currentPage' => $this->currentPage(),
            'path' => $this->path(),
            'count' => $this->count(),
            'items' => $this->getCollection()->map(function ($item, $key) {
                            $isParte = $item instanceof Parte;
                            $construction = $item->construction ? $item->construction : null;
                            $quantity_hours = $isParte ? $item->detail_employees->sum(function ($e) {
                                $hours = (double) ($e->pivot->hr_trabajador ?? 0);
                                /* dd($hours); */
                                return $hours;
                            }) : $item->temp_pdetails->sum(function ($e) {
                                $hours = (int) ($e->hours ? date_format(date_create("2020-03-29 " . $e->hours), "G") : 0);
                                return $hours;
                            });

                            return [
                                'typeModel' => $isParte ? 'Parte' : 'TempPart',
                                'isEditable' => $item instanceof TempPart,
                                'id' => $isParte ? $item->identificador : $item->id,
                                'number' => $isParte ? $item->numero : null,
                                'constructionId' => $construction ? $construction->getKey() : null,
                                'constructionName' => $construction ? $construction->descripcion : null,
                                'date' => $isParte ? $item->fecha : $item->date,
                                'quantityEmployees' => $isParte ? $item->detail_employees->count() : $item->temp_pdetails->count(),
                                'quantityHours' => $quantity_hours,
                            ];
                        })->all(), //$this->items(),
        ];
    }

    /**
     *
     * @OA\Schema(
     *      schema="ParteCollectionPaginateResource",
     *      @OA\Property(property="total", type="integer", example=10060),
     *      @OA\Property(property="lastPage", type="integer", example=671),
     *      @OA\Property(property="perPage", type="integer", example=15),
     *      @OA\Property(property="currentPage", type="integer", example=1),
     *      @OA\Property(property="path", type="string", example="https://bayseco.local/api/partes/paginate"),
     *      @OA\Property(property="count", type="integer", example=1),
     *      @OA\Property(property="items", type="array",
     *          @OA\Items(
     *              @OA\Property(property="typeModel", type="string", example="TempPart", title="in:Parte,TempPart"),
     *              @OA\Property(property="isEditable", type="boolean", example=true),
     *              @OA\Property(property="id", type="integer", example=10090),
     *              @OA\Property(property="number", type="string", example="5"),
     *              @OA\Property(property="constructionId", type="integer", example=181),
     *              @OA\Property(property="constructionName", type="string", example="UTE DEPURADORA DE MONCOFAR"),
     *              @OA\Property(property="date", type="string", example="2015-05-08 00:00:00"),
     *              @OA\Property(property="quantityEmployees", type="integer", example=3),
     *              @OA\Property(property="quantityHours", type="integer", example=27),
     *          )
     *      ),
     * )
     */
}
