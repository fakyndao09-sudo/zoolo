    <footer class="relative bg-black text-white pb-4 mt-24" style="padding-top: 4rem;">
        <!-- Courbe blanche fixe en haut -->
        <div class="shape">
            <svg class="text-black" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 280" preserveAspectRatio="none">
                <path fill="currentColor" fill-opacity="1" d="M0,160L48,181.3C96,203,192,245,288,261.3C384,277,480,267,576,234.7C672,203,768,149,864,117.3C960,85,1056,75,1152,90.7C1248,107,1344,149,1392,170.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
            </svg>
        </div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
                <!-- About Us -->
                <div>
                    <h3 class="text-xl font-bold mb-4">À propos de nous</h3>
                    <p class="text-gray-400 mb-4">Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere.</p>
                    <div class="flex items-center space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-google-plus-g"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                
                <!-- Quick Link -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Liens rapides</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white transition">À propos de nous</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Nos clients</a></li>
                        <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition">Services</a></li>
                        <li><a href="{{ route('blog') }}" class="text-gray-400 hover:text-white transition">Articles de blog</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition">Contactez-nous</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Informations de contact</h4>
                    <address class="not-italic text-gray-400 space-y-2">
                        <p>10001, 5th Avenue, #32841 block, USA</p>
                        <p>+1223 456 790</p>
                        <p>info@example.com</p>
                        <p>www.example.com</p>
                    </address>
                </div>
                
                <!-- Newsletter -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Newsletter</h4>
                    <form class="mb-4">
                        <div class="flex">
                            <input type="email" placeholder="Adresse e-mail" class="flex-1 px-4 py-2 text-sm text-gray-900 bg-white border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-red-500 placeholder-gray-500">
                            <button type="submit" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-r-md transition">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                    <p class="text-gray-400 text-sm">Abonnez-vous à notre liste de diffusion et recevez les mises à jour dans votre boîte de réception.</p>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="border-t border-gray-800 mt-8 pt-6 text-center text-gray-500 text-sm">
                <p>&copy; 2021 Puppy Care. Tous droits réservés.</p>
            </div>
        </div>
        
        <!-- Scroll to Top Button -->
        <button id="scroll-top" class="fixed bottom-8 right-8 w-12 h-12 bg-red-500 hover:bg-red-600 text-white rounded-full shadow-lg transition-all duration-300 opacity-0 invisible flex items-center justify-center z-50">
            <i class="fas fa-arrow-up"></i>
        </button>
    </footer>