<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DevisProController;
use App\Http\Controllers\DevisParticulierController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\NewsletterController;
use Illuminate\Http\Request;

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
        Route::post('/save', [DevisProController::class, 'saveDevis'])->name('devis.pro.save');
        Route::post('/send-email/{id}', [MailController::class, 'sendMailPro'])->name('devis.pro.sendEmail');
    });

    // Routes pour les devis particuliers
    Route::prefix('devis-particulier')->group(function () {
        Route::post('/save', [DevisParticulierController::class, 'saveDevis'])->name('devis.particulier.save');
        Route::post('/send-email/{id}', [MailController::class, 'sendMailParticulier'])->name('devis.particulier.sendEmail');
    });

    Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe']);

});
