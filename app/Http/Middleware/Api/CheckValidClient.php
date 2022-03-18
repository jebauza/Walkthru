<?php

namespace App\Http\Middleware\Api;

use Closure;
use App\Models\Employee;
use Illuminate\Http\Request;

class CheckValidClient
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $userAuth = $request->user();
        $adminConstructions = $userAuth->administration_constructions;
        $isValidClient = false;

        foreach ($adminConstructions as $key => $construction) {
            if ($construction->isPhoneClient($userAuth->phone)) {
                $isValidClient = true;
                break;
            }
        }

        if ($userAuth->isAdministrator() || $isValidClient) {
            return $next($request);
        }

        $userAuth->tokens()->delete();
        $userAuth->delete();

        return response()->json([
            'success' => false,
            'message' => __("Unauthenticated."),
        ], 401);
    }
}
