<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\LocalitéController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LocalitéController as ControllersLocalitéController;
use App\Models\Localité;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/send-test-email', function () {
    Mail::to('test@example.com')->send(new TestMail());
    return 'Email sent!';
});

Route::get('/', function () {
    return view('welcome');
})->name('accueil');

Route::get('/locations', function () {
    return view('location');
})->name('location');

Route::get('/tarifs', function () {
    return view('tarif');
})->name('tarif');

Route::get('/devis', function () {
    return view('devis');
})->name('devis');

Route::prefix('localité')->name('localité.')->group(function () {

    $idRegex = '[0-9]+';
    $slugRegex = '[0-9a-z\-]+';

    Route::get('/', [ControllersLocalitéController::class, 'index'])->name('index');
    Route::get('/{slug}-{localité}', [ControllersLocalitéController::class, 'show'])->name('show')->where([
        'slug' => $slugRegex,
        'localité' => $idRegex
    ]);

});

Route::get('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'doLogin']);

Route::delete('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('article', ArticleController::class)->except('show');
    Route::resource('localité', LocalitéController::class)->except('show');
});