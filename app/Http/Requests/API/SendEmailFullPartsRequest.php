<?php

namespace App\Http\Requests\API;

use App\Http\Requests\API\FormRequest;

class SendEmailFullPartsRequest extends FormRequest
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
     * @OA\RequestBody(required=true, request="send_email_full_parts_request",
     *      @OA\JsonContent(
     *          required={"email", "startDate", "endDate"},
     *          @OA\Property(property="email", type="string", example="alberto@bayseco.es", title="required|email"),
     *          @OA\Property(property="startDate", type="string", example="2015-09-01", title="required|date_format:Y-m-d"),
     *          @OA\Property(property="endDate", type="string", example="2015-09-09", title="required|date_format:Y-m-d|after_or_equal:startDate"),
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
            'email' => 'required|email',
            'startDate' => 'required|date_format:Y-m-d',
            'endDate' => 'required|date_format:Y-m-d|after_or_equal:startDate'
        ];
    }

    /**
     * @OA\RequestBody(request="send_email_full_parts_response_422", description="Error: Unprocessable Entity",
     *      @OA\JsonContent(
     *          @OA\Property(property="success", type="boolean", example=false),
     *          @OA\Property(property="message", example="Los datos proporcionados no son válidos."),
     *          @OA\Property(property="errors", description="these are the fields of the request",
     *              @OA\Property(property="email", example={"El campo correo electrónico es obligatorio."}),
     *              @OA\Property(property="startDate", example={"El campo fecha de inicio es obligatorio."}),
     *              @OA\Property(property="endDate", example={"El campo fecha final es obligatorio."}),
     *          )
     *      )
     * )
     */
}


