<?php

namespace App\Http\Controllers\API;

use App\Models\Parte;
use App\Models\TempPart;
use Illuminate\Http\Request;
use App\Http\Resources\PartResource;
use App\Http\Resources\EmployeeResource;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\ParteStoreRequest;
use App\Http\Resources\ParteCollectionPaginateResource;

/**
 * @OA\Tag(
 *     name="Part",
 *     description="API Endpoints of Part"
 * )
 */
class ParteController extends BaseController
{
    /**
     * @OA\Get(
     *      path="/partes/paginate",
     *      operationId="/partes/paginate",
     *      tags={"Part"},
     *      summary="Paginate part",
     *      description="",
     *      security={{"api_key": {}}},
     *
     *      @OA\Parameter(ref="#/components/parameters/page"),
     *
     *      @OA\Response(response=200, description="OK",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", example="The request has been successful."),
     *              @OA\Property(property="data", ref="#/components/schemas/ParteCollectionPaginateResource"),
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
     * @return \Illuminate\Http\Response
     */
    public function paginate()
    {
        $tpartes = TempPart::with('temp_pdetails','construction')->orderBy('date', 'DESC')->get();
        $partes = Parte::with('detail_employees','construction')
                        /* ->whereHas('detail_employees', function (Builder $query) {
                            $query->wherePivot('hr_trabajador', '>', 0);
                        }) */
                        ->orderBy('fecha', 'DESC')
                        ->get();

        $respPaginate = $tpartes->concat($partes)->paginate();

        return $this->sendResponse(null, new ParteCollectionPaginateResource($respPaginate), 200);
    }

    /**
     * @OA\Get(
     *      path="/partes/last",
     *      operationId="/partes/last",
     *      tags={"Part"},
     *      summary="Last part",
     *      description="",
     *      security={{"api_key": {}}},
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
     *      @OA\Response(response=500, ref="#/components/requestBodies/response_500"),
     * )
     */
    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function last()
    {
        $partLast = TempPart::with('temp_pdetails','construction')->orderBy('date', 'DESC')->first();
        if ($partLast) {
            $partLast = Parte::with('detail_employees','construction')->orderBy('fecha', 'DESC')->first();
        }

        return $this->sendResponse(null, new PartResource($partLast), 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

    }

    /**
     * @OA\Get(
     *      path="/partes/{partId}/show",
     *      operationId="/partes/{partId}/show",
     *      tags={"Part"},
     *      summary="Show part",
     *      description="",
     *      security={{"api_key": {}}},
     *
     *      @OA\Parameter(ref="#/components/parameters/partId"),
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
     * )
     */
    /**
     * Display the specified resource.
     *
     * @param  int  $partId
     * @return \Illuminate\Http\Response
     */
    public function show($partId)
    {
        $part = Parte::with('detail_employees','construction')->find($partId);
        if (!$part) {
            return $this->sendError(__('Not Found.'), null, 404);
        }

        return $this->sendResponse(null, new PartResource($part), 200);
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
