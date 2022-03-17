<?php

namespace App\Http\Controllers\API;

use App\Models\TempPart;
use App\Models\TempPDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\PartResource;
use App\Http\Resources\TempParteResource;
use App\Http\Controllers\API\ApiController;
use App\Http\Requests\API\TempParteStoreUpdateRequest;


class TempParteController extends ApiController
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    /**
     * @OA\Post(
     *      path="/partes/temporary/store",
     *      operationId="/partes/temporary/store",
     *      tags={"Part"},
     *      summary="Store temporary part",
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
     *
     *      @OA\Response(response=503, ref="#/components/requestBodies/response_503"),
     * )
     */
    public function store(TempParteStoreUpdateRequest $request)
    {
        try {
            DB::beginTransaction();

            $newTParte = new TempPart();
            $newTParte->created_by = $request->user()->id;
            $newTParte->construction_id = $request->construction_id;
            $newTParte->construction_code = $request->construction_code;
            $newTParte->created_manager_id = $request->user()->employee ? $request->user()->employee->identificador : null;
            $newTParte->created_manager_code = $request->user()->employee ? $request->user()->employee->codigo : null;
            $newTParte->date = $request->date;
            if ($newTParte->save()) {
                foreach ($request->employees as $key => $e) {
                    $stringHours = (string) $e['hours'];
                    $hours = (int) $e['hours'];
                    $minutes = strripos($stringHours, '.') != false ? ($stringHours[strlen($stringHours)-1] == '5' ? "30" : "00")  : "00";
                    $new_pdetail = TempPDetail::create([
                        'tpart_id' => $newTParte->id,
                        'employee_id' => $e['id'],
                        'employee_code' => $e['code'] ?? null,
                        'hours' => "$hours:$minutes:00",
                        'comment' => $e['comment'] ?? null,
                    ]);
                }
            }

            DB::commit();
            return $this->sendResponse(__('The element has been created successfully.'), new TempParteResource($newTParte), 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError($e->getMessage(), null, 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $tpartId
     * @return \Illuminate\Http\Response
     */
    /**
     * @OA\Get(
     *      path="/partes/temporary/{tpartId}/show",
     *      operationId="/partes/temporary/{tpartId}/show",
     *      tags={"Part"},
     *      summary="Show temporary part",
     *      description="",
     *      security={{"api_key": {}}},
     *
     *      @OA\Parameter(ref="#/components/parameters/tpartId"),
     *
     *      @OA\Response(response=200, description="OK",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", example="The request has been successful."),
     *              @OA\Property(property="data", ref="#/components/schemas/PartResource"),
     *          )
     *      ),
     *
     *      @OA\Response(response=401, ref="#/components/requestBodies/response_401"),
     *
     *      @OA\Response(response=404, ref="#/components/requestBodies/response_404"),
     *
     *      @OA\Response(response=500, ref="#/components/requestBodies/response_500"),
     *
     *      @OA\Response(response=503, ref="#/components/requestBodies/response_503"),
     * )
     */
    public function show($tpartId)
    {
        $tpart = TempPart::filterByAuthEmployee()->with('temp_pdetails','construction')->find($tpartId);
        if (!$tpart) {
            return $this->sendError(__('Not Found.'), null, 404);
        }

        return $this->sendResponse(null, new PartResource($tpart), 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    /**
     * @OA\Post(
     *      path="/partes/temporary/{tpartId}/update",
     *      operationId="/partes/temporary/{tpartId}/update",
     *      tags={"Part"},
     *      summary="Update temporary part",
     *      description="",
     *      security={{"api_key": {}}},
     *
     *      @OA\Parameter(ref="#/components/parameters/tpartId"),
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
     *
     *      @OA\Response(response=503, ref="#/components/requestBodies/response_503"),
     * )
     */
    public function update(TempParteStoreUpdateRequest $request, $tpartId)
    {
        $tpart = TempPart::filterByAuthEmployee()->find($tpartId);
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
                    $stringHours = (string) $e['hours'];
                    $hours = (int) $e['hours'];
                    $minutes = strripos($stringHours, '.') != false ? ($stringHours[strlen($stringHours)-1] == '5' ? "30" : "00")  : "00";
                    $newTempPDetail = TempPDetail::create([
                            'tpart_id' => $tpart->id,
                            'employee_id' => $e['id'],
                            'employee_code' => $e['code'] ?? null,
                            'hours' => "$hours:$minutes:00",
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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    /**
     * @OA\Get(
     *      path="/partes/temporary/{tpartId}/delete",
     *      operationId="/partes/temporary/{tpartId}/delete",
     *      tags={"Part"},
     *      summary="Delete temporary part",
     *      description="",
     *      security={{"api_key": {}}},
     *
     *      @OA\Parameter(ref="#/components/parameters/tpartId"),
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
     *
     *      @OA\Response(response=503, ref="#/components/requestBodies/response_503"),
     * )
     */
    public function destroy($tpartId)
    {
        $tpart = TempPart::filterByAuthEmployee()->find($tpartId);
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
