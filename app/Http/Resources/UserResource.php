<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    /**
     *
     * @OA\Schema(
     *      schema="UserResource",
     *      @OA\Property(property="id", type="integer", example=161),
     *      @OA\Property(property="employee_id", type="integer", example=45),
     *      @OA\Property(property="name", type="string", example="ALVARO SOLARO PRINZO"),
     *      @OA\Property(property="phone", type="string", example="+622587412"),
     *      @OA\Property(property="role", type="string", example="client"),
     * )
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'employee_id' => $this->trabajador_id,
            'name' => $this->name ?? $this->phone,
            'phone' => $this->phone,
            'role' => $this->role ? $this->role->name : null,
        ];
    }
}
