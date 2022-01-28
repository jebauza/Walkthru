<?php

namespace App\Http\Controllers\API;

use Carbon\Carbon;
use App\Models\Parte;
use App\Models\TempPart;
use Illuminate\Http\Request;
use App\Http\Resources\PartResource;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Controllers\API\BaseController;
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
     *      @OA\RequestBody(required=true, description="",
     *          @OA\JsonContent(
     *              @OA\Property(property="constructionId", type="integer", example=335, title="nullable|integer|exists:obras,identificador"),
     *              @OA\Property(property="startDate", type="string", example="2015-09-01", title="nullable|required_with:endDate|date_format:Y-m-d"),
     *              @OA\Property(property="endDate", type="string", example="2015-09-09", title="nullable|required_with:startDate|date_format:Y-m-d|after_or_equal:startDate"),
     *          ),
     *      ),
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
    public function paginate(Request $request)
    {
        $request->validate([
            'constructionId' => 'nullable|integer|exists:obras,identificador',
            'startDate' => 'nullable|required_with:endDate|date_format:Y-m-d',
            'endDate' => 'nullable|required_with:startDate|date_format:Y-m-d|after_or_equal:startDate'
        ]);

        $start = $request->startDate ? Carbon::createFromFormat('Y-m-d', $request->startDate) : null;
        $end = $request->endDate ? Carbon::createFromFormat('Y-m-d', $request->endDate) : null;

        $limit = ini_get('memory_limit');
        ini_set('memory_limit', '-1');

        $tpartes = TempPart::filterByAuthEmployee()
                            ->filterConstruction($request->constructionId)
                            ->filterDateRange($start, $end)
                            ->with('temp_pdetails','construction')
                            ->orderBy('date', 'DESC')
                            ->get();

        $partes = Parte::filterByAuthEmployee()
                        ->filterConstruction($request->constructionId)
                        ->filterDateRange($start, $end)
                        ->with('detail_employees','construction')
                        ->orderBy('fecha', 'DESC')
                        ->get();


        $respPaginate = $tpartes->concat($partes)->paginate();
        ini_set('memory_limit', $limit);

        return $this->sendResponse(null, new ParteCollectionPaginateResource($respPaginate), 200);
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
        $part = Parte::filterByAuthEmployee()->with('detail_employees','construction')->find($partId);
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
