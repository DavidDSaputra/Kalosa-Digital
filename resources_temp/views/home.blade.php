@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
        <!-- Background Effects -->
        <div class="absolute inset-0 z-0">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary/20 rounded-full blur-3xl opacity-30 animate-pulse">
            </div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-secondary/20 rounded-full blur-3xl opacity-30 animate-pulse"
                style="animation-delay: 2s"></div>
            <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div data-aos="fade-up" data-aos-duration="1000">
                <span
                    class="inline-block py-1 px-3 rounded-full bg-white/10 border border-white/10 backdrop-blur-sm text-sm font-medium text-primary mb-6">
                    ✨ Premium Digital Agency
                </span>
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-bold font-heading leading-tight tracking-tight mb-8">
                    We Create <span
                        class="bg-clip-text text-transparent bg-gradient-to-r from-primary via-purple-400 to-secondary">Digital</span><br>
                    Experiences That Matter.
                </h1>
                <p class="text-xl md:text-2xl text-gray-400 max-w-3xl mx-auto mb-10 leading-relaxed font-light">
                    Helping ambitious brands define their story and build their digital future with strategic design and
                    cutting-edge technology.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('contact') }}"
                        class="px-8 py-4 bg-white text-dark rounded-full font-bold hover:bg-gray-100 transition-all transform hover:scale-105 shadow-[0_0_20px_rgba(255,255,255,0.3)]">
                        Start Your Project
                    </a>
                    <a href="{{ route('projects.index') }}"
                        class="px-8 py-4 border border-white/20 hover:bg-white/10 rounded-full font-medium transition-all text-white backdrop-blur-sm">
                        View Our Work
                    </a>
                </div>
            </div>
        </div>

        <!-- Scroll Down Indicator -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce text-gray-500">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-24 bg-dark relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl md:text-5xl font-bold font-heading mb-4">Our Expertise</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">We offer a full spectrum of digital services to help you grow.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($services as $service)
                    <div class="group p-8 rounded-2xl bg-white/5 border border-white/10 hover:border-primary/50 transition-all duration-300 hover:-translate-y-2 hover:bg-white/10"
                        data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                        <div
                            class="w-12 h-12 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <!-- Icon placeholder -->
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold font-heading mb-3 group-hover:text-primary transition-colors">
                            {{ $service->title }}</h3>
                        <p class="text-gray-400 text-sm leading-relaxed mb-4 line-clamp-3">
                            {{ $service->description }}
                        </p>
                        <a href="{{ route('services.show', $service) }}"
                            class="inline-flex items-center text-sm font-medium text-white group-hover:text-primary transition-colors">
                            Learn more <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                @empty
                    <div class="col-span-3 text-center text-gray-500 py-10">
                        <p>No services yet. Please add them in the admin panel.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Featured Projects -->
    <section class="py-24 bg-black relative z-10 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-16" data-aos="fade-up">
                <div>
                    <h2 class="text-3xl md:text-5xl font-bold font-heading mb-4">Featured Work</h2>
                    <p class="text-gray-400">See how we've matched problems with solutions.</p>
                </div>
                <a href="{{ route('projects.index') }}"
                    class="hidden md:inline-flex px-6 py-3 border border-white/20 rounded-full text-sm font-medium hover:bg-white hover:text-black transition-all">View
                    All Projects</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                @forelse($projects as $project)
                    <a href="{{ route('projects.show', $project) }}"
                        class="group block relative rounded-2xl overflow-hidden aspect-video bg-gray-800" data-aos="fade-up"
                        data-aos-delay="{{ $loop->iteration * 100 }}">
                        @if($project->image)
                            <img src="{{ Storage::url($project->image) }}" alt="{{ $project->title }}"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 filter group-hover:brightness-75">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gray-800 text-gray-600">No Image</div>
                        @endif
                        <div
                            class="absolute bottom-0 left-0 w-full p-8 bg-gradient-to-t from-black/90 to-transparent translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-500">
                            <span
                                class="text-primary text-xs font-bold uppercase tracking-wider mb-2 block">{{ $project->category }}</span>
                            <h3 class="text-2xl font-bold font-heading text-white">{{ $project->title }}</h3>
                        </div>
                    </a>
                @empty
                    <div class="col-span-2 text-center text-gray-500 py-10">
                        <p>No projects yet.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12 text-center md:hidden">
                <a href="{{ route('projects.index') }}"
                    class="inline-flex px-6 py-3 border border-white/20 rounded-full text-sm font-medium hover:bg-white hover:text-black transition-all">View
                    All Projects</a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="bg-gradient-to-r from-primary/20 via-purple-500/20 to-secondary/20 border border-white/10 rounded-3xl p-12 md:p-20 text-center backdrop-blur-md"
                data-aos="zoom-in">
                <h2 class="text-4xl md:text-6xl font-bold font-heading mb-8">Ready to transform your<br>digital presence?
                </h2>
                <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">Let's collaborate to build something extraordinary.
                    Your vision, our expertise.</p>
                <a href="{{ route('contact') }}"
                    class="inline-block px-10 py-5 bg-white text-dark rounded-full font-bold text-lg hover:bg-gray-100 transition-all transform hover:scale-105 shadow-xl">
                    Get a Quote
                </a>
            </div>
        </div>
    </section>
@endsection