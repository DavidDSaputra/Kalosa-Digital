<nav x-data="{ mobileMenuOpen: false, scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)"
    :class="{ 'bg-brand-dark/90 backdrop-blur-md border-b border-white/5': scrolled, 'bg-transparent': !scrolled }"
    class="fixed w-full z-50 transition-all duration-300 top-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-24">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="text-3xl font-serif italic font-bold text-white tracking-tight">
                    Kalosa<span class="text-brand-gold">.</span>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-12 items-center">
                <a href="{{ route('home') }}"
                    class="text-sm font-medium text-white hover:text-brand-gold transition-colors relative group">
                    Home
                    <span
                        class="absolute -bottom-2 left-0 w-0 h-0.5 bg-brand-gold transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="{{ route('about') }}"
                    class="text-sm font-medium text-gray-300 hover:text-white transition-colors relative group">
                    About Us
                    <span
                        class="absolute -bottom-2 left-0 w-0 h-0.5 bg-brand-gold transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="{{ route('services.index') }}"
                    class="text-sm font-medium text-gray-300 hover:text-white transition-colors relative group">
                    Services
                    <span
                        class="absolute -bottom-2 left-0 w-0 h-0.5 bg-brand-gold transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="{{ route('projects.index') }}"
                    class="text-sm font-medium text-gray-300 hover:text-white transition-colors relative group">
                    Projects
                    <span
                        class="absolute -bottom-2 left-0 w-0 h-0.5 bg-brand-gold transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="{{ route('blog.index') }}"
                    class="text-sm font-medium text-gray-300 hover:text-white transition-colors relative group">
                    Blog
                    <span
                        class="absolute -bottom-2 left-0 w-0 h-0.5 bg-brand-gold transition-all duration-300 group-hover:w-full"></span>
                </a>
            </div>

            <!-- Right Actions -->
            <div class="hidden md:flex items-center space-x-6">
                <!-- Search Icon (Optional, matching Porta) -->
                <button class="text-white hover:text-brand-gold transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>

                <!-- CTA Button -->
                <a href="{{ route('contact') }}"
                    class="bg-white text-brand-dark px-6 py-2.5 rounded-full font-medium text-sm hover:bg-brand-gold hover:text-white transition-all duration-300">
                    Get Started
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                    class="text-white hover:text-gray-300 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-5" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-5"
        class="md:hidden bg-brand-dark/95 backdrop-blur-xl border-b border-white/10">
        <div class="px-4 pt-2 pb-6 space-y-2">
            <a href="{{ route('home') }}"
                class="block px-3 py-2 rounded-md text-base font-medium text-white bg-white/10">Home</a>
            <a href="{{ route('about') }}"
                class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-white/5">About
                Us</a>
            <a href="{{ route('services.index') }}"
                class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-white/5">Services</a>
            <a href="{{ route('projects.index') }}"
                class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-white/5">Projects</a>
            <a href="{{ route('blog.index') }}"
                class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-white/5">Blog</a>
            <a href="{{ route('contact') }}"
                class="block px-3 py-2 mt-4 text-center rounded-full bg-white text-brand-dark font-bold">Get Started</a>
        </div>
    </div>
</nav>