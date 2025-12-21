<?php

/**
 * WEB ROUTES - Define all HTTP routes for the application
 * 
 * Route types:
 * - GET: Display pages/data (read)
 * - POST: Submit forms/create data
 * - PUT/PATCH: Update existing data
 * - DELETE: Remove data
 * 
 * Key concepts for exam:
 * - Route parameters: {id}
 * - Middleware: ->middleware('auth')
 * - Route closure functions vs Controller methods
 * - Flash messages: ->with('success', 'message')
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompController;
use App\Http\Controllers\AuthController;

// ============================================
// COMP ROUTES (Main application features)
// ============================================

// HOME PAGE: Display all comps
Route::get('/', [CompController::class, 'index']);

// INFO PAGE: Display all comps with details
Route::get('/show', [CompController::class, 'show']);

// UPDATE COMP - GET: Display update form with existing comp data
// {id} is a route parameter that captures the comp ID from URL
// findOrFail() throws 404 error if comp doesn't exist
Route::get('update/{id}', function ($id) {
    $comp = App\Models\Comp::findOrFail($id);
    return view('UpdatePage', ['comp' => $comp]); 
});

// UPDATE COMP - PUT: Process the update form submission
// Uses PUT method (RESTful convention for updates)
Route::put('update/{id}', function ($id) {
    $comp = App\Models\Comp::findOrFail($id);
    
    // Validate the input data
    $validated = request()->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string', 
    ]);

    // Update the comp with validated data
    $comp->update($validated);

    // Redirect with success message (flash data)
    return redirect('show')->with('success', 'Comp updated successfully!');
});

// CREATE COMP - GET: Display create form
Route::get('create', [CompController::class, 'create']);

// CREATE COMP - POST: Process create form submission
Route::post('create', [CompController::class, 'store']);

// DELETE COMP - DELETE: Remove a comp from database
Route::delete('delete/{id}', [CompController::class, 'destroy']);

// ============================================
// AUTHENTICATION ROUTES (User login system)
// ============================================

// SIGN UP - GET: Display registration form
Route::get('signup', [AuthController::class, 'showSignUpForm']);

// SIGN UP - POST: Process registration form (create new user)
Route::post('signup', [AuthController::class, 'signUp']);

// LOGIN - GET: Display login form
Route::get('login', [AuthController::class, 'showLoginForm']);

// LOGIN - POST: Process login form (authenticate user)
Route::post('login', [AuthController::class, 'login']);

// LOGOUT - POST: Log out the current user
// POST is used (not GET) to prevent accidental logouts from links
Route::post('logout', [AuthController::class, 'logout']);

// ============================================
// FAVORITES ROUTES (Requires authentication)
// ============================================

// TOGGLE FAVORITE - POST: Add or remove a comp from favorites
// ->middleware('auth'): Only logged-in users can access
// toggle(): Adds if not exists, removes if exists (smart!)
Route::post('/favorite/{comp}', function($compId) {
    // Get current user and toggle favorite for this comp
    auth()->user()->favorites()->toggle($compId);
    
    // Return to previous page (back()) with success message
    return back()->with('success', 'Favorite updated!');
})->middleware('auth'); // Middleware: Must be logged in

// VIEW FAVORITES - GET: Display user's favorite comps
// Only accessible to logged-in users (middleware)
Route::get('/favorites', function() {
    // Get all favorites for the current user
    $favorites = auth()->user()->favorites;
    
    // Pass favorites to the view using compact()
    // compact('favorites') is shorthand for ['favorites' => $favorites]
    return view('FavoritesPage', compact('favorites'));
})->middleware('auth'); // Middleware: Must be logged in