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

Route::get('/', 'ViewController@homeView');

Route::get('/rooms', 'ViewController@roomsList');

Route::get('/rooms/{display}', 'ViewController@roomsView');

Route::get('/restaurant', 'ViewController@restaurantView');

Route::get('/restaurant-and-bar', 'ViewController@restaurantBarView');

Route::get('/events', 'ViewController@eventView');

Route::get('/about', 'ViewController@aboutView');

Route::get('/contact', 'ViewController@contactView');

Route::get('/book', 'ViewController@bookView');

Route::get('/checkout', 'ViewController@checkoutView');

// Route::fallback(function()
// {
//     return response()->view('errors.404', [], 404);
// });