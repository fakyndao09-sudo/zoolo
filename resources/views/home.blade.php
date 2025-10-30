@extends('layouts.app')

@section('title', 'Accueil - Puppy Care')

@push('styles')
@endpush

@section('content')
<!-- SECTION: Hero Slider - START -->
<!-- Hero Slider Start -->
    <div class="banner-wrap relative overflow-visible">
        <div class="banner-slider relative w-full overflow-hidden min-h-[50vh] h-[50vh] sm:min-h-[100vh] sm:h-[100vh] md:min-h-[110vh] md:h-[110vh] lg:min-h-[105vh] lg:h-[105vh]">
        <!-- Hero Slide 1 -->
        <div class="banner-slide absolute inset-0 bg-cover bg-center opacity-0 invisible transition-opacity duration-1000 z-10" style="background-image: url('{{ asset('images/b1.jpg') }}')">
                <div class="container mx-auto px-4">
                <div class="hero-content relative z-20 h-full flex flex-col justify-center items-start text-left pt-[100px] pl-16 sm:pt-[240px] md:pt-[260px] lg:pt-[280px] xl:pt-[300px] md:pl-6 lg:pl-24 xl:pl-28 max-w-[700px] w-full ml-0">
                    <p data-animation="fadeInDown" class="mb-2 text-white/90 uppercase tracking-widest text-[9px] sm:text-[11px] md:text-xs lg:text-sm">L'AMOUR DES ANIMAUX</p>
                    <h1 data-animation="flipInX" data-delay="0.8s" class="text-white font-extrabold leading-tight text-lg sm:text-xl md:text-2xl lg:text-3xl xl:text-4xl mb-4 sm:mb-6">Faites ressortir le meilleur de votre chien</h1>
                    <div class="cta-btn" data-animation="fadeInUp" data-delay="1s">
                        <a href="{{ route('about') }}" class="inline-block px-6 py-3 rounded-full font-semibold bg-red-500 text-white hover:bg-red-600 transition transform hover:-translate-y-0.5">Voir plus</a>
                        </div>
                    </div>
                </div>
                <div class="hero-overlay absolute inset-0 bg-black/45 z-10 pointer-events-none"></div>
        </div>
        <!-- Hero Slide End -->
        
        <!-- Hero Slide 2 -->
        <div class="banner-slide absolute inset-0 bg-cover bg-center opacity-0 invisible transition-opacity duration-1000 z-10" style="background-image: url('{{ asset('images/b2.jpg') }}')">
        <div class="container mx-auto px-4">
                <div class="hero-content relative z-20 h-full flex flex-col justify-center items-start text-left pt-[100px] pl-16 sm:pt-[240px] md:pt-[260px] lg:pt-[280px] xl:pt-[300px] md:pl-6 lg:pl-24 xl:pl-28 max-w-[700px]">
                    <p data-animation="fadeInDown" class="mb-2 text-white/90 uppercase tracking-widest text-[9px] sm:text-[11px] md:text-xs lg:text-sm">L'AMOUR DES ANIMAUX</p>
                    <h1 data-animation="fadeInDown" data-delay="0.8s" class="text-white font-extrabold leading-tight text-lg sm:text-xl md:text-2xl lg:text-3xl xl:text-4xl mb-4 sm:mb-6">L'endroit où être un animal de compagnie est tout simplement le meilleur</h1>
                    <div class="cta-btn" data-animation="fadeInDown" data-delay="1s">
                        <a href="{{ route('about') }}" class="inline-block px-6 py-3 rounded-full font-semibold bg-red-500 text-white hover:bg-red-600 transition transform hover:-translate-y-0.5">Voir plus</a>
                    </div>
                </div>
            </div>
            <div class="hero-overlay absolute inset-0 bg-black/45 z-10 pointer-events-none"></div>
        </div>
        <!-- Hero Slide End -->

        <!-- Hero Slide 3 -->
        <div class="banner-slide absolute inset-0 bg-cover bg-center opacity-0 invisible transition-opacity duration-1000 z-10" style="background-image: url('{{ asset('images/b3.jpg') }}')">
        <div class="container mx-auto px-4">
                <div class="hero-content relative z-20 h-full flex flex-col justify-center items-start text-left pt-[100px] pl-16 sm:pt-[240px] md:pt-[260px] lg:pt-[280px] xl:pt-[300px] md:pl-6 lg:pl-24 xl:pl-28 max-w-[700px]">
                    <p data-animation="fadeInUp" class="mb-2 text-white/90 uppercase tracking-widest text-[9px] sm:text-[11px] md:text-xs lg:text-sm">L'AMOUR DES ANIMAUX</p>
                    <h1 data-animation="fadeInUp" data-delay="0.8s" class="text-white font-extrabold leading-tight text-lg sm:text-xl md:text-2xl lg:text-3xl xl:text-4xl mb-4 sm:mb-6">Améliorer le monde un animal à la fois.</h1>
                    <div class="cta-btn" data-animation="fadeInDown" data-delay="1s">
                        <a href="{{ route('about') }}" class="inline-block px-6 py-3 rounded-full font-semibold bg-red-500 text-white hover:bg-red-600 transition transform hover:-translate-y-0.5">Voir plus</a>
                    </div>
                </div>
            </div>
            <div class="hero-overlay absolute inset-0 bg-black/45 z-10 pointer-events-none"></div>
        </div>
        <!-- Hero Slide End -->

        <!-- Hero Slide 4 -->
        <div class="banner-slide absolute inset-0 bg-cover bg-center opacity-0 invisible transition-opacity duration-1000 z-10" style="background-image: url('{{ asset('images/b4.jpg') }}')">
        <div class="container mx-auto px-4">
                <div class="hero-content relative z-20 h-full flex flex-col justify-center items-start text-left pt-[100px] pl-16 sm:pt-[240px] md:pt-[260px] lg:pt-[280px] xl:pt-[300px] md:pl-6 lg:pl-24 xl:pl-28 max-w-[700px]">
                    <p data-animation="fadeInDown" class="mb-2 text-white/90 uppercase tracking-widest text-[9px] sm:text-[11px] md:text-xs lg:text-sm">L'AMOUR DES ANIMAUX</p>
                    <h1 data-animation="flipInX" data-delay="0.8s" class="text-white font-extrabold leading-tight text-lg sm:text-xl md:text-2xl lg:text-3xl xl:text-4xl mb-4 sm:mb-6">Nous prendrons soin de vos animaux</h1>
                    <div class="cta-btn" data-animation="fadeInUp" data-delay="1s">
                        <a href="{{ route('about') }}" class="inline-block px-6 py-3 rounded-full font-semibold bg-red-500 text-white hover:bg-red-600 transition transform hover:-translate-y-0.5">Voir plus</a>
                    </div>
                </div>
            </div>
            <div class="hero-overlay absolute inset-0 bg-black/45 z-10 pointer-events-none"></div>
        </div>
        <!-- Hero Slide End -->
            </div>
            
    <!-- Navigation Arrows -->
    <button class="banner-nav left hidden lg:flex absolute top-1/2 -translate-y-1/2 left-4 w-10 h-10 md:w-12 md:h-12 rounded-full bg-red-500 hover:bg-red-600 text-white border-0 cursor-pointer items-center justify-center z-30 transition" id="bannerPrev">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="banner-nav right hidden lg:flex absolute top-1/2 -translate-y-1/2 right-4 w-10 h-10 md:w-12 md:h-12 rounded-full bg-red-500 hover:bg-red-600 text-white border-0 cursor-pointer items-center justify-center z-30 transition" id="bannerNext">
        <i class="fas fa-chevron-right"></i>
    </button>
    
    <!-- Dots Navigation -->
    <div class="banner-dots absolute bottom-4 md:bottom-8 left-1/2 -translate-x-1/2 z-30 flex gap-2" id="bannerDots"></div>
    
    <!-- Shape SVG - Courbe en bas fixe -->
    <div class="shape absolute bottom-0 left-0 w-full z-20 pointer-events-none leading-[0] mb-0">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 280" preserveAspectRatio="none" class="block w-full h-auto">
            <path fill="#fff" fill-opacity="1" d="M0,160L48,181.3C96,203,192,245,288,261.3C384,277,480,267,576,234.7C672,203,768,149,864,117.3C960,85,1056,75,1152,90.7C1248,107,1344,149,1392,170.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
                </div>
<!-- Hero Slider End -->

<!-- SECTION: Hero Slider - END -->
 
    <!-- SECTION: Aide - START -->
    <section id="help" class="py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-8 sm:px-12 lg:px-16 xl:px-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                <!-- Col gauche: Titre + texte + bouton -->
                <div class="pr-0 lg:pr-8">
                    <div class="relative pt-6 mb-4">
                        <h3 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900">Comment pouvons‑nous vous aider efficacement</h3>
                        <!-- Pattes en diagonale -->
                        <div class="absolute -top-6 left-1/2 -translate-x-1/2 w-24 h-12 pointer-events-none">
                            <i class="fas fa-paw absolute left-0 bottom-0 text-rose-500 text-xl"></i>
                            <i class="fas fa-paw absolute left-6 bottom-2 text-rose-400/80 text-lg -rotate-12"></i>
                            <i class="fas fa-paw absolute left-12 top-0 text-rose-300/70 text-base rotate-6"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 leading-relaxed">Aurabitur id gravida risus. Fusce eget ex fermentum, ultricies nisi ac sed, lacinia est. Quisque ut lectus consequat, venenatis eros et, sed commodo risus. Nullam sit amet laoreet elit. Suspendisse non in magna velit efficitur, dolor eget ex fermentum.</p>
                    <a href="{{ route('about') }}" class="inline-block mt-6 sm:mt-8 px-6 py-3 rounded-full font-semibold bg-red-500 text-white hover:bg-red-600 transition transform hover:-translate-y-0.5">Découvrir plus</a>
                </div>

                <!-- Col droite: 4 atouts -->
                <div class="mt-8 lg:mt-0">
                    <div class="grid grid-cols-2 gap-6 sm:gap-8">
                        <!-- Item 1 -->
                        <div class="grids-1">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-indigo-50 flex items-center justify-center">
                                <i class="fab fa-medrt text-indigo-500 text-2xl sm:text-3xl"></i>
                            </div>
                            <h4 class="title-head mt-3 mb-2 font-semibold text-gray-900 text-base sm:text-lg">Diagnostics complets</h4>
                            <p class="text-gray-600 text-sm">Sed ut perspiciatis unde omnis iste natus error sit voluptatem.</p>
                        </div>
                        <!-- Item 2 -->
                        <div class="grids-1">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-rose-50 flex items-center justify-center">
                                <i class="fas fa-medal text-rose-400 text-2xl sm:text-3xl"></i>
                            </div>
                            <h4 class="title-head mt-3 mb-2 font-semibold text-gray-900 text-base sm:text-lg">Service récompensé</h4>
                            <p class="text-gray-600 text-sm">Sed ut perspiciatis unde omnis iste natus error sit voluptatem.</p>
                        </div>
                        <!-- Item 3 -->
                        <div class="grids-1">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-green-50 flex items-center justify-center">
                                <i class="fas fa-bone text-green-500 text-2xl sm:text-3xl"></i>
                            </div>
                            <h4 class="title-head mt-3 mb-2 font-semibold text-gray-900 text-base sm:text-lg">Élevage canin</h4>
                            <p class="text-gray-600 text-sm">Sed ut perspiciatis unde omnis iste natus error sit voluptatem.</p>
                        </div>
                        <!-- Item 4 -->
                        <div class="grids-1">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-amber-50 flex items-center justify-center">
                                <i class="fas fa-paw text-amber-400 text-2xl sm:text-3xl"></i>
                            </div>
                            <h4 class="title-head mt-3 mb-2 font-semibold text-gray-900 text-base sm:text-lg">Dressage canin</h4>
                            <p class="text-gray-600 text-sm">Sed ut perspiciatis unde omnis iste natus error sit voluptatem.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- SECTION: Aide - END -->


    <!-- SECTION: About - START -->
    <section id="about" class="py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-8 sm:px-12 lg:px-16 xl:px-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                <div class="order-last lg:order-first">
                    <div class="relative h-56 sm:h-72 md:h-80 lg:h-96 rounded-xl overflow-hidden shadow-xl">
                        <img src="{{ asset('images/video.jpg') }}" alt="Vidéo présentation" class="w-full h-full object-cover object-center">
                        <a href="https://player.vimeo.com/video/436935040" target="_blank" rel="noopener" class="absolute inset-0 flex items-center justify-center">
                            <span class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white/90 backdrop-blur text-red-500 shadow-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-7 h-7 sm:w-8 sm:h-8 ml-1">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>

                <div class="lg:pl-6 order-first lg:order-last">
                    <h3 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900 mb-4">Nous les rendrons vraiment heureux</h3>
                    <p class="text-gray-600 leading-relaxed">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p>

                    <ul class="mt-6 space-y-3">
                        <li class="flex items-start gap-3 text-gray-800">
                            <span class="mt-0.5 inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-500 text-white flex-none">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-3.5 h-3.5">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.25 7.25a1 1 0 01-1.414 0l-3-3a1 1 0 111.414-1.414l2.293 2.293 6.543-6.543a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <span>Toiletteur certifié</span>
                        </li>
                        <li class="flex items-start gap-3 text-gray-800">
                            <span class="mt-0.5 inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-500 text-white flex-none">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-3.5 h-3.5">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.25 7.25a1 1 0 01-1.414 0l-3-3a1 1 0 111.414-1.414l2.293 2.293 6.543-6.543a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <span>20 ans d'expérience</span>
                        </li>
                        <li class="flex items-start gap-3 text-gray-800">
                            <span class="mt-0.5 inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-500 text-white flex-none">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-3.5 h-3.5">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.25 7.25a1 1 0 01-1.414 0l-3-3a1 1 0 111.414-1.414l2.293 2.293 6.543-6.543a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <span>Amoureux des animaux</span>
                        </li>
                    </ul>

                    <a href="{{ route('about') }}" class="inline-block mt-6 px-6 py-3 rounded-full font-semibold bg-red-500 text-white hover:bg-red-600 transition transform hover:-translate-y-0.5">En savoir plus</a>
                </div>
            </div>
        </div>
    </section>
    <!-- SECTION: About - END -->
    
    <!-- SECTION: FAQ - START -->
    <section id="faq" class="py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-8 sm:px-12 lg:px-16 xl:px-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-start">
                <!-- Col gauche: Accordéon -->
                <div class="order-last lg:order-first">
                    <div class="space-y-3">
                        <!-- Item 1 -->
                        <details class="group bg-white border border-gray-200 rounded-lg shadow-sm open:shadow-md transition">
                            <summary class="list-none cursor-pointer select-none px-4 sm:px-5 py-3 sm:py-4 flex items-center justify-between gap-4">
                                <span class="font-semibold text-gray-900 text-sm sm:text-base"><span class="text-gray-500 mr-2">01.</span> Pourquoi les animaux font partie de notre vie ?</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5 text-gray-500">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.25 8.29a.75.75 0 01-.02-1.08z" clip-rule="evenodd" />
                                </svg>
                            </summary>
                            <div class="px-4 sm:px-5 pb-4 sm:pb-5 text-gray-700 leading-relaxed text-sm">
                                Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.
                            </div>
                        </details>

                        <!-- Item 2 -->
                        <details class="group bg-white border border-gray-200 rounded-lg shadow-sm transition">
                            <summary class="list-none cursor-pointer select-none px-4 sm:px-5 py-3 sm:py-4 flex items-center justify-between gap-4">
                                <span class="font-semibold text-gray-900 text-sm sm:text-base"><span class="text-gray-500 mr-2">02.</span> Comment prenons-nous soin de nos animaux ?</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5 text-gray-500">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.25 8.29a.75.75 0 01-.02-1.08z" clip-rule="evenodd" />
                                </svg>
                            </summary>
                            <div class="px-4 sm:px-5 pb-4 sm:pb-5 text-gray-700 leading-relaxed text-sm">
                                Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                            </div>
                        </details>

                        <!-- Item 3 -->
                        <details class="group bg-white border border-gray-200 rounded-lg shadow-sm transition">
                            <summary class="list-none cursor-pointer select-none px-4 sm:px-5 py-3 sm:py-4 flex items-center justify-between gap-4">
                                <span class="font-semibold text-gray-900 text-sm sm:text-base"><span class="text-gray-500 mr-2">03.</span> Quel animal choisir et pourquoi ?</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5 text-gray-500">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.25 8.29a.75.75 0 01-.02-1.08z" clip-rule="evenodd" />
                                </svg>
                            </summary>
                            <div class="px-4 sm:px-5 pb-4 sm:pb-5 text-gray-700 leading-relaxed text-sm">
                                Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.
                            </div>
                        </details>
                    </div>
                </div>

                <!-- Col droite: Texte -->
                <div class="order-first lg:order-last relative">
                    <div class="absolute -top-4 right-0 flex items-center gap-1 text-rose-500">
                        <i class="fas fa-paw text-xs opacity-70"></i>
                        <i class="fas fa-paw text-sm opacity-80 -translate-y-0.5"></i>
                        <i class="fas fa-paw text-base"></i>
                    </div>
                    <h3 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900 mb-4">Nous travaillons pour la communauté</h3>
                    <p class="text-gray-600 leading-relaxed">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p>
                    <p class="mt-2 mb-6 text-gray-600 leading-relaxed">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p>

                    <a href="tel:+212559998888" class="inline-flex items-center gap-3 text-gray-900 font-semibold">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-red-100 text-red-500">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                                <path d="M3 5a2 2 0 012-2h2.153a2 2 0 011.789 1.106l1.104 2.208a2 2 0 01-.285 2.236l-1.2 1.2a12.042 12.042 0 005.478 5.478l1.2-1.2a2 2 0 012.236-.285l2.208 1.104A2 2 0 0121 18.847V21a2 2 0 01-2 2h-.5C9.492 23 1 14.508 1 4.5V4a2 2 0 012-2h0z" />
                            </svg>
                        </span>
                        <span>+ (21) 255 999 8888</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- SECTION: FAQ - END -->

    <!-- SECTION: Separator before Services - START -->
    <!-- <div class="relative w-full" aria-hidden="true">
        <svg class="block w-full h-16 sm:h-20 text-gray-200" viewBox="0 0 1440 96" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path fill="currentColor" d="M0,32 C240,96 480,0 720,32 C960,64 1200,112 1440,48 L1440,96 L0,96 Z"></path>
        </svg>
    </div> -->
    <!-- SECTION: Separator before Services - END -->

    <!-- SECTION: Services Grid - START -->
    <section id="services" class="pb-12 pt-6 sm:pb-16 sm:pt-8">
        <div class="container mx-auto px-8 sm:px-12 lg:px-16 xl:px-24">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div class="rounded-xl bg-gray-50 p-6 shadow-sm hover:shadow transition">
                    <div class="text-red-500 text-3xl mb-4">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h4 class="text-xl font-semibold text-gray-900 mb-2">
                        <a href="{{ route('about') }}">Soin des animaux</a>
                    </h4>
                    <p class="text-gray-600">Amus a ligula quam tesque et libero ut justo, ultrices in. Ut eu leo non. Duis sed et dolor amet.</p>
                </div>
                <!-- Card 2 -->
                <div class="rounded-xl bg-gray-50 p-6 shadow-sm hover:shadow transition">
                    <div class="text-red-500 text-3xl mb-4">
                        <i class="fas fa-paw"></i>
                    </div>
                    <h4 class="text-xl font-semibold text-gray-900 mb-2">
                        <a href="{{ route('about') }}">Éducation canine</a>
                    </h4>
                    <p class="text-gray-600">Amus a ligula quam tesque et libero ut justo, ultrices in. Ut eu leo non. Duis sed dolor et amet.</p>
                </div>
                <!-- Card 3 -->
                <div class="rounded-xl bg-gray-50 p-6 shadow-sm hover:shadow transition">
                    <div class="text-red-500 text-3xl mb-4">
                        <i class="fas fa-dog"></i>
                    </div>
                    <h4 class="text-xl font-semibold text-gray-900 mb-2">
                        <a href="{{ route('about') }}">Vacances pour chiens</a>
                    </h4>
                    <p class="text-gray-600">Amus a ligula quam tesque et libero ut justo, ultrices in. Ut eu leo non. Duis sed dolor et amet.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- SECTION: Services Grid - END -->


     <!-- SECTION: Stats - START -->
    <section id="stats" class="py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-8 sm:px-12 lg:px-16 xl:px-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                <div>
                    <div class="relative">
                        <div class="absolute -top-10 left-1 w-24 h-8 pointer-events-none">
                            <i class="fas fa-paw text-rose-500 text-xl absolute bottom-0 left-0 rotate-6"></i>
                            <i class="fas fa-paw text-rose-400 text-lg absolute top-3 left-6 -rotate-6"></i>
                            <i class="fas fa-paw text-rose-300 text-base absolute -top-1 left-12 rotate-3"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900 mb-2">Nos activités et notre expérience</h3>
                    </div>
                    <p class="text-gray-600">Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>

                    <div class="grid grid-cols-2 gap-4 mt-6">
                        <!-- Stat 1 -->
                        <div class="rounded-xl p-5 text-white" style="background-color:#6366f1;">
                            <div class="text-3xl font-extrabold">630 <span class="align-top text-lg">+</span></div>
                            <div class="uppercase tracking-wide text-[11px] opacity-90 mt-1">Clients heureux</div>
                        </div>
                        <!-- Stat 2 -->
                        <div class="rounded-xl p-5 text-white" style="background-color:#10b981;">
                            <div class="text-3xl font-extrabold">80 <span class="align-top text-lg">+</span></div>
                            <div class="uppercase tracking-wide text-[11px] opacity-90 mt-1">Professionnels</div>
                        </div>
                        <!-- Stat 3 -->
                        <div class="rounded-xl p-5 text-white" style="background-color:#f43f5e;">
                            <div class="text-3xl font-extrabold">820 <span class="align-top text-lg">+</span></div>
                            <div class="uppercase tracking-wide text-[11px] opacity-90 mt-1">Animaux adoptés</div>
                        </div>
                        <!-- Stat 4 -->
                        <div class="rounded-xl p-5 text-white" style="background-color:#f59e0b;">
                            <div class="text-3xl font-extrabold">90 <span class="align-top text-lg">+</span></div>
                            <div class="uppercase tracking-wide text-[11px] opacity-90 mt-1">Récompenses</div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 lg:mt-0">
                    <div class="rounded-xl overflow-hidden shadow-xl max-w-lg lg:max-w-xl ml-auto">
                        <img src="{{ asset('images/about1.jpg') }}" alt="Chiot heureux" class="w-full h-auto object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

      <!-- SECTION: Stats - END -->

    <!-- SECTION: Blog - START -->
    <section id="blog" class="py-12 sm:py-16 lg:py-20 bg-gray-50">
        <div class="container mx-auto px-8 sm:px-12 lg:px-16 xl:px-24">
            <div class="relative mb-8 sm:mb-10">
                <div class="absolute -top-6 left-1/2 -translate-x-1/2 flex items-center gap-1 text-rose-500">
                    <i class="fas fa-paw text-xs opacity-70"></i>
                    <i class="fas fa-paw text-sm opacity-80 -translate-y-0.5"></i>
                    <i class="fas fa-paw text-base"></i>
                </div>
                <h3 class="text-center text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900">Derniers articles du blog</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Post 1 -->
                <article class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow transition">
                    <a href="#" class="block">
                        <img src="{{ asset('images/blog1.jpg') }}" alt="Article 1" class="w-full h-48 sm:h-56 object-cover">
                    </a>
                    <div class="p-5">
                        <p class="text-[11px] uppercase tracking-wide text-gray-500 mb-2">1 août 2021</p>
                        <h4 class="text-lg font-semibold text-gray-900 mb-3"><a href="#">Les animaux domestiques peuvent vous sauver de la solitude</a></h4>
                        <div class="flex items-center justify-between text-red-500 text-sm">
                            <a href="#" class="inline-flex items-center gap-1 hover:underline">Lire plus <span class="fa fa-arrow-right"></span></a>
                            <a href="#" class="text-gray-600 hover:text-gray-800"><span class="fa fa-comment-o mr-1"></span>3 commentaires</a>
                        </div>
                    </div>
                </article>
                <!-- Post 2 -->
                <article class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow transition">
                    <a href="#" class="block">
                        <img src="{{ asset('images/blog2.jpg') }}" alt="Article 2" class="w-full h-48 sm:h-56 object-cover">
                    </a>
                    <div class="p-5">
                        <p class="text-[11px] uppercase tracking-wide text-gray-500 mb-2">2 août 2021</p>
                        <h4 class="text-lg font-semibold text-gray-900 mb-3"><a href="#">Comment créer un lien avec votre nouvel animal sauvé ?</a></h4>
                        <div class="flex items-center justify-between text-red-500 text-sm">
                            <a href="#" class="inline-flex items-center gap-1 hover:underline">Lire plus <span class="fa fa-arrow-right"></span></a>
                            <a href="#" class="text-gray-600 hover:text-gray-800"><span class="fa fa-comment-o mr-1"></span>3 commentaires</a>
                        </div>
                    </div>
                </article>
                <!-- Post 3 -->
                <article class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow transition">
                    <a href="#" class="block">
                        <img src="{{ asset('images/blog3.jpg') }}" alt="Article 3" class="w-full h-48 sm:h-56 object-cover">
                    </a>
                    <div class="p-5">
                        <p class="text-[11px] uppercase tracking-wide text-gray-500 mb-2">3 août 2021</p>
                        <h4 class="text-lg font-semibold text-gray-900 mb-3"><a href="#">Que se passe-t-il si un chien n'est pas adopté ?</a></h4>
                        <div class="flex items-center justify-between text-red-500 text-sm">
                            <a href="#" class="inline-flex items-center gap-1 hover:underline">Lire plus <span class="fa fa-arrow-right"></span></a>
                            <a href="#" class="text-gray-600 hover:text-gray-800"><span class="fa fa-comment-o mr-1"></span>3 commentaires</a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
    <!-- SECTION: Blog - END -->

    <!-- SECTION: Témoignages - START -->
    <section id="testimonials" class="py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-8 sm:px-12 lg:px-16 xl:px-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                <div>
                    <div class="relative mb-4">
                        <div class="absolute -top-6 left-0 flex items-center gap-1 text-rose-500">
                            <i class="fas fa-paw text-xs opacity-70"></i>
                            <i class="fas fa-paw text-sm opacity-80 -translate-y-0.5"></i>
                            <i class="fas fa-paw text-base"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900">Ce que nos clients pensent de nous</h3>
                    </div>
                    <div id="testimonialsSlider" class="relative">
                        <!-- Slides -->
                        <div class="space-y-4">
                            <!-- Slide 1 -->
                            <div class="testimonial-slide" data-index="0">
                                <p class="text-gray-600 leading-relaxed mb-6">“Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit beatae laudantium voluptate rem ullam dolore nisi voluptatibus esse quasi, doloribus tempora.”</p>
                                <div class="flex items-center gap-4">
                                    <img src="{{ asset('images/testi1.jpg') }}" alt="Client" class="w-12 h-12 rounded-full object-cover">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">John Wilson</h4>
                                        <p class="text-gray-500 text-sm">Client heureux</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Slide 2 -->
                            <div class="testimonial-slide hidden" data-index="1">
                                <p class="text-gray-600 leading-relaxed mb-6">“Service exceptionnel et équipe attentionnée. Mon animal se sent toujours en sécurité et heureux.”</p>
                                <div class="flex items-center gap-4">
                                    <img src="{{ asset('images/testi2.jpg') }}" alt="Cliente" class="w-12 h-12 rounded-full object-cover">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Julia Sakura</h4>
                                        <p class="text-gray-500 text-sm">Cliente satisfaite</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Slide 3 -->
                            <div class="testimonial-slide hidden" data-index="2">
                                <p class="text-gray-600 leading-relaxed mb-6">“Professionnels, à l’écoute et très doux avec les animaux. Je recommande sans hésiter !”</p>
                                <div class="flex items-center gap-4">
                                    <img src="{{ asset('images/testi3.jpg') }}" alt="Client" class="w-12 h-12 rounded-full object-cover">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Roy Mmdson</h4>
                                        <p class="text-gray-500 text-sm">Propriétaire d’un chien</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Indicateurs -->
                        <div id="testimonialsDots" class="flex items-center gap-2 mt-6">
                            <button aria-label="Aller au témoignage 1" class="dot w-2.5 h-2.5 rounded-full bg-red-500"></button>
                            <button aria-label="Aller au témoignage 2" class="dot w-2.5 h-2.5 rounded-full bg-gray-300"></button>
                            <button aria-label="Aller au témoignage 3" class="dot w-2.5 h-2.5 rounded-full bg-gray-300"></button>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="rounded-xl overflow-hidden shadow-xl">
                        <img src="{{ asset('images/about2.jpg') }}" alt="Chien heureux" class="w-full h-auto object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- SECTION: Témoignages - END -->

   
    <!-- SECTION: Stats - END -->
    
    <!-- Spacer after last section -->
    <div class="h-12 sm:h-16 lg:h-20"></div>
