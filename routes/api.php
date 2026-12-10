<?php

use App\Http\Controllers\DevisParticulierController;
use App\Http\Controllers\DevisProController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\NewsletterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('api.jwt')->group(function () {

    // Routes pour les devis professionnels
    Route::prefix('devis-pro')->group(function () {
        Route::post('/save', [DevisProController::class, 'saveDevis'])->middleware('throttle:devis-save')->name('devis.pro.save');
        Route::post('/send-email/{id}', [MailController::class, 'sendMailPro'])->middleware('throttle:devis-envoi')->name('devis.pro.sendEmail');
    });

    // Routes pour les devis particuliers
    Route::prefix('devis-particulier')->group(function () {
        Route::post('/save', [DevisParticulierController::class, 'saveDevis'])->middleware('throttle:devis-save')->name('devis.particulier.save');
        Route::post('/send-email/{id}', [MailController::class, 'sendMailParticulier'])->middleware('throttle:devis-envoi')->name('devis.particulier.sendEmail');
    });

    Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe']);

});
