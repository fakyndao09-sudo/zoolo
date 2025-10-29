@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-r from-blue-500 to-purple-600 text-white py-20">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Contactez-nous</h1>
        <p class="text-xl md:text-2xl mb-8">Nous sommes là pour répondre à toutes vos questions</p>
        <div class="flex justify-center space-x-4">
            <a href="#contact-form" class="bg-white text-blue-600 px-6 py-3 rounded-full font-semibold hover:bg-gray-100 transition duration-300">
                Écrivez-nous
            </a>
            <a href="tel:+1234567890" class="bg-transparent border-2 border-white text-white px-6 py-3 rounded-full font-semibold hover:bg-white hover:text-blue-600 transition duration-300">
                Appelez-nous
            </a>
        </div>
    </div>
</div>

<!-- Contact Info Section -->
<div class="py-16 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Contact Card 1 -->
            <div class="bg-white p-8 rounded-xl shadow-lg text-center hover:shadow-xl transition duration-300">
                <div class="bg-blue-100 w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-map-marker-alt text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Adresse</h3>
                <p class="text-gray-600">123 Rue des Animaux<br>75001 Paris, France</p>
            </div>
            
            <!-- Contact Card 2 -->
            <div class="bg-white p-8 rounded-xl shadow-lg text-center hover:shadow-xl transition duration-300">
                <div class="bg-green-100 w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-phone-alt text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Téléphone</h3>
                <p class="text-gray-600">+33 1 23 45 67 89<br>Lun-Ven: 9h-18h</p>
            </div>
            
            <!-- Contact Card 3 -->
            <div class="bg-white p-8 rounded-xl shadow-lg text-center hover:shadow-xl transition duration-300">
                <div class="bg-purple-100 w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-envelope text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Email</h3>
                <p class="text-gray-600">contact@puppycare.com<br>support@puppycare.com</p>
            </div>
        </div>
    </div>
</div>

<!-- Contact Form Section -->
<div id="contact-form" class="py-16 bg-white">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">Envoyez-nous un message</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Notre équipe est là pour répondre à toutes vos questions. Remplissez le formulaire ci-dessous et nous vous répondrons dans les plus brefs délais.</p>
            </div>
            
            <form class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="first-name" class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                        <input type="text" id="first-name" name="first-name" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Votre prénom">
                    </div>
                    <div>
                        <label for="last-name" class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                        <input type="text" id="last-name" name="last-name" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Votre nom">
                    </div>
                </div>
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="votre@email.com" required>
                </div>
                
                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Sujet</label>
                    <select id="subject" name="subject" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Sélectionnez un sujet</option>
                        <option value="question">Question générale</option>
                        <option value="appointment">Prendre rendez-vous</option>
                        <option value="emergency">Urgence</option>
                        <option value="other">Autre</option>
                    </select>
                </div>
                
                <div>
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                    <textarea id="message" name="message" rows="5" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Décrivez votre demande en détail..."></textarea>
                </div>
                
                <div class="flex items-center">
                    <input id="privacy-policy" name="privacy-policy" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" required>
                    <label for="privacy-policy" class="ml-2 block text-sm text-gray-700">
                        J'accepte la <a href="#" class="text-blue-600 hover:underline">politique de confidentialité</a> et les <a href="#" class="text-blue-600 hover:underline">mentions légales</a>.
                    </label>
                </div>
                
                <div class="pt-2">
                    <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-blue-700 transition duration-300">
                        Envoyer le message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Map Section -->
<div class="h-96 w-full">
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.9916256937595!2d2.2922926156745374!3d48.85837007928747!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66e2964e34e2d%3A0x8ddca9ee380ef7e0!2sTour%20Eiffel!5e0!3m2!1sen!2sfr!4v1620000000000!5m2!1sen!2sfr" 
        width="100%" 
        height="100%" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy"
        class="rounded-lg shadow-lg">
    </iframe>
</div>

<!-- FAQ Section -->
<div class="py-16 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold mb-4">Questions fréquentes</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Voici les réponses aux questions que vous nous posez le plus fréquemment.</p>
        </div>
        
        <div class="max-w-3xl mx-auto space-y-4">
            <!-- FAQ Item 1 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none">
                    <span class="font-semibold text-lg">Quels sont vos horaires d'ouverture ?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-content px-6 pb-4 hidden">
                    <p class="text-gray-600">Notre clinique est ouverte du lundi au vendredi de 8h à 20h, et le samedi de 9h à 18h. Nous sommes fermés les dimanches et jours fériés. Pour les urgences en dehors de ces horaires, veuillez appeler notre numéro d'urgence.</p>
                </div>
            </div>
            
            <!-- FAQ Item 2 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none">
                    <span class="font-semibold text-lg">Comment prendre rendez-vous en ligne ?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-content px-6 pb-4 hidden">
                    <p class="text-gray-600">Pour prendre rendez-vous en ligne, rendez-vous sur notre page de prise de rendez-vous, sélectionnez le service souhaité, choisissez une date et un créneau horaire disponible, puis complétez le formulaire avec vos coordonnées. Vous recevrez une confirmation par email.</p>
                </div>
            </div>
            
            <!-- FAQ Item 3 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none">
                    <span class="font-semibold text-lg">Quels modes de paiement acceptez-vous ?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-content px-6 pb-4 hidden">
                    <p class="text-gray-600">Nous acceptons les paiements en espèces, par carte bancaire (Visa, Mastercard, American Express), par chèque, et par virement bancaire. Nous proposons également des facilités de paiement pour certains traitements. N'hésitez pas à nous contacter pour plus d'informations.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="bg-blue-600 text-white py-16">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-4">Besoin d'aide immédiate ?</h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">Notre équipe est disponible 24/7 pour les urgences vétérinaires.</p>
        <a href="tel:+33123456789" class="inline-block bg-white text-blue-600 font-semibold px-8 py-3 rounded-full hover:bg-gray-100 transition duration-300">
            Appeler maintenant
        </a>
    </div>
</div>

@push('scripts')
<script>
    // Toggle FAQ items
    document.addEventListener('DOMContentLoaded', function() {
        const faqToggles = document.querySelectorAll('.faq-toggle');
        
        faqToggles.forEach(toggle => {
            toggle.addEventListener('click', function() {
                const content = this.nextElementSibling;
                const icon = this.querySelector('svg');
                
                // Toggle content
                content.classList.toggle('hidden');
                
                // Toggle icon rotation
                icon.classList.toggle('rotate-180');
                
                // Close other open FAQs
                faqToggles.forEach(otherToggle => {
                    if (otherToggle !== this) {
                        otherToggle.nextElementSibling.classList.add('hidden');
                        otherToggle.querySelector('svg').classList.remove('rotate-180');
                    }
                });
            });
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
    });
</script>
@endpush

<style>
    /* Custom styles for the contact form */
    .form-input:focus, .form-textarea:focus, .form-select:focus {
        outline: none;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.5);
    }
    
    /* Animation for FAQ items */
    .faq-content {
        transition: all 0.3s ease-in-out;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
</style>
@endsection