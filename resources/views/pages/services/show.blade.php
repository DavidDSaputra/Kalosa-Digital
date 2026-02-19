@extends('layouts.public')

@section('title', $service->title)

@section('content')
    <section class="relative pt-32 pb-20 bg-dark overflow-hidden">
        <div class="absolute inset-0 z-0">
            <div class="absolute top-0 right-1/4 w-96 h-96 bg-primary/10 rounded-full blur-3xl opacity-50"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl">
                <a href="{{ route('services.index') }}"
                    class="inline-flex items-center text-gray-400 hover:text-white mb-8 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Services
                </a>
                <h1 class="text-4xl md:text-6xl font-bold font-heading mb-6" data-aos="fade-up">
                    {{ $service->title }}
                </h1>
            </div>
        </div>
    </section>

    <section class="pb-24 bg-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <div class="lg:col-span-2 prose prose-lg prose-invert text-gray-300" data-aos="fade-up">
                    @if($service->image)
                        <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}"
                            class="w-full rounded-2xl mb-8 border border-white/10">
                    @endif

                    <div class="bg-white/5 p-8 rounded-2xl border border-white/10">
                        {!! nl2br(e($service->description)) !!}
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="sticky top-24 space-y-8">
                        <div class="p-8 rounded-2xl bg-gradient-to-br from-gray-900 to-black border border-white/10"
                            data-aos="fade-up" data-aos-delay="100">
                            <h3 class="text-xl font-bold font-heading mb-4 text-white">Interested in this service?</h3>
                            <p class="text-gray-400 mb-6">Let's discuss how we can help you achieve your goals with our
                                {{ strtolower($service->title) }} content.
                            </p>
                            <a href="{{ route('contact') }}"
                                class="block w-full text-center py-4 bg-primary text-white rounded-xl font-bold hover:bg-primary/90 transition-all">
                                Get in Touch
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection