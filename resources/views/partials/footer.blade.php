<footer class="bg-[#151515] border-t border-white/10 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            <!-- Brand -->
            <div class="col-span-1 md:col-span-1" data-aos="fade-up">
                <a href="{{ route('home') }}"
                    class="text-3xl font-bold font-heading bg-clip-text text-transparent bg-gradient-to-r from-primary to-secondary mb-4 block">
                    KALOSA
                </a>
                <p class="text-gray-400 text-sm leading-relaxed mb-6">
                    Elevating brands through strategic design and cutting-edge technology. Your partner in digital
                    transformation.
                </p>
                <div class="flex space-x-4">
                    <!-- Social Icons (Placeholders) -->
                    <a href="#" class="text-gray-400 hover:text-white transition-colors"><span
                            class="sr-only">Instagram</span><svg class="h-6 w-6" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                        </svg></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-white font-bold mb-6 font-heading">Company</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="{{ route('about') }}" class="hover:text-primary transition-colors">About Us</a></li>
                    <li><a href="{{ route('services.index') }}"
                            class="hover:text-primary transition-colors">Services</a></li>
                    <li><a href="{{ route('projects.index') }}"
                            class="hover:text-primary transition-colors">Projects</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:text-primary transition-colors">Blog</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-primary transition-colors">Contact</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div>
                <h4 class="text-white font-bold mb-6 font-heading">Services</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="#" class="hover:text-primary transition-colors">Web Design</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Branding</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Digital Marketing</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Video Production</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="text-white font-bold mb-6 font-heading">Contact</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li>Jakarta, Indonesia</li>
                    <li>hello@kalosa.agency</li>
                    <li>+62 812 3456 7890</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center relative z-10">
            <p class="text-gray-500 text-xs">© {{ date('Y') }} Kalosa Digital Agency. All rights reserved.</p>
            <div class="flex space-x-6 mt-4 md:mt-0 text-xs text-gray-500">
                <a href="#" class="hover:text-white">Privacy Policy</a>
                <a href="#" class="hover:text-white">Terms of Service</a>
            </div>
        </div>

        <!-- Silhouette Typography -->
        <div
            class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/4 pointer-events-none select-none overflow-hidden w-full text-center">
            <span
                class="text-[12rem] md:text-[18rem] font-serif font-bold text-white/[0.03] leading-none tracking-tighter whitespace-nowrap">
                KALOSA
            </span>
        </div>
    </div>
</footer>