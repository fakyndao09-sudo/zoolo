@extends('layouts.app')

@section('title', 'À propos - Puppy Care')

@push('styles')
<style>
    /* Inner Banner Hero Section */
    .inner-banner {
        position: relative;
        min-height: 70vh;
        background-image: url('{{ asset('images/inner-banner.jpg') }}');
        background-size: cover;
        background-position: top center;
        background-repeat: no-repeat;
        display: flex;
        align-items: center;
        padding-top: 80px;
        padding-bottom: 120px;
    }
    
    @media (max-width: 640px) {
        .inner-banner {
            min-height: 50vh;
            padding-top: 60px;
            padding-bottom: 80px;
        }
    }
    
    @media (min-width: 768px) {
        .inner-banner {
            min-height: 65vh;
            padding-top: 100px;
            padding-bottom: 140px;
        }
    }
    
    @media (min-width: 1024px) {
        .inner-banner {
            min-height: 70vh;
            padding-top: 120px;
            padding-bottom: 160px;
        }
    }
    
    .inner-banner::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1;
    }
    
    .w3l-breadcrumb {
        position: relative;
        z-index: 2;
        width: 100%;
    }
    
    .inner-text-title {
        font-size: 2rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 0.75rem;
        line-height: 1.2;
    }
    
    @media (min-width: 640px) {
        .inner-text-title {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
    }
    
    @media (min-width: 768px) {
        .inner-text-title {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
    }
    
    @media (min-width: 1024px) {
        .inner-text-title {
            font-size: 3.5rem;
            margin-bottom: 1.25rem;
        }
    }
    
    @media (min-width: 1280px) {
        .inner-text-title {
            font-size: 4rem;
        }
    }
    
    .breadcrumbs-custom-path {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        color: #fff;
        font-size: 0.875rem;
    }
    
    @media (min-width: 640px) {
        .breadcrumbs-custom-path {
            font-size: 0.9375rem;
        }
    }
    
    @media (min-width: 768px) {
        .breadcrumbs-custom-path {
            font-size: 1rem;
        }
    }
    
    .breadcrumbs-custom-path li {
        display: flex;
        align-items: center;
    }
    
    .breadcrumbs-custom-path a {
        color: #fff;
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .breadcrumbs-custom-path a:hover {
        color: rgba(255, 255, 255, 0.8);
    }
    
    .breadcrumbs-custom-path .active {
        color: rgba(255, 255, 255, 0.9);
    }
    
    .breadcrumbs-custom-path i {
        font-size: 0.875rem;
        color: rgba(255, 255, 255, 0.7);
    }
    
    /* Shape SVG - Courbe fixe en bas */
    .inner-banner .shape {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: auto;
        z-index: 3;
        pointer-events: none;
        line-height: 0;
    }
    
    .inner-banner .shape svg {
        display: block;
        width: 100%;
        height: auto;
        vertical-align: bottom;
        margin: 0;
        padding: 0;
    }
    
    .inner-banner .shape svg path {
        fill: #fff;
        fill-opacity: 1;
    }
</style>
@endpush

@section('content')
<!-- Inner Banner Hero Section -->
<section class="inner-banner py-5">
    <div class="w3l-breadcrumb py-lg-5">
        <div class="container mx-auto px-4 pt-4 pb-sm-4">
            <h4 class="inner-text-title font-weight-bold pt-sm-5 pt-4">À propos</h4>
            <ul class="breadcrumbs-custom-path">
                <li><a href="{{ url('/') }}">Accueil</a></li>
                <li class="active"><i class="fas fa-angle-right mx-2"></i>À propos</li>
            </ul>
        </div>
    </div>
    <!-- Shape SVG - Courbe fixe en bas -->
    <div class="shape">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 280" preserveAspectRatio="none">
            <path fill="#ffffff" fill-opacity="1" d="M0,160L48,181.3C96,203,192,245,288,261.3C384,277,480,267,576,234.7C672,203,768,149,864,117.3C960,85,1056,75,1152,90.7C1248,107,1344,149,1392,170.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</section>

<!-- SECTION: About Intro - START -->

<section id="about-intro" class="py-12 sm:py-16 lg:py-20">
    <div class="container mx-auto px-6 sm:px-8 lg:px-12 xl:px-24">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-12 items-center">
            <div class="order-2 lg:order-1">
                <div class="relative inline-block">
                    <h3 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-gray-900 mb-4">Qui nous sommes et ce que nous faisons</h3>
                    <div class="absolute -top-6 left-2 flex items-center gap-1 text-rose-500">
                        <i class="fas fa-paw text-xs opacity-70"></i>
                        <i class="fas fa-paw text-sm opacity-80 -translate-y-0.5"></i>
                        <i class="fas fa-paw text-base"></i>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p>
                <ul class="mt-6 space-y-3">
                    <li class="flex items-start gap-3 text-gray-800">
                        <span class="mt-0.5 inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-500 text-white flex-none">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-3.5 h-3.5"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.25 7.25a1 1 0 01-1.414 0l-3-3a1 1 0 111.414-1.414l2.293 2.293 6.543-6.543a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                        </span>
                        <span>Ut enim ad minim</span>
                    </li>
                    <li class="flex items-start gap-3 text-gray-800">
                        <span class="mt-0.5 inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-500 text-white flex-none">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-3.5 h-3.5"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.25 7.25a1 1 0 01-1.414 0l-3-3a1 1 0 111.414-1.414l2.293 2.293 6.543-6.543a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                        </span>
                        <span>Quis nostrud exerc ulla</span>
                    </li>
                    <li class="flex items-start gap-3 text-gray-800">
                        <span class="mt-0.5 inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-500 text-white flex-none">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-3.5 h-3.5"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.25 7.25a1 1 0 01-1.414 0l-3-3a1 1 0 111.414-1.414l2.293 2.293 6.543-6.543a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                        </span>
                        <span>Nisi ut aliquip ex eas</span>
                    </li>
                </ul>
                <a href="#faq" class="inline-block mt-6 px-6 py-3 rounded-full font-semibold bg-red-500 text-white hover:bg-red-600 transition transform hover:-translate-y-0.5">En savoir plus</a>
            </div>
            <div class="order-1 lg:order-2">
                <div class="relative rounded-xl overflow-hidden shadow-xl">
                    <img src="{{ asset('images/about3.jpg') }}" alt="Présentation vidéo" class="w-full h-auto object-cover">
                    <a href="https://player.vimeo.com/video/436935040" target="_blank" rel="noopener" class="absolute inset-0 flex items-center justify-center">
                        <span class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white/90 backdrop-blur text-red-500 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-7 h-7 sm:w-8 sm:h-8 ml-1"><path d="M8 5v14l11-7z" /></svg>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- SECTION: About Intro - END -->

<!-- SECTION: Features - START -->
<section id="features" class="py-12 sm:py-16">
    <div class="container mx-auto px-6 sm:px-8 lg:px-12 xl:px-24">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="mx-auto w-20 h-20 md:w-24 md:h-24 rounded-2xl bg-indigo-100 flex items-center justify-center text-indigo-600 text-4xl md:text-5xl"><i class="fab fa-medrt"></i></div>
                <h4 class="mt-3 text-lg font-semibold text-gray-900">Diagnostics complets</h4>
                <p class="text-gray-600 text-sm mt-1">Sed ut perspiciatis unde omnis iste natus error sit voluptatem.</p>
            </div>
            <div class="text-center">
                <div class="mx-auto w-20 h-20 md:w-24 md:h-24 rounded-2xl bg-rose-100 flex items-center justify-center text-rose-500 text-4xl md:text-5xl"><i class="fas fa-medal"></i></div>
                <h4 class="mt-3 text-lg font-semibold text-gray-900">Service primé</h4>
                <p class="text-gray-600 text-sm mt-1">Sed ut perspiciatis unde omnis iste natus error sit voluptatem.</p>
            </div>
            <div class="text-center">
                <div class="mx-auto w-20 h-20 md:w-24 md:h-24 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-600 text-4xl md:text-5xl"><i class="fas fa-bone"></i></div>
                <h4 class="mt-3 text-lg font-semibold text-gray-900">Élevage canin</h4>
                <p class="text-gray-600 text-sm mt-1">Sed ut perspiciatis unde omnis iste natus error sit voluptatem.</p>
            </div>
            <div class="text-center">
                <div class="mx-auto w-20 h-20 md:w-24 md:h-24 rounded-2xl bg-amber-100 flex items-center justify-center text-amber-500 text-4xl md:text-5xl"><i class="fas fa-paw"></i></div>
                <h4 class="mt-3 text-lg font-semibold text-gray-900">Dressage canin</h4>
                <p class="text-gray-600 text-sm mt-1">Sed ut perspiciatis unde omnis iste natus error sit voluptatem.</p>
            </div>
        </div>
    </div>
</section>
<!-- SECTION: Features - END -->

<!-- SECTION: FAQ - START -->
<section id="faq" class="py-12 sm:py-16 lg:py-20">
    <div class="container mx-auto px-6 sm:px-8 lg:px-12 xl:px-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <!-- Colonne image à gauche (5/12) -->
            <div class="order-1 lg:order-1 lg:col-span-5">
                <div class="rounded-xl overflow-hidden shadow-xl w-full">
                    <img src="{{ asset('images/about4.jpg') }}" alt="FAQ" class="w-full h-auto lg:max-h-[460px] object-contain object-top">
                </div>
            </div>
            <!-- Colonne accordéon à droite (7/12) -->
            <div class="order-2 lg:order-2 lg:col-span-7">
                <div id="faq-accordion" class="space-y-3">
                    <!-- Item 1 (ouvert par défaut) -->
                    <details open class="group bg-white border border-gray-200 rounded-lg shadow-sm open:shadow-md transition">
                        <summary class="list-none cursor-pointer select-none px-4 sm:px-5 py-3 sm:py-4 flex items-center justify-between gap-4">
                            <span class="font-semibold text-gray-900 text-sm sm:text-base flex-1">
                                <span class="text-gray-500 mr-2">01.</span> Pourquoi les animaux font partie de notre vie ?
                            </span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5 text-gray-500 transition-transform group-open:rotate-180"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.25 8.29a.75.75 0 01-.02-1.08z" clip-rule="evenodd" /></svg>
                        </summary>
                        <div class="px-4 sm:px-5 pb-4 sm:pb-5 text-gray-700 leading-relaxed text-sm">Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</div>
                    </details>

                    <!-- Item 2 -->
                    <details class="group bg-white border border-gray-200 rounded-lg shadow-sm transition">
                        <summary class="list-none cursor-pointer select-none px-4 sm:px-5 py-3 sm:py-4 flex items-center justify-between gap-4">
                            <span class="font-semibold text-gray-900 text-sm sm:text-base flex-1">
                                <span class="text-gray-500 mr-2">02.</span> Comment prenons‑nous soin de nos animaux ?
                            </span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5 text-gray-500 transition-transform group-open:rotate-180"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.25 8.29a.75.75 0 01-.02-1.08z" clip-rule="evenodd" /></svg>
                        </summary>
                        <div class="px-4 sm:px-5 pb-4 sm:pb-5 text-gray-700 leading-relaxed text-sm">Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</div>
                    </details>

                    <!-- Item 3 -->
                    <details class="group bg-white border border-gray-200 rounded-lg shadow-sm transition">
                        <summary class="list-none cursor-pointer select-none px-4 sm:px-5 py-3 sm:py-4 flex items-center justify-between gap-4">
                            <span class="font-semibold text-gray-900 text-sm sm:text-base flex-1">
                                <span class="text-gray-500 mr-2">03.</span> Quel animal choisir et pourquoi ?
                            </span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5 text-gray-500 transition-transform group-open:rotate-180"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.25 8.29a.75.75 0 01-.02-1.08z" clip-rule="evenodd" /></svg>
                        </summary>
                        <div class="px-4 sm:px-5 pb-4 sm:pb-5 text-gray-700 leading-relaxed text-sm">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</div>
                    </details>

                    <!-- Item 4 -->
                    <details class="group bg-white border border-gray-200 rounded-lg shadow-sm transition">
                        <summary class="list-none cursor-pointer select-none px-4 sm:px-5 py-3 sm:py-4 flex items-center justify-between gap-4">
                            <span class="font-semibold text-gray-900 text-sm sm:text-base flex-1">
                                <span class="text-gray-500 mr-2">04.</span> Pourquoi les animaux sont‑ils importants ?
                            </span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5 text-gray-500 transition-transform group-open:rotate-180"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.25 8.29a.75.75 0 01-.02-1.08z" clip-rule="evenodd" /></svg>
                        </summary>
                        <div class="px-4 sm:px-5 pb-4 sm:pb-5 text-gray-700 leading-relaxed text-sm">Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</div>
                    </details>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var root = document.getElementById('faq-accordion');
            if (!root) return;
            var items = root.querySelectorAll('details');
            items.forEach(function(item){
                item.addEventListener('toggle', function(){
                    if (item.open) {
                        items.forEach(function(other){ if (other !== item) other.removeAttribute('open'); });
                    }
                });
            });
        });
    </script>
</section>
<!-- SECTION: FAQ - END -->

<!-- SECTION: Team - START -->
<section id="team" class="py-12 sm:py-16 lg:py-20">
    <div class="container mx-auto px-6 sm:px-8 lg:px-12 xl:px-24">
        <div class="relative mb-8 sm:mb-10">
            <h3 class="text-center text-3xl sm:text-4xl font-extrabold tracking-tight text-gray-900">Rencontrez notre équipe</h3>
            <div class="absolute -top-6 left-1/2 -translate-x-1/2 flex items-center gap-1 text-rose-500">
                <i class="fas fa-paw text-xs opacity-70"></i>
                <i class="fas fa-paw text-sm opacity-80 -translate-y-0.5"></i>
                <i class="fas fa-paw text-base"></i>
            </div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="rounded-xl overflow-hidden shadow-md">
                    <img src="{{ asset('images/team1.jpg') }}" alt="John Doe" class="w-full h-auto object-cover">
                </div>
                <h4 class="mt-3 font-semibold text-gray-900">John Doe</h4>
                <h6 class="text-gray-500">Dresseur d'animaux</h6>
            </div>
            <div class="text-center">
                <div class="rounded-xl overflow-hidden shadow-md">
                    <img src="{{ asset('images/team3.jpg') }}" alt="Martin Ker" class="w-full h-auto object-cover">
                </div>
                <h4 class="mt-3 font-semibold text-gray-900">Martin Ker</h4>
                <h6 class="text-gray-500">Dresseur d'animaux</h6>
            </div>
            <div class="text-center">
                <div class="rounded-xl overflow-hidden shadow-md">
                    <img src="{{ asset('images/team2.jpg') }}" alt="Alexander" class="w-full h-auto object-cover">
                </div>
                <h4 class="mt-3 font-semibold text-gray-900">Alexander</h4>
                <h6 class="text-gray-500">Dresseur d'animaux</h6>
            </div>
            <div class="text-center">
                <div class="rounded-xl overflow-hidden shadow-md">
                    <img src="{{ asset('images/team4.jpg') }}" alt="Elizabeth" class="w-full h-auto object-cover">
                </div>
                <h4 class="mt-3 font-semibold text-gray-900">Elizabeth</h4>
                <h6 class="text-gray-500">Dresseur d'animaux</h6>
            </div>
        </div>
    </div>
</section>
<!-- SECTION: Team - END -->

<!-- SECTION: Testimonials - START -->
<section id="testimonials" class="py-12 sm:py-16 lg:py-20">
    <div class="container mx-auto px-6 sm:px-8 lg:px-12 xl:px-24">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-12 items-center">
            <div>
                <div class="relative mb-4">
                    <h3 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-gray-900">Ce que nos clients pensent de nous</h3>
                    <div class="absolute -top-6 left-0 flex items-center gap-1 text-rose-500">
                        <i class="fas fa-paw text-xs opacity-70"></i>
                        <i class="fas fa-paw text-sm opacity-80 -translate-y-0.5"></i>
                        <i class="fas fa-paw text-base"></i>
                    </div>
                </div>
                <blockquote class="text-gray-700 italic">“Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit beatae laudantium voluptate rem ullam dolore nisi voluptatibus esse quasi, doloribus tempora.”</blockquote>
                <div class="flex items-center gap-3 mt-6">
                    <img src="{{ asset('images/testi1.jpg') }}" alt="Client" class="w-10 h-10 rounded-full object-cover">
                    <div>
                        <div class="font-semibold text-gray-900">John Wilson</div>
                        <div class="text-gray-500 text-sm">Sous-titre ici</div>
                    </div>
                </div>
            </div>
            <div>
                <img src="{{ asset('images/about2.jpg') }}" alt="Témoignage" class="w-full h-auto rounded-xl shadow-xl object-cover">
            </div>
        </div>
    </div>
</section>
<!-- SECTION: Testimonials - END -->

<!-- SECTION: Spacer before footer - START -->
<div class="py-6"></div>
<!-- SECTION: Spacer before footer - END -->
