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
                    <a href="{{ route('contact') }}" class="nav-link transition text-sm xl:text-base {{ request()->routeIs('contact') ? 'text-red-500' : ($hasHero ? 'text-white/90 hover:text-white' : 'text-gray-700 hover:text-red-500') }}">Contact</a>
                </div>
            </nav>
            
            <!-- Mobile Menu -->
            <div class="lg:hidden hidden bg-white shadow-md" id="mobile-menu">
                <a href="{{ url('/') }}" class="block py-2 px-4 text-gray-700 hover:bg-gray-100 rounded">Accueil</a>
                <a href="{{ route('about') }}" class="block py-2 px-4 text-gray-700 hover:bg-gray-100 rounded">À propos</a>
                <a href="{{ route('services') }}" class="block py-2 px-4 text-gray-700 hover:bg-gray-100 rounded">Services</a>
                <a href="{{ route('contact') }}" class="block py-2 px-4 text-gray-700 hover:bg-gray-100 rounded">Contact</a>
            </div>
        </div>
    </header>