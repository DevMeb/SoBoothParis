<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Admin\DevisParticulierController;
use App\Http\Controllers\Admin\DevisProController;
use App\Http\Controllers\Admin\LocalitéController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LocalitéController as ControllersLocalitéController;
use App\Models\Article;
use Illuminate\Support\Facades\Route;
use App\Services\JwtService;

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
    $articles = Article::latest()->take(3)->get()->map->toVueCompatible();
    return view('accueil', compact('articles'));
})->name('accueil');

Route::get('/photobooth-mariage', function () {
    return view('locations/mariage');
})->name('mariage');

Route::get('/photobooth-anniversaire', function () {
    return view('locations/anniversaire');
})->name('anniversaire');

Route::get('/photobooth-entreprise', function () {
    return view('locations/entreprise');
})->name('entreprise');

Route::get('/location-photobooth', function () {
    return view('bornes/photobooth');
})->name('photobooth');

Route::get('/photobooth-miroir', function () {
    return view('bornes/miroir');
})->name('miroir');

Route::get('/photobooth-360', function () {
    return view('bornes/360');
})->name('360');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');

Route::get('/conditions-generales-location', function () {
    return redirect(asset('files/conditions-generales-location.pdf'));
})->name('cgl');

Route::get('/mentions-legales', function () {
    return view('mentions_legales');
})->name('mention_legale');

Route::get('/politique-de-confidentialite', function () {
    return view('politique_confidentialite');
})->name('politique_confidentialite');


Route::get('/devis', function () {
    
    $jwt = JwtService::generate();
    return view('devis', compact(('jwt')));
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

Route::prefix('blog')->name('blog.')->group(function () {

    Route::get('/', [ArticleController::class, 'index'])->name('index');
    Route::get('/5-astuces-experience-360-video-booth', function () {
        return view('blog.article1');
    })->name('article1');

    Route::get('/animations-photobooth-anniversaire', function () {
        return view('blog.article2');
    })->name('article2');

    Route::get('/animation-mariage-photobooth', function () {
        return view('blog.article3');
    })->name('article3');
});

Route::get('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'doLogin']);

Route::delete('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/** ADMIN ROUTES **/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    Route::get('/', function () {
        return redirect()->route('admin.localité.index');
    })->name('dashboard');

    //Route::resource('article', ArticleController::class)->except('show');
    Route::resource('localité', LocalitéController::class)->except('show');
    Route::resource('devis-pro', DevisProController::class)->only(['index', 'show']);
    Route::resource('devis-particulier', DevisParticulierController::class)->only(['index', 'show']);

    Route::prefix('newsletter')->name('newsletter.')->group(function () {
        Route::get('/', [NewsletterController::class, 'index'])->name('index'); // Liste des emails
        Route::get('/export', [NewsletterController::class, 'export'])->name('export'); // Export CSV
    });
});