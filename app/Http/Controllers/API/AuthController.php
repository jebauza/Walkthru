<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use App\Models\AccessSMS;
use App\Helpers\SMSHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\AuthSendSMSRequest;
use Illuminate\Support\Facades\Hash;

/**
 * @OA\Tag(
 *     name="Auth",
 *     description="API Endpoints of Auth"
 * )
 */
class AuthController extends BaseController
{
    /**
     * @OA\Post(
     *      path="/auth/send-sms",
     *      operationId="/auth/send-sms",
     *      tags={"Auth"},
     *      summary="Send Sms",
     *      description="",
     *
     *      @OA\RequestBody(
     *          required=true,
     *          description="Pass user credentials",
     *          @OA\JsonContent(
     *              required={"phone"},
     *              @OA\Property(property="phone", type="string", format="phone", example="622787319"),
     *              @OA\Property(property="device_uuid", type="string", example="d96da92a-d82e-11eb-b8bc-0242ac130003"),
     *          ),
     *      ),
     *
     *      @OA\Response(response=200, description="OK",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", example=true),
     *              @OA\Property(property="message", example="SMS enviado satisfactoriamente."),
     *          )
     *      ),
     *
     *      @OA\Response(response=403, ref="#/components/requestBodies/response_403"),
     *
     *      @OA\Response(response=422, description="Error: Unprocessable Entity",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", example=false),
     *              @OA\Property(property="message", example="Los datos proporcionados no son válidos."),
     *              @OA\Property(property="errors", description="these are the fields of the request",
     *                  @OA\Property(property="phone", example={"El campo telefono es obligatorio."}),
     *              )
     *          )
     *      ),
     * )
     */
    /**
     * Send verification SMS.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendSMS(AuthSendSMSRequest $request)
    {
        try {
            DB::beginTransaction();

            $new_sms_access = new AccessSMS();
            $new_sms_access->phone = $request->phone;
            $new_sms_access->device_uuid = $request->device_uuid ?? null;
            $new_sms_access->code = (string) mt_rand(100000, 999999);

            $text = "Su clave de acceso es " . $new_sms_access->code;
            $smsResp = SMSHelper::sendingSMS($new_sms_access->phone, $text);
            if($smsResp)
            {
                $new_sms_access->server_response = json_encode($smsResp);
                if($new_sms_access->save()){
                    DB::commit();
                    return $this->sendResponse(__('SMS sent successfully.'), null);
                }
            } else {
                DB::rollBack();
                return $this->sendError(__('SMS sending error.'), null, 500);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError($e->getMessage(), null, 500);
        }
    }

    /**
     * Login.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|phone:ES,mobile',
            'code' => 'required|string|min:6|max:6',
        ]);

        $access_sms = AccessSMS::authPhone($request->phone, $request->code)->latest()->first();

        if (!$access_sms) {
            return $this->sendError('The access code is not valid, please request an access code again', null, 404);
        }

        try {
            DB::beginTransaction();

            if (!$user = $access_sms->user()) {
                $user = new User();
                $user->phone = $request->phone;
                $user->password = Hash::make($request->phone);
            }

            if($user->save())
            {
                $access_sms->fill(['used'=>true])->save();
                Auth::loginUsingId($user->id);
                $user = Auth::user();
                $user->tokens()->delete();
                $access_token = $user->createToken($user->phone)->plainTextToken;

                $data = [
                    'token_type' => 'Bearer',
                    'expires_at' => now()->addMinutes(intval(config('sanctum.expiration'))),
                    'access_token' => $access_token
                ];

                DB::commit();
                return $this->sendResponse('Autenticación exitosa', $data);
            } else {
                DB::rollBack();
                return $this->sendError('Error en el servidor', null, 500);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError($e->getMessage(), null, 500);
        }
    }
}
