<nav x-data="{ open: false, scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)"
    :class="{ 'bg-dark/80 backdrop-blur-md shadow-lg': scrolled, 'bg-transparent': !scrolled }"
    class="fixed w-full z-50 transition-all duration-300 top-0 left-0 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}"
                    class="text-2xl font-bold font-heading bg-clip-text text-transparent bg-gradient-to-r from-primary to-secondary">
                    KALOSA
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8 items-center">
                <a href="{{ route('home') }}"
                    class="text-gray-300 hover:text-white transition-colors duration-300 text-sm font-medium">Home</a>
                <a href="{{ route('about') }}"
                    class="text-gray-300 hover:text-white transition-colors duration-300 text-sm font-medium">About</a>
                <a href="{{ route('services.index') }}"
                    class="text-gray-300 hover:text-white transition-colors duration-300 text-sm font-medium">Services</a>
                <a href="{{ route('projects.index') }}"
                    class="text-gray-300 hover:text-white transition-colors duration-300 text-sm font-medium">Projects</a>
                <a href="{{ route('blog.index') }}"
                    class="text-gray-300 hover:text-white transition-colors duration-300 text-sm font-medium">Blog</a>
                <a href="{{ route('contact') }}"
                    class="px-5 py-2.5 rounded-full bg-white text-dark font-bold text-xs hover:bg-gray-200 transition-all duration-300 transform hover:scale-105">
                    LET'S TALK
                </a>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button @click="open = !open" class="text-gray-300 hover:text-white focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': !open}"
        class="hidden md:hidden bg-dark border-b border-white/10 absolute w-full">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="{{ route('home') }}"
                class="block px-3 py-2 rounded-md text-base font-medium text-white hover:bg-gray-800">Home</a>
            <a href="{{ route('about') }}"
                class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-800">About</a>
            <a href="{{ route('services.index') }}"
                class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-800">Services</a>
            <a href="{{ route('projects.index') }}"
                class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-800">Projects</a>
            <a href="{{ route('blog.index') }}"
                class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-800">Blog</a>
            <a href="{{ route('contact') }}"
                class="block px-3 py-2 mt-4 text-center rounded-md text-base font-bold bg-white text-dark">Let's
                Talk</a>
        </div>
    </div>
</nav>
<!-- Alpine.js for interactivity -->
<script src="//unpkg.com/alpinejs" defer></script>