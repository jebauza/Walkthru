<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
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
            'name' => $this->nombre,
            'lastname' => $this->apellidos,
        ];
    }

    /**
     *
     * @OA\Schema(
     *      schema="EmployeeResource",
     *      @OA\Property(property="id", type="integer", example=161),
     *      @OA\Property(property="code", type="string", example="1074"),
     *      @OA\Property(property="name", type="string", example="ALVARO"),
     *      @OA\Property(property="lastname", type="string", example="SOLARO PRINZO"),
     * )
     */
}
