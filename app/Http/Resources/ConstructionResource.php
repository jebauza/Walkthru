<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConstructionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->identificador,
            'code' => $this->codigo,
            'name' => $this->descripcion,
        ];
    }

    /**
     *
     * @OA\Schema(
     *      schema="ConstructionResource",
     *      @OA\Property(property="id", type="integer", example=161),
     *      @OA\Property(property="code", type="string", example="F001"),
     *      @OA\Property(property="name", type="string", example="TALENT CALLE JACINTO BENAVENTE PATERNA"),
     * )
     */
}
