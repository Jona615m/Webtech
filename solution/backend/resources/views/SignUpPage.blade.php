<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - Super Auto Pet</title>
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
        <div class="signup-container">
            <h1>Create Your Account</h1>
            
            @if ($errors->any())
                <div class="error-messages">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('signup') }}" method="POST" class="signup-form">
                @csrf
                
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required
                        placeholder="Enter your full name"
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required
                        placeholder="Enter your email address"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password:</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        placeholder="At least 8 characters"
                    >
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password:</label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        required
                        placeholder="Re-enter your password"
                    >
                </div>

                <button type="submit" class="submit-button">Sign Up</button>
            </form>

            <div class="login-link">
                <p>Already have an account? <a href="{{ url('login') }}">Login here</a></p>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p class="footer-text">@ 2024 Super Auto Pet. All rights reserved.</p>
        <p class="footer-contact">Contact us: FreddyGammel@gmail.com | +45 12 34 56 78</p>
    </footer>
</body>
</html>
