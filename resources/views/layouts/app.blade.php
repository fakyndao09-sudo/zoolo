<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Puppy Care - Soins pour Animaux de Compagnie')</title>
    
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
        
        #site-header.scrolled .nav-link.font-medium,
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
    <header id="site-header" class="fixed top-0 left-0 w-full z-50 {{ $hasHero ? 'bg-transparent' : 'bg-white shadow-sm' }} transition-colors duration-300">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative">
            <nav class="flex items-center justify-between py-3 sm:py-4 {{ $hasHero ? 'text-white' : '' }}">
                <!-- Logo -->
                <a href="{{ url('/') }}" class="flex items-center text-lg sm:text-xl font-bold {{ $hasHero ? 'text-white' : 'text-gray-900' }}">
                    <i class="fas fa-dog text-red-500 mr-2 text-base sm:text-lg"></i>
                    <span>Puppy <span class="text-red-500">Care</span></span>
                </a>

                <!-- Mobile menu button -->
                <button id="navbar-toggle" type="button" class="lg:hidden focus:outline-none relative z-50 {{ $hasHero ? 'text-white' : 'text-gray-700' }}" aria-label="Toggle menu">
                    <i class="fas fa-bars text-lg sm:text-xl pointer-events-none"></i>
                </button>

                <!-- Navigation Links -->
                <div class="hidden lg:flex items-center space-x-4 xl:space-x-6 2xl:space-x-8" id="navbar-menu">
                    <a href="{{ url('/') }}" class="nav-link font-medium transition text-sm xl:text-base {{ $isHome && request()->is('/') ? 'text-red-500' : ($hasHero ? 'text-white hover:text-red-400' : 'text-gray-700 hover:text-red-500') }}">Accueil</a>
                    <a href="{{ route('about') }}" class="nav-link transition text-sm xl:text-base {{ request()->routeIs('about') ? 'text-red-500' : ($hasHero ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-red-500') }}">À propos</a>
                    <a href="{{ route('services') }}" class="nav-link transition text-sm xl:text-base {{ request()->routeIs('services') ? 'text-red-500' : ($hasHero ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-red-500') }}">Services</a>
                    
                    {{-- Dropdown Menu - Commenté --}}
                    {{-- <div class="relative group">
                        <button class="flex items-center transition text-sm xl:text-base {{ $isHome ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-red-500' }}">
                            Pages <i class="fas fa-angle-down ml-1 text-xs"></i>
                        </button>
                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg py-2 hidden group-hover:block z-50">
                            <a href="{{ route('blog') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Articles de blog</a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Article unique</a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Page 404</a>
                        </div>
                    </div> --}}
                    
                    <a href="{{ route('contact') }}" class="nav-link transition text-sm xl:text-base {{ request()->routeIs('contact') ? 'text-red-500' : ($hasHero ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-red-500') }}">Contact</a>
                    
                    <!-- Search Form -->
                    <form action="{{ route('search') }}" method="GET" class="flex ml-2 xl:ml-4">
                        <input type="text" name="q" placeholder="Entrez un mot-clé..." class="px-3 xl:px-4 py-2 text-sm rounded-l-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent {{ $hasHero ? 'bg-white placeholder-gray-400 text-gray-900 border border-white' : 'bg-white border border-gray-300 text-gray-900 placeholder-gray-500' }}" style="min-width: 150px; width: 150px;">
                        <button type="submit" class="px-3 xl:px-4 py-2 text-sm rounded-r-md transition bg-red-500 hover:bg-red-600 text-white font-medium">
                            Recherche
                        </button>
                    </form>
                    
                    <!-- Theme Toggle -->
                    <button id="theme-toggle" class="nav-toggle ml-2 xl:ml-4 focus:outline-none {{ $hasHero ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-red-500' }}">
                        <i class="fas fa-moon text-base"></i>
                    </button>
                </div>
            </nav>
            
            <!-- Mobile Menu -->
            <div class="lg:hidden hidden bg-white shadow-md" id="mobile-menu">
                <a href="{{ url('/') }}" class="block py-2 px-4 text-gray-700 hover:bg-gray-100 rounded">Accueil</a>
                <a href="{{ route('about') }}" class="block py-2 px-4 text-gray-700 hover:bg-gray-100 rounded">À propos</a>
                <a href="{{ route('services') }}" class="block py-2 px-4 text-gray-700 hover:bg-gray-100 rounded">Services</a>
            {{-- Dropdown Menu Mobile - Commenté --}}
            {{-- <div class="py-2 px-4">
                <button class="flex items-center justify-between w-full text-gray-700 hover:text-red-500">
                    <span>Pages</span>
                    <i class="fas fa-angle-down text-xs"></i>
                </button>
                <div class="mt-2 pl-4 space-y-2 hidden" id="mobile-dropdown">
                    <a href="{{ route('blog') }}" class="block py-2 text-gray-600 hover:text-red-500">Articles de blog</a>
                    <a href="#" class="block py-2 text-gray-600 hover:text-red-500">Article unique</a>
                    <a href="#" class="block py-2 text-gray-600 hover:text-red-500">Page 404</a>
                </div>
            </div> --}}
                <a href="{{ route('contact') }}" class="block py-2 px-4 text-gray-700 hover:bg-gray-100 rounded">Contact</a>
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main class="{{ $hasHero ? 'pt-0' : 'pt-20' }}">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="relative bg-black text-white pb-4 mt-24" style="padding-top: 4rem;">
        <!-- Courbe blanche fixe en haut -->
        <div class="shape">
            <svg class="text-black" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 280" preserveAspectRatio="none">
                <path fill="currentColor" fill-opacity="1" d="M0,160L48,181.3C96,203,192,245,288,261.3C384,277,480,267,576,234.7C672,203,768,149,864,117.3C960,85,1056,75,1152,90.7C1248,107,1344,149,1392,170.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
            </svg>
        </div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
                <!-- About Us -->
                <div>
                    <h3 class="text-xl font-bold mb-4">À propos de nous</h3>
                    <p class="text-gray-400 mb-4">Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere.</p>
                    <div class="flex items-center space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-google-plus-g"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                
                <!-- Quick Link -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Liens rapides</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white transition">À propos de nous</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Nos clients</a></li>
                        <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition">Services</a></li>
                        <li><a href="{{ route('blog') }}" class="text-gray-400 hover:text-white transition">Articles de blog</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition">Contactez-nous</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Informations de contact</h4>
                    <address class="not-italic text-gray-400 space-y-2">
                        <p>10001, 5th Avenue, #32841 block, USA</p>
                        <p>+1223 456 790</p>
                        <p>info@example.com</p>
                        <p>www.example.com</p>
                    </address>
                </div>
                
                <!-- Newsletter -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Newsletter</h4>
                    <form class="mb-4">
                        <div class="flex">
                            <input type="email" placeholder="Adresse e-mail" class="flex-1 px-4 py-2 text-sm text-gray-900 bg-white border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-red-500 placeholder-gray-500">
                            <button type="submit" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-r-md transition">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                    <p class="text-gray-400 text-sm">Abonnez-vous à notre liste de diffusion et recevez les mises à jour dans votre boîte de réception.</p>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="border-t border-gray-800 mt-8 pt-6 text-center text-gray-500 text-sm">
                <p>&copy; 2021 Puppy Care. Tous droits réservés.</p>
            </div>
        </div>
        
        <!-- Scroll to Top Button -->
        <button id="scroll-top" class="fixed bottom-8 right-8 w-12 h-12 bg-red-500 hover:bg-red-600 text-white rounded-full shadow-lg transition-all duration-300 opacity-0 invisible flex items-center justify-center z-50">
            <i class="fas fa-arrow-up"></i>
        </button>
    </footer>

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

