<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ParkingController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ParkingSpotApiController;
use App\Http\Controllers\Api\BalanceController;
use App\Http\Controllers\Api\TopupController;
use App\Http\Controllers\Api\UserController;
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

// Route::prefix('parking')->group(function () {
//     Route::get('/', [ParkingController::class, 'index']);
//     Route::get('/{ticket_id}', [ParkingController::class, 'show']);
//     Route::post('/checkin', [ParkingController::class, 'checkIn']);
//     Route::post('/checkout', [ParkingController::class, 'checkOut']);
// });

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/spots/nearby', [ParkingSpotApiController::class, 'nearby']);
    Route::post('/topup', [TopupController::class, 'requestTopup']);
    Route::get('/balance/history', [BalanceController::class, 'history']);
    Route::get('/user/profile', [UserController::class, 'profile']);
    Route::post('/parking/checkin', [ParkingController::class, 'checkin']);
    Route::get('/parking/active', [ParkingController::class, 'activeParking']);
    Route::post('/admin/parking/checkout', [ParkingController::class, 'adminCheckout']);
    Route::get('/admin/parking/history', [ParkingController::class, 'adminHistory']);
});


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
