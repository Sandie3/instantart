<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">

	<title>{{ config('app.name', 'Laravel') }}</title>

	<!-- Fonts -->
	<link rel="preconnect" href="https://fonts.bunny.net">
	<link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

	<!-- Scripts -->
	@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-neutral antialiased min-h-screen bg-base-200 flex flex-col">
	<div class="navbar bg-base-100 shadow-sm flex">
		<div class="">
			<a href="{{ route('home') }}" class="btn btn-ghost text-xl">InstantArt</a>
		</div>
	</div>
	
	<div class="flex sm:justify-around items-center pt-6 sm:pt-0 flex-1">
		<div class="w-full sm:max-w-xl px-6 py-4 overflow-hidden sm:rounded-lg">
			<div class="text-center md:text-left">
				<h1 class="text-5xl mb-4">Welcome to InstantArt</h1>
				<p class="text-xl mb-6 text-neutral/70">
					A platform for artists to showcase their work, build communities, and earn through tiered subscriptions.
				</p>
				
				<div class="flex gap-8 justify-center md:justify-start mt-8">
					<div>
						<div class="text-3xl mb-1 text-primary">NUMBER</div>
						<p class="text-neutral/50">Artists</p>
					</div>
					<div>
						<div class="text-3xl mb-1 text-secondary">NUMBER</div>
						<p class="text-neutral/50">Artworks</p>
					</div>
					<div>
						<div class="text-3xl mb-1 text-error">NUMBER</div>
						<p class="text-neutral/50">Earned</p>
					</div>
				</div>
			</div>
		</div>
		<div class="w-full sm:max-w-md shadow-md overflow-hidden sm:rounded-lg bg-base-100">
			@if (Route::is('password.request'))
				<span>Forgot password page</span>
			@else
				<livewire:login-register />
			@endif			
		</div>
	</div>

	<footer class="footer footer-center p-4 bg-base-100 text-base-content rounded">
		<div>
			<p>Copyright © 2024 - All right reserved by InstantArt</p>
		</div>
	</footer>
</body>

</html>