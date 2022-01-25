<?php

namespace App\Http\Resources;

use App\Models\Parte;
use App\Models\TempPart;
use App\Models\Construction;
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
        //dd($this->getCollection()->);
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
                                'model' => $isParte ? 'Parte' : 'TempPart',
                                'is_editable' => $item instanceof TempPart,
                                'id' => $isParte ? $item->identificador : $item->id,
                                'number' => $isParte ? $item->numero : null,
                                'construction_id' => $construction ? $construction->getKey() : null,
                                'construction_name' => $construction ? $construction->descripcion : null,
                                'date' => $isParte ? $item->fecha : $item->date,
                                'quantity_employees' => $isParte ? $item->detail_employees->count() : $item->temp_pdetails->count(),
                                'quantity_hours' => $quantity_hours,
                            ];
                        })->all(), //$this->items(),
        ];
    }
}
