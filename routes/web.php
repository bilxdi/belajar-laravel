<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('users/{id}', [HomeController::class, 'show'])->name('users.show');

// Route::get('/', function () {
//     return view('welcome');
// })->name('home');


// membuat alamat baru untuik halama fitur
Route::get('/fitur', function () {
    return view('feature');
})->name('feature');// mengubah nama alamat menggunakan 'name'