@endsection

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
    // Hero Slider
            const slides = Array.from(document.querySelectorAll('.banner-slide'));
            const prevBtn = document.getElementById('bannerPrev');
            const nextBtn = document.getElementById('bannerNext');
            const dotsContainer = document.getElementById('bannerDots');
    let currentIndex = 0;
            let autoTimer;

            // Create dots (Tailwind styles)
            slides.forEach((_, i) => {
                const dot = document.createElement('button');
                dot.className = 'w-2.5 h-2.5 rounded-full bg-white/50 transition-all duration-300';
                dot.setAttribute('aria-label', `Aller à la diapositive ${i + 1}`);
                dot.addEventListener('click', () => goToSlide(i));
                dotsContainer.appendChild(dot);
            });

    const updateSlide = () => {
        // Reset all slides to hidden state (Tailwind)
        slides.forEach((slide) => {
            slide.classList.remove('opacity-100','visible','z-20');
            slide.classList.add('opacity-0','invisible','z-10');
            const animatedElements = slide.querySelectorAll('[data-animation]');
            animatedElements.forEach(el => {
                el.style.animation = 'none';
                el.offsetHeight; // Force reflow
                el.style.animation = null;
            });
        });
        
        // Activate current slide
        const currentSlide = slides[currentIndex];
        currentSlide.classList.remove('opacity-0','invisible','z-10');
        currentSlide.classList.add('opacity-100','visible','z-20');
        
        // Appliquer les animations en JS sur les éléments annotés
        setTimeout(() => {
            const animatedElements = currentSlide.querySelectorAll('[data-animation]');
            animatedElements.forEach(el => {
                const name = el.getAttribute('data-animation');
                const delay = el.getAttribute('data-delay') || '0s';
                // Durée et easing conservées depuis l'original
                el.style.animation = `${name} 0.8s ease-out forwards`;
                el.style.animationDelay = delay;
            });
        }, 50);
        
        const dots = dotsContainer.querySelectorAll('button');
        dots.forEach((dot, i) => {
            dot.classList.remove('bg-white','w-7','rounded-md');
            dot.classList.add('bg-white/50','w-2.5','rounded-full');
            if (i === currentIndex) {
                dot.classList.add('bg-white','w-7','rounded-md');
                dot.classList.remove('bg-white/50','w-2.5','rounded-full');
            }
        });
    };

    const goToSlide = (index) => {
        currentIndex = (index + slides.length) % slides.length;
        updateSlide();
        restartAuto();
    };

    const nextSlide = () => goToSlide(currentIndex + 1);
    const prevSlide = () => goToSlide(currentIndex - 1);

    prevBtn?.addEventListener('click', prevSlide);
    nextBtn?.addEventListener('click', nextSlide);

    const startAuto = () => {
        if (autoTimer) {
            clearInterval(autoTimer);
        }
        autoTimer = setInterval(() => {
            nextSlide();
        }, 5000);
    };

    const stopAuto = () => {
        if (autoTimer) {
            clearInterval(autoTimer);
            autoTimer = null;
        }
    };

    const restartAuto = () => {
        stopAuto();
        setTimeout(() => {
            startAuto();
        }, 100);
    };

    // Pause on hover
    const slider = document.querySelector('.banner-slider');
    if (slider) {
        slider.addEventListener('mouseenter', stopAuto);
        slider.addEventListener('mouseleave', startAuto);
    }

    // Initialiser le slider
    updateSlide();
    
    // Démarrer l'auto-play après un court délai
    setTimeout(() => {
        startAuto();
    }, 500);

    // Testimonials Slider (auto)
    const tSlides = Array.from(document.querySelectorAll('.testimonial-slide'));
    const tDots = Array.from(document.querySelectorAll('#testimonialsDots .dot'));
    let tIndex = 0;
    let tTimer = null;

    const showTestimonial = (index) => {
        if (tSlides.length === 0) return;
        tSlides.forEach((slide, i) => {
            slide.classList.toggle('hidden', i !== index);
        });
        tDots.forEach((dot, i) => {
            dot.classList.toggle('bg-red-500', i === index);
            dot.classList.toggle('bg-gray-300', i !== index);
        });
    };

    const nextTestimonial = () => {
        tIndex = (tIndex + 1) % tSlides.length;
        showTestimonial(tIndex);
    };

    const startTestimonialsAuto = () => {
        if (tTimer) clearInterval(tTimer);
        if (tSlides.length > 1) {
            tTimer = setInterval(nextTestimonial, 5000);
        }
    };

    const stopTestimonialsAuto = () => {
        if (tTimer) {
            clearInterval(tTimer);
            tTimer = null;
        }
    };

    tDots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            tIndex = i;
            showTestimonial(tIndex);
            startTestimonialsAuto();
        });
    });

    const tContainer = document.getElementById('testimonialsSlider');
    if (tContainer) {
        tContainer.addEventListener('mouseenter', stopTestimonialsAuto);
        tContainer.addEventListener('mouseleave', startTestimonialsAuto);
        showTestimonial(tIndex);
        startTestimonialsAuto();
    }

    // Mobile menu is handled globally in the layout script
        });
    </script>
    @endpush
