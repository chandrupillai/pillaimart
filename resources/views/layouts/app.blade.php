<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pillai Mart') | Pillai Mart</title>
    <meta name="description" content="@yield('description', 'Pillai Mart - A quality product at a smart price. Fresh groceries and vegetables delivered to your door.')">
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pillai.css') }}">
</head>
<body>
<header class="site-header">
    <nav class="container nav">
        <a href="{{ route('home') }}" class="logo"><img src="{{ asset('images/logo.jpeg') }}" alt="Pillai Mart"></a>
        <input type="checkbox" id="nav-toggle">
        <label for="nav-toggle" class="burger" aria-label="Menu"><span></span><span></span><span></span></label>
        <ul class="menu">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
            <li><a href="{{ route('goals') }}" class="{{ request()->routeIs('goals') ? 'active' : '' }}">Goals</a></li>
            <li><a href="{{ route('privacy') }}" class="{{ request()->routeIs('privacy') ? 'active' : '' }}">Privacy</a></li>
            <li><a href="{{ route('terms') }}" class="{{ request()->routeIs('terms') ? 'active' : '' }}">Policy</a></li>
        </ul>
    </nav>
</header>

<main>@yield('content')</main>

<footer class="site-footer">
    <div class="container">
        <div class="foot">
            <div>
                <h4>Pillai Mart</h4>
                <p>A quality product at a smart price. Fresh groceries and vegetables, delivered fast.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('goals') }}">Goals</a></li>
                </ul>
            </div>
            <div>
                <h4>Legal</h4>
                <ul>
                    <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}">Terms &amp; Policy</a></li>
                </ul>
            </div>
        </div>
        <p class="copy">&copy; {{ date('Y') }} Pillai Mart. All rights reserved.</p>
    </div>
</footer>
</body>
</html>
