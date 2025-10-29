@extends('layouts.app')

@section('title', 'Accueil - Puppy Care')

@push('styles')
<style>
    /* Hero Slider Styles */
    .banner-wrap {
        position: relative;
        overflow: visible;
    }
    
    .banner-slider {
        position: relative;
        min-height: 100vh;
        width: 100%;
        overflow: hidden;
        height: 100vh;
    }
    
    .banner-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        min-height: 100vh;
        height: 100vh;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        opacity: 0;
        visibility: hidden;
        transition: opacity 1s ease-in-out, visibility 1s ease-in-out;
        z-index: 1;
    }
    
    /* Augmenter la taille du hero */
    @media (min-width: 768px) {
        .banner-slider,
        .banner-slide {
            min-height: 110vh;
            height: 110vh;
        }
    }
    
    @media (min-width: 1024px) {
        .banner-slider,
        .banner-slide {
            min-height: 105vh;
            height: 105vh;
        }
    }
    
    /* Responsive Hero Height */
    @media (max-width: 640px) {
        .banner-slider,
        .banner-slide {
            min-height: 50vh;
            height: 50vh;
        }
    }
    
    @media (max-height: 600px) {
        .banner-slider,
        .banner-slide {
            min-height: 50vh;
            height: 50vh;
        }
    }
    
    .banner-slide.active {
        opacity: 1;
        visibility: visible;
        z-index: 2;
    }
    
    .banner-slide.bg1 {
        background-image: url('{{ asset('images/b1.jpg') }}');
    }
    
    .banner-slide.bg2 {
        background-image: url('{{ asset('images/b2.jpg') }}');
    }
    
    .banner-slide.bg3 {
        background-image: url('{{ asset('images/b3.jpg') }}');
    }
    
    .banner-slide.bg4 {
        background-image: url('{{ asset('images/b4.jpg') }}');
    }
    
    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.45);
        z-index: 3;
        pointer-events: none;
    }
    
    .hero-content {
        position: relative;
        z-index: 4;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        text-align: left;
        padding-top: 220px;
        padding-bottom: 2rem;
        padding-left: 1.5rem;
        max-width: 600px;
        width: 100%;
        margin-left: 0;
    }
    
    @media (min-width: 768px) {
        .hero-content {
            padding-left: 1.5rem;
        }
    }
    
    @media (min-width: 1024px) {
        .hero-content {
            padding-left: 6rem;
            max-width: 650px;
        }
    }
    
    @media (min-width: 1280px) {
        .hero-content {
            padding-left: 7rem;
            max-width: 700px;
        }
    }
    
    
    
    /* Responsive Typography - Tailles réduites */
    @media (min-width: 640px) {
        .hero-content {
            padding-top: 240px;
        }
    }
    
    @media (min-width: 768px) {
        .hero-content {
            padding-top: 260px;
        }
    }
    
    @media (min-width: 1024px) {
        .hero-content {
            padding-top: 280px;
        }
    }
    
    @media (min-width: 1280px) {
        .hero-content {
            padding-top: 300px;
        }
    }
    
    @media (max-width: 640px) {
        .hero-content {
            padding-top: 100px;
            padding-left: 4rem;
        }
    }
    
    /* Animations du HTML original */
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes flipInX {
        from {
            opacity: 0;
            transform: perspective(400px) rotateX(90deg);
        }
        to {
            opacity: 1;
            transform: perspective(400px) rotateX(0deg);
        }
    }
    
    /* Classes d'animation */
    .hero-content [data-animation] {
        opacity: 0;
    }
    
    .banner-slide.active .hero-content [data-animation="fadeInDown"] {
        animation: fadeInDown 0.8s ease-out forwards;
    }
    
    .banner-slide.active .hero-content [data-animation="fadeInUp"] {
        animation: fadeInUp 0.8s ease-out forwards;
    }
    
    .banner-slide.active .hero-content [data-animation="flipInX"] {
        animation: flipInX 0.8s ease-out forwards;
    }
    
    /* Délais pour les animations */
    .banner-slide.active .hero-content [data-delay="0.8s"] {
        animation-delay: 0.8s;
    }
    
    .banner-slide.active .hero-content [data-delay="1s"] {
        animation-delay: 1s;
    }
    
    .btn-style {
        padding: 0.75rem 2rem;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-block;
    }
    
    .btn-primary {
        background-color: #ef4444;
        color: white;
    }
    
    .btn-primary:hover {
        background-color: #dc2626;
        transform: translateY(-2px);
    }
    
    /* Navigation arrows */
    .banner-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 10;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #ef4444;
        color: white;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .banner-nav:hover {
        background-color: #dc2626;
    }
    
    .banner-nav.left {
        left: 1rem;
    }
    
    .banner-nav.right {
        right: 1rem;
    }
    
    @media (min-width: 768px) {
        .banner-nav {
            width: 48px;
            height: 48px;
        }
        .banner-nav.left {
            left: 2rem;
        }
        .banner-nav.right {
            right: 2rem;
        }
    }
    
    @media (min-width: 1024px) {
        .banner-nav.left {
            left: 4rem;
        }
        .banner-nav.right {
            right: 4rem;
        }
    }
    
    @media (min-width: 1280px) {
        .banner-nav.left {
            left: 5rem;
        }
        .banner-nav.right {
            right: 5rem;
        }
    }
    
    @media (max-width: 768px) {
        .banner-nav {
            display: flex !important;
            width: 40px;
            height: 40px;
        }
    }
    
    /* Dots navigation */
    .banner-dots {
        position: absolute;
        bottom: 1rem;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        gap: 0.5rem;
    }
    
    @media (min-width: 768px) {
        .banner-dots {
            bottom: 2rem;
        }
    }
    
    .banner-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        padding: 0;
    }
    
    .banner-dot.active {
        background: #fff;
        width: 30px;
        border-radius: 5px;
    }
    
    /* Shape SVG - Courbe en bas fixe */
    .shape {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: auto;
        z-index: 3;
        pointer-events: none;
        line-height: 0;
        margin-bottom: 0;
    }
    
    .shape svg {
        display: block;
        width: 100%;
        height: auto;
        vertical-align: bottom;
        margin: 0;
        padding: 0;
    }
    
    .shape svg path {
        fill: #fff;
        fill-opacity: 1;
    }
