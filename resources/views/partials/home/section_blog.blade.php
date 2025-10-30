    <section id="blog" class="py-12 sm:py-16 lg:py-20 bg-gray-50">
        <div class="container mx-auto px-8 sm:px-12 lg:px-16 xl:px-24">
            <div class="relative mb-8 sm:mb-10">
                <div class="absolute -top-6 left-1/2 -translate-x-1/2 flex items-center gap-1 text-rose-500">
                    <i class="fas fa-paw text-xs opacity-70"></i>
                    <i class="fas fa-paw text-sm opacity-80 -translate-y-0.5"></i>
                    <i class="fas fa-paw text-base"></i>
                </div>
                <h3 class="text-center text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900">Derniers articles du blog</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Post 1 -->
                <article class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow transition">
                    <a href="#" class="block">
                        <img src="{{ asset('images/blog1.jpg') }}" alt="Article 1" class="w-full h-48 sm:h-56 object-cover">
                    </a>
                    <div class="p-5">
                        <p class="text-[11px] uppercase tracking-wide text-gray-500 mb-2">1 août 2021</p>
                        <h4 class="text-lg font-semibold text-gray-900 mb-3"><a href="#">Les animaux domestiques peuvent vous sauver de la solitude</a></h4>
                        <div class="flex items-center justify-between text-red-500 text-sm">
                            <a href="#" class="inline-flex items-center gap-1 hover:underline">Lire plus <span class="fa fa-arrow-right"></span></a>
                            <a href="#" class="text-gray-600 hover:text-gray-800"><span class="fa fa-comment-o mr-1"></span>3 commentaires</a>
                        </div>
                    </div>
                </article>
                <!-- Post 2 -->
                <article class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow transition">
                    <a href="#" class="block">
                        <img src="{{ asset('images/blog2.jpg') }}" alt="Article 2" class="w-full h-48 sm:h-56 object-cover">
                    </a>
                    <div class="p-5">
                        <p class="text-[11px] uppercase tracking-wide text-gray-500 mb-2">2 août 2021</p>
                        <h4 class="text-lg font-semibold text-gray-900 mb-3"><a href="#">Comment créer un lien avec votre nouvel animal sauvé ?</a></h4>
                        <div class="flex items-center justify-between text-red-500 text-sm">
                            <a href="#" class="inline-flex items-center gap-1 hover:underline">Lire plus <span class="fa fa-arrow-right"></span></a>
                            <a href="#" class="text-gray-600 hover:text-gray-800"><span class="fa fa-comment-o mr-1"></span>3 commentaires</a>
                        </div>
                    </div>
                </article>
                <!-- Post 3 -->
                <article class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow transition">
                    <a href="#" class="block">
                        <img src="{{ asset('images/blog3.jpg') }}" alt="Article 3" class="w-full h-48 sm:h-56 object-cover">
                    </a>
                    <div class="p-5">
                        <p class="text-[11px] uppercase tracking-wide text-gray-500 mb-2">3 août 2021</p>
                        <h4 class="text-lg font-semibold text-gray-900 mb-3"><a href="#">Que se passe-t-il si un chien n'est pas adopté ?</a></h4>
                        <div class="flex items-center justify-between text-red-500 text-sm">
                            <a href="#" class="inline-flex items-center gap-1 hover:underline">Lire plus <span class="fa fa-arrow-right"></span></a>
                            <a href="#" class="text-gray-600 hover:text-gray-800"><span class="fa fa-comment-o mr-1"></span>3 commentaires</a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>