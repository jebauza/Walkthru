<?php

namespace App\Http\Controllers\API;

use App\Models\Employee;
use App\Models\Construction;
use Illuminate\Http\Request;
use App\Http\Resources\EmployeeResource;
use App\Http\Controllers\API\ApiController;

/**
 * @OA\Tag(
 *     name="Employee",
 *     description="API Endpoints of Employee"
 * )
 */
class EmployeeController extends ApiController
{
    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    /**
     * @OA\Get(
     *      path="/employees",
     *      operationId="/employees",
     *      tags={"Employee"},
     *      summary="Get all Employee",
     *      description="",
     *      security={{"api_key": {}}},
     *
     *      @OA\Response(response=200, description="OK",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", example="The request has been successful."),
     *              @OA\Property(property="data", type="array",
     *                  @OA\Items(ref="#/components/schemas/EmployeeResource")
     *              ),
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
    public function index(Request $request)
    {
        $employees = Employee::orderBy('nombre')
                                ->orderBy('apellidos')
                                ->get();

        return $this->sendResponse(null, EmployeeResource::collection($employees));
    }
}