</style>
@endpush

@section('content')
<!-- SECTION: Hero Slider - START -->
<!-- Hero Slider Start -->
    <div class="banner-wrap">
        <div class="banner-slider">
        <!-- Hero Slide 1 -->
        <div class="banner-slide bg1 active">
                <div class="container mx-auto px-4">
                <div class="hero-content">
                    <p data-animation="fadeInDown" class="mb-2 text-white/90 uppercase tracking-widest text-[9px] sm:text-[11px] md:text-xs lg:text-sm">L'AMOUR DES ANIMAUX</p>
                    <h1 data-animation="flipInX" data-delay="0.8s" class="text-white font-extrabold leading-tight text-lg sm:text-xl md:text-2xl lg:text-3xl xl:text-4xl mb-4 sm:mb-6">Faites ressortir le meilleur de votre chien</h1>
                    <div class="cta-btn" data-animation="fadeInUp" data-delay="1s">
                        <a href="{{ route('about') }}" class="inline-block px-6 py-3 rounded-full font-semibold bg-red-500 text-white hover:bg-red-600 transition transform hover:-translate-y-0.5">Voir plus</a>
                        </div>
                    </div>
                </div>
                <div class="hero-overlay"></div>
        </div>
        <!-- Hero Slide End -->
        
        <!-- Hero Slide 2 -->
        <div class="banner-slide bg2">
        <div class="container mx-auto px-4">
                <div class="hero-content max-w-3xl">
                    <p data-animation="fadeInDown" class="mb-2 text-white/90 uppercase tracking-widest text-[9px] sm:text-[11px] md:text-xs lg:text-sm">L'AMOUR DES ANIMAUX</p>
                    <h1 data-animation="fadeInDown" data-delay="0.8s" class="text-white font-extrabold leading-tight text-lg sm:text-xl md:text-2xl lg:text-3xl xl:text-4xl mb-4 sm:mb-6">L'endroit où être un animal de compagnie est tout simplement le meilleur</h1>
                    <div class="cta-btn" data-animation="fadeInDown" data-delay="1s">
                        <a href="{{ route('about') }}" class="inline-block px-6 py-3 rounded-full font-semibold bg-red-500 text-white hover:bg-red-600 transition transform hover:-translate-y-0.5">Voir plus</a>
                    </div>
                </div>
            </div>
            <div class="hero-overlay"></div>
        </div>
        <!-- Hero Slide End -->

        <!-- Hero Slide 3 -->
        <div class="banner-slide bg3">
        <div class="container mx-auto px-4">
                <div class="hero-content max-w-3xl">
                    <p data-animation="fadeInUp" class="mb-2 text-white/90 uppercase tracking-widest text-[9px] sm:text-[11px] md:text-xs lg:text-sm">L'AMOUR DES ANIMAUX</p>
                    <h1 data-animation="fadeInUp" data-delay="0.8s" class="text-white font-extrabold leading-tight text-lg sm:text-xl md:text-2xl lg:text-3xl xl:text-4xl mb-4 sm:mb-6">Améliorer le monde un animal à la fois.</h1>
                    <div class="cta-btn" data-animation="fadeInDown" data-delay="1s">
                        <a href="{{ route('about') }}" class="inline-block px-6 py-3 rounded-full font-semibold bg-red-500 text-white hover:bg-red-600 transition transform hover:-translate-y-0.5">Voir plus</a>
                    </div>
                </div>
            </div>
            <div class="hero-overlay"></div>
        </div>
        <!-- Hero Slide End -->

        <!-- Hero Slide 4 -->
        <div class="banner-slide bg4">
        <div class="container mx-auto px-4">
                <div class="hero-content max-w-3xl">
                    <p data-animation="fadeInDown" class="mb-2 text-white/90 uppercase tracking-widest text-[9px] sm:text-[11px] md:text-xs lg:text-sm">L'AMOUR DES ANIMAUX</p>
                    <h1 data-animation="flipInX" data-delay="0.8s" class="text-white font-extrabold leading-tight text-lg sm:text-xl md:text-2xl lg:text-3xl xl:text-4xl mb-4 sm:mb-6">Nous prendrons soin de vos animaux</h1>
                    <div class="cta-btn" data-animation="fadeInUp" data-delay="1s">
                        <a href="{{ route('about') }}" class="inline-block px-6 py-3 rounded-full font-semibold bg-red-500 text-white hover:bg-red-600 transition transform hover:-translate-y-0.5">Voir plus</a>
                    </div>
                </div>
            </div>
            <div class="hero-overlay"></div>
        </div>
        <!-- Hero Slide End -->
            </div>
            
    <!-- Navigation Arrows -->
    <button class="banner-nav left hidden lg:flex" id="bannerPrev">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="banner-nav right hidden lg:flex" id="bannerNext">
        <i class="fas fa-chevron-right"></i>
    </button>
    
    <!-- Dots Navigation -->
    <div class="banner-dots" id="bannerDots"></div>
    
    <!-- Shape SVG - Courbe en bas fixe -->
    <div class="shape">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 280" preserveAspectRatio="none">
            <path fill="#fff" fill-opacity="1" d="M0,160L48,181.3C96,203,192,245,288,261.3C384,277,480,267,576,234.7C672,203,768,149,864,117.3C960,85,1056,75,1152,90.7C1248,107,1344,149,1392,170.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
                </div>
