<?php

namespace App\Http\Requests\API;

use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Construction;
use App\Http\Requests\API\FormRequest;
use App\Models\TempPart;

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
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    /**
     * @OA\RequestBody(required=true, request="temp_parte_store_update_request",
     *      @OA\JsonContent(
     *              required={"construction_id", "date", "employees"},
     *              @OA\Property(property="construction_id", type="integer", example=256, title="required|integer|exists:obras,identificador"),
     *              @OA\Property(property="construction_code", type="string", example="U003", title="nullable|string|exists:obras,identificador|max:191"),
     *              @OA\Property(property="date", type="string", example="2022-01-04 10:00:00", title="required|date_format:Y-m-d H:i:s|after_or_equal:$lastMonth|before:$tomorrow"),
     *              @OA\Property(property="employees", type="array", title="required|array|min:1",
     *                  @OA\Items(
     *                      @OA\Property(property="id", type="integer", example=102, title="required|integer|exists:trabajadores,identificador"),
     *                      @OA\Property(property="code", type="string", example="981", title="nullable|string|exists:trabajadores,codigo|max:191"),
     *                      @OA\Property(property="hours", type="double", example=6.5, title="required|numeric|min:0"),
     *                      @OA\Property(property="comment", type="string", example="Buen trabajador", title="nullable|string"),
     *                  )
     *              ),
     *      ),
     * )
     *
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
     *                  @OA\Property(property="employees.2.hours", example={"El campo hours debe ser un número."}),
     *                  @OA\Property(property="employees.3.hours", example={"El campo hours debe ser un número."}),
     *                  @OA\Property(property="employees.3.comment", example={"El campo comment es inválido."}),
     *              )
     *          )
     * )
     */
    public function rules()
    {
        $tomorrow = Carbon::tomorrow()->toDateString();
        $lastMonth = Carbon::today()->subMonth()->toDateString();

        return [
            'construction_id' => 'required|integer|exists:obras,identificador',
            'construction_code' => 'nullable|string|exists:obras,codigo|max:191',
            'date' => "required|date_format:Y-m-d H:i:s|after_or_equal:$lastMonth|before:$tomorrow",
            'employees' => 'required|array|min:1',
            'employees.*.id' => 'required|integer|exists:trabajadores,identificador',
            'employees.*.code' => 'nullable|string|max:191|exists:trabajadores,codigo',
            'employees.*.hours' => 'required|numeric|min:0',
            'employees.*.comment' => 'nullable|string',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if(empty($validator->errors()->all())) {
                $this->checkConstructionAndEmployees($validator);
                $this->checkExistTpartInDay($validator);
            }
        });
    }

    /**
     * Method checkConstructionAndEmployees
     *
     * @param $validator $validator [explicite description]
     *
     * @return void
     */
    public function checkConstructionAndEmployees($validator)
    {
        $construction = Construction::FilterByAuthEmployee()->find($this->construction_id);

        if (!$construction) {
            $validator->errors()->add('construction_id', __("You do not have assigned permits in the parts of this construction."));
            return;
        }

        $employees = Employee::all();
        $duplicatesIdEmployees = (collect($this->employees))->duplicates('id')->values();
        foreach ($this->employees as $key => $e)
        {
            $emp = $employees->where('identificador', $e['id'])
                                ->when(!empty($e['code']), function ($collection) use ($e){
                                    return $collection->where('codigo', $e['code']);
                                })
                                ->first();

            if (!$emp) {
                $validator->errors()->add("employees.$key.id", __("The employee does not belong to construction or the employee code does not match that of the found employee."));
            } else {
                $isDuplicate = $duplicatesIdEmployees->first(function ($id, $key) use ($e){
                                                            return $e['id'] === $id;
                                                        });

                if ($isDuplicate) {
                    $validator->errors()->add("employees.$key.id", __("The employee is repeated in the part."));
                }
            }

            $stringHours = (string) $e['hours'];
            $regex = "/^[0-9]+([.](0|5){1})?$/";
            if (preg_match($regex, $stringHours) != 1) {
                $validator->errors()->add("employees.$key.hours", __("Employee hours are not valid, only 0 and 5 as a decimal Ex: (0.5 - 6 - 8.5 - 7.0 - 11)."));
            }
        }
    }

    /**
     * Method checkExistTpartInDay
     *
     * @param $validator $validator [explicite description]
     *
     * @return void
     */
    public function checkExistTpartInDay($validator)
    {
        $tempPart = TempPart::withTrashed()
                                ->where('construction_id', $this->construction_id)
                                ->whereDate('date', Carbon::parse($this->date)->toDateString())
                                ->first();

        if ($tempPart) {
            $tpartId = $this->route('tpartId') ? (int) $this->route('tpartId') : null;
            // Store & Update
            if (!$tpartId || ($tpartId && $tpartId != $tempPart->id)) {
                $validator->errors()->add('date', __("There is already a part in this construction with the selected date."));
            }
        }
    }
}


