<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompController;

Route::get('/', [CompController::class, 'index']);


Route::get('/show', [CompController::class, 'show']);

Route::get('/update', function () {
    return view('UpdatePage');
});

// GET route: displays the create form
Route::get('create', [CompController::class, 'create']);

// POST route: handles form submission
Route::post('create', [CompController::class, 'store']);

//DELETE route: handles deletion of a resource
Route::delete('delete/{id}', [CompController::class, 'destroy']);