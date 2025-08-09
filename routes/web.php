<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ParkingController;
use App\Http\Controllers\ParkingSpotController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\TopupAdminController;
use App\Http\Controllers\Admin\PetugasController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/',[AuthController::class, 'showLogin'])->name('home');

require __DIR__.'/auth.php';

Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); // <-- nama route ini

    Route::resource('spots', ParkingSpotController::class)->parameters([
        'spots' => 'spot'
    ]);

    Route::get('/parkings', [ParkingController::class, 'index'])->name('parkings.index');
    
    Route::get('/topups', [TopupAdminController::class, 'index'])->name('topups.index');
    Route::post('/topups/{id}/approve', [TopupAdminController::class, 'approve'])->name('topups.approve');
    Route::post('/topups/{id}/reject', [TopupAdminController::class, 'reject'])->name('topups.reject');

    Route::get('/petugas', [PetugasController::class, 'index'])->name('admin.petugas.index');
    Route::get('/petugas/create', [PetugasController::class, 'create'])->name('admin.petugas.create');
    Route::post('/petugas', [PetugasController::class, 'store'])->name('admin.petugas.store');
    Route::get('/petugas/{id}/edit', [PetugasController::class, 'edit'])->name('admin.petugas.edit');
    Route::put('/petugas/{id}', [PetugasController::class, 'update'])->name('admin.petugas.update');
    Route::delete('/petugas/{id}', [PetugasController::class, 'destroy'])->name('admin.petugas.destroy');
});

