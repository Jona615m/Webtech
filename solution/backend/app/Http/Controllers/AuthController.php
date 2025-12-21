<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * AuthController - Handles user authentication (signup, login, logout)
 * 
 * Key concepts for exam:
 * - User registration with validation
 * - Password hashing for security
 * - Login authentication
 * - Session management
 * - Flash messages with session
 */
class AuthController extends Controller
{
    /**
     * Display the sign-up form
     * 
     * @return \Illuminate\View\View
     */
    public function showSignUpForm()
    {
        // Simply returns the SignUpPage view with the registration form
        return view('SignUpPage');
    }

    /**
     * Handle user registration (sign up)
     * 
     * Process:
     * 1. Validate input data
     * 2. Create new user with hashed password
     * 3. Automatically log in the new user
     * 4. Redirect with success message
     * 
     * @param Request $request - Contains form data (name, email, password, password_confirmation)
     * @return \Illuminate\Http\RedirectResponse
     */
    public function signUp(Request $request)
    {
        // STEP 1: Validate the input from the form
        // 'confirmed' rule checks that password_confirmation matches password
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users', // unique:users = email must not exist in users table
            'password' => 'required|string|min:8|confirmed', // confirmed = requires password_confirmation field
        ]);

        // STEP 2: Create the user in the database
        // Hash::make() converts plain password to secure hash (bcrypt)
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // IMPORTANT: Always hash passwords!
        ]);

        // STEP 3: Automatically log in the newly created user
        // This creates a session and sets authentication cookies
        Auth::login($user);

        // STEP 4: Redirect to home page with success message
        // with() stores data in session for one request (flash data)
        return redirect('/')->with('success', 'Account created successfully! Welcome, ' . $user->name . '!');
    }

    /**
     * Display the login form
     * 
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        // Returns the LoginPage view with the login form
        return view('LoginPage');
    }

    /**
     * Handle user login (authentication)
     * 
     * Process:
     * 1. Validate email and password
     * 2. Attempt authentication
     * 3. If successful: regenerate session and redirect
     * 4. If failed: return with error message
     * 
     * @param Request $request - Contains email and password
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // STEP 1: Validate the login credentials
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // STEP 2: Attempt to authenticate the user
        // Auth::attempt() automatically:
        // - Finds user by email
        // - Compares hashed password
        // - Creates session if successful
        // Second parameter: $request->filled('remember') handles "Remember Me" checkbox
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            
            // STEP 3a: Success - Regenerate session ID (prevents session fixation attacks)
            $request->session()->regenerate();
            
            // Redirect to intended page (or home if no intended page)
            // intended() remembers where user was trying to go before login
            return redirect()->intended('/')->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        // STEP 3b: Failed - Return to login page with error
        // withErrors() adds validation errors
        // onlyInput('email') keeps the email field filled
        return back()->withErrors([
            'email' => 'Nah dude, wrong mail.',
        ])->onlyInput('email');
    }

    /**
     * Handle user logout
     * 
     * Process:
     * 1. Log out the user
     * 2. Invalidate the session
     * 3. Regenerate CSRF token
     * 4. Redirect to home
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        // STEP 1: Log out the user (removes authentication)
        Auth::logout();
        
        // STEP 2: Invalidate the current session (clears all session data)
        $request->session()->invalidate();
        
        // STEP 3: Regenerate CSRF token (security: prevents CSRF attacks)
        $request->session()->regenerateToken();

        // STEP 4: Redirect to home with success message
        return redirect('/')->with('success', 'You have been logged out successfully!');
    }
}
