@extends('layouts.app')

@section('title', 'Contact - Puppy Care')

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
            <h4 class="inner-text-title font-weight-bold pt-sm-5 pt-4">Contactez-nous</h4>
            <ul class="breadcrumbs-custom-path">
                <li><a href="{{ url('/') }}">Accueil</a></li>
                <li class="active"><i class="fas fa-angle-right mx-2"></i>Contact</li>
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

<!-- Contact Info Section -->
