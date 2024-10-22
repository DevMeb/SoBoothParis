<?php

use App\Http\Controllers\DevisProController;
use App\Http\Controllers\DevisParticulierController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MailController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('api.jwt')->post('/save-devis-pro', [DevisProController::class, 'saveDevis']);
Route::middleware('api.jwt')->post('/send-email-pro', [MailController::class, 'sendMailPro']);

Route::middleware('api.jwt')->post('/save-devis-particulier', [DevisParticulierController::class, 'saveDevis']);
Route::middleware('api.jwt')->post('/send-email-particulier', [MailController::class, 'sendMailParticulier']);