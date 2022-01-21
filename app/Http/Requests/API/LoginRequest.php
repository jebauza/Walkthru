<?php

namespace App\Http\Requests\API;

use App\Models\User;
use App\Http\Requests\API\FormRequest;

class LoginRequest extends FormRequest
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
    public function rules()
    {
        return [
            'phone' => 'required|string|phone:ES,mobile',
            'code' => 'required|string|min:6|max:6',
        ];
    }

    /**
     * @OA\RequestBody(required=true, request="login_request",
     *      @OA\JsonContent(
     *              required={"phone", "code"},
     *              @OA\Property(property="phone", type="string", example="622785142", title="required|string|phone:ES,mobile"),
     *              @OA\Property(property="code", type="string", example="452781", title="required|string|min:6|max:6"),
     *      ),
     *      @OA\MediaType(
     *          mediaType="multipart/form-data",
     *          @OA\Schema(
     *              required={"phone", "code"},
     *              @OA\Property(property="phone", type="string", example="622785142", title="required|string|phone:ES,mobile"),
     *              @OA\Property(property="code", type="string", example="452781", title="required|string|min:6|max:6"),
     *          )
     *      ),
     * )
     */
}


