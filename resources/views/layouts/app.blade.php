<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- SEO Title --}}
    <title>@yield('title', 'Online Grocery Shopping in Trichy') | Pillai Mart</title>

    {{-- SEO Description --}}
    <meta name="description"
          content="@yield('description', 'Shop groceries, fresh vegetables, fruits, household products and daily essentials online with Pillai Mart. Your convenient online shopping destination in Trichy.')">

    {{-- Search Engine Indexing --}}
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">

    <meta name="author" content="Pillai Mart">
    <meta name="theme-color" content="#1A2B4C">

    {{-- Canonical URL --}}
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Favicon --}}
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">

    {{-- Open Graph / Facebook / WhatsApp --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Pillai Mart">
    <meta property="og:title" content="@yield('og_title', 'Online Grocery Shopping in Trichy | Pillai Mart')">
    <meta property="og:description" content="@yield('og_description', 'Shop groceries, vegetables, fruits and household essentials online with Pillai Mart.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="{{ asset('images/logo.jpeg') }}">
    <meta property="og:image:alt" content="Pillai Mart online shopping">

    {{-- Twitter / X --}}
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="@yield('og_title', 'Online Grocery Shopping in Trichy | Pillai Mart')">
    <meta name="twitter:description" content="@yield('og_description', 'Shop groceries and daily essentials online with Pillai Mart.')">
    <meta name="twitter:image" content="{{ asset('images/logo.jpeg') }}">

    {{-- Performance --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/pillai.css') }}">

    {{-- Structured Data: Online Store --}}
    @php
        $onlineStoreSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'OnlineStore',
            'name' => 'Pillai Mart',
            'url' => url('/'),
            'logo' => asset('images/logo.jpeg'),
            'description' => 'Online shopping for groceries, fresh vegetables, fruits, household products and daily essentials.',
            'areaServed' => [
                '@type' => 'City',
                'name' => 'Trichy',
                'containedInPlace' => [
                    '@type' => 'State',
                    'name' => 'Tamil Nadu',
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">
{!! json_encode($onlineStoreSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    @stack('head')
</head>

<body>

<header class="site-header">
    <nav class="container nav" aria-label="Main navigation">

        <a href="{{ route('home') }}" class="logo" aria-label="Pillai Mart Home">
            <img
                src="{{ asset('images/logo.jpeg') }}"
                alt="Pillai Mart online grocery shopping in Trichy"
                width="150"
                height="60">
        </a>

        <input type="checkbox" id="nav-toggle" aria-label="Toggle navigation">

        <label for="nav-toggle" class="burger" aria-label="Menu">
            <span></span>
            <span></span>
            <span></span>
        </label>

        <ul class="menu">
            <li>
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    Home
                </a>
            </li>

            <li>
                <a href="{{ route('about') }}"
                   class="{{ request()->routeIs('about') ? 'active' : '' }}">
                    About
                </a>
            </li>

            <li>
                <a href="{{ route('goals') }}"
                   class="{{ request()->routeIs('goals') ? 'active' : '' }}">
                    Goals
                </a>
            </li>

            <li>
                <a href="{{ route('privacy') }}"
                   class="{{ request()->routeIs('privacy') ? 'active' : '' }}">
                    Privacy
                </a>
            </li>

            <li>
                <a href="{{ route('terms') }}"
                   class="{{ request()->routeIs('terms') ? 'active' : '' }}">
                    Policy
                </a>
            </li>
        </ul>

    </nav>
</header>

<main id="main-content">
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">

        <div class="foot">

            <div>
                <h4>Pillai Mart</h4>

                <p>
                    Your convenient online shopping destination for
                    groceries, fresh vegetables, fruits and household
                    essentials.
                </p>

                <p>
                    Online grocery shopping in Trichy.
                </p>
            </div>

            <div>
                <h4>Quick Links</h4>

                <ul>
                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>

                    <li>
                        <a href="{{ route('about') }}">About Us</a>
                    </li>

                    <li>
                        <a href="{{ route('goals') }}">Our Goals</a>
                    </li>
                </ul>
            </div>

            <div>
                <h4>Legal</h4>

                <ul>
                    <li>
                        <a href="{{ route('privacy') }}">Privacy Policy</a>
                    </li>

                    <li>
                        <a href="{{ route('terms') }}">Terms &amp; Conditions</a>
                    </li>
                </ul>
            </div>

        </div>

        <p class="copy">
            &copy; {{ date('Y') }} Pillai Mart.
            All rights reserved.
        </p>

    </div>
</footer>

</body>
</html>