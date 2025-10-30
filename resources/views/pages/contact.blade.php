@extends('layouts.app')

@section('title', 'Contact - Puppy Care')

@push('styles')
@endpush

@section('content')
<!-- Inner Banner Hero Section -->
<section class="relative flex items-center min-h-[70vh] pt-20 pb-40 sm:min-h-[50vh] sm:pt-16 sm:pb-20 md:min-h-[65vh] md:pt-24 md:pb-36 lg:min-h-[70vh] lg:pt-28 lg:pb-40 bg-top bg-no-repeat bg-cover" style="background-image: url('{{ asset('images/inner-banner.jpg') }}')">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative z-10 w-full py-10 sm:py-12">
        <div class="container mx-auto px-4 pt-4 pb-4 sm:pb-6">
            <h4 class="text-white font-extrabold leading-tight text-3xl sm:text-4xl md:text-5xl lg:text-6xl mb-3 sm:mb-4">Contactez-nous</h4>
            <ul class="flex items-center flex-wrap gap-2 text-white text-sm sm:text-base">
                <li><a href="{{ url('/') }}" class="hover:text-white/80">Accueil</a></li>
                <li class="flex items-center"><i class="fas fa-angle-right mx-2 text-white/70"></i><span class="text-white/90">Contact</span></li>
            </ul>
        </div>
    </div>
    <!-- Shape SVG - Courbe fixe en bas -->
    <div class="absolute bottom-0 left-0 w-full z-0 pointer-events-none leading-[0]">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 280" preserveAspectRatio="none" class="w-full h-auto block">
            <path fill="#ffffff" fill-opacity="1" d="M0,160L48,181.3C96,203,192,245,288,261.3C384,277,480,267,576,234.7C672,203,768,149,864,117.3C960,85,1056,75,1152,90.7C1248,107,1344,149,1392,170.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</section>

<!-- Contact Info Section -->
