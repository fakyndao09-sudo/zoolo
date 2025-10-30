<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Puppy Care - Soins pour Animaux de Compagnie')</title>
    <link rel="icon" href="{{ asset('dog.png') }}" type="image/png">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
     <style>
        /* Mobile menu button - ensure it's clickable */
        #navbar-toggle {
            min-width: 44px;
            min-height: 44px;
            padding: 0.5rem;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
            touch-action: manipulation;
        }
        
        /* Mobile menu styles */
        #mobile-menu {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 40;
            background-color: white;
            padding: 0.5rem 1rem;
        }
        
        /* Header scroll styles */
        #site-header.scrolled .nav-link {
            color: rgb(55 65 81) !important; /* text-gray-700 */
        }
        
        #site-header.scrolled .nav-link:hover {
            color: rgb(239 68 68) !important; /* text-red-500 */
        }
        
        #site-header.scrolled .nav-link.text-red-500 {
            color: rgb(239 68 68) !important; /* text-red-500 */
        }
        
        #site-header.scrolled .nav-toggle {
            color: rgb(55 65 81) !important; /* text-gray-700 */
        }
        
        #site-header.scrolled .nav-toggle:hover {
            color: rgb(239 68 68) !important; /* text-red-500 */
        }
        
        #site-header.scrolled a[href*="/"]:first-child span:not(.text-red-500) {
            color: rgb(17 24 39) !important; /* text-gray-900 */
        }
        
        #site-header.scrolled input[type="text"] {
            border-color: rgb(209 213 219) !important; /* border-gray-300 */
        }
        
        #site-header.scrolled input[type="text"]::placeholder {
            color: rgb(107 114 128) !important; /* placeholder-gray-500 */
        }
        
        #site-header.scrolled #navbar-toggle {
            color: rgb(55 65 81) !important; /* text-gray-700 */
        }
        
        /* Footer curve styles */
        footer .shape {
            position: absolute;
            bottom: 100%;
            left: 0;
            width: 100%;
            height: auto;
            z-index: 3;
            pointer-events: none;
            line-height: 0;
        }
        
        footer .shape svg {
            display: block;
            width: 100%;
            height: auto;
            vertical-align: bottom;
            margin: 0;
            padding: 0;
        }
        
        footer .shape svg path {
            fill: currentColor;
            fill-opacity: 1;
        }
    </style>
    
    @stack('styles')
</head>
<body class="font-sans antialiased">
    <!-- Header -->
    <?php 
    $isHome = request()->routeIs('home');
    $hasHero = request()->routeIs('home') || request()->routeIs('about') || request()->routeIs('services') || request()->routeIs('contact');
    ?>
    @include('partials.header')

    <!-- Page Content -->
    <main class="{{ $hasHero ? 'pt-0' : 'pt-20' }}">
        @yield('content')
    </main>

    <!-- Footer -->
        @include('partials.footer')

    <!-- Scripts -->
   <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.getElementById('navbar-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileDropdown = document.getElementById('mobile-dropdown');
            const dropdownToggle = mobileMenu?.querySelector('button');

            if (menuToggle && mobileMenu) {
                menuToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    mobileMenu.classList.toggle('hidden');
                });
                
                // Touch support for mobile devices
                menuToggle.addEventListener('touchstart', function(e) {
                    e.preventDefault();
                    menuToggle.click();
                }, { passive: false });
            }

            if (dropdownToggle && mobileDropdown) {
                dropdownToggle.addEventListener('click', () => {
                    mobileDropdown.classList.toggle('hidden');
                    const icon = dropdownToggle.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fa-chevron-down');
                        icon.classList.toggle('fa-chevron-up');
                    }
                });
            }
        });

        // Theme toggle
        const themeToggle = document.getElementById('theme-toggle');
        
        if (themeToggle) {
            // Check for saved user preference, if any, on load of the website
            if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            
            themeToggle.addEventListener('click', () => {
                // Toggle the theme
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.theme = 'light';
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.theme = 'dark';
                }
            });
        }

        // Header scroll effect
        const siteHeader = document.getElementById('site-header');
        const hasHeroPage = {{ $hasHero ? 'true' : 'false' }};
        
        if (siteHeader && hasHeroPage) {
            function handleScroll() {
                if (window.pageYOffset > 50) {
                    siteHeader.classList.remove('bg-transparent');
                    siteHeader.classList.add('bg-white', 'shadow-sm');
                    siteHeader.classList.add('scrolled');
                } else {
                    siteHeader.classList.add('bg-transparent');
                    siteHeader.classList.remove('bg-white', 'shadow-sm');
                    siteHeader.classList.remove('scrolled');
                }
            }
            
            // Check initial scroll position
            handleScroll();
            
            // Listen to scroll events
            window.addEventListener('scroll', handleScroll);
        }

        // Scroll to top button
        const scrollTopBtn = document.getElementById('scroll-top');
        
        if (scrollTopBtn) {
            // Show/hide button based on scroll position
            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 300) {
                    scrollTopBtn.classList.remove('opacity-0', 'invisible');
                    scrollTopBtn.classList.add('opacity-100', 'visible');
                } else {
                    scrollTopBtn.classList.add('opacity-0', 'invisible');
                    scrollTopBtn.classList.remove('opacity-100', 'visible');
                }
            });
            
            // Scroll to top on click
            scrollTopBtn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
    </script>
    
    @stack('scripts')
</body>
</html>

