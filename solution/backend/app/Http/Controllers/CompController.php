<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comp;

class CompController extends Controller
{
    public function index()
    {
        $comps = Comp::all();
        return view('SuperAutoPet', compact('comps')); // Return SuperAutoPet view
    }

    public function create()
    {
        return view('CreatePage'); // Return the create form view
    }
    
    public function store(Request $request)
    {
        \App\Models\Comp::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);
    
        return redirect('/')->with('success', 'Comp created successfully.'); // Redirect to home page
    }

    public function destroy($id) {
        \Log::info("Trying to delete comp with ID: $id");
        $comp = Comp::findOrFail($id);
        $comp->delete();
        return redirect('/')->with('success', 'Comp deleted successfully.'); // Redirect to home page
    }

    public function show()
    {
        $comps = Comp::all();
        return view('ShowPage', ['comps' => $comps]);
    }
}