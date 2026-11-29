<?php

use App\Http\Controllers\BakeryController;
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

Route::get('/', [BakeryController::class, 'home'])->name('home');
Route::get('/menu', [BakeryController::class, 'menu'])->name('menu');
Route::get('/menu/{slug}', [BakeryController::class, 'product'])->name('products.show');
Route::get('/tentang', [BakeryController::class, 'about'])->name('about');
Route::get('/galeri', [BakeryController::class, 'gallery'])->name('gallery');
Route::get('/kontak', [BakeryController::class, 'contact'])->name('contact');
Route::get('/pesan', [BakeryController::class, 'order'])->name('order');
