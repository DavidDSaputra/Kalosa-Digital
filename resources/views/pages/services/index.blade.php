@extends('layouts.public')

@section('title', 'Our Services')

@section('content')
    <section class="pt-32 pb-20 bg-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
            <h1 class="text-4xl md:text-5xl font-bold font-heading mb-6">Our Services</h1>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                Comprehensive digital solutions tailored to your business goals.
            </p>
        </div>
    </section>

    <section class="pb-24 bg-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($services as $service)
                    <div class="group p-8 rounded-2xl bg-white/5 border border-white/10 hover:border-primary/50 transition-all duration-300 hover:-translate-y-2 hover:bg-white/10"
                        data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                        <div
                            class="w-14 h-14 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center mb-6 shadow-lg shadow-primary/20 group-hover:scale-110 transition-transform">
                            <!-- Dynamic Icon or Placeholder -->
                            <span class="text-white font-bold text-xl">{{ substr($service->title, 0, 1) }}</span>
                        </div>
                        <h3 class="text-2xl font-bold font-heading mb-3 text-white group-hover:text-primary transition-colors">
                            {{ $service->title }}
                        </h3>
                        <p class="text-gray-400 text-sm leading-relaxed mb-6 line-clamp-3">
                            {{ $service->description }}
                        </p>
                        <a href="{{ route('services.show', $service) }}"
                            class="inline-flex items-center text-sm font-bold text-white hover:text-primary transition-colors">
                            Explore Service <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection