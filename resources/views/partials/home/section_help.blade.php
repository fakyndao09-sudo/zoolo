    <section id="help" class="py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-8 sm:px-12 lg:px-16 xl:px-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                <!-- Col gauche: Titre + texte + bouton -->
                <div class="pr-0 lg:pr-8">
                    <div class="relative pt-6 mb-4">
                        <h3 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900">Comment pouvons‑nous vous aider efficacement</h3>
                        <!-- Pattes en diagonale -->
                        <div class="absolute -top-6 left-1/2 -translate-x-1/2 w-24 h-12 pointer-events-none">
                            <i class="fas fa-paw absolute left-0 bottom-0 text-rose-500 text-xl"></i>
                            <i class="fas fa-paw absolute left-6 bottom-2 text-rose-400/80 text-lg -rotate-12"></i>
                            <i class="fas fa-paw absolute left-12 top-0 text-rose-300/70 text-base rotate-6"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 leading-relaxed">Aurabitur id gravida risus. Fusce eget ex fermentum, ultricies nisi ac sed, lacinia est. Quisque ut lectus consequat, venenatis eros et, sed commodo risus. Nullam sit amet laoreet elit. Suspendisse non in magna velit efficitur, dolor eget ex fermentum.</p>
                    <a href="{{ route('about') }}" class="inline-block mt-6 sm:mt-8 px-6 py-3 rounded-full font-semibold bg-red-500 text-white hover:bg-red-600 transition transform hover:-translate-y-0.5">Découvrir plus</a>
                </div>

                <!-- Col droite: 4 atouts -->
                <div class="mt-8 lg:mt-0">
                    <div class="grid grid-cols-2 gap-6 sm:gap-8">
                        <!-- Item 1 -->
                        <div class="grids-1">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-indigo-50 flex items-center justify-center">
                                <i class="fab fa-medrt text-indigo-500 text-2xl sm:text-3xl"></i>
                            </div>
                            <h4 class="title-head mt-3 mb-2 font-semibold text-gray-900 text-base sm:text-lg">Diagnostics complets</h4>
                            <p class="text-gray-600 text-sm">Sed ut perspiciatis unde omnis iste natus error sit voluptatem.</p>
                        </div>
                        <!-- Item 2 -->
                        <div class="grids-1">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-rose-50 flex items-center justify-center">
                                <i class="fas fa-medal text-rose-400 text-2xl sm:text-3xl"></i>
                            </div>
                            <h4 class="title-head mt-3 mb-2 font-semibold text-gray-900 text-base sm:text-lg">Service récompensé</h4>
                            <p class="text-gray-600 text-sm">Sed ut perspiciatis unde omnis iste natus error sit voluptatem.</p>
                        </div>
                        <!-- Item 3 -->
                        <div class="grids-1">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-green-50 flex items-center justify-center">
                                <i class="fas fa-bone text-green-500 text-2xl sm:text-3xl"></i>
                            </div>
                            <h4 class="title-head mt-3 mb-2 font-semibold text-gray-900 text-base sm:text-lg">Élevage canin</h4>
                            <p class="text-gray-600 text-sm">Sed ut perspiciatis unde omnis iste natus error sit voluptatem.</p>
                        </div>
                        <!-- Item 4 -->
                        <div class="grids-1">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-amber-50 flex items-center justify-center">
                                <i class="fas fa-paw text-amber-400 text-2xl sm:text-3xl"></i>
                            </div>
                            <h4 class="title-head mt-3 mb-2 font-semibold text-gray-900 text-base sm:text-lg">Dressage canin</h4>
                            <p class="text-gray-600 text-sm">Sed ut perspiciatis unde omnis iste natus error sit voluptatem.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>