<!-- Hero Slider End -->

<!-- SECTION: Hero Slider - END -->
 

    <!-- SECTION: About - START -->
    <section id="about" class="py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-4">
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

            // Create dots
            slides.forEach((_, i) => {
                const dot = document.createElement('button');
                dot.className = 'banner-dot';
                dot.setAttribute('aria-label', `Aller à la diapositive ${i+1}`);
        dot.addEventListener('click', () => goToSlide(i));
                dotsContainer.appendChild(dot);
    });

    const updateSlide = () => {
        // Réinitialiser toutes les animations
        slides.forEach((slide) => {
            slide.classList.remove('active');
            const animatedElements = slide.querySelectorAll('[data-animation]');
            animatedElements.forEach(el => {
                el.style.animation = 'none';
                el.offsetHeight; // Force reflow
                el.style.animation = null;
            });
        });
        
        // Activer le slide courant
        const currentSlide = slides[currentIndex];
        currentSlide.classList.add('active');
        
        // Réinitialiser les animations pour qu'elles se relancent
        setTimeout(() => {
            const animatedElements = currentSlide.querySelectorAll('[data-animation]');
            animatedElements.forEach(el => {
                el.style.animation = 'none';
                el.offsetHeight; // Force reflow
                el.style.animation = null;
            });
        }, 50);
        
                const dots = dotsContainer.querySelectorAll('.banner-dot');
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === currentIndex);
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

    // Mobile menu is handled globally in the layout script
        });
    </script>
    @endpush
