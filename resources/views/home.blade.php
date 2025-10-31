@extends('layouts.app')
<?php 
    $titleHelp = "Comment pouvons‑nous vous aider efficacement"; 
    $titleAbout = "Nous les rendrons vraiment heureux";
    $titleFaq = "Nous travaillons pour la communauté";
    $titleStat = "Nos activités et notre expérience";
    $titleBlog = "Derniers articles du blog";
    $titleTestimonial = "Ce que nos clients pensent de nous";
    
?>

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
        @include('partials.home.section_help', array('titleHelp'=>$titleHelp))
    <!-- SECTION: Aide - END -->

    <!-- SECTION: About - START -->
        @include('partials.home.section_about', array('titleAbout'=>$titleAbout))
    <!-- SECTION: About - END -->
    
    <!-- SECTION: FAQ - START -->
        @include('partials.home.section_faq', array('titleFaq'=>$titleFaq))
    <!-- SECTION: FAQ - END -->

    <!-- SECTION: Services Grid - START -->
        @include('partials.home.section_services')
    <!-- SECTION: Services Grid - END -->


     <!-- SECTION: Stats - START -->
        @include('partials.home.section_stats', array('titleStat'=>$titleStat)), 

      <!-- SECTION: Stats - END -->

    <!-- SECTION: Blog - START -->
        @include('partials.home.section_blog', array('titleBlog'=>$titleBlog))
    <!-- SECTION: Blog - END -->

    <!-- SECTION: Témoignages - START -->
        @include('partials.home.section_testimonials', array('titleTestimonial'=>$titleTestimonial))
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
    const statsSection = document.getElementById('stats');
    const counters = Array.from(document.querySelectorAll('[data-count-to]'));
    function animateCount(el, to, duration) {
        const start = 0;
        const startTime = performance.now();
        const d = duration || 1500;
        function tick(now) {
            const p = Math.min((now - startTime) / d, 1);
            const value = Math.floor(start + (to - start) * p);
            el.textContent = value.toString();
            if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    }
    if (statsSection && counters.length) {
        const once = { once: true };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    counters.forEach((el) => {
                        const to = parseInt(el.getAttribute('data-count-to') || '0', 10);
                        animateCount(el, to, 1500);
                    });
                    observer.unobserve(statsSection);
                }
            });
        }, { threshold: 0.2 });
        observer.observe(statsSection, once);
    }
        });
    </script>
    @endpush
