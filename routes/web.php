<?php

use App\Livewire\Dashboard;
use App\Livewire\OutletList;
use App\Livewire\ProductList;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/outlet', OutletList::class)->middleware('role:owner')->name('outlet');
    Route::get('/product', ProductList::class)->middleware('role:owner')->name('product');
});

require __DIR__ . '/auth.php';
