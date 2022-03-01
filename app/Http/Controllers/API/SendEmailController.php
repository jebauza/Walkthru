<?php

namespace App\Http\Controllers\API;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Mail\Part\FullPartMailable;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\API\ApiController;
use App\Http\Requests\API\SendFullPartsRequest;
use App\Http\Requests\API\SendEmailFullPartsRequest;
use App\Http\Requests\API\SendEmailEmployeePartsRequest;

/**
 * @OA\Tag(
 *     name="Send-Email",
 *     description="API Endpoints of Send-Email"
 * )
 */
class SendEmailController extends ApiController
{
    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    /**
     * @OA\Post(
     *      path="/send-email/parts/full",
     *      operationId="/send-email/parts/full",
     *      tags={"Send-Email"},
     *      summary="Sending complete parts of a manager by email",
     *      description="",
     *      security={{"api_key": {}}},
     *
     *      @OA\RequestBody(ref="#/components/requestBodies/send_email_full_parts_request"),
     *
     *      @OA\Response(response=200, description="OK",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", type="boolean", example=true),
     *              @OA\Property(property="message", example="The mail has been sent successfully."),
     *          )
     *      ),
     *
     *      @OA\Response(response=401, ref="#/components/requestBodies/response_401"),
     *
     *      @OA\Response(response=422, ref="#/components/requestBodies/send_email_full_parts_response_422"),
     *
     *      @OA\Response(response=500, ref="#/components/requestBodies/response_500"),
     *
     *      @OA\Response(response=503, ref="#/components/requestBodies/response_503"),
     * )
     */
    public function partsFull(SendEmailFullPartsRequest $request)
    {
        $start = $request->startDate ? Carbon::createFromFormat('Y-m-d H:i:s', $request->startDate . ' 00:00:00') : null;
        $end = $request->endDate ? Carbon::createFromFormat('Y-m-d H:i:s', $request->endDate . ' 23:59:59') : null;

        try {
            $employee = $request->user()->employee;
            Mail::to($request->email)->send(new FullPartMailable($employee, $start, $end));

            return $this->sendResponse(__('The mail has been sent successfully.'), null, 200);
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), null, 500);
        }
    }
}
