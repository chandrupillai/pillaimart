
<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $siteName = 'Pillai Mart';
        $siteUrl = url('/');
        $currentUrl = url()->current();
        $logoUrl = asset('images/logo.jpeg');

        $defaultDescription = 'Shop groceries, snacks, chips, chocolates, beverages, dairy products, household essentials and daily needs online with Pillai Mart in Trichy, Tamil Nadu.';

        $seoDescription = trim($__env->yieldContent('description', $defaultDescription));
        $seoTitle = trim($__env->yieldContent('title', 'Online Grocery Shopping in Trichy'));

        $onlineStoreSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'OnlineStore',
                    '@id' => $siteUrl . '/#organization',
                    'name' => 'Pillai Mart',
                    'url' => $siteUrl,
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => $logoUrl
                    ],
                    'image' => $logoUrl,
                    'description' => $defaultDescription,
                    'areaServed' => [
                        '@type' => 'City',
                        'name' => 'Tiruchirappalli',
                        'alternateName' => 'Trichy',
                        'containedInPlace' => [
                            '@type' => 'State',
                            'name' => 'Tamil Nadu'
                        ]
                    ],
                    'currenciesAccepted' => 'INR',
                    'paymentAccepted' => 'UPI, Online Payment, Cash on Delivery'
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $siteUrl . '/#website',
                    'url' => $siteUrl,
                    'name' => 'Pillai Mart',
                    'description' => $defaultDescription,
                    'publisher' => [
                        '@id' => $siteUrl . '/#organization'
                    ],
                    'inLanguage' => 'en-IN'
                ]
            ]
        ];
    @endphp

    {{-- SEO TITLE --}}
    <title>{{ $seoTitle }} | Pillai Mart</title>

    {{-- SEO DESCRIPTION --}}
    <meta name="description" content="{{ $seoDescription }}">

    {{-- GOOGLE INDEXING --}}
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">

    <meta name="author" content="Pillai Mart">
    <meta name="application-name" content="Pillai Mart">
    <meta name="theme-color" content="#1A2B4C">
    <meta name="language" content="English">

    {{-- CANONICAL URL --}}
    <link rel="canonical" href="@yield('canonical', $currentUrl)">

    {{-- FAVICON --}}
    <link rel="icon" type="image/jpeg" href="{{ $logoUrl }}">
    <link rel="apple-touch-icon" href="{{ $logoUrl }}">

    {{-- OPEN GRAPH / FACEBOOK / WHATSAPP --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Pillai Mart">
    <meta property="og:locale" content="en_IN">

    <meta property="og:title"
          content="@yield('og_title', 'Online Grocery Shopping in Trichy | Pillai Mart')">

    <meta property="og:description"
          content="@yield('og_description', $defaultDescription)">

    <meta property="og:url" content="@yield('canonical', $currentUrl)">
    <meta property="og:image" content="{{ $logoUrl }}">
    <meta property="og:image:alt" content="Pillai Mart online supermarket in Trichy">

    {{-- TWITTER / X --}}
    <meta name="twitter:card" content="summary_large_image">

    <meta name="twitter:title"
          content="@yield('og_title', 'Online Grocery Shopping in Trichy | Pillai Mart')">

    <meta name="twitter:description"
          content="@yield('og_description', $defaultDescription)">

    <meta name="twitter:image" content="{{ $logoUrl }}">

    {{-- PERFORMANCE --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    {{-- MAIN CSS --}}
    <link rel="stylesheet" href="{{ asset('css/pillai.css') }}">

    {{-- GOOGLE STRUCTURED DATA --}}
    <script type="application/ld+json">
        {!! json_encode(
            $onlineStoreSchema,
            JSON_UNESCAPED_SLASHES |
            JSON_UNESCAPED_UNICODE |
            JSON_HEX_TAG |
            JSON_HEX_AMP |
            JSON_HEX_APOS |
            JSON_HEX_QUOT
        ) !!}
    </script>

    {{-- ADDITIONAL PAGE SEO --}}
    @stack('head')
    @stack('structured-data')

</head>

<body>

{{-- HEADER --}}
<header class="site-header">

    <nav class="container nav" aria-label="Main navigation">

        {{-- LOGO --}}
        <a href="{{ route('home') }}"
           class="logo"
           aria-label="Pillai Mart Home">

            <img
                src="{{ $logoUrl }}"
                alt="Pillai Mart online grocery shopping in Trichy"
                width="150"
                height="60"
                fetchpriority="high">

        </a>

        {{-- MOBILE MENU --}}
        <input type="checkbox"
               id="nav-toggle"
               aria-label="Toggle navigation">

        <label for="nav-toggle"
               class="burger"
               aria-label="Menu">

            <span></span>
            <span></span>
            <span></span>

        </label>

        {{-- NAVIGATION LINKS --}}
        <ul class="menu">

            <li>
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'active' : '' }}"
                   @if(request()->routeIs('home')) aria-current="page" @endif>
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


{{-- MAIN WEBSITE CONTENT --}}
<main id="main-content">

    @yield('content')

</main>


{{-- FOOTER --}}
<footer class="site-footer">

    <div class="container">

        <div class="foot">

            {{-- COMPANY DESCRIPTION --}}
            <div>

                <h4>Pillai Mart</h4>

                <p>
                    Welcome to Pillai Mart, your convenient online
                    shopping destination for groceries, snacks,
                    chocolates, beverages, dairy products and
                    household essentials.
                </p>

                <p>
                    Looking for online grocery shopping in Trichy?
                    Shop your everyday essentials conveniently
                    with Pillai Mart.
                </p>

                <p>
                    Serving customers in our delivery areas
                    across Tiruchirappalli, Tamil Nadu.
                </p>

            </div>


            {{-- QUICK LINKS --}}
            <div>

                <h4>Quick Links</h4>

                <ul>

                    <li>
                        <a href="{{ route('home') }}">
                            Home
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('about') }}">
                            About Us
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('goals') }}">
                            Our Goals
                        </a>
                    </li>

                </ul>

            </div>


            {{-- SHOPPING CATEGORIES --}}
            <div>

                <h4>Shopping Categories</h4>

                <ul>

                    <li>Groceries & Daily Essentials</li>

                    <li>Chips & Snacks</li>

                    <li>Chocolates & Sweets</li>

                    <li>Milk & Dairy Products</li>

                    <li>Drinks & Beverages</li>

                    <li>Household Products</li>

                    <li>Personal Care Products</li>

                </ul>

            </div>


            {{-- LEGAL LINKS --}}
            <div>

                <h4>Legal</h4>

                <ul>

                    <li>
                        <a href="{{ route('privacy') }}">
                            Privacy Policy
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('terms') }}">
                            Terms & Conditions
                        </a>
                    </li>

                </ul>

            </div>

        </div>


        {{-- SEO FOOTER TEXT --}}
        <div class="footer-seo">

            <p>
                <strong>Pillai Mart – Online Grocery Shopping in Trichy</strong>
            </p>

            <p>
                Your everyday online supermarket for groceries,
                snacks, household products and daily essentials
                in Tiruchirappalli, Tamil Nadu.
            </p>

        </div>


        {{-- COPYRIGHT --}}
        <p class="copy">

            &copy; {{ date('Y') }} Pillai Mart.

            All rights reserved.

        </p>

    </div>

</footer>


</body>
</html>
