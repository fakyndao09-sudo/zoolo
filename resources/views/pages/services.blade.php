@extends('layouts.app')

@section('title', 'Nos Services - Puppy Care')

@push('styles')
<style>
    .service-hero {
        background: linear-gradient(rgba(79, 70, 229, 0.9), rgba(79, 70, 229, 0.9)), url('https://images.unsplash.com/photo-1543466835-00a7907e9de1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
    
    .service-card {
        transition: all 0.3s ease;
    }
    
    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .pricing-card {
        transition: all 0.3s ease;
    }
    
    .pricing-card.popular {
        transform: scale(1.05);
        border: 2px solid #4f46e5;
        position: relative;
        z-index: 10;
    }
    
    .pricing-card.popular::before {
        content: 'Populaire';
        position: absolute;
        top: -12px;
        right: 20px;
        background: #4f46e5;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .feature-list li {
        margin-bottom: 0.75rem;
        position: relative;
        padding-left: 1.75rem;
    }
    
    .feature-list li::before {
        content: '✓';
        position: absolute;
        left: 0;
        color: #10b981;
        font-weight: bold;
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<div class="relative service-hero text-white py-24">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Nos Services</h1>
        <p class="text-xl md:text-2xl max-w-3xl mx-auto">Découvrez notre gamme complète de services pour le bien-être de votre animal</p>
    </div>
    <div class="absolute bottom-0 left-0 right-0">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 280">
            <path fill="#ffffff" fill-opacity="1" d="M0,160L48,170.7C96,181,192,203,288,197.3C384,192,480,160,576,149.3C672,139,768,149,864,165.3C960,181,1056,203,1152,197.3C1248,192,1344,160,1392,144L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</div>

<!-- Services Grid -->

@endsection

@push('scripts')
<script>
    // FAQ Accordion
    document.addEventListener('DOMContentLoaded', function() {
        const faqQuestions = document.querySelectorAll('.faq-question');
        
        faqQuestions.forEach(question => {
            question.addEventListener('click', () => {
                const answer = question.nextElementSibling;
                const icon = question.querySelector('i');
                
                // Toggle answer visibility
                answer.classList.toggle('hidden');
                
                // Rotate icon
                icon.classList.toggle('transform');
                icon.classList.toggle('rotate-180');
                
                // Close other open answers
                faqQuestions.forEach(q => {
                    if (q !== question) {
                        q.nextElementSibling.classList.add('hidden');
                        const otherIcon = q.querySelector('i');
                        otherIcon.classList.remove('rotate-180');
                    }
                });
            });
        });
        
        // Add animation to service cards on scroll
        const animateOnScroll = () => {
            const elements = document.querySelectorAll('.service-card, .pricing-card');
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                if (elementTop < windowHeight - 100) {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }
            });
        };

        // Initial animation
        window.addEventListener('scroll', animateOnScroll);
        animateOnScroll();
    });
</script>
@endpush