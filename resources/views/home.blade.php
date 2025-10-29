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
        background: rgba(0, 0, 0, 0.35);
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
        padding-top: 100px;
    }
    
    .hero-content p {
        font-size: 1.125rem;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .hero-content h1 {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.2;
        color: #fff;
        margin-bottom: 2rem;
    }
    
    @media (max-width: 768px) {
        .hero-content h1 {
            font-size: 2.5rem;
        }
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
        width: 48px;
        height: 48px;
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
        left: 2rem;
    }
    
    .banner-nav.right {
        right: 2rem;
    }
    
    .banner-nav.hidden {
        display: none;
    }
    
    @media (max-width: 768px) {
        .banner-nav {
            display: none;
        }
    }
    
    /* Dots navigation */
    .banner-dots {
        position: absolute;
        bottom: 2rem;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        gap: 0.5rem;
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
    
    /* Shape SVG - Courbe en bas */
    .shape {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: auto;
        z-index: 6;
        pointer-events: none;
        line-height: 0;
        margin-bottom: -1px;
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
<!-- Hero Slider Start -->
<div class="banner-wrap">
    <div class="banner-slider">
        <!-- Hero Slide 1 -->
        <div class="banner-slide bg1 active">
            <div class="container mx-auto px-4">
                <div class="hero-content max-w-3xl">
                    <p class="mb-2">L'AMOUR DES ANIMAUX</p>
                    <h1>Faites ressortir le meilleur de votre chien</h1>
                    <div class="cta-btn">
                        <a href="{{ route('about') }}" class="btn btn-style btn-primary">Voir plus</a>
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
                    <p class="mb-2">L'AMOUR DES ANIMAUX</p>
                    <h1>L'endroit où être un animal de compagnie est tout simplement le meilleur</h1>
                    <div class="cta-btn">
                        <a href="{{ route('about') }}" class="btn btn-style btn-primary">Voir plus</a>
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
                    <p class="mb-2">L'AMOUR DES ANIMAUX</p>
                    <h1>Améliorer le monde un animal à la fois.</h1>
                    <div class="cta-btn">
                        <a href="{{ route('about') }}" class="btn btn-style btn-primary">Voir plus</a>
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
                    <p class="mb-2">L'AMOUR DES ANIMAUX</p>
                    <h1>Nous prendrons soin de vos animaux</h1>
                    <div class="cta-btn">
                        <a href="{{ route('about') }}" class="btn btn-style btn-primary">Voir plus</a>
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
    
    <!-- Shape SVG - Courbe en bas -->
    <div class="shape">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 280" preserveAspectRatio="none">
            <path fill="#fff" fill-opacity="1" d="M0,160L48,181.3C96,203,192,245,288,261.3C384,277,480,267,576,234.7C672,203,768,149,864,117.3C960,85,1056,75,1152,90.7C1248,107,1344,149,1392,170.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                <animate attributeName="d" dur="20000ms" repeatCount="indefinite"
                    values="M0,160L48,181.3C96,203,192,245,288,261.3C384,277,480,267,576,234.7C672,203,768,149,864,117.3C960,85,1056,75,1152,90.7C1248,107,1344,149,1392,170.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z; M0,160L48,181.3C96,203,192,245,288,234.7C384,224,480,160,576,133.3C672,107,768,117,864,138.7C960,160,1056,192,1152,197.3C1248,203,1344,181,1392,170.7L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z; M0,64L48,74.7C96,85,192,107,288,133.3C384,160,480,192,576,170.7C672,149,768,75,864,80C960,85,1056,171,1152,181.3C1248,192,1344,128,1392,96L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z; M0,160L48,181.3C96,203,192,245,288,261.3C384,277,480,267,576,234.7C672,203,768,149,864,117.3C960,85,1056,75,1152,90.7C1248,107,1344,149,1392,170.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z;" />
            </path>
        </svg>
    </div>
</div>
<!-- Hero Slider End -->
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
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === currentIndex);
        });
        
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
        autoTimer = setInterval(nextSlide, 5000);
    };

    const stopAuto = () => {
        clearInterval(autoTimer);
    };

    const restartAuto = () => {
        stopAuto();
        startAuto();
    };

    // Pause on hover
    const slider = document.querySelector('.banner-slider');
    slider?.addEventListener('mouseenter', stopAuto);
    slider?.addEventListener('mouseleave', startAuto);

    updateSlide();
    startAuto();
    
    // Mobile menu toggle
    const navbarToggle = document.getElementById('navbar-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (navbarToggle && mobileMenu) {
        navbarToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }
    
    // Mobile dropdown toggle
    const mobileDropdownBtn = document.querySelector('#mobile-menu button');
    const mobileDropdown = document.getElementById('mobile-dropdown');
    
    if (mobileDropdownBtn && mobileDropdown) {
        mobileDropdownBtn.addEventListener('click', () => {
            mobileDropdown.classList.toggle('hidden');
        });
    }
});
</script>
@endpush
