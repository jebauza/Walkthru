<?php

namespace App\Http\Middleware\Api;

use Closure;
use App\Models\Employee;
use Illuminate\Http\Request;

class CheckValidEmployee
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
        $employee = $userAuth->employee;

        if ($userAuth->isAdministrator() || ($employee && $employee->canMakePart())) {

            if ($employee && $employee->fullName != $userAuth->name) {
                $userAuth->name = $employee->fullName;
                $userAuth->save();
            }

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
