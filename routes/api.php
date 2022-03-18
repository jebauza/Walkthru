<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ParteController;
use App\Http\Controllers\API\EmployeeController;
use App\Http\Controllers\API\SendEmailController;
use App\Http\Controllers\API\TempParteController;
use App\Http\Controllers\API\ConstructionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/


Route::name('api.')->middleware(['checkMaintenance'])->group(function () {

    Route::prefix('auth')->name('auth.')->group(function () {
        Route::post('/send-sms', [AuthController::class, 'sendSMS'])->name('sendSMS');
        Route::post('/login', [AuthController::class, 'login'])->name('login');
        Route::post('/login-test', [AuthController::class, 'loginTest'])->name('loginTest');

        Route::middleware(['auth:sanctum'])->group(function () {
            Route::get('/user', [AuthController::class, 'userAuth'])->name('user');
            Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
        });
    });

    Route::middleware(['auth:sanctum'])->group( function () {

        Route::middleware(['checkValidEmployee'])->group(function () {
            Route::prefix('constructions')->name('constructions.')->group(function () {
                Route::get('/', [ConstructionController::class, 'index'])->name('index');
                Route::get('/{constructionId}/last-part', [ConstructionController::class, 'lastPart'])->name('last-part');
            });

            Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');

            Route::prefix('partes')->name('partes.')->group(function () {
                Route::get('/paginate', [ParteController::class, 'paginate'])->name('paginate');
                Route::get('/{partId}/show', [ParteController::class, 'show'])->name('show');
                Route::get('/send-email/full', [ParteController::class, 'sendEmailFull'])->name('send-email.full');

                Route::prefix('temporary')->name('temporary.')->group(function () {
                    Route::post('/store', [TempParteController::class, 'store'])->name('store');
                    Route::post('/{tpartId}/update', [TempParteController::class, 'update'])->name('update');
                    Route::get('/{tpartId}/delete', [TempParteController::class, 'destroy'])->name('destroy');
                    Route::get('/{tpartId}/show', [TempParteController::class, 'show'])->name('show');
                });
            });

            Route::prefix('send-email')->name('send-email.')->group(function () {
                Route::post('/parts/full', [SendEmailController::class, 'partsFull'])->name('partsFull');
            });
        });

        Route::middleware(['checkValidClient'])->group(function () {
            Route::get('/client/test', function () {
                return 'Hello World';
            });
        });


    });
});
