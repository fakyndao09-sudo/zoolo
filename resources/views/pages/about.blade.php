@extends('layouts.app')

@section('title', 'À propos - Puppy Care')

@section('content')
<!-- Hero Section -->
<div class="relative bg-indigo-700 text-white py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">À propos de Puppy Care</h1>
        <p class="text-xl md:text-2xl max-w-3xl mx-auto">Notre passion pour les animaux se reflète dans chaque service que nous offrons</p>
    </div>
    <div class="absolute bottom-0 left-0 right-0">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 280">
            <path fill="#ffffff" fill-opacity="1" d="M0,160L48,170.7C96,181,192,203,288,197.3C384,192,480,160,576,149.3C672,139,768,149,864,165.3C960,181,1056,203,1152,197.3C1248,192,1344,160,1392,144L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</div>

<!-- About Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 mb-8 md:mb-0 md:pr-8">
                <div class="relative rounded-lg overflow-hidden shadow-xl">
                    <img src="https://images.unsplash.com/photo-1544568100-847a948585b9?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Notre équipe" class="w-full h-auto">
                    <div class="absolute inset-0 bg-indigo-600 bg-opacity-20"></div>
                </div>
            </div>
            <div class="md:w-1/2">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Notre histoire</h2>
                <p class="text-gray-600 mb-6">
                    Fondé en 2015, Puppy Care est né d'une passion commune pour le bien-être animal. Notre équipe de professionnels dévoués travaille sans relâche pour offrir à vos compagnons à quatre pattes les meilleurs soins possibles.
                </p>
                <p class="text-gray-600 mb-8">
                    Nous croyons que chaque animal mérite d'être traité avec amour, respect et attention. C'est pourquoi nous nous engageons à fournir des services de qualité supérieure dans une atmosphère chaleureuse et accueillante.
                </p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-indigo-50 p-6 rounded-lg">
                        <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-heart text-indigo-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold mb-2">Notre mission</h3>
                        <p class="text-gray-600 text-sm">Offrir des soins exceptionnels pour le bien-être de chaque animal.</p>
                    </div>
                    <div class="bg-indigo-50 p-6 rounded-lg">
                        <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-eye text-indigo-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold mb-2">Notre vision</h3>
                        <p class="text-gray-600 text-sm">Devenir la référence en matière de soins pour animaux de compagnie.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Notre équipe</h2>
            <div class="w-20 h-1 bg-indigo-600 mx-auto"></div>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Rencontrez notre équipe de professionnels passionnés et expérimentés.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Membre 1 -->
            <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition duration-300">
                <div class="h-64 bg-cover bg-center" style="background-image: url('https://randomuser.me/api/portraits/women/45.jpg');"></div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-1">Sophie Martin</h3>
                    <p class="text-indigo-600 font-medium mb-4">Vétérinaire en chef</p>
                    <p class="text-gray-600 text-sm">Diplômée de l'École Nationale Vétérinaire de Lyon avec plus de 10 ans d'expérience.</p>
                    <div class="flex mt-4 space-x-3">
                        <a href="#" class="text-gray-500 hover:text-indigo-600"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-500 hover:text-indigo-600"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-500 hover:text-indigo-600"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Membre 2 -->
            <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition duration-300">
                <div class="h-64 bg-cover bg-center" style="background-image: url('https://randomuser.me/api/portraits/men/32.jpg');"></div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-1">Thomas Leroy</h3>
                    <p class="text-indigo-600 font-medium mb-4">Spécialiste du comportement animal</p>
                    <p class="text-gray-600 text-sm">Expert en éducation canine et comportement félin avec plus de 8 ans d'expérience.</p>
                    <div class="flex mt-4 space-x-3">
                        <a href="#" class="text-gray-500 hover:text-indigo-600"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-500 hover:text-indigo-600"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-500 hover:text-indigo-600"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Membre 3 -->
            <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition duration-300">
                <div class="h-64 bg-cover bg-center" style="background-image: url('https://randomuser.me/api/portraits/women/68.jpg');"></div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-1">Julie Petit</h3>
                    <p class="text-indigo-600 font-medium mb-4">Toiletteuse professionnelle</p>
                    <p class="text-gray-600 text-sm">Spécialiste en toilettage avec une certification internationale et 7 ans d'expérience.</p>
                    <div class="flex mt-4 space-x-3">
                        <a href="#" class="text-gray-500 hover:text-indigo-600"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-500 hover:text-indigo-600"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-500 hover:text-indigo-600"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Nos valeurs</h2>
            <div class="w-20 h-1 bg-indigo-600 mx-auto"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center p-6 rounded-lg hover:bg-gray-50 transition">
                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-heart text-indigo-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">Passion</h3>
                <p class="text-gray-600">Nous aimons ce que nous faisons et cela se ressent dans la qualité de nos services.</p>
            </div>
            
            <div class="text-center p-6 rounded-lg hover:bg-gray-50 transition">
                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-indigo-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">Sécurité</h3>
                <p class="text-gray-600">La sécurité et le bien-être de vos animaux sont notre priorité absolue.</p>
            </div>
            
            <div class="text-center p-6 rounded-lg hover:bg-gray-50 transition">
                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-hand-holding-heart text-indigo-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">Engagement</h3>
                <p class="text-gray-600">Nous nous engageons à fournir des services de la plus haute qualité.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-indigo-700 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Prêt à nous rencontrer ?</h2>
        <p class="text-xl mb-8 max-w-3xl mx-auto">Prenez rendez-vous dès aujourd'hui et offrez à votre animal les soins qu'il mérite.</p>
        <a href="{{ route('contact') }}" class="inline-block bg-white text-indigo-700 hover:bg-gray-100 font-semibold py-3 px-8 rounded-lg transition duration-300 transform hover:-translate-y-1">
            Prendre rendez-vous
        </a>
    </div>
</section>
@endsection