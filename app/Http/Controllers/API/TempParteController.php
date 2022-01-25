<?php

namespace App\Http\Controllers\API;

use App\Models\TempPart;
use App\Models\TempPDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\TempParteResource;
use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\TempParteStoreUpdateRequest;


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
     *      path="/partes/temporary/store",
     *      operationId="/partes/temporary/store",
     *      tags={"Part"},
     *      summary="Store part",
     *      description="",
     *      security={{"api_key": {}}},
     *
     *      @OA\RequestBody(ref="#/components/requestBodies/temp_parte_store_update_request"),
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
     *      @OA\Response(response=422, ref="#/components/requestBodies/temp_parte_store_update_response_422"),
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
    public function store(TempParteStoreUpdateRequest $request)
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
     * @OA\Post(
     *      path="/partes/temporary/{tpart_id}/update",
     *      operationId="/partes/temporary/{tpart_id}/update",
     *      tags={"Part"},
     *      summary="Update part",
     *      description="",
     *      security={{"api_key": {}}},
     *
     *      @OA\Parameter(ref="#/components/parameters/tpart_id"),
     *
     *      @OA\RequestBody(ref="#/components/requestBodies/temp_parte_store_update_request"),
     *
     *      @OA\Response(response=200, description="OK",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", example="The item has been edited successfully."),
     *              @OA\Property(property="data", ref="#/components/schemas/TempParteResource"),
     *          )
     *      ),
     *
     *      @OA\Response(response=401, ref="#/components/requestBodies/response_401"),
     *
     *      @OA\Response(response=404, ref="#/components/requestBodies/response_404"),
     *
     *      @OA\Response(response=422, ref="#/components/requestBodies/temp_parte_store_update_response_422"),
     *
     *      @OA\Response(response=500, ref="#/components/requestBodies/response_500"),
     * )
     */
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(TempParteStoreUpdateRequest $request, $tpart_id)
    {
        $tpart = TempPart::find($tpart_id);
        if (!$tpart) {
            return $this->sendError(__('Not Found.'), null, 404);
        }

        try {
            DB::beginTransaction();
            $tpart->temp_pdetails()->delete();

            $tpart->created_by = $request->user()->id;
            $tpart->construction_id = $request->construction_id;
            $tpart->construction_code = $request->construction_code;
            $tpart->created_manager_id = $request->user()->employee ? $request->user()->employee->identificador : null;
            $tpart->created_manager_code = $request->user()->employee ? $request->user()->employee->codigo : null;
            $tpart->date = $request->date;
            if ($tpart->save()) {
                foreach ($request->employees as $key => $e) {
                    $new_pdetail = TempPDetail::create([
                            'tpart_id' => $tpart->id,
                            'employee_id' => $e['id'],
                            'employee_code' => $e['code'] ?? null,
                            'hours' => $e['hours'] . ":00:00",
                            'comment' => $e['comment'] ?? null,
                    ]);
                }
            }

            DB::commit();
            return $this->sendResponse(__('The item has been edited successfully.'), new TempParteResource($tpart), 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError($e->getMessage(), null, 500);
        }
    }

    /**
     * @OA\Get(
     *      path="/partes/temporary/{tpart_id}/delete",
     *      operationId="/partes/temporary/{tpart_id}/delete",
     *      tags={"Part"},
     *      summary="Delete part",
     *      description="",
     *      security={{"api_key": {}}},
     *
     *      @OA\Parameter(ref="#/components/parameters/tpart_id"),
     *
     *      @OA\Response(response=200, description="OK",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", example="The item has been successfully removed."),
     *              @OA\Property(property="data", ref="#/components/schemas/TempParteResource"),
     *          )
     *      ),
     *
     *      @OA\Response(response=401, ref="#/components/requestBodies/response_401"),
     *
     *      @OA\Response(response=404, ref="#/components/requestBodies/response_404"),
     *
     *      @OA\Response(response=500, ref="#/components/requestBodies/response_500"),
     * )
     */
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($tpart_id)
    {
        $tpart = TempPart::find($tpart_id);
        if (!$tpart) {
            return $this->sendError(__('Not Found.'), null, 404);
        }

        try {
            DB::beginTransaction();

            //$tpart->temp_pdetails()->delete();
            $tpart->delete(); //Soft Deleted;
            DB::table('temp_parts')->where('id', $tpart->id)->delete();

            DB::commit();
            return $this->sendResponse(__('The item has been successfully removed.'), new TempParteResource($tpart), 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError($e->getMessage(), null, 500);
        }
    }
}
