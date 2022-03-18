<?php

namespace App\Http\Controllers\API;

use App\Models\Role;
use App\Models\User;
use App\Models\Employee;
use App\Models\AccessSMS;
use App\Helpers\SMSHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\API\LoginRequest;
use App\Http\Controllers\API\ApiController;
use Propaganistas\LaravelPhone\PhoneNumber;
use App\Http\Requests\API\AuthSendSMSRequest;
use App\Models\Construction;

/**
 * @OA\Tag(
 *     name="Auth",
 *     description="API Endpoints of Auth"
 * )
 */
class AuthController extends ApiController
{
    /**
     * Send verification SMS.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    /**
     * @OA\Post(
     *      path="/auth/send-sms",
     *      operationId="/auth/send-sms",
     *      tags={"Auth"},
     *      summary="Send Sms",
     *      description="",
     *
     *      @OA\RequestBody(ref="#/components/requestBodies/send_sms_request"),
     *
     *      @OA\Response(response=200, description="OK",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", example="SMS enviado satisfactoriamente."),
     *          )
     *      ),
     *
     *      @OA\Response(response=403, ref="#/components/requestBodies/response_403"),
     *
     *      @OA\Response(response=422, ref="#/components/requestBodies/send_sms_response_422"),
     *
     *      @OA\Response(response=500, ref="#/components/requestBodies/response_500"),
     *
     *      @OA\Response(response=503, ref="#/components/requestBodies/response_503"),
     * )
     */
    public function sendSMS(AuthSendSMSRequest $request)
    {
        $user = User::phone($request->phone)->first();
        $validPerson = false;
        $roleName = null;

        if ($request->role_name == Role::ROLE_TEAM_MANAGER_NAME) {
            $employee = Employee::phone($request->phone)->canMakePart()->first();
            $validPerson = $employee ? true : false;
            $roleName = Role::ROLE_TEAM_MANAGER_NAME;
        } elseif ($request->role_name == Role::ROLE_CLIENT_NAME) {
            $constructionClient = Construction::phoneClient($request->phone)->first();
            $validPerson = $constructionClient ? true : false;
            $roleName = Role::ROLE_CLIENT_NAME;
        }

        if ($validPerson == false) {
            if (!$user || $user->isAdministrator() == false) {
                return $this->sendError(__('The phone does not have access to the application.'), null, 403);
            }
        }

        try {
            DB::beginTransaction();

            $new_sms_access = new AccessSMS();
            $new_sms_access->role_name = $roleName;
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
    /**
     * @OA\Post(
     *      path="/auth/login",
     *      operationId="/auth/login",
     *      tags={"Auth"},
     *      summary="Login",
     *      description="Login",
     *
     *      @OA\RequestBody(ref="#/components/requestBodies/login_request"),
     *
     *      @OA\Response(response=200, description="OK",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", example="Autenticación exitosa."),
     *              @OA\Property(property="data", description="these are the fields of the request",
     *                  @OA\Property(property="token_type", example="Bearer"),
     *                  @OA\Property(property="expires_at", example="2022-03-02 17:10:15"),
     *                  @OA\Property(property="access_token", example="11|qJdB9zfmvWUEnKhxNExfYogIA7CZvUx7MI9GvcHl"),
     *              )
     *          )
     *      ),
     *
     *      @OA\Response(response=403, ref="#/components/requestBodies/response_403"),
     *
     *      @OA\Response(response=422, ref="#/components/requestBodies/login_response_422"),
     *
     *      @OA\Response(response=500, ref="#/components/requestBodies/response_500"),
     *
     *      @OA\Response(response=503, ref="#/components/requestBodies/response_503"),
     * )
     */
    public function login(LoginRequest $request)
    {
        $access_sms = AccessSMS::authPhone($request->phone, $request->code)->latest()->first();
        if (!$access_sms) {
            return $this->sendError(__('The access code is not valid, please request an access code again.'), null, 403);
        }

        $user = User::phone($request->phone)->first();
        $role = $access_sms->role();
        $validPerson = false;

        if ($role) {
            if ($role->name == Role::ROLE_TEAM_MANAGER_NAME) {
                $employee = Employee::phone($request->phone)->canMakePart()->first();
                $validPerson = $employee ? true : false;
            } elseif ($role->name == Role::ROLE_CLIENT_NAME) {
                $constructionClient = Construction::phoneClient($request->phone)->first();
                $validPerson = $constructionClient ? true : false;
            }
        }

        if ($validPerson == false) {
            if (!$user || $user->isAdministrator() == false) {
                return $this->sendError(__('The phone does not have access to the application.'), null, 403);
            }
        }

        try {
            DB::beginTransaction();

            if (!empty($employee)) {
                $user = $employee->user;
                if(!$user)
                {
                    $user = new User();
                    $user->trabajador_id = $employee->getKey();
                    $user->role_id = Role::ROLE_TEAM_MANAGER_ID;
                }

                $user->name = $employee->fullName;
                $user->password = Hash::make($request->phone);
                $user->phone = $access_sms->phone;
                $user->role_id = Role::ROLE_TEAM_MANAGER_ID;
            } elseif (!empty($constructionClient)) {
                $user = $constructionClient->getUsers()->where('phone', $access_sms->phone)->first();
                if(!$user)
                {
                    $user = new User();
                    $user->trabajador_id = null;
                    $user->role_id = Role::ROLE_CLIENT_ID;
                }

                $user->name = $access_sms->phone;
                $user->password = Hash::make($request->phone);
                $user->phone = $access_sms->phone;
                $user->role_id = Role::ROLE_CLIENT_ID;
            }

            if($user->save())
            {
                if (!empty($constructionClient)) {
                    $user->administration_constructions()->save($constructionClient);
                }
                $access_sms->fill(['used'=>true])->save();
                Auth::loginUsingId($user->id);
                $user->tokens()->delete();
                $access_token = $user->createToken($user->phone)->plainTextToken;

                $data = [
                    'token_type' => 'Bearer',
                    'expires_at' => now()->addMinutes(intval(config('sanctum.expiration')))->toDateTimeString(),
                    'access_token' => $access_token
                ];

                DB::commit();
                return $this->sendResponse(__('Successful authentication.'), $data);
            } else {
                DB::rollBack();
                return $this->sendError(__('Server failed.'), null, 500);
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
    /**
     * @OA\Post(
     *      path="/auth/login-test",
     *      operationId="/auth/login-test",
     *      tags={"Auth"},
     *      summary="Login",
     *      description="Test login that does not send sms",
     *
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *                  required={"phone", "code"},
     *                  @OA\Property(property="phone", type="string", example="636127427", title="required|string|phone:ES,mobile"),
     *              )
     *          ),
     *          @OA\JsonContent(
     *              required={"phone", "code"},
     *              @OA\Property(property="phone", type="string", example="636127427", title="required|string|phone:ES,mobile"),
     *          ),
     *      ),
     *
     *      @OA\Response(response=200, description="OK",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", example="Autenticación exitosa."),
     *              @OA\Property(property="data", description="these are the fields of the request",
     *                  @OA\Property(property="token_type", example="Bearer"),
     *                  @OA\Property(property="expires_at", example="2022-03-02 17:10:15"),
     *                  @OA\Property(property="access_token", example="11|qJdB9zfmvWUEnKhxNExfYogIA7CZvUx7MI9GvcHl"),
     *              )
     *          )
     *      ),
     *
     *      @OA\Response(response=403, ref="#/components/requestBodies/response_403"),
     *
     *      @OA\Response(response=422, description="Error: Unprocessable Entity",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=false),
     *              @OA\Property(property="message", example="Los datos proporcionados no son válidos."),
     *              @OA\Property(property="errors",
     *                  @OA\Property(property="phone", example={"El campo teléfono es obligatorio."}),
     *              )
     *          )
     *      ),
     *
     *      @OA\Response(response=500, ref="#/components/requestBodies/response_500"),
     *
     *      @OA\Response(response=503, ref="#/components/requestBodies/response_503"),
     * )
     */
    public function loginTest(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|phone:ES,mobile',
        ]);

        $user = User::phone($request->phone)->first();
        $employee = Employee::phone($request->phone)->canMakePart()->first();

        if (!$employee) {
            if (!$user || $user->isAdministrator() == false) {
                return $this->sendError(__('The phone does not have access to the application.'), null, 403);
            }
        }

        try {
            DB::beginTransaction();

            if ($employee) {
                $user = $employee->user;
                if(!$user)
                {
                    $user = new User();
                    $user->trabajador_id = $employee->getKey();
                    $user->role_id = Role::ROLE_TEAM_MANAGER_ID;
                }

                $user->name = $employee->fullName;
                $user->phone = $request->phone;
                $user->password = Hash::make($request->phone);
            }

            if($user->save())
            {
                Auth::loginUsingId($user->id);
                // $user->tokens()->delete();
                $access_token = $user->createToken($user->phone)->plainTextToken;

                $data = [
                    'token_type' => 'Bearer',
                    'expires_at' => now()->addMinutes(intval(config('sanctum.expiration')))->toDateTimeString(),
                    'access_token' => $access_token
                ];

                DB::commit();
                return $this->sendResponse(__('Successful authentication.'), $data);
            } else {
                DB::rollBack();
                return $this->sendError(__('Server failed.'), null, 500);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError($e->getMessage(), null, 500);
        }
    }

    /**
     * userAuth.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    /**
     * @OA\Get(
     *      path="/auth/user",
     *      operationId="/auth/user",
     *      tags={"Auth"},
     *      summary="User Auth",
     *      description="Authenticated user.",
     *      security={{"api_key": {}}},
     *
     *      @OA\Response(response=200, description="OK",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", example="Authenticated user."),
     *              @OA\Property(property="data", ref="#/components/schemas/UserResource"),
     *          )
     *      ),
     *
     *      @OA\Response(response=401, ref="#/components/requestBodies/response_401"),
     *
     *      @OA\Response(response=500, ref="#/components/requestBodies/response_500"),
     *
     *      @OA\Response(response=503, ref="#/components/requestBodies/response_503"),
     * )
     */
    public function userAuth(Request $request)
    {
        $user = $request->user();

        return $this->sendResponse(__('Authenticated user.'), new UserResource($user));
    }

    /**
     * userAuth.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    /**
     * @OA\Get(
     *      path="/auth/logout",
     *      operationId="/auth/logout",
     *      tags={"Auth"},
     *      summary="User Auth",
     *      description="Logout user.",
     *      security={{"api_key": {}}},
     *
     *      @OA\Response(response=200, description="OK",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", example="Session has been closed successfully."),
     *          )
     *      ),
     *
     *      @OA\Response(response=401, ref="#/components/requestBodies/response_401"),
     *
     *      @OA\Response(response=500, ref="#/components/requestBodies/response_500"),
     *
     *      @OA\Response(response=503, ref="#/components/requestBodies/response_503"),
     * )
     */
    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();
            return $this->sendResponse(__('Session has been closed successfully.'), null);
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), null, 500);
        }
    }
}
