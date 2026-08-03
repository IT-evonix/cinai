<?php

use App\Http\Controllers\ContactController;use Illuminate\Support\Facades\Route;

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
    return redirect('/homepage');
});

Route::get('/homepage', function () {
    return view('homepage');
});

Route::get('/products', function () {
    return view('products');
});

// Route::get('/contact', function () {
//     return view('contact');
// });

Route::get('/about-us', function () {
    return view('about-us');
});

Route::get('/manufacturing-capabilities', function () {
    return view('manufacturing-capabilities');
});

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');