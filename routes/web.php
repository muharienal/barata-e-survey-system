<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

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
    return view('auth.login');
});

Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::middleware(['auth:sanctum', 'verified'])->get('/blast.wa', function () {
    return view('blast.wa');
})->name('blast.wa');

Route::middleware(['auth:sanctum', 'verified'])->get('/blast.email', function () {
    return view('blast.email');
})->name('blast.email');

    Route::group(['middleware' => 'auth:sanctum', 'verified'], function() {
        Route::resource('template', \App\Http\Controllers\TemplateController::class);
    });

    Route::group(['middleware' => 'role:superAdmin', 'prefix' => 'superAdmin', 'as' => 'superAdmin.'], function() {
        Route::resource('users', \App\Http\Controllers\SuperAdmin\UserController::class);
    });

URL::forceScheme('https');
