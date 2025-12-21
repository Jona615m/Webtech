<!DOCTYPE html>
<html>
<head>
    <title>Login - Super Auto Pet</title>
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
                <span style="margin-right: 10px; color: #fff;">Welcome, {{ Auth::user()->name }}!</span>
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
       <h1>Login</h1>

       @if ($errors->any())
           <div class="error-messages">
               <ul>
                   @foreach ($errors->all() as $error)
                       <li>{{ $error }}</li>
                   @endforeach
               </ul>
           </div>
        @endif

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ url('login') }}" method="POST" class="signup-form">
             @csrf
                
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
                        placeholder="Enter your password"
                    >
                </div>

                <div class="form-group" style="flex-direction: row; align-items: center;">
                    <input 
                        type="checkbox" 
                        id="remember" 
                        name="remember"
                        style="width: auto; margin-right: 10px;"
                    >
                    <label for="remember" style="margin: 0;">Remember me</label>
                </div>

                <button type="submit" class="submit-button">Login</button>
            </form>

            <div class="login-link">
                <p>Don't have an account? <a href="{{ url('signup') }}">Sign up here</a></p>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p class="footer-text">@ 2024 Super Auto Pet. All rights reserved.</p>
        <p class="footer-contact">Contact us: FreddyGammel@gmail.com | +45 12 34 56 78</p>
    </footer>
</body>
