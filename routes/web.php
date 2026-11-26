<?php

use App\Http\Controllers\ShowroomController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShowroomController::class, 'index'])->name('home');
Route::get('/collections', [ShowroomController::class, 'collections'])->name('collections');
Route::get('/explorer', [ShowroomController::class, 'explorer'])->name('explorer');
Route::get('/calculator', [ShowroomController::class, 'calculator'])->name('calculator');
Route::get('/instagram', [ShowroomController::class, 'instagram'])->name('instagram');
Route::get('/showrooms', [ShowroomController::class, 'showrooms'])->name('showrooms');

Route::post('/consultation', [ShowroomController::class, 'submitConsultation'])->name('consultation.submit');
