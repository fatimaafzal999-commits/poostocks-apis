<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\JobController;
use Illuminate\Support\Facades\Route;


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

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

Route::get('/login/{provider}', [AuthController::class, 'redirectToSocialProvider']);
Route::get('/auth/callback/{provider}', [AuthController::class, 'handleSocialProviderCallback']);

Route::get('/job/render-image/gainers-losers/{symbol}/{percentChange}/{price}', [JobController::class, 'renderGainersLosersImage'])->name('job.render-image.gainers-losers');

require __DIR__.'/auth.php';
