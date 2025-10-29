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
    
    @stack('styles')
</head>
<body class="font-sans antialiased">
    <!-- Header -->
    <?php $isHome = request()->routeIs('home'); ?>
    <header id="site-header" class="fixed top-0 left-0 w-full z-50 {{ $isHome ? 'bg-transparent' : 'bg-white shadow-sm' }} transition-colors duration-300">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center justify-between py-3 sm:py-4 {{ $isHome ? 'text-white' : '' }}">
                <!-- Logo -->
                <a href="{{ url('/') }}" class="flex items-center text-lg sm:text-xl font-bold {{ $isHome ? 'text-white' : 'text-gray-900' }}">
                    <i class="fas fa-dog text-red-500 mr-2 text-base sm:text-lg"></i>
                    <span>Puppy <span class="text-red-500">Care</span></span>
                </a>

                <!-- Mobile menu button -->
                <button id="navbar-toggle" class="lg:hidden focus:outline-none {{ $isHome ? 'text-white' : 'text-gray-700' }}">
                    <i class="fas fa-bars text-lg sm:text-xl"></i>
                </button>

                <!-- Navigation Links -->
                <div class="hidden lg:flex items-center space-x-4 xl:space-x-6 2xl:space-x-8" id="navbar-menu">
                    <a href="{{ url('/') }}" class="font-medium transition text-sm xl:text-base {{ $isHome && request()->is('/') ? 'text-red-500' : ($isHome ? 'text-white hover:text-red-400' : 'text-gray-700 hover:text-red-500') }}">Accueil</a>
                    <a href="{{ route('about') }}" class="transition text-sm xl:text-base {{ $isHome ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-red-500' }}">À propos</a>
                    <a href="{{ route('services') }}" class="transition text-sm xl:text-base {{ $isHome ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-red-500' }}">Services</a>
                    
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
                    
                    <a href="{{ route('contact') }}" class="transition text-sm xl:text-base {{ $isHome ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-red-500' }}">Contact</a>
                    
                    <!-- Search Form -->
                    <form action="{{ route('search') }}" method="GET" class="flex ml-2 xl:ml-4">
                        <input type="text" name="q" placeholder="Entrez un mot-clé..." class="px-3 xl:px-4 py-2 text-sm rounded-l-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent {{ $isHome ? 'bg-white placeholder-gray-400 text-gray-900 border border-white' : 'bg-white border border-gray-300 text-gray-900 placeholder-gray-500' }}" style="min-width: 150px; width: 150px;">
                        <button type="submit" class="px-3 xl:px-4 py-2 text-sm rounded-r-md transition bg-red-500 hover:bg-red-600 text-white font-medium">
                            Recherche
                        </button>
                    </form>
                    
                    <!-- Theme Toggle -->
                    <button id="theme-toggle" class="ml-2 xl:ml-4 focus:outline-none {{ $isHome ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-red-500' }}">
                        <i class="fas fa-moon text-base"></i>
                    </button>
                </div>
            </nav>
        </div>
        
        <!-- Mobile Menu -->
        <div class="lg:hidden hidden bg-white py-2 px-4 shadow-md" id="mobile-menu">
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
    </header>

    <!-- Page Content -->
    <main class="{{ $isHome ? 'pt-0' : 'pt-20' }}">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Puppy Care</h3>
                    <p class="text-gray-400">Votre partenaire de confiance pour le bien-être de vos animaux de compagnie.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Liens rapides</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ url('/') }}" class="text-gray-400 hover:text-white transition">Accueil</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white transition">À propos</a></li>
                        <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition">Services</a></li>
                        <li><a href="{{ route('blog') }}" class="text-gray-400 hover:text-white transition">Blog</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Nos services</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Garde d'animaux</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Toilettage</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Promenades</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Vétérinaire à domicile</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contactez-nous</h4>
                    <address class="not-italic text-gray-400">
                        <p class="mb-2">123 Rue des Animaux</p>
                        <p class="mb-2">75000 Paris, France</p>
                        <p class="mb-2">Tél: +33 1 23 45 67 89</p>
                        <p>Email: contact@puppycare.fr</p>
                    </address>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-500 text-sm">
                <p>&copy; {{ date('Y') }} Puppy Care. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Mobile menu toggle
        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileDropdown = document.getElementById('mobile-dropdown');
        const dropdownToggle = mobileMenu?.querySelector('button');

        if (menuToggle && mobileMenu) {
            menuToggle.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        if (dropdownToggle && mobileDropdown) {
            dropdownToggle.addEventListener('click', () => {
                mobileDropdown.classList.toggle('hidden');
                dropdownToggle.querySelector('i').classList.toggle('fa-chevron-down');
                dropdownToggle.querySelector('i').classList.toggle('fa-chevron-up');
            });
        }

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
    </script>
    
    @stack('scripts')
</body>
</html>

