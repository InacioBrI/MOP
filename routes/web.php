<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MopController;

Route::get('/', function () {
    return view('layout'); // sua página inicial caso exista
})->name('home');

// Página do MOP
Route::get('/mop', function () {
    return view('pages.mop.mop');
})->name('mop');


Route::get('/mop', function () {
    return view('pages.mop.mop');
})->name('mop');

Route::get('/mop/print', [MopController::class, 'print'])->name('mop.print');
Route::get('/mop/pdf', [MopController::class, 'downloadPdf'])->name('mop.pdf');

