<!DOCTYPE html>
<html>
<head>
    <title>Super Auto Pet</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/Turtle.webp') }}">
    <link rel="stylesheet" href="{{ asset('css/SuperAutoPet.css') }}">
    <script src="{{ asset('js/script.js') }}" defer></script>
</head>
<body class="body">
    <header class="header">
        <div class="header-left">
            <a href="{{ url('') }}">
                <img src="{{ asset('images/Turtle.webp') }}" alt="Logo" class="header-logo">
            </a>
            <h1 class="header-title">Super Auto Pet</h1>
        </div>
        <div class="nav-links">
            <a href="{{ url('') }}">Home</a>
            <a href="{{ url('show') }}">Info Page</a>
            <a href="{{ url('create') }}">Create Page</a>
            @auth
                <a href="{{ url('favorites') }}">Favorites</a>
                <span style="color: white; margin: 0 10px;">Welcome, {{ Auth::user()->name }}!</span>
                <form action="{{ url('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="nav-links button">Logout</button>
                </form>
            @else
                <a href="{{ url('login') }}">Login</a>
                <a href="{{ url('signup') }}">Sign Up</a>
            @endauth
        </div>
    </header>

    <div class="content">
        <h1>Best Comps For Super Auto Pet</h1>

        @if(session('success'))
            <div class="success-message" style="color: green; padding: 10px; margin: 10px 0; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="error-message" style="color: red; padding: 10px; margin: 10px 0; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 4px;">
                {{ session('error') }}
            </div>
        @endif

        <button class="button reload">Reload Comps</button>

        <ul class="comp-list">
            @forelse ($comps ?? [] as $comp)
                <li>
                    {{ $comp->name }}
                    <a href="{{ url('show/') }}" class="button">More Info</a>
                    <a href="{{ url('update/' . $comp->id) }}" class="button">Edit</a>

                    @auth
                        <!-- Favorite button -->
                        <form action="{{ url('favorite/' . $comp->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="button">
                                @if(in_array($comp->id, $favoritedCompIds))
                                    Unfavorite
                                @else
                                    Favorite
                                @endif
                            </button>
                        </form>
                    @endauth

                    <!-- Delete form -->
                    <form action="{{ url('delete/' . $comp->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="button-1" onclick="return confirm('Are you sure you want to delete this comp?')">Delete</button>
                    </form>
                </li>
            @empty
                <li>No comps available.</li>
            @endforelse
        </ul>
    </div>

    <footer class="footer">
        <p class="footer-text">@ 2024 Super Auto Pet. All rights reserved.</p>
        <p class="footer-contact">Contact us: FreddyGammel@gmail.com | +45 12 34 56 78</p>
    </footer>
</body>
</html>

<!-- Laravel requires @csrf in all POST, PUT, PATCH, and DELETE forms. 
Without it, you'll get a 419 Page Expired error. --> 