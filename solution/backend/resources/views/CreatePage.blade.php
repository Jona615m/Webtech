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
				<a href="{{ url('update') }}">Update Page</a>
				<a href="{{ url('create') }}">Create Page</a>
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
    		<label for="name">Comp Name:</label>
   			 <input type="text" id="name" name="name">

   			 <label for="description">Comp info:</label>
   			 <textarea id="description" name="description"></textarea>

   			 <button type="submit" class="button" id="create-button">Create Comp</button>
		</form>



		<footer class ="footer">
		<p class="footer-text">© 2024 Super Auto Pet. All rights reserved.</p>
		<p class="footer-contact">Contact us: FreddyGammel@gmail.com | +45 12 34 56 78</p>
		</footer>
	</body>
</html>

