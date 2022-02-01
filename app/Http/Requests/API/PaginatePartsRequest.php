<?php

namespace App\Http\Requests\API;

use App\Http\Requests\API\FormRequest;

class PaginatePartsRequest extends FormRequest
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
     * @OA\RequestBody(required=true, request="paginate_parts_request",
     *      @OA\JsonContent(
     *          @OA\Property(property="constructionId", type="integer", example=507, title="nullable|integer|exists:obras,identificador"),
     *          @OA\Property(property="startDate", type="string", example="2015-09-01", title="nullable|required_with:endDate|date_format:Y-m-d"),
     *          @OA\Property(property="endDate", type="string", example="2015-09-09", title="nullable|required_with:startDate|date_format:Y-m-d|after_or_equal:startDate"),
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
        return [
            'constructionId' => 'nullable|integer|exists:obras,identificador',
            'startDate' => 'nullable|required_with:endDate|date_format:Y-m-d',
            'endDate' => 'nullable|required_with:startDate|date_format:Y-m-d|after_or_equal:startDate'
        ];
    }

    /**
     * @OA\RequestBody(request="paginate_parts_response_422", description="Error: Unprocessable Entity",
     *      @OA\JsonContent(
     *          @OA\Property(property="success", type="boolean", example=false),
     *          @OA\Property(property="message", example="Los datos proporcionados no son válidos."),
     *          @OA\Property(property="errors", description="these are the fields of the request",
     *              @OA\Property(property="constructionId", example={"El campo constructionId es obligatorio."}),
     *              @OA\Property(property="startDate", example={"fecha de inicio no corresponde al formato Y-m-d."}),
     *              @OA\Property(property="endDate", example={"fecha final debe ser una fecha posterior o igual a fecha de inicio."}),
     *          )
     *      )
     * )
     */
}


