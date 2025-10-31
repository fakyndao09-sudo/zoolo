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

<!-- Section Contact Tailwind -->
<section id="contact" class="py-16 sm:py-20">
    <div class="container mx-auto px-6 sm:px-8 lg:px-16 xl:px-24">
        <div class="text-center mb-12">
            <div class="relative inline-block">
                <h3 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Contact</h3>
                <!-- Pattes qui montent au-dessus du titre -->
                <i class="fas fa-paw text-red-400/90 absolute -top-6 left-1/2 -translate-x-1/2 text-lg rotate-12"></i>
                <i class="fas fa-paw text-red-400/70 absolute -top-10 left-[54%] text-base -rotate-6"></i>
                <i class="fas fa-paw text-red-400/50 absolute -top-14 left-[59%] text-sm rotate-12"></i>
            </div>
        </div>

        <!-- Cartes d'informations -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            <div class="flex items-start gap-4 p-6 bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100 text-indigo-600 text-xl shrink-0">
                    <i class="fas fa-location-dot"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-lg mb-1">Adresse</h4>
                    <p class="text-gray-600">Coffee Bean, 343 café Coffee Lane, #2214 Cravel Street, NY, USA</p>
                </div>
            </div>
            <div class="flex items-start gap-4 p-6 bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 text-xl shrink-0">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-lg mb-1">Heures d'ouverture</h4>
                    <p class="text-gray-600">Lundi – Vendredi : 9h - 18h</p>
                    <p class="text-gray-600">Samedi : 10h - 16h</p>
                </div>
            </div>
            <div class="flex items-start gap-4 p-6 bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-rose-100 text-rose-600 text-xl shrink-0">
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-lg mb-1">Contact</h4>
                    <p class="text-gray-600"><a href="tel:+1212344567" class="hover:text-red-500">+1 (21) 234 4567</a></p>
                    <p class="text-gray-600"><a href="mailto:info@support.com" class="hover:text-red-500">info@support.com</a></p>
                </div>
            </div>
        </div>



        <!-- Spacer before contact form -->
        <div class="h-8 sm:h-8 lg:h-12"></div>
        <!-- Carte + Formulaire -->
        <div class="mt-12">
            <!-- Carte Google -->

            <!-- Formulaire de contact -->
            <div class="max-w-3xl mx-auto">
                @if(session('success'))
                    <div class="mb-6 rounded-md bg-green-50 p-4 text-green-800 border border-green-200">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-md bg-red-50 p-4 text-red-800 border border-red-200">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="text-center mb-6 sm:mb-8">
                    <h4 class="text-xl sm:text-2xl font-extrabold tracking-tight mb-1">Envoyez-nous un message</h4>
                     <div class="h-2 sm:h-2 lg:h-12"></div>
                    <p class="text-gray-600">Une question, une demande de devis ou un simple bonjour ? Remplissez le formulaire ci-dessous.</p>
                </div>

                <form action="{{ route('contact.send') }}" method="POST" class="relative bg-white rounded-3xl shadow-xl ring-1 ring-red-100 p-6 sm:p-8">
                    <div class="absolute inset-x-0 top-0 h-1 rounded-t-3xl bg-gradient-to-r from-rose-500 via-red-500 to-amber-400"></div>
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Votre nom</label>
                            <input type="text" id="name" name="name" value="" class="block w-full px-4 py-3 text-gray-900 placeholder-gray-400 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="Entrez votre nom">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Votre adresse e-mail</label>
                            <input type="email" id="email" name="email" value="" class="block w-full px-4 py-3 text-gray-900 placeholder-gray-400 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="nom@exemple.com" required>
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Sujet</label>
                            <input type="text" id="subject" name="subject" value="" class="block w-full px-4 py-3 text-gray-900 placeholder-gray-400 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="Sujet (optionnel)">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                            <input type="tel" id="phone" name="phone" value="" class="block w-full px-4 py-3 text-gray-900 placeholder-gray-400 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="Téléphone (optionnel)">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Votre message</label>
                            <textarea id="message" name="message" rows="6" class="block w-full px-4 py-3 text-gray-900 placeholder-gray-400 bg-gray-50 border border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="Écrivez votre message..." required></textarea>
                        </div>
                        <div class="sm:col-span-2 flex items-center justify-between">
                            <p class="text-sm text-gray-500">Nous répondons sous 24h ouvrées.</p>
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-red-500 hover:bg-red-600 text-white font-semibold rounded-xl shadow-sm transition">
                                Envoyer
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Extra spacer before footer -->
    <div class="h-12 sm:h-16 lg:h-20"></div>
    <!-- Spacer before footer -->
    <div class="h-10 sm:h-12 lg:h-16"></div>

@endsection
