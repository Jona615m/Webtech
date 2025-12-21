<!DOCTYPE html>
<html>
	<head>
		<title>Create Page</title>
	  <link rel="icon" type="image/x-icon" href="{{ asset('images/Turtle.webp') }}">
	   <link rel="stylesheet" href="{{ asset('css/SuperAutoPet.css') }}">
		<script src="{{ asset('js/script.js') }}" defer></script>

	</head>
	<body class="body">
		<header class="header">
					<a href="{{ url('') }}">
					<img src="{{ asset('images/Turtle.webp') }}" alt="Logo" class="header-logo">
				</a>
			<h1 class="header-title">Create Page</h1>
            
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

		<main class="content">
			<h1> Create Comps</h1>

            @if(session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

			<form action="{{ url('create') }}" method="POST" class="create-form">
				@csrf
			
				<label for="CreateName">Comp Name:</label>
				<input type="text" id="CreateName" name="name">
				<div id="create-error"></div>
			
				<label for="CreateDescription">Comp info:</label>
				<textarea id="CreateDescription" name="description"></textarea>
				<div id="create-error2"></div>
			
				<button type="submit" class="button">Create Comp</button>
			</form>



		<footer class ="footer">
		<p class="footer-text">© 2024 Super Auto Pet. All rights reserved.</p>
		<p class="footer-contact">Contact us: FreddyGammel@gmail.com | +45 12 34 56 78</p>
		</footer>
	</body>
</html>

