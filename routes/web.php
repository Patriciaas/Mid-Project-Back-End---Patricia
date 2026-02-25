<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

Route::get('/', [itemController::class, 'mainMenu'])->name('mainMenu'); 

Route::get('/create', [ItemController::class, 'showCreate'])->name('showCreate');
Route::post('/create', [ItemController::class, 'create'])->name('create');

Route::get('/update/{id}', [ItemController::class, 'showUpdate'])->name('showUpdate');
Route::patch('/update/{id}', [ItemController::class, 'update'])->name('update');

Route::delete('.delete/{id}', [ItemController::class, 'delete'])->name('delete');