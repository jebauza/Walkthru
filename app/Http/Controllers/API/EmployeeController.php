<?php

namespace App\Http\Controllers\API;

use App\Models\Employee;
use App\Models\Construction;
use Illuminate\Http\Request;
use App\Http\Resources\EmployeeResource;
use App\Http\Controllers\API\BaseController;

/**
 * @OA\Tag(
 *     name="Employee",
 *     description="API Endpoints of Employee"
 * )
 */
class EmployeeController extends BaseController
{
    /**
     * @OA\Get(
     *      path="/employees",
     *      operationId="/employees",
     *      tags={"Employee"},
     *      summary="Get all Employee",
     *      description="",
     *      security={{"api_key": {}}},
     *
     *      @OA\Parameter(ref="#/components/parameters/constructionId"),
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
     * )
     */
    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $request->validate([
           'constructionId' => 'required|integer|exists:obras,identificador'
        ]);

        $employees = Employee::filterByAuthEmployee()
                            ->BelongsConstruction($request->constructionId)
                            ->orderBy('nombre')
                            ->orderBy('apellidos')
                            ->get();

        return $this->sendResponse(null, EmployeeResource::collection($employees));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
