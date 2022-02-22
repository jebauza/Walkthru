<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;


/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="Bayseco",
 *      description="This Api is private. To use it, contact us to generate your credentials.",
 *      @OA\Contact(
 *          email="admin@admin.com"
 *      )
 * )
 *
 * @OA\ExternalDocumentation(
 *     description="Bayseco",
 *     url=""
 * )
 *
 * @OA\Server(
 *      url="{schema}://bayseco.ii3.es/api",
 *      description="development server",
 *      @OA\ServerVariable(
 *          serverVariable="schema",
 *          enum={"https", "http"},
 *          default="https"
 *      )
 * )
 *
 * @OA\Server(
 *      url="{schema}://bayseco.local/api",
 *      description="Local server",
 *      @OA\ServerVariable(
 *          serverVariable="schema",
 *          enum={"https", "http"},
 *          default="https"
 *      )
 * )
 *
 * @OA\SecurityScheme(
 *      securityScheme="api_key",
 *      type="apiKey",
 *      in="header",
 *      description="Enter token in format (Bearer {token})",
 *      name="Authorization"
 * )
 *
 * @OA\Parameter(
 *      parameter="x_localization",
 *      name="X-localization",
 *      in="header",
 *      description="Set language parameter",
 *      @OA\Schema(
 *          enum={"es","en","ru"},
 *          type="string",
 *          example="es"
 *      )
 * )
 *
 * @OA\Parameter(
 *      parameter="page",
 *      name="page",
 *      in="query",
 *      description="Page for pagination",
 *      @OA\Schema(
 *          type="integer",
 *          example=1
 *      )
 * )
 *
 * @OA\Parameter(
 *      parameter="tpartId",
 *      name="tpartId",
 *      in="path",
 *      required=true,
 *      description="Temporay Part identifier",
 *      @OA\Schema(
 *          type="integer",
 *          example="3"
 *      )
 * )
 *
 * @OA\Parameter(
 *      parameter="partId",
 *      name="partId",
 *      in="path",
 *      required=true,
 *      description="Part identifier",
 *      @OA\Schema(
 *          type="integer",
 *          example="11"
 *      )
 * )
 *
 * @OA\Parameter(
 *      parameter="constructionId",
 *      name="constructionId",
 *      in="path",
 *      required=true,
 *      description="Construction identifier",
 *      @OA\Schema(
 *          type="integer",
 *          example="22"
 *      )
 * )
 *
 *
 *
 */
abstract class ApiController extends Controller
{
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     *
     */
    /**
     * @OA\RequestBody(request="response_200", description="OK",
     *      @OA\JsonContent(
     *          @OA\Property(property="success", example=true),
     *          @OA\Property(property="message", example="Server message")
     *      )
     * )
     *
     * @OA\RequestBody(request="response_201", description="Successful created",
     *      @OA\JsonContent(
     *          @OA\Property(property="message", example="Server message")
     *      )
     * )
     */
    public function sendResponse($message = null, $result = null, $code = 200)
    {
    	$response = [
            'success' => true,
            'message' => $message ?? __('The request has been successful.'),
        ];

        if (!$result == null) {
            $response['data'] = $result;
        }

        return response()->json($response, $code);
    }

    /**
     * return error response.
     *
     * @return \Illuminate\Http\Response
     */
    /**
     * @OA\RequestBody(request="response_400", description="Error: Bad Request",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", example=false),
     *              @OA\Property(property="message", example="Solicitud Incorrecta")
     *          )
     * )
     *
     * @OA\RequestBody(request="response_401", description="Error: Unauthorized",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", example="Unauthenticated.")
     *          )
     * )
     *
     * @OA\RequestBody(request="response_403", description="Error: Forbidden",
     *          @OA\JsonContent(
     *              @OA\Property(property="success", example=false),
     *              @OA\Property(property="message", example="You do not have permissions for the requested resources")
     *          )
     * )
     *
     * @OA\RequestBody(request="response_404", description="Error: Not Found",
     *      @OA\JsonContent(
     *          @OA\Property(property="success", example=false),
     *          @OA\Property(property="message", example="No Encontrado")
     *      )
     * )
     *
     * @OA\RequestBody(request="response_500", description="Error: Internal Server Error",
     *      @OA\JsonContent(
     *          @OA\Property(property="success", example=false),
     *          @OA\Property(property="message", example="Internal Server Error")
     *      )
     * )
     *
     * @OA\RequestBody(request="response_503", description="Error: Service Unavailable",
     *      @OA\JsonContent(
     *          @OA\Property(property="success", example=false),
     *          @OA\Property(property="message", example="Service Unavailable")
     *      )
     * )
     */
    public function sendError($error, $errorMessages = [], $code = 404)
    {
    	$response = [
            'success' => false,
            'message' => $error,
        ];


        if(!empty($errorMessages)){
            $response['data'] = $errorMessages;
        }

        return response()->json($response, $code);
    }
}
