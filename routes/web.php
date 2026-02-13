<?php

use App\Livewire\Dashboard;
use App\Livewire\OutletList;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/outlet', OutletList::class)->middleware('role:owner')->name('outlet');
});

require __DIR__ . '/auth.php';
