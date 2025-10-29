@extends('layouts.app')

@section('title', 'Blog - Puppy Care')

@push('styles')
<style>
    .blog-hero {
        background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1516734212186-967cc9369e5b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
    
    .article-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .article-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .article-image {
        height: 200px;
        transition: transform 0.5s ease;
    }
    
    .article-card:hover .article-image {
        transform: scale(1.05);
    }
    
    .category-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: rgba(79, 70, 229, 0.9);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .pagination .page-link {
        color: #4f46e5;
        border: 1px solid #e5e7eb;
        padding: 0.5rem 1rem;
        margin: 0 0.25rem;
        border-radius: 0.375rem;
        transition: all 0.2s ease;
    }
    
    .pagination .page-link:hover {
        background-color: #f3f4f6;
    }
    
    .pagination .active .page-link {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: white;
    }
    
    .sidebar-widget {
        background-color: #f9fafb;
        border-radius: 0.5rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .sidebar-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #111827;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e5e7eb;
    }
    
    .tag {
        display: inline-block;
        background-color: #eef2ff;
        color: #4f46e5;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        margin: 0.25rem;
        transition: all 0.2s ease;
    }
    
    .tag:hover {
        background-color: #e0e7ff;
    }
    
    .recent-post {
        display: flex;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .recent-post:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }
    
    .recent-post-image {
        width: 80px;
        height: 60px;
        object-fit: cover;
        border-radius: 0.375rem;
        margin-right: 1rem;
    }
    
    .recent-post-title {
        font-size: 0.875rem;
        font-weight: 500;
        color: #1f2937;
        margin-bottom: 0.25rem;
        transition: color 0.2s ease;
    }
    
    .recent-post-title:hover {
        color: #4f46e5;
    }
    
    .recent-post-date {
        font-size: 0.75rem;
        color: #6b7280;
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<div class="relative blog-hero text-white py-24">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Notre Blog</h1>
        <p class="text-xl md:text-2xl max-w-3xl mx-auto">Conseils, astuces et actualités pour prendre soin de votre animal de compagnie</p>
    </div>
    <div class="absolute bottom-0 left-0 right-0">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 280">
            <path fill="#ffffff" fill-opacity="1" d="M0,160L48,170.7C96,181,192,203,288,197.3C384,192,480,160,576,149.3C672,139,768,149,864,165.3C960,181,1056,203,1152,197.3C1248,192,1344,160,1392,144L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</div>

<!-- Blog Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Main Content -->
            <div class="lg:w-2/3">
                <!-- Search Bar -->
                <div class="mb-8">
                    <form action="{{ route('search') }}" method="GET" class="flex">
                        <input type="text" name="q" placeholder="Rechercher un article..." class="flex-grow px-4 py-3 border border-r-0 border-gray-300 rounded-l-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <button type="submit" class="bg-indigo-600 text-white px-6 rounded-r-lg hover:bg-indigo-700 transition">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
                
                <!-- Featured Article -->
                <div class="bg-white rounded-lg overflow-hidden shadow-md mb-8 article-card">
                    <div class="relative overflow-hidden h-80">
                        <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80" alt="Article à la une" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-6 text-white">
                            <div class="flex items-center mb-2">
                                <span class="text-sm bg-indigo-600 text-white px-3 py-1 rounded-full">À la une</span>
                                <span class="mx-2">•</span>
                                <span class="text-sm">15 juin 2023</span>
                            </div>
                            <h2 class="text-2xl md:text-3xl font-bold mb-2">10 conseils pour éduquer son chiot</h2>
                            <p class="text-gray-200 mb-4">Découvrez nos meilleurs conseils pour bien éduquer votre chiot et établir une relation de confiance.</p>
                            <a href="#" class="inline-flex items-center text-white font-medium hover:text-indigo-200 transition">
                                Lire l'article <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Articles Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Article 1 -->
                    <div class="bg-white rounded-lg overflow-hidden shadow-md article-card">
                        <div class="relative overflow-hidden h-48">
                            <img src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80" alt="Article 1" class="w-full h-full object-cover article-image">
                            <span class="category-badge">Santé</span>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span>2 juin 2023</span>
                                <span class="mx-2">•</span>
                                <span>4 min de lecture</span>
                            </div>
                            <h3 class="text-xl font-semibold mb-3">Les bienfaits du toilettage régulier</h3>
                            <p class="text-gray-600 mb-4">Pourquoi un toilettage régulier est essentiel pour la santé et le bien-être de votre animal.</p>
                            <a href="#" class="text-indigo-600 font-medium hover:text-indigo-800 transition">Lire l'article →</a>
                        </div>
                    </div>
                    
                    <!-- Article 2 -->
                    <div class="bg-white rounded-lg overflow-hidden shadow-md article-card">
                        <div class="relative overflow-hidden h-48">
                            <img src="https://images.unsplash.com/photo-1530046339910-2e197d58f6b1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80" alt="Article 2" class="w-full h-full object-cover article-image">
                            <span class="category-badge">Alimentation</span>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span>20 mai 2023</span>
                                <span class="mx-2">•</span>
                                <span>6 min de lecture</span>
                            </div>
                            <h3 class="text-xl font-semibold mb-3">Comment choisir la bonne nourriture pour votre chat</h3>
                            <p class="text-gray-600 mb-4">Guide complet pour sélectionner l'alimentation la plus adaptée à votre félin.</p>
                            <a href="#" class="text-indigo-600 font-medium hover:text-indigo-800 transition">Lire l'article →</a>
                        </div>
                    </div>
                    
                    <!-- Article 3 -->
                    <div class="bg-white rounded-lg overflow-hidden shadow-md article-card">
                        <div class="relative overflow-hidden h-48">
                            <img src="https://images.unsplash.com/photo-1586671267731-da2cf3ceeb80?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80" alt="Article 3" class="w-full h-full object-cover article-image">
                            <span class="category-badge">Éducation</span>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span>12 mai 2023</span>
                                <span class="mx-2">•</span>
                                <span>5 min de lecture</span>
                            </div>
                            <h3 class="text-xl font-semibold mb-3">Les bases de l'éducation positive pour chiens</h3>
                            <p class="text-gray-600 mb-4">Découvrez les principes de l'éducation positive pour renforcer votre relation avec votre chien.</p>
                            <a href="#" class="text-indigo-600 font-medium hover:text-indigo-800 transition">Lire l'article →</a>
                        </div>
                    </div>
                    
                    <!-- Article 4 -->
                    <div class="bg-white rounded-lg overflow-hidden shadow-md article-card">
                        <div class="relative overflow-hidden h-48">
                            <img src="https://images.unsplash.com/photo-1554698171-9e6f746deba2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80" alt="Article 4" class="w-full h-full object-cover article-image">
                            <span class="category-badge">Santé</span>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span>5 mai 2023</span>
                                <span class="mx-2">•</span>
                                <span>7 min de lecture</span>
                            </div>
                            <h3 class="text-xl font-semibold mb-3">Les soins vétérinaires préventifs pour votre animal</h3>
                            <p class="text-gray-600 mb-4">Tout ce que vous devez savoir sur les visites vétérinaires régulières et les vaccins.</p>
                            <a href="#" class="text-indigo-600 font-medium hover:text-indigo-800 transition">Lire l'article →</a>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <div class="mt-12">
                    <nav class="flex justify-center">
                        <ul class="pagination flex">
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                            <li class="page-item active">
                                <a class="page-link" href="#">1</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">2</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">3</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="lg:w-1/3">
                <!-- About Widget -->
                <div class="sidebar-widget">
                    <h3 class="sidebar-title">À propos</h3>
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1601758228041-f3b2795255f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="À propos" class="w-24 h-24 rounded-full mx-auto mb-4">
                        <p class="text-gray-600 mb-4">Bienvenue sur le blog de Puppy Care, votre source d'informations pour le bien-être de vos animaux de compagnie.</p>
                        <a href="{{ route('about') }}" class="text-indigo-600 font-medium hover:text-indigo-800 transition">En savoir plus →</a>
                    </div>
                </div>
                
                <!-- Categories Widget -->
                <div class="sidebar-widget">
                    <h3 class="sidebar-title">Catégories</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="#" class="flex justify-between items-center text-gray-700 hover:text-indigo-600 transition">
                                <span>Santé</span>
                                <span class="bg-gray-100 text-gray-600 text-xs font-medium px-2.5 py-0.5 rounded-full">12</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex justify-between items-center text-gray-700 hover:text-indigo-600 transition">
                                <span>Alimentation</span>
                                <span class="bg-gray-100 text-gray-600 text-xs font-medium px-2.5 py-0.5 rounded-full">8</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex justify-between items-center text-gray-700 hover:text-indigo-600 transition">
                                <span>Éducation</span>
                                <span class="bg-gray-100 text-gray-600 text-xs font-medium px-2.5 py-0.5 rounded-full">15</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex justify-between items-center text-gray-700 hover:text-indigo-600 transition">
                                <span>Comportement</span>
                                <span class="bg-gray-100 text-gray-600 text-xs font-medium px-2.5 py-0.5 rounded-full">10</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex justify-between items-center text-gray-700 hover:text-indigo-600 transition">
                                <span>Soins</span>
                                <span class="bg-gray-100 text-gray-600 text-xs font-medium px-2.5 py-0.5 rounded-full">7</span>
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Recent Posts Widget -->
                <div class="sidebar-widget">
                    <h3 class="sidebar-title">Articles récents</h3>
                    <div class="space-y-4">
                        <a href="#" class="recent-post">
                            <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Article récent 1" class="recent-post-image">
                            <div>
                                <h4 class="recent-post-title">10 conseils pour éduquer son chiot</h4>
                                <p class="recent-post-date">15 juin 2023</p>
                            </div>
                        </a>
                        <a href="#" class="recent-post">
                            <img src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Article récent 2" class="recent-post-image">
                            <div>
                                <h4 class="recent-post-title">Les bienfaits du toilettage régulier</h4>
                                <p class="recent-post-date">2 juin 2023</p>
                            </div>
                        </a>
                        <a href="#" class="recent-post">
                            <img src="https://images.unsplash.com/photo-1530046339910-2e197d58f6b1?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Article récent 3" class="recent-post-image">
                            <div>
                                <h4 class="recent-post-title">Comment choisir la bonne nourriture pour votre chat</h4>
                                <p class="recent-post-date">20 mai 2023</p>
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- Tags Widget -->
                <div class="sidebar-widget">
                    <h3 class="sidebar-title">Tags populaires</h3>
                    <div class="flex flex-wrap">
                        <a href="#" class="tag">Chiens</a>
                        <a href="#" class="tag">Chats</a>
                        <a href="#" class="tag">Santé</a>
                        <a href="#" class="tag">Alimentation</a>
                        <a href="#" class="tag">Éducation</a>
                        <a href="#" class="tag">Toilettage</a>
                        <a href="#" class="tag">Comportement</a>
                        <a href="#" class="tag">Soins</a>
                        <a href="#" class="tag">Vétérinaire</a>
                        <a href="#" class="tag">Conseils</a>
                    </div>
                </div>
                
                <!-- Newsletter Widget -->
                <div class="sidebar-widget bg-indigo-50 border border-indigo-100">
                    <h3 class="sidebar-title text-indigo-700">Newsletter</h3>
                    <p class="text-gray-600 text-sm mb-4">Inscrivez-vous pour recevoir nos derniers articles et offres spéciales.</p>
                    <form class="space-y-3">
                        <input type="email" placeholder="Votre adresse email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <button type="submit" class="w-full bg-indigo-600 text-white font-medium py-2 px-4 rounded-lg hover:bg-indigo-700 transition">
                            S'inscrire
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-indigo-700 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Vous avez des questions sur nos services ?</h2>
        <p class="text-xl mb-8 max-w-3xl mx-auto">Notre équipe est là pour vous aider à trouver les meilleures solutions pour votre animal de compagnie.</p>
        <a href="{{ route('contact') }}" class="inline-block bg-white text-indigo-700 hover:bg-gray-100 font-semibold py-3 px-8 rounded-lg transition duration-300 transform hover:-translate-y-1">
            Contactez-nous
        </a>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Animation au défilement
    document.addEventListener('DOMContentLoaded', function() {
        const animateOnScroll = () => {
            const elements = document.querySelectorAll('.article-card');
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