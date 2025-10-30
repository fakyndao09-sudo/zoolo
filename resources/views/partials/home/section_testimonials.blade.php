    <section id="testimonials" class="py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-8 sm:px-12 lg:px-16 xl:px-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                <div>
                    <div class="relative mb-4">
                        <div class="absolute -top-6 left-0 flex items-center gap-1 text-rose-500">
                            <i class="fas fa-paw text-xs opacity-70"></i>
                            <i class="fas fa-paw text-sm opacity-80 -translate-y-0.5"></i>
                            <i class="fas fa-paw text-base"></i>
                        </div>
                        <h3 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900">Ce que nos clients pensent de nous</h3>
                    </div>
                    <div id="testimonialsSlider" class="relative">
                        <!-- Slides -->
                        <div class="space-y-4">
                            <!-- Slide 1 -->
                            <div class="testimonial-slide" data-index="0">
                                <p class="text-gray-600 leading-relaxed mb-6">“Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit beatae laudantium voluptate rem ullam dolore nisi voluptatibus esse quasi, doloribus tempora.”</p>
                                <div class="flex items-center gap-4">
                                    <img src="{{ asset('images/testi1.jpg') }}" alt="Client" class="w-12 h-12 rounded-full object-cover">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">John Wilson</h4>
                                        <p class="text-gray-500 text-sm">Client heureux</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Slide 2 -->
                            <div class="testimonial-slide hidden" data-index="1">
                                <p class="text-gray-600 leading-relaxed mb-6">“Service exceptionnel et équipe attentionnée. Mon animal se sent toujours en sécurité et heureux.”</p>
                                <div class="flex items-center gap-4">
                                    <img src="{{ asset('images/testi2.jpg') }}" alt="Cliente" class="w-12 h-12 rounded-full object-cover">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Julia Sakura</h4>
                                        <p class="text-gray-500 text-sm">Cliente satisfaite</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Slide 3 -->
                            <div class="testimonial-slide hidden" data-index="2">
                                <p class="text-gray-600 leading-relaxed mb-6">“Professionnels, à l’écoute et très doux avec les animaux. Je recommande sans hésiter !”</p>
                                <div class="flex items-center gap-4">
                                    <img src="{{ asset('images/testi3.jpg') }}" alt="Client" class="w-12 h-12 rounded-full object-cover">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Roy Mmdson</h4>
                                        <p class="text-gray-500 text-sm">Propriétaire d’un chien</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Indicateurs -->
                        <div id="testimonialsDots" class="flex items-center gap-2 mt-6">
                            <button aria-label="Aller au témoignage 1" class="dot w-2.5 h-2.5 rounded-full bg-red-500"></button>
                            <button aria-label="Aller au témoignage 2" class="dot w-2.5 h-2.5 rounded-full bg-gray-300"></button>
                            <button aria-label="Aller au témoignage 3" class="dot w-2.5 h-2.5 rounded-full bg-gray-300"></button>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="rounded-xl overflow-hidden shadow-xl">
                        <img src="{{ asset('images/about2.jpg') }}" alt="Chien heureux" class="w-full h-auto object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>