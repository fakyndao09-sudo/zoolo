@extends('layouts.app')

@section('title', 'Nos Services - Puppy Care')

@push('styles')
@endpush

@section('content')
<!-- Inner Banner Hero Section -->
<section class="relative flex items-center min-h-[70vh] pt-20 pb-40 sm:min-h-[50vh] sm:pt-16 sm:pb-20 md:min-h-[65vh] md:pt-24 md:pb-36 lg:min-h-[70vh] lg:pt-28 lg:pb-40 bg-top bg-no-repeat bg-cover" style="background-image: url('{{ asset('images/inner-banner.jpg') }}')">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative z-10 w-full py-10 sm:py-12">
        <div class="container mx-auto px-4 pt-4 pb-4 sm:pb-6">
            <h4 class="text-white font-extrabold leading-tight text-3xl sm:text-4xl md:text-5xl lg:text-6xl mb-3 sm:mb-4">Services</h4>
            <ul class="flex items-center flex-wrap gap-2 text-white text-sm sm:text-base">
                <li><a href="{{ url('/') }}" class="hover:text-white/80">Accueil</a></li>
                <li class="flex items-center"><i class="fas fa-angle-right mx-2 text-white/70"></i><span class="text-white/90">Services</span></li>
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

<!-- Services Grid -->
<section id="why-us" class="py-12 sm:py-16 lg:py-20">
    <div class="container mx-auto px-8 sm:px-12 lg:px-16 xl:px-24">
        <div class="relative pt-8 mb-8 sm:mb-10">
            <h3 class="text-center text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900">Pourquoi nous choisir</h3>
            <!-- Pattes décoratives, centrées et en diagonale -->
            <div class="absolute -top-8 left-1/2 -translate-x-1/2 w-28 h-14 text-rose-500 pointer-events-none">
                <i class="fas fa-paw absolute left-0 bottom-0 text-xl"></i>
                <i class="fas fa-paw absolute left-6 bottom-2 text-lg -rotate-12 opacity-80"></i>
                <i class="fas fa-paw absolute left-12 top-0 text-base rotate-6 opacity-70"></i>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Item 1 -->
            <div class="service-card rounded-2xl bg-white p-7 sm:p-8 border border-gray-200 ring-1 ring-black/5 shadow-lg hover:shadow-2xl hover:ring-black/10 transition transform hover:-translate-y-1">
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-gradient-to-b from-rose-100 to-white flex items-center justify-center mb-4 shadow-inner">
                    <i class="fas fa-shopping-bag text-rose-500 text-xl sm:text-2xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2"><a href="{{ route('about') }}" class="hover:text-red-500">Nutritionniste pour animaux</a></h4>
                <p class="text-gray-600">Amus a ligula quam tesque et libero ut justo, ultrices in. Ut eu leo non. Duis sed et dolor amet.</p>
            </div>

            <!-- Item 2 -->
            <div class="service-card rounded-2xl bg-white p-7 sm:p-8 border border-gray-200 ring-1 ring-black/5 shadow-lg hover:shadow-2xl hover:ring-black/10 transition transform hover:-translate-y-1">
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-gradient-to-b from-green-100 to-white flex items-center justify-center mb-4 shadow-inner">
                    <i class="fas fa-bone text-green-500 text-xl sm:text-2xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2"><a href="{{ route('about') }}" class="hover:text-red-500">Qualité & sécurité</a></h4>
                <p class="text-gray-600">Amus a ligula quam tesque et libero ut justo, ultrices in. Ut eu leo non. Duis sed dolor et amet.</p>
            </div>

            <!-- Item 3 -->
            <div class="service-card rounded-2xl bg-white p-7 sm:p-8 border border-gray-200 ring-1 ring-black/5 shadow-lg hover:shadow-2xl hover:ring-black/10 transition transform hover:-translate-y-1">
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-gradient-to-b from-indigo-100 to-white flex items-center justify-center mb-4 shadow-inner">
                    <i class="fas fa-stethoscope text-indigo-500 text-xl sm:text-2xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2"><a href="{{ route('about') }}" class="hover:text-red-500">Santé & bien‑être</a></h4>
                <p class="text-gray-600">Amus a ligula quam tesque et libero ut justo, ultrices in. Ut eu leo non. Duis sed dolor et amet.</p>
            </div>

            <!-- Item 4 -->
            <div class="service-card rounded-2xl bg-white p-7 sm:p-8 border border-gray-200 ring-1 ring-black/5 shadow-lg hover:shadow-2xl hover:ring-black/10 transition transform hover:-translate-y-1">
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-gradient-to-b from-amber-100 to-white flex items-center justify-center mb-4 shadow-inner">
                    <i class="fas fa-shopping-bag text-amber-500 text-xl sm:text-2xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2"><a href="{{ route('about') }}" class="hover:text-red-500">Farine de poisson océanique</a></h4>
                <p class="text-gray-600">Amus a ligula quam tesque et libero ut justo, ultrices in. Ut eu leo non. Duis sed et dolor et amet.</p>
            </div>

            <!-- Item 5 -->
            <div class="service-card rounded-2xl bg-white p-7 sm:p-8 border border-gray-200 ring-1 ring-black/5 shadow-lg hover:shadow-2xl hover:ring-black/10 transition transform hover:-translate-y-1">
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-gradient-to-b from-cyan-100 to-white flex items-center justify-center mb-4 shadow-inner">
                    <i class="fas fa-paw text-cyan-500 text-xl sm:text-2xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2"><a href="{{ route('about') }}" class="hover:text-red-500">Aliments pour animaux</a></h4>
                <p class="text-gray-600">Amus a ligula quam tesque et libero ut justo, ultrices in. Ut eu leo non. Duis sed dolor et amet.</p>
            </div>

            <!-- Item 6 -->
            <div class="service-card rounded-2xl bg-white p-7 sm:p-8 border border-gray-200 ring-1 ring-black/5 shadow-lg hover:shadow-2xl hover:ring-black/10 transition transform hover:-translate-y-1">
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-gradient-to-b from-fuchsia-100 to-white flex items-center justify-center mb-4 shadow-inner">
                    <i class="fas fa-dog text-fuchsia-500 text-xl sm:text-2xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 mb-2"><a href="{{ route('about') }}" class="hover:text-red-500">Dressage canin</a></h4>
                <p class="text-gray-600">Amus a ligula quam tesque et libero ut justo, ultrices in. Ut eu leo non. Duis sed dolor et amet.</p>
            </div>
        </div>
    </div>
    </section>

    <!-- About Block 1 -->
    <section id="about-block" class="py-12 sm:py-16 lg:py-20 bg-gray-50">
        <div class="container mx-auto px-8 sm:px-12 lg:px-16 xl:px-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                <div class="order-last lg:order-first">
                    <div class="rounded-xl overflow-hidden shadow-xl">
                        <img src="{{ asset('images/about5.jpg') }}" alt="Présentation" class="w-full h-auto object-cover">
                    </div>
                </div>

                <div class="order-first lg:order-last lg:pl-6">
                    <div class="relative pt-8 mb-4">
                        <h3 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900">Nous les rendrons vraiment heureux</h3>
                        <div class="absolute -top-8 left-0 w-28 h-14 text-rose-500 pointer-events-none">
                            <i class="fas fa-paw absolute left-0 bottom-0 text-xl"></i>
                            <i class="fas fa-paw absolute left-6 bottom-2 text-lg -rotate-12 opacity-80"></i>
                            <i class="fas fa-paw absolute left-12 top-0 text-base rotate-6 opacity-70"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 leading-relaxed">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p>
                    <ul class="mt-4 space-y-2">
                        <li class="flex items-center gap-3 text-gray-800"><i class="fas fa-check-circle text-green-500"></i><span>Toiletteur certifié</span></li>
                        <li class="flex items-center gap-3 text-gray-800"><i class="fas fa-check-circle text-green-500"></i><span>20 ans d'expérience</span></li>
                        <li class="flex items-center gap-3 text-gray-800"><i class="fas fa-check-circle text-green-500"></i><span>Amoureux des animaux</span></li>
                    </ul>
                    <a href="{{ route('about') }}" class="inline-block mt-6 px-6 py-3 rounded-full font-semibold bg-red-500 text-white hover:bg-red-600 transition">En savoir plus</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="pt-8 pb-12 sm:pt-10 sm:pb-16 lg:pt-12 lg:pb-20 bg-gray-50">
        <div class="container mx-auto px-8 sm:px-12 lg:px-16 xl:px-24">
            <div class="relative pt-8 mb-8 sm:mb-10">
                <h3 class="text-center text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900">Les meilleures offres</h3>
                <div class="absolute -top-8 left-1/2 -translate-x-1/2 w-28 h-14 text-rose-500 pointer-events-none">
                    <i class="fas fa-paw absolute left-0 bottom-0 text-xl"></i>
                    <i class="fas fa-paw absolute left-6 bottom-2 text-lg -rotate-12 opacity-80"></i>
                    <i class="fas fa-paw absolute left-12 top-0 text-base rotate-6 opacity-70"></i>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 justify-items-stretch mt-12 sm:mt-14 lg:mt-16">
                <!-- Card 1 -->
                <div class="pricing-card rounded-xl bg-white border border-gray-200 ring-1 ring-black/5 shadow-lg hover:shadow-2xl hover:ring-black/10 transition transform hover:-translate-y-1">
                    <div class="p-6">
                        <h4 class="text-center font-semibold tracking-wide text-gray-800 mb-3 uppercase">Séance régulière</h4>
                        <div class="text-center text-3xl font-extrabold text-gray-900">Gratuit</div>
                        <ul class="mt-4 mb-4 space-y-2 text-gray-700">
                            <li><span class="fa fa-check text-green-500 mr-2"></span>Douche pour animaux</li>
                            <li><span class="fa fa-check text-green-500 mr-2"></span>Toilettage</li>
                            <li class="opacity-60"><span class="fa fa-check text-green-500 mr-2"></span>Coupe des poils et ongles</li>
                            <li class="opacity-60"><span class="fa fa-check text-green-500 mr-2"></span>Brossage & séchage</li>
                            <li class="opacity-60"><span class="fa fa-check text-green-500 mr-2"></span>Parc & jeux</li>
                        </ul>
                        <div class="text-center">
                            <a href="{{ route('contact') }}" class="inline-block px-6 py-2 rounded-full bg-red-500 text-white font-semibold hover:bg-red-600 transition">Commander maintenant</a>
                        </div>
                    </div>
                </div>

                <!-- Card 2 (active) -->
                <div class="pricing-card rounded-xl bg-white border border-gray-200 ring-1 ring-black/5 shadow-lg hover:shadow-2xl hover:ring-black/10 transition transform hover:-translate-y-1 ring-2 ring-red-500">
                    <div class="p-6">
                        <h4 class="text-center font-semibold tracking-wide text-gray-800 mb-3 uppercase">Séance exclusive</h4>
                        <div class="text-center text-3xl font-extrabold text-gray-900"><span class="align-top text-base mr-0.5">$</span>59</div>
                        <ul class="mt-4 mb-4 space-y-2 text-gray-700">
                            <li><span class="fa fa-check text-green-500 mr-2"></span>Douche pour animaux</li>
                            <li><span class="fa fa-check text-green-500 mr-2"></span>Toilettage</li>
                            <li><span class="fa fa-check text-green-500 mr-2"></span>Coupe des poils et ongles</li>
                            <li class="opacity-60"><span class="fa fa-check text-green-500 mr-2"></span>Brossage & séchage</li>
                            <li class="opacity-60"><span class="fa fa-check text-green-500 mr-2"></span>Parc & jeux</li>
                        </ul>
                        <div class="text-center">
                            <a href="{{ route('contact') }}" class="inline-block px-6 py-2 rounded-full bg-red-500 text-white font-semibold hover:bg-red-600 transition">Commander maintenant</a>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="pricing-card rounded-xl bg-white shadow-sm">
                    <div class="p-6">
                        <h4 class="text-center font-semibold tracking-wide text-gray-800 mb-3 uppercase">Séance premium</h4>
                        <div class="text-center text-3xl font-extrabold text-gray-900"><span class="align-top text-base mr-0.5">$</span>99</div>
                        <ul class="mt-4 mb-4 space-y-2 text-gray-700">
                            <li><span class="fa fa-check text-green-500 mr-2"></span>Douche pour animaux</li>
                            <li><span class="fa fa-check text-green-500 mr-2"></span>Toilettage</li>
                            <li><span class="fa fa-check text-green-500 mr-2"></span>Coupe des poils et ongles</li>
                            <li><span class="fa fa-check text-green-500 mr-2"></span>Brossage & séchage</li>
                            <li><span class="fa fa-check text-green-500 mr-2"></span>Parc & jeux</li>
                        </ul>
                        <div class="text-center">
                            <a href="{{ route('contact') }}" class="inline-block px-6 py-2 rounded-full bg-red-500 text-white font-semibold hover:bg-red-600 transition">Commander maintenant</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Extra spacer before footer -->
    <div class="h-12 sm:h-16 lg:h-20"></div>
    <!-- Spacer before footer -->
    <div class="h-10 sm:h-12 lg:h-16"></div>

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