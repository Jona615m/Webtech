<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comp;

/**
 * CompController - Handles CRUD operations for Comps
 * 
 * CRUD = Create, Read, Update, Delete
 * 
 * Key concepts for exam:
 * - Eloquent ORM: Comp::all(), Comp::create(), etc.
 * - Passing data to views: compact(), arrays
 * - Flash messages: ->with('success', 'message')
 * - Redirects: redirect(), back()
 * - Authentication checks: auth()->check()
 */
class CompController extends Controller
{
    /**
     * Display home page with all comps
     * 
     * Also loads user's favorited comp IDs for displaying favorite status
     * 
     * @return \Illuminate\View\Vi
     */
    public function index()
    {
        // Get all comps from database
        $comps = Comp::all();
        
        // Get user's favorited comp IDs if logged in
        $favoritedCompIds = [];
        if (auth()->check()) { // Check if user is authenticated
            // pluck('comp_id') extracts only the comp_id column
            // toArray() converts collection to array for easy checking with in_array()
            $favoritedCompIds = auth()->user()->favorites()->pluck('comp_id')->toArray();
        }
        
        // Pass data to view as array
        return view('SuperAutoPet', [
            'comps' => $comps,
            'favoritedCompIds' => $favoritedCompIds
        ]);
    }

    /**
     * Display the create form
     * 
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Simply return the create form view
        return view('CreatePage');
    }
    
    /**
     * Store a new comp in the database
     * 
     * Process:
     * 1. Create comp with form data
     * 2. Redirect to home with success message
     * 
     * @param Request $request - Contains form data (name, description)
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Create new comp in database using mass assignment
        // Make sure 'name' and 'description' are in $fillable in Comp model
        \App\Models\Comp::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);
    
        // Redirect to home page with flash success message
        return redirect('/')->with('success', 'Comp created successfully.');
    }

    /**
     * Delete a comp from the database
     * 
     * Process:
     * 1. Find comp by ID (or fail with 404)
     * 2. Delete the comp
     * 3. Redirect with success message
     * 
     * @param int $id - The ID of the comp to delete
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id) {
        // Log for debugging (useful for exam/development)
        \Log::info("Trying to delete comp with ID: $id");
        
        // Find comp by ID, throw 404 if not found
        $comp = Comp::findOrFail($id);
        
        // Delete the comp from database
        $comp->delete();
        
        // Redirect to home with success message
        return redirect('/')->with('success', 'Comp deleted successfully.');
    }

//can delete a comp without being logged in - this happens since there is no auth check in the destroy method
//could be made with " if (!auth()->check())
//   return redirect('/login')->with('error', 'You must be logged in to delete comps.');}


    /**
     * Display info page with all comps and their details
     * 
     * Similar to index(), but for a different view
     * Also loads favorited comp IDs for showing favorite buttons
     * 
     * @return \Illuminate\View\View
     */
    public function show()
    {
        // Get all comps
        $comps = Comp::all();
        
        // Get user's favorited comp IDs if logged in (for displaying ⭐/☆)
        $favoritedCompIds = [];
        if (auth()->check()) {
            // Efficient: loads all favorites once, converts to array of IDs
            $favoritedCompIds = auth()->user()->favorites()->pluck('comp_id')->toArray();
        }
        
        // Pass comps and favorited IDs to the view
        return view('ShowPage', [
            'comps' => $comps,
            'favoritedCompIds' => $favoritedCompIds
        ]);
    }
}