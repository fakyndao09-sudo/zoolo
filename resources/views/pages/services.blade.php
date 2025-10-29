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
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Nos Services Complets</h2>
            <div class="w-20 h-1 bg-indigo-600 mx-auto"></div>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Nous offrons une gamme complète de services pour répondre à tous les besoins de votre animal de compagnie.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div class="service-card bg-white rounded-lg overflow-hidden shadow-md">
                <div class="h-48 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1505623776325-303f891214f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');"></div>
                <div class="p-6">
                    <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-home text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Garde à domicile</h3>
                    <p class="text-gray-600 mb-4">Gardez votre animal dans un environnement familier pendant votre absence. Nos gardiens expérimentés s'occupent de tout.</p>
                    <ul class="feature-list text-gray-600 text-sm mb-6">
                        <li>Visites quotidiennes</li>
                        <li>Nourriture et eau fraîche</li>
                        <li>Jeux et affection</li>
                        <li>Médicaments si nécessaire</li>
                    </ul>
                    <a href="#garde" class="text-indigo-600 font-medium hover:text-indigo-800 transition">En savoir plus →</a>
                </div>
            </div>
            
            <!-- Service 2 -->
            <div class="service-card bg-white rounded-lg overflow-hidden shadow-md">
                <div class="h-48 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1516734212186-967cc9369e5b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');"></div>
                <div class="p-6">
                    <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-cut text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Toilettage</h3>
                    <p class="text-gray-600 mb-4">Des soins de beauté professionnels pour que votre animal brille de mille feux et reste en parfaite santé.</p>
                    <ul class="feature-list text-gray-600 text-sm mb-6">
                        <li>Bain et séchage</li>
                        <li>Tonte et épilation</li>
                        <li>Coupe des griffes</li>
                        <li>Nettoyage des oreilles</li>
                    </ul>
                    <a href="#toilettage" class="text-indigo-600 font-medium hover:text-indigo-800 transition">En savoir plus →</a>
                </div>
            </div>
            
            <!-- Service 3 -->
            <div class="service-card bg-white rounded-lg overflow-hidden shadow-md">
                <div class="h-48 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1530281700549-e82e7bf110d6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');"></div>
                <div class="p-6">
                    <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-bone text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Promenades</h3>
                    <p class="text-gray-600 mb-4">Des promenades régulières pour le bonheur et la santé de votre animal, adaptées à ses besoins spécifiques.</p>
                    <ul class="feature-list text-gray-600 text-sm mb-6">
                        <li>Promenades individuelles</li>
                        <li>Sorties en petit groupe</li>
                        <li>Exercices adaptés</li>
                        <li>Rapports quotidiens</li>
                    </ul>
                    <a href="#promenades" class="text-indigo-600 font-medium hover:text-indigo-800 transition">En savoir plus →</a>
                </div>
            </div>
            
            <!-- Service 4 -->
            <div class="service-card bg-white rounded-lg overflow-hidden shadow-md">
                <div class="h-48 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1554698171-9e6f746deba2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');"></div>
                <div class="p-6">
                    <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-stethoscope text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Vétérinaire à domicile</h3>
                    <p class="text-gray-600 mb-4">Des soins vétérinaires professionnels dans le confort de votre foyer, pour le bien-être de votre animal.</p>
                    <ul class="feature-list text-gray-600 text-sm mb-6">
                        <li>Consultations à domicile</li>
                        <li>Vaccinations</li>
                        <li>Soins préventifs</li>
                        <li>Conseils personnalisés</li>
                    </ul>
                    <a href="#veterinaire" class="text-indigo-600 font-medium hover:text-indigo-800 transition">En savoir plus →</a>
                </div>
            </div>
            
            <!-- Service 5 -->
            <div class="service-card bg-white rounded-lg overflow-hidden shadow-md">
                <div class="h-48 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1583511655826-057004d7f50a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');"></div>
                <div class="p-6">
                    <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-graduation-cap text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Éducation canine</h3>
                    <p class="text-gray-600 mb-4">Des méthodes d'éducation positive pour renforcer la relation entre vous et votre chien.</p>
                    <ul class="feature-list text-gray-600 text-sm mb-6">
                        <li>Éducation de base</li>
                        <li>Comportementalisme</li>
                        <li>Socialisation</li>
                        <li>Résolution de problèmes</li>
                    </ul>
                    <a href="#education" class="text-indigo-600 font-medium hover:text-indigo-800 transition">En savoir plus →</a>
                </div>
            </div>
            
            <!-- Service 6 -->
            <div class="service-card bg-white rounded-lg overflow-hidden shadow-md">
                <div class="h-48 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1516734212186-967cc9369e5b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');"></div>
                <div class="p-6">
                    <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-paw text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Garde en famille d'accueil</h3>
                    <p class="text-gray-600 mb-4">Un environnement familial chaleureux pour votre animal lorsque vous partez en voyage.</p>
                    <ul class="feature-list text-gray-600 text-sm mb-6">
                        <li>Familles d'accueil vérifiées</li>
                        <li>Environnement familial</li>
                        <li>Soins personnalisés</li>
                        <li>Mises à jour régulières</li>
                    </ul>
                    <a href="#garde-accueil" class="text-indigo-600 font-medium hover:text-indigo-800 transition">En savoir plus →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Nos Forfaits</h2>
            <div class="w-20 h-1 bg-indigo-600 mx-auto"></div>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Des formules adaptées à tous les besoins et à tous les budgets.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <!-- Forfait Basique -->
            <div class="pricing-card bg-white rounded-lg overflow-hidden shadow-md p-6">
                <div class="text-center mb-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Basique</h3>
                    <div class="flex justify-center items-baseline my-4">
                        <span class="text-4xl font-extrabold">29€</span>
                        <span class="text-gray-500 ml-1">/mois</span>
                    </div>
                    <p class="text-gray-600 text-sm">Parfait pour les besoins occasionnels</p>
                </div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>
                        <span>2 promenades/mois</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>
                        <span>1 visite à domicile</span>
                    </li>
                    <li class="flex items-center text-gray-400">
                        <i class="fas fa-times text-red-400 mr-2"></i>
                        <span class="line-through">Toilettage</span>
                    </li>
                    <li class="flex items-center text-gray-400">
                        <i class="fas fa-times text-red-400 mr-2"></i>
                        <span class="line-through">Urgence 24/7</span>
                    </li>
                </ul>
                <button class="w-full bg-gray-100 text-gray-800 font-semibold py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                    Choisir ce forfait
                </button>
            </div>
            
            <!-- Forfait Premium (Populaire) -->
            <div class="pricing-card popular bg-white rounded-lg overflow-hidden shadow-lg p-6">
                <div class="text-center mb-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Premium</h3>
                    <div class="flex justify-center items-baseline my-4">
                        <span class="text-4xl font-extrabold">59€</span>
                        <span class="text-gray-500 ml-1">/mois</span>
                    </div>
                    <p class="text-gray-600 text-sm">Idéal pour les propriétaires actifs</p>
                </div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>
                        <span>8 promenades/mois</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>
                        <span>4 visites à domicile</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>
                        <span>1 séance de toilettage</span>
                    </li>
                    <li class="flex items-center text-gray-400">
                        <i class="fas fa-times text-red-400 mr-2"></i>
                        <span class="line-through">Urgence 24/7</span>
                    </li>
                </ul>
                <button class="w-full bg-indigo-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-indigo-700 transition">
                    Choisir ce forfait
                </button>
            </div>
            
            <!-- Forfait VIP -->
            <div class="pricing-card bg-white rounded-lg overflow-hidden shadow-md p-6">
                <div class="text-center mb-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">VIP</h3>
                    <div class="flex justify-center items-baseline my-4">
                        <span class="text-4xl font-extrabold">99€</span>
                        <span class="text-gray-500 ml-1">/mois</span>
                    </div>
                    <p class="text-gray-600 text-sm">La meilleure expérience pour votre animal</p>
                </div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>
                        <span>20 promenades/mois</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>
                        <span>10 visites à domicile</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>
                        <span>2 séances de toilettage</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>
                        <span>Urgence 24/7</span>
                    </li>
                </ul>
                <button class="w-full bg-gray-800 text-white font-semibold py-2 px-4 rounded-lg hover:bg-gray-900 transition">
                    Choisir ce forfait
                </button>
            </div>
        </div>
        
        <div class="text-center mt-12">
            <p class="text-gray-600 mb-6">Vous avez des besoins spécifiques ? Contactez-nous pour un devis personnalisé.</p>
            <a href="{{ route('contact') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-8 rounded-lg transition duration-300 transform hover:-translate-y-1">
                Nous contacter
            </a>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Questions fréquentes</h2>
                <div class="w-20 h-1 bg-indigo-600 mx-auto"></div>
            </div>
            
            <div class="space-y-4">
                <!-- Question 1 -->
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <button class="faq-question w-full flex justify-between items-center p-4 focus:outline-none">
                        <span class="font-medium text-left">Comment réserver un service ?</span>
                        <i class="fas fa-chevron-down text-indigo-600 transition-transform"></i>
                    </button>
                    <div class="faq-answer hidden p-4 pt-0 text-gray-600">
                        <p>Pour réserver un service, vous pouvez nous appeler au 01 23 45 67 89, remplir notre formulaire de contact en ligne, ou nous envoyer un email à contact@puppycare.fr. Nous vous recontacterons dans les plus brefs délais pour confirmer votre réservation.</p>
                    </div>
                </div>
                
                <!-- Question 2 -->
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <button class="faq-question w-full flex justify-between items-center p-4 focus:outline-none">
                        <span class="font-medium text-left">Quels sont vos horaires d'ouverture ?</span>
                        <i class="fas fa-chevron-down text-indigo-600 transition-transform"></i>
                    </button>
                    <div class="faq-answer hidden p-4 pt-0 text-gray-600">
                        <p>Nos services de garde et de promenade sont disponibles du lundi au dimanche, de 7h à 21h. Pour les urgences, nous proposons un service 24/7 réservé aux clients de notre forfait VIP.</p>
                    </div>
                </div>
                
                <!-- Question 3 -->
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <button class="faq-question w-full flex justify-between items-center p-4 focus:outline-none">
                        <span class="font-medium text-left">Quels animaux prenez-vous en charge ?</span>
                        <i class="fas fa-chevron-down text-indigo-600 transition-transform"></i>
                    </button>
                    <div class="faq-answer hidden p-4 pt-0 text-gray-600">
                        <p>Nous prenons principalement en charge les chiens et les chats. Pour les autres animaux (lapins, oiseaux, rongeurs, etc.), n'hésitez pas à nous contacter pour discuter de vos besoins spécifiques.</p>
                    </div>
                </div>
                
                <!-- Question 4 -->
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <button class="faq-question w-full flex justify-between items-center p-4 focus:outline-none">
                        <span class="font-medium text-left">Quelles sont vos conditions d'annulation ?</span>
                        <i class="fas fa-chevron-down text-indigo-600 transition-transform"></i>
                    </button>
                    <div class="faq-answer hidden p-4 pt-0 text-gray-600">
                        <p>Vous pouvez annuler ou reporter une prestation sans frais jusqu'à 24 heures avant le début du service. Pour les annulations de dernière minute, des frais peuvent s'appliquer selon les conditions générales de vente.</p>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <p class="text-gray-600 mb-6">Vous avez d'autres questions ? Notre équipe est là pour vous aider.</p>
                <a href="{{ route('contact') }}" class="inline-flex items-center text-indigo-600 font-medium hover:text-indigo-800">
                    Contactez-nous <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-indigo-700 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Prêt à essayer nos services ?</h2>
        <p class="text-xl mb-8 max-w-3xl mx-auto">Rejoignez des centaines de propriétaires satisfaits qui font confiance à Puppy Care pour le bien-être de leurs animaux.</p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('contact') }}" class="bg-white text-indigo-700 hover:bg-gray-100 font-semibold py-3 px-8 rounded-lg transition duration-300 transform hover:-translate-y-1">
                Réserver maintenant
            </a>
            <a href="tel:+33123456789" class="border-2 border-white text-white hover:bg-white hover:text-indigo-700 font-semibold py-3 px-8 rounded-lg transition duration-300 transform hover:-translate-y-1">
                <i class="fas fa-phone-alt mr-2"></i> 01 23 45 67 89
            </a>
        </div>
    </div>
</section>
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