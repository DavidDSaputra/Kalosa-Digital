@extends('layouts.app')

@section('title', 'About Us')

@section('content')
    <section class="relative pt-32 pb-20 bg-dark overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-primary/5 to-transparent"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div data-aos="fade-right">
                    <h1 class="text-5xl md:text-6xl font-bold font-heading mb-6">
                        We are <span class="text-primary">Kalosa</span>.
                    </h1>
                    <p class="text-xl text-gray-400 mb-8 leading-relaxed">
                        A collective of creative thinkers and digital strategists dedicated to transforming brands for the
                        modern age. We don't just build websites; we craft digital experiences that resonate and convert.
                    </p>
                    <div class="flex space-x-8 mb-10">
                        <div>
                            <span class="block text-4xl font-bold text-white mb-2">50+</span>
                            <span class="text-sm text-gray-500 uppercase tracking-widest">Projects</span>
                        </div>
                        <div>
                            <span class="block text-4xl font-bold text-white mb-2">30+</span>
                            <span class="text-sm text-gray-500 uppercase tracking-widest">Clients</span>
                        </div>
                        <div>
                            <span class="block text-4xl font-bold text-white mb-2">5+</span>
                            <span class="text-sm text-gray-500 uppercase tracking-widest">Years</span>
                        </div>
                    </div>
                </div>
                <div class="relative" data-aos="fade-left">
                    <div class="relative z-10 rounded-2xl overflow-hidden shadow-2xl border border-white/10">
                        <!-- Placeholder for team or office image -->
                        <div class="aspect-[4/3] bg-gray-800 flex items-center justify-center">
                            <span class="text-gray-600">About Image Placeholder</span>
                        </div>
                    </div>
                    <!-- Decorative element -->
                    <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-secondary/30 rounded-full blur-3xl"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold font-heading mb-16" data-aos="fade-up">Why Choose Us?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="p-8 rounded-2xl bg-white/5 border border-white/10" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-xl font-bold mb-4 text-white">Strategic Approach</h3>
                    <p class="text-gray-400">We don't guess. We research, plan, and execute based on data and user behavior.
                    </p>
                </div>
                <div class="p-8 rounded-2xl bg-white/5 border border-white/10" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-xl font-bold mb-4 text-white">Creative Excellence</h3>
                    <p class="text-gray-400">Our designs are crafted to stand out, combining aesthetics with functionality.
                    </p>
                </div>
                <div class="p-8 rounded-2xl bg-white/5 border border-white/10" data-aos="fade-up" data-aos-delay="300">
                    <h3 class="text-xl font-bold mb-4 text-white">Technical Mastery</h3>
                    <p class="text-gray-400">From clean code to performance optimization, we ensure top-tier quality.</p>
                </div>
            </div>
        </div>
    </section>
@endsection