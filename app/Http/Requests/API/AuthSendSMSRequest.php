<?php

namespace App\Http\Requests\API;

use App\Models\User;
use App\Models\AccessSMS;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\API\FormRequest;
use Illuminate\Database\Eloquent\Builder;
use Propaganistas\LaravelPhone\PhoneNumber;

class AuthSendSMSRequest extends FormRequest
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
     * @OA\RequestBody(required=true, request="send_sms_request",
     *      @OA\JsonContent(
     *          required={"role_name", "phone"},
     *          @OA\Property(property="role_name", type="string", example="team_manager", title="required|string|in:team_manager,client"),
     *          @OA\Property(property="phone", type="string", format="phone", example="636127427", title="required|string|phone:ES,mobile"),
     *          @OA\Property(property="device_uuid", type="string", example="d96da92a-d82e-11eb-b8bc-0242ac130003", title="nullable|string|max:255"),
     *      ),
     * ),
     *
     * @OA\RequestBody(request="send_sms_response_422", description="Error: Unprocessable Entity",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=false),
     *              @OA\Property(property="message", example="Los datos proporcionados no son válidos."),
     *              @OA\Property(property="errors", description="these are the fields of the request",
     *                  @OA\Property(property="role_name", example={"El campo role_name es inválido."}),
     *                  @OA\Property(property="phone", example={"El campo teléfono es obligatorio."}),
     *                  @OA\Property(property="device_uuid", example={"device_uuid no debe ser mayor que 255 caracteres."}),
     *              )
     *          )
     * )
     */
    public function rules()
    {
        return [
            'role_name' => 'required|string|in:team_manager,client',
            'phone' => 'required|string|phone:ES,mobile',
            'device_uuid' => 'nullable|string|max:255'
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if(empty($validator->errors()->all())) {
                $this->checkSendingSMSPhonePerMinute($validator);
                $this->checkSendingSMSGeneral($validator);
            }
        });
    }

    //Solo se pueda enviar 1 SMS al mismo teléfono por minuto
    public function checkSendingSMSPhonePerMinute($validator)
    {
        $phone = (string) PhoneNumber::make($this->phone)->ofCountry('ES');  // +3412345678;
        $lastSMS = AccessSMS::where('phone', $phone)
                                    ->whereNotNull('created_at')
                                    ->latest() //ordena por mayor fecha created_at DESC
                                    ->first();

        if($lastSMS && $lastSMS->created_at->diffInMinutes(now(), false) < 1)
        {
            $validator->errors()->add('phone', __("An SMS with a verification code has been sent, please wait a minute."));
        }
    }

    //Solo se pueda enviar 10 SMS general por minuto
    public function checkSendingSMSGeneral($validator)
    {
        $now = now();
        $minutes = 1;
        $max_sms_by_minutes = 10;

        $countSMS = AccessSMS::whereNotNull('created_at')
                                    ->whereBetween('created_at', [$now->copy()->subMinutes($minutes)->toDateTimeString(), $now->toDateTimeString()])
                                    ->count();

        if($countSMS >= $max_sms_by_minutes)
        {
            $validator->errors()->add('phone', __('At the moment the system cannot send SMS. Wait a few minutes and try again.'));
        }
    }
}
