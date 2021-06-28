<?php

namespace App\Http\Controllers\API;

use App\Models\AccessSMS;
use App\Helpers\SMSHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Propaganistas\LaravelPhone\PhoneNumber;
use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\AuthSendSMSRequest;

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
}
