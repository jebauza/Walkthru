<?php

namespace App\Http\Requests\API;

use App\Models\Construction;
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
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    /**
     * @OA\RequestBody(required=true, request="send_email_full_parts_request",
     *      @OA\JsonContent(
     *          required={"construction_id", "email", "startDate", "endDate"},
     *          @OA\Property(property="construction_id", type="integer", example=152, title="required|integer|exists:obras,identificador"),
     *          @OA\Property(property="email", type="string", example="alberto@bayseco.es", title="required|email"),
     *          @OA\Property(property="startDate", type="string", example="2015-09-01", title="required|date_format:Y-m-d"),
     *          @OA\Property(property="endDate", type="string", example="2015-09-09", title="required|date_format:Y-m-d|after_or_equal:startDate"),
     *      ),
     * )
     *
     * @OA\RequestBody(request="send_email_full_parts_response_422", description="Error: Unprocessable Entity",
     *      @OA\JsonContent(
     *          @OA\Property(property="success", type="boolean", example=false),
     *          @OA\Property(property="message", example="Los datos proporcionados no son válidos."),
     *          @OA\Property(property="errors", description="these are the fields of the request",
     *              @OA\Property(property="construction_id", example={"El campo construction_id es un entero."}),
     *              @OA\Property(property="email", example={"El campo correo electrónico es obligatorio."}),
     *              @OA\Property(property="startDate", example={"El campo fecha de inicio es obligatorio."}),
     *              @OA\Property(property="endDate", example={"El campo fecha final es obligatorio."}),
     *          )
     *      )
     * )
     */
    public function rules()
    {
        return [
            'construction_id' => 'required|integer|exists:obras,identificador',
            'email' => 'required|email',
            'startDate' => 'required|date_format:Y-m-d',
            'endDate' => 'required|date_format:Y-m-d|after_or_equal:startDate'
        ];
    }

    /**
     * Method withValidator
     *
     * @param $validator $validator [explicite description]
     *
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if(empty($validator->errors()->all())) {
                $this->checkConstruction($validator);
            }
        });
    }

    /**
     * Method checkConstruction
     *
     * @param $validator $validator [explicite description]
     *
     * @return void
     */
    public function checkConstruction($validator)
    {
        $construction = Construction::FilterByAuthEmployee()->find($this->construction_id);

        if (!$construction) {
            $validator->errors()->add('construction_id', __("You do not have assigned permits in the parts of this construction."));
        }
    }
}


