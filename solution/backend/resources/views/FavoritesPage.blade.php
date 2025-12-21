<!DOCTYPE html>
<html>
<head>
    <title>My Favorites - Super Auto Pet</title>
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
            <h1 class="header-title">My Favorites</h1>
        </div>
        <div class="nav-links">
            <a href="{{ url('') }}">Home</a>
            <a href="{{ url('show') }}">Info Page</a>
            <a href="{{ url('create') }}">Create Page</a>
            <a href="{{ url('favorites') }}">Favorites</a>
            @auth
                <span style="color: white; margin: 0 10px;">Welcome, {{ Auth::user()->name }}!</span>
                <form action="{{ url('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="nav-links button">logout</button>
                </form>
            @else
                <a href="{{ url('login') }}">Login</a>
                <a href="{{ url('signup') }}">Sign Up</a>
            @endauth
        </div>
    </header>

    <main class="content">
        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <h1>My Favorite Comps</h1>
        <ul>
            @forelse ($favorites as $comp)
                <li>
                    <strong>Comp Id:</strong> {{ $comp->id }} <br>
                    <strong>Comp Name:</strong> {{ $comp->name }} <br>
                    <strong>Comp Description:</strong> {{ $comp->description }} <br>
                    
                    <form action="{{ url('favorite/' . $comp->id) }}" method="POST" style="display: inline; margin-top: 10px;">
                        @csrf
                        <button type="submit" class="button">❌ Remove from Favorites</button>
                    </form>
                </li>
            @empty
                <li>No favorites yet! Visit the <a href="{{ url('show') }}">Info Page</a> to add some.</li>
            @endforelse
        </ul>
    </main>

    <footer class="footer">
        <p class="footer-text">@ 2024 Super Auto Pet. All rights reserved.</p>
        <p class="footer-contact">Contact us: FreddyGammel@gmail.com | +45 12 34 56 78</p>
    </footer>
</body>
</html>
