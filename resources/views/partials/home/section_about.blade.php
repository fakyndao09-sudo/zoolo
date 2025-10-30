    <section id="about" class="py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-8 sm:px-12 lg:px-16 xl:px-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                <div class="order-last lg:order-first">
                    <div class="relative h-56 sm:h-72 md:h-80 lg:h-96 rounded-xl overflow-hidden shadow-xl">
                        <img src="{{ asset('images/video.jpg') }}" alt="Vidéo présentation" class="w-full h-full object-cover object-center">
                        <a href="https://player.vimeo.com/video/436935040" target="_blank" rel="noopener" class="absolute inset-0 flex items-center justify-center">
                            <span class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white/90 backdrop-blur text-red-500 shadow-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-7 h-7 sm:w-8 sm:h-8 ml-1">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>

                <div class="lg:pl-6 order-first lg:order-last">
                    <h3 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900 mb-4">Nous les rendrons vraiment heureux</h3>
                    <p class="text-gray-600 leading-relaxed">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p>

                    <ul class="mt-6 space-y-3">
                        <li class="flex items-start gap-3 text-gray-800">
                            <span class="mt-0.5 inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-500 text-white flex-none">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-3.5 h-3.5">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.25 7.25a1 1 0 01-1.414 0l-3-3a1 1 0 111.414-1.414l2.293 2.293 6.543-6.543a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <span>Toiletteur certifié</span>
                        </li>
                        <li class="flex items-start gap-3 text-gray-800">
                            <span class="mt-0.5 inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-500 text-white flex-none">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-3.5 h-3.5">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.25 7.25a1 1 0 01-1.414 0l-3-3a1 1 0 111.414-1.414l2.293 2.293 6.543-6.543a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <span>20 ans d'expérience</span>
                        </li>
                        <li class="flex items-start gap-3 text-gray-800">
                            <span class="mt-0.5 inline-flex items-center justify-center w-5 h-5 rounded-full bg-red-500 text-white flex-none">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-3.5 h-3.5">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.25 7.25a1 1 0 01-1.414 0l-3-3a1 1 0 111.414-1.414l2.293 2.293 6.543-6.543a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <span>Amoureux des animaux</span>
                        </li>
                    </ul>

                    <a href="{{ route('about') }}" class="inline-block mt-6 px-6 py-3 rounded-full font-semibold bg-red-500 text-white hover:bg-red-600 transition transform hover:-translate-y-0.5">En savoir plus</a>
                </div>
            </div>
        </div>
    </section>