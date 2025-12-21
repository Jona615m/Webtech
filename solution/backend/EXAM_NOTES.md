# LARAVEL AUTHENTICATION & FAVORITES SYSTEM - EXAM NOTES

## 📚 KEY CONCEPTS TO REMEMBER FOR EXAM

### 1. AUTHENTICATION BASICS

#### User Registration (Sign Up)
```php
// Validate input
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|string|email|max:255|unique:users',
    'password' => 'required|string|min:8|confirmed', // requires password_confirmation field
]);

// Create user with HASHED password (IMPORTANT!)
$user = User::create([
    'name' => $validated['name'],
    'email' => $validated['email'],
    'password' => Hash::make($validated['password']), // Hash::make() for security
]);

// Log user in automatically
Auth::login($user);

// Redirect with flash message
return redirect('/')->with('success', 'Welcome!');
```

#### User Login
```php
// Validate credentials
$credentials = $request->validate([
    'email' => 'required|email',
    'password' => 'required',
]);

// Attempt login (automatically checks hashed password)
if (Auth::attempt($credentials, $request->filled('remember'))) {
    $request->session()->regenerate(); // Security: prevent session fixation
    return redirect('/')->with('success', 'Welcome back!');
}

// If failed
return back()->withErrors(['email' => 'Invalid credentials']);
```

#### User Logout
```php
Auth::logout();                        // Remove authentication
$request->session()->invalidate();     // Clear session data
$request->session()->regenerateToken(); // Regenerate CSRF token (security)
return redirect('/')->with('success', 'Logged out!');
```

---

### 2. BLADE TEMPLATE AUTHENTICATION

#### Check if User is Logged In
```blade
@auth
    <!-- This shows only to logged-in users -->
    <p>Welcome, {{ Auth::user()->name }}!</p>
@else
    <!-- This shows only to guests -->
    <a href="/login">Login</a>
@endauth
```

#### Access Current User
```blade
{{ Auth::user()->name }}    <!-- User's name -->
{{ Auth::user()->email }}   <!-- User's email -->
{{ auth()->user()->id }}    <!-- User's ID (lowercase auth() also works) -->
```

---

### 3. MANY-TO-MANY RELATIONSHIPS (Favorites)

#### Database Structure
```
users table          favorites table (pivot)      comps table
-----------          -----------------------       -----------
id                   id                            id
name                 user_id (FK)                  name
email                comp_id (FK)                  description
password             created_at
                     updated_at
                     UNIQUE(user_id, comp_id)
```

#### Migration for Pivot Table
```php
Schema::create('favorites', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('comp_id')->constrained()->onDelete('cascade');
    $table->timestamps();
    $table->unique(['user_id', 'comp_id']); // Prevent duplicates
});
```

#### Model Relationship (in User.php)
```php
public function favorites()
{
    return $this->belongsToMany(Comp::class, 'favorites');
}
```

#### Working with Favorites
```php
// Get all favorites
$favorites = auth()->user()->favorites;

// Add favorite (if not exists)
auth()->user()->favorites()->attach($compId);

// Remove favorite
auth()->user()->favorites()->detach($compId);

// Toggle favorite (add if not exists, remove if exists) - BEST!
auth()->user()->favorites()->toggle($compId);

// Check if favorited
auth()->user()->favorites()->where('comp_id', $compId)->exists();

// Get favorited IDs as array (efficient for checking multiple)
$favoritedIds = auth()->user()->favorites()->pluck('comp_id')->toArray();
```

---

### 4. ROUTES

#### Authentication Routes
```php
// Sign Up
Route::get('signup', [AuthController::class, 'showSignUpForm']);
Route::post('signup', [AuthController::class, 'signUp']);

// Login
Route::get('login', [AuthController::class, 'showLoginForm']);
Route::post('login', [AuthController::class, 'login']);

// Logout (POST for security - prevents accidental logout from links)
Route::post('logout', [AuthController::class, 'logout']);
```

#### Protected Routes (Requires Login)
```php
// Single route with middleware
Route::get('/favorites', function() {
    return view('FavoritesPage');
})->middleware('auth');

// Group of routes with middleware
Route::middleware('auth')->group(function () {
    Route::post('/favorite/{comp}', [FavoriteController::class, 'toggle']);
    Route::get('/favorites', [FavoriteController::class, 'index']);
});
```

---

### 5. IMPORTANT BLADE DIRECTIVES

#### CSRF Protection (Required for all forms except GET)
```blade
<form method="POST" action="/login">
    @csrf  <!-- MANDATORY for POST/PUT/DELETE - prevents CSRF attacks -->
    <input type="email" name="email">
    <button type="submit">Login</button>
</form>
```

#### Method Spoofing (For PUT/DELETE)
```blade
<form method="POST" action="/update/1">
    @csrf
    @method('PUT')  <!-- Tells Laravel this is actually a PUT request -->
    <input type="text" name="name">
    <button type="submit">Update</button>
</form>
```

#### Display Validation Errors
```blade
@if ($errors->any())
    <div>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
```

#### Display Flash Messages
```blade
@if(session('success'))
    <div>{{ session('success') }}</div>
@endif

@if(session('error'))
    <div>{{ session('error') }}</div>
@endif
```

#### Loop Through Data
```blade
@forelse ($comps as $comp)
    <li>{{ $comp->name }}</li>
@empty
    <li>No comps available</li>
@endforelse
```

---

### 6. VALIDATION RULES (Common Ones)

```php
$request->validate([
    'name' => 'required|string|max:255',           // Required, string, max 255 chars
    'email' => 'required|email|unique:users',      // Valid email, unique in users table
    'password' => 'required|min:8|confirmed',      // Min 8 chars, requires password_confirmation
    'age' => 'required|integer|min:18|max:100',    // Number between 18-100
    'avatar' => 'nullable|image|max:2048',         // Optional image, max 2MB
]);
```

---

### 7. HELPER FUNCTIONS

```php
// Authentication
auth()->check()              // Returns true if user is logged in
auth()->user()               // Returns current user or null
Auth::login($user)           // Log in a user
Auth::logout()               // Log out current user

// Redirects
redirect('/')                // Redirect to home
redirect()->back()           // Redirect to previous page
back()                       // Same as redirect()->back()
redirect('/login')->with('success', 'Message')  // Redirect with flash data

// Flash Data (stored in session for one request)
->with('success', 'Saved!')  // Add flash data
session('success')           // Retrieve flash data

// Old Input (useful after validation errors)
old('email')                 // Get old input value

// URL Generation
url('/')                     // Generate full URL
url('login')                 // http://domain.com/login
asset('css/style.css')       // http://domain.com/css/style.css
```

---

### 8. ELOQUENT ORM (Database Operations)

```php
// READ
$comps = Comp::all();                    // Get all records
$comp = Comp::find($id);                 // Find by ID (returns null if not found)
$comp = Comp::findOrFail($id);           // Find by ID (throws 404 if not found)
$comps = Comp::where('name', 'Test')->get();  // Get with condition

// CREATE
Comp::create([
    'name' => 'New Comp',
    'description' => 'Description'
]);

// UPDATE
$comp->update(['name' => 'Updated Name']);
$comp->name = 'Updated Name';
$comp->save();

// DELETE
$comp->delete();

// Relationships
$user->favorites                         // Get all favorites
$user->favorites()->attach($compId)      // Add relationship
$user->favorites()->detach($compId)      // Remove relationship
$user->favorites()->toggle($compId)      // Add or remove
```

---

### 9. EXAM TIPS

✅ **Always hash passwords** with `Hash::make()`
✅ **Always use @csrf** in POST/PUT/DELETE forms
✅ **Use middleware('auth')** for protected routes
✅ **Validate all user input** with `$request->validate()`
✅ **Use unique constraints** in pivot tables to prevent duplicates
✅ **Remember cascade delete** for foreign keys
✅ **Flash messages** for user feedback: `->with('success', 'message')`
✅ **Check authentication** in views with `@auth` / `@guest`
✅ **Regenerate session** after login for security
✅ **Use route parameters** with `{id}` for dynamic routes

---

### 10. QUICK CHECKLIST FOR AUTHENTICATION SYSTEM

1. ✅ Create migration for users table (usually exists by default)
2. ✅ Create AuthController with login/signup/logout methods
3. ✅ Add routes for authentication (GET/POST for login/signup, POST for logout)
4. ✅ Create login and signup blade views with forms
5. ✅ Add @csrf to all forms
6. ✅ Hash passwords with Hash::make() when creating users
7. ✅ Use Auth::attempt() for login validation
8. ✅ Add @auth/@guest directives to show/hide content
9. ✅ Protect routes with ->middleware('auth')
10. ✅ Test everything!

---

### 11. QUICK CHECKLIST FOR FAVORITES SYSTEM

1. ✅ Create migration for pivot table (favorites)
2. ✅ Add foreign keys with cascade delete
3. ✅ Add unique constraint for [user_id, comp_id]
4. ✅ Add favorites() relationship to User model
5. ✅ Add routes for toggle favorite and view favorites
6. ✅ Protect routes with ->middleware('auth')
7. ✅ Use toggle() method for add/remove functionality
8. ✅ Load favorited IDs in controller for efficient checking
9. ✅ Display favorite buttons in views with @auth
10. ✅ Test add, remove, and view favorites!

---

## 🎯 MOST IMPORTANT FOR EXAM

1. **Password Hashing**: Always use `Hash::make($password)`
2. **CSRF Protection**: Always add `@csrf` to forms
3. **Validation**: Validate all user input
4. **Middleware**: Use `->middleware('auth')` for protected routes
5. **Many-to-Many**: Use pivot tables with `belongsToMany()`
6. **Flash Messages**: Use `->with('key', 'value')` for feedback

