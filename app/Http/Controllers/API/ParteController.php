<?php

namespace App\Http\Controllers\API;

use App\Models\Parte;
use App\Models\TempPart;
use Illuminate\Http\Request;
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
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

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
