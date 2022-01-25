<?php

namespace App\Http\Requests\API;

use App\Http\Requests\API\FormRequest;

class TempParteStoreUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * @OA\RequestBody(required=true, request="temp_parte_store_update_request",
     *      @OA\JsonContent(
     *              required={"construction_id", "date", "employees"},
     *              @OA\Property(property="construction_id", type="integer", example=256, title="required|integer|exists:obras,identificador"),
     *              @OA\Property(property="construction_code", type="string", example="U003", title="nullable|string|exists:obras,identificador|max:191"),
     *              @OA\Property(property="date", type="string", example="2022-01-04 10:00:00", title="required|date_format:Y-m-d H:i:s|before_or_equal:today"),
     *              @OA\Property(property="employees", type="array", title="required|array|min:1",
     *                  @OA\Items(
     *                      @OA\Property(property="id", type="integer", example=102, title="required|integer|exists:trabajadores,identificador"),
     *                      @OA\Property(property="code", type="string", example="981", title="nullable|string|exists:trabajadores,codigo|max:191"),
     *                      @OA\Property(property="hours", type="integer", example=8, title="required|integer|min:0"),
     *                      @OA\Property(property="comment", type="string", example="Buen trabajador", title="nullable|string"),
     *                  )
     *              ),
     *      ),
     * )
     */
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $tpart_id = $this->route('tpart_id') ?? null;
        return [
            'construction_id' => 'required|integer|exists:obras,identificador',
            'construction_code' => 'nullable|string|exists:obras,identificador|max:191',
            'date' => 'required|date_format:Y-m-d H:i:s|before_or_equal:today',
            'employees' => 'required|array|min:1',
            'employees.*.id' => 'required|integer|exists:trabajadores,identificador',
            'employees.*.code' => 'nullable|string|exists:trabajadores,codigo|max:191',
            'employees.*.hours' => 'required|integer|min:0',
            'employees.*.comment' => 'nullable|string',
        ];
    }

    /**
     * @OA\RequestBody(request="temp_parte_store_update_response_422", description="Error: Unprocessable Entity",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=false),
     *              @OA\Property(property="message", example="Los datos proporcionados no son válidos."),
     *              @OA\Property(property="errors", description="these are the fields of the request",
     *                  @OA\Property(property="construction_id", example={"El campo construction_id es obligatorio."}),
     *                  @OA\Property(property="construction_code", example={"El campo construction_code es inválido."}),
     *                  @OA\Property(property="date", example={"fecha debe ser una fecha anterior o igual a today."}),
     *                  @OA\Property(property="employees", example={"El campo employees es obligatorio."}),
     *                  @OA\Property(property="employees.0.id", example={"El campo id es obligatorio."}),
     *                  @OA\Property(property="employees.1.id", example={"El campo id es obligatorio."}),
     *                  @OA\Property(property="employees.2.code", example={"El campo code es inválido."}),
     *                  @OA\Property(property="employees.2.hours", example={"El campo hours debe ser un número entero."}),
     *                  @OA\Property(property="employees.3.hours", example={"El campo hours debe ser un número entero."}),
     *                  @OA\Property(property="employees.3.comment", example={"El campo comment es inválido."}),
     *              )
     *          )
     * )
     */
}


