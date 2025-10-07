<?php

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
use App\Http\Controllers\DataController;

Route::get('/form',[DataController::class, 'form']); 
Route::post('/proses',[DataController::class, 'proses']); 
Route::get('/daftarTamu',[DataController::class, 'daftarTamu']); 
Route::post('/hasilTamu',[DataController::class, 'hasilTamu']); 
