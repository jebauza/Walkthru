<?php

namespace App\Http\Controllers\API;

use App\Models\Parte;
use App\Models\TempPart;
use App\Models\Construction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\PartResource;
use App\Http\Controllers\API\BaseController;
use App\Http\Resources\ConstructionResource;

/**
 * @OA\Tag(
 *     name="Construction",
 *     description="API Endpoints of Construction"
 * )
 */
class ConstructionController extends BaseController
{
    /**
     * @OA\Get(
     *      path="/constructions",
     *      operationId="/constructions",
     *      tags={"Construction"},
     *      summary="Get all Constructions",
     *      description="",
     *      security={{"api_key": {}}},
     *
     *      @OA\Response(response=200, description="OK",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", example="The request has been successful."),
     *              @OA\Property(property="data", type="array",
     *                  @OA\Items(ref="#/components/schemas/ConstructionResource")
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
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $constructions = Construction::filterByAuthEmployee()->orderBy('descripcion')->get();

        return $this->sendResponse(null, ConstructionResource::collection($constructions));
    }

    /**
     * @OA\Get(
     *      path="/constructions/{constructionId}/last-part",
     *      operationId="/constructions/{constructionId}/last-part",
     *      tags={"Construction"},
     *      summary="Last construction part",
     *      description="",
     *      security={{"api_key": {}}},
     *
     *      @OA\Parameter(ref="#/components/parameters/constructionId"),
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
     * @param  int  $constructionId
     * @return \Illuminate\Http\Response
     */
    public function lastPart($constructionId)
    {
        $partLast = TempPart::where('construction_id', $constructionId)->with('temp_pdetails','construction')->orderBy('date', 'DESC')->first();

        if (!$partLast) {
            $partLast = Parte::where('obra_id', $constructionId)->with('detail_employees','construction')->orderBy('fecha', 'DESC')->first();

            if (!$partLast) {
                return $this->sendError(__('Not Found.'), null, 404);
            }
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
