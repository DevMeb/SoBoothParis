<?php

use App\Http\Controllers\Admin\ArticleController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
})->name('accueil');

Route::get('/locations', function () {
    return view('location');
})->name('location');

Route::get('/tarifs', function () {
    return view('tarif');
})->name('tarif');



Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('article', ArticleController::class)->except('show');
});
