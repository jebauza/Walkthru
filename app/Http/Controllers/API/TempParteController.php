<?php

namespace App\Http\Controllers\API;

use App\Models\TempPart;
use App\Models\TempPDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\TempParteResource;
use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\TempParteStoreRequest;


class TempParteController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

    }

    /**
     * @OA\Post(
     *      path="/temporary/store",
     *      operationId="/temporary/store",
     *      tags={"Part"},
     *      summary="Store part",
     *      description="",
     *      security={{"api_key": {}}},
     *
     *      @OA\RequestBody(ref="#/components/requestBodies/temp_parte_store_request"),
     *
     *      @OA\Response(response=201, description="OK",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", example="Se ha creado el elemento correctamente."),
     *              @OA\Property(property="data", ref="#/components/schemas/TempParteResource"),
     *          )
     *      ),
     *
     *      @OA\Response(response=401, ref="#/components/requestBodies/response_401"),
     *
     *      @OA\Response(response=422, ref="#/components/requestBodies/temp_parte_store_response_422"),
     *
     *      @OA\Response(response=500, ref="#/components/requestBodies/response_500"),
     * )
     */
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TempParteStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $new_tparte = new TempPart();
            $new_tparte->created_by = $request->user()->id;
            $new_tparte->construction_id = $request->construction_id;
            $new_tparte->construction_code = $request->construction_code;
            $new_tparte->created_manager_id = $request->user()->employee ? $request->user()->employee->identificador : null;
            $new_tparte->created_manager_code = $request->user()->employee ? $request->user()->employee->codigo : null;
            $new_tparte->date = $request->date;
            if ($new_tparte->save()) {
                foreach ($request->employees as $key => $e) {
                    $new_pdetail = TempPDetail::create([
                            'tpart_id' => $new_tparte->id,
                            'employee_id' => $e['id'],
                            'employee_code' => $e['code'] ?? null,
                            'hours' => $e['hours'] . ":00:00",
                            'comment' => $e['comment'] ?? null,
                    ]);
                }
            }

            DB::commit();
            return $this->sendResponse(__('The element has been created successfully.'), new TempParteResource($new_tparte), 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError($e->getMessage(), null, 500);
        }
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
