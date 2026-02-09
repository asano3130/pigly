<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeightLogController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\InitialWeightController;
use Illuminate\Support\Facades\Auth;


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


Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/weight_logs', [WeightLogController::class, 'index'])
        ->name('weights.index');

    Route::get('/weight_logs/create', [WeightLogController::class, 'create'])
        ->name('weights.create');

    Route::post('/weight_logs', [WeightLogController::class, 'store'])
        ->name('weights.store');

    Route::get('/weight_logs/search', [WeightLogController::class, 'search'])
        ->name('weights.search');

    Route::get('/weight_logs/{weightLog}/edit', [WeightLogController::class, 'edit'])
        ->name('weights.edit');

    Route::put('/weight_logs/{weightLog}', [WeightLogController::class, 'update'])
        ->name('weights.update');

    Route::delete('/weight_logs/{weightLog}', [WeightLogController::class, 'destroy'])
        ->name('weights.destroy');

    Route::get('/weight_logs/goal_setting', [GoalController::class, 'edit'])
        ->name('goals.edit');

    Route::put('/weight_logs/goal_setting', [GoalController::class, 'update'])
        ->name('goals.update');

    Route::get('/register/step2', [InitialWeightController::class, 'create']);
    Route::post('/register/step2', [InitialWeightController::class, 'store']);
});