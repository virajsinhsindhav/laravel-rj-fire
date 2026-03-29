<?php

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
    return view('welcome');
});

/* --Front-Welcome-- */
Route::get('/', [App\Http\Controllers\FrontPageController::class, 'FrontPage']);

/* --Front-Services-- */
Route::get('/services', [App\Http\Controllers\FrontPageController::class, 'Services']);
Route::get('/services/{slug}', [App\Http\Controllers\FrontPageController::class, 'servicesShow'])->name('services.show');

Route::post('/add-services', [App\Http\Controllers\FrontPageController::class, 'addServices'])->name('addservices');

Route::post('/send-service', [App\Http\Controllers\FrontPageController::class, 'store'])->name('addservices.store');


/* --Front-contact-us-- */
Route::get('/contact-us/', [App\Http\Controllers\FrontPageController::class, 'contactUs'])->name('contact-us');
Route::post('/send-message/', [App\Http\Controllers\FrontPageController::class, 'sendMessage'])->name('send-message');

/*Admin Side start*/

Auth::routes();

Route::get('/admin/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

/* --Admin-services-Menagment-- */
Route::resource('/admin/service', App\Http\Controllers\ServicesController::class);
Route::post('/service-status', [App\Http\Controllers\ServicesController::class, 'status'])->name('service.status');
Route::post('/home-service-status', [App\Http\Controllers\ServicesController::class, 'homestatus'])->name('service.homestatus');


/* --Admin-Pages-Menagment-- */
Route::resource('/admin/pages', App\Http\Controllers\PagesController::class);

/* --Admin-Settings-Menagment-- */
Route::resource('/admin/settings', App\Http\Controllers\SettingsController::class);


