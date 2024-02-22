<?php

use App\Http\Controllers\Controller;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsAuth;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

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

Route::middleware('guest')->namespace('\App\Http\Controllers')->group(function () {
    Route::get('/admin/login', function () {
        return view('admin.login');
    });

    Route::post('/admin/login', 'Controller@adminLogin')->name('admin.login');

    Route::post('/google-login', function () {
        return Socialite::driver('google')->redirect();
    })->name('google.login');
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/google-login/callback', [Controller::class, 'handleGoogleCallback']);

Route::middleware([IsAuth::class])->namespace('\App\Http\Controllers')->group(function () {
    Route::post('/logout', 'Controller@logout')->name('logout');
});

Route::middleware([IsAdmin::class])->namespace('\App\Http\Controllers')->group(function () {
    Route::get('/admin/scrapping-emails', 'Controller@getScrappingEmails')->name('admin.scrapping-email');
    Route::post('/admin/create-scrapping-email', 'Controller@createScrappingEmail')->name('admin.create-scrapping-email');
    Route::post('/admin/delete-scrapping-email', 'Controller@deleteScrappingEmail')->name('admin.delete-scrapping-email');
});
