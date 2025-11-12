<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompController;

Route::get('/', [CompController::class, 'index']);

Route::get('/show', [CompController::class, 'show']);

// GET route: displays the update form with comp data
Route::get('update/{id}', function ($id) {
    $comp = App\Models\Comp::findOrFail($id);
    return view('UpdatePage', ['comp' => $comp]); 
});

// PUT route: handles the update form submission
Route::put('update/{id}', function ($id) {
    $comp = App\Models\Comp::findOrFail($id);
    
    $validated = request()->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string', 
    ]);

    $comp->update($validated);

    return redirect('show')->with('success', 'Comp updated successfully!');
});

// GET route: displays the create form
Route::get('create', [CompController::class, 'create']);

// POST route: handles form submission
Route::post('create', [CompController::class, 'store']);

// DELETE route: handles deletion of a resource
Route::delete('delete/{id}', [CompController::class, 'destroy']);