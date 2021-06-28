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

class AuthController extends BaseController
{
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
                    return $this->sendResponse('SMS enviado con exito', null);
                }
            } else {
                DB::rollBack();
                return $this->sendError('Error en el envio de sms', null, 500);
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
