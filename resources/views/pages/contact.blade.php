@extends('layouts.public')

@section('title', 'Contact Us')

@section('content')
    <section class="relative pt-32 pb-20 bg-dark overflow-hidden">
        <!-- Background Effects -->
        <div class="absolute inset-0 z-0">
            <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-primary/10 rounded-full blur-3xl opacity-40"></div>
            <div class="absolute bottom-1/4 right-1/4 w-64 h-64 bg-secondary/10 rounded-full blur-3xl opacity-40"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <div data-aos="fade-right">
                    <span class="text-primary font-bold tracking-wider uppercase text-sm mb-4 block">Get in Touch</span>
                    <h1 class="text-5xl md:text-6xl font-bold font-heading mb-6 text-white">Let's build something great
                        together.</h1>
                    <p class="text-xl text-gray-400 mb-10 leading-relaxed">
                        Have a project in mind? We'd love to hear about it. Send us a message and we'll get back to you as
                        soon as possible.
                    </p>

                    <div class="space-y-8">
                        <div class="flex items-start space-x-6">
                            <div
                                class="w-12 h-12 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center flex-shrink-0 text-primary">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white mb-1">Chat to us</h3>
                                <p class="text-gray-400 mb-2">Our friendly team is here to help.</p>
                                <a href="mailto:hello@kalosa.agency"
                                    class="text-primary hover:text-white transition-colors">hello@kalosa.agency</a>
                            </div>
                        </div>

                        <div class="flex items-start space-x-6">
                            <div
                                class="w-12 h-12 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center flex-shrink-0 text-primary">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white mb-1">Visit us</h3>
                                <p class="text-gray-400 mb-2">Come say hello at our office HQ.</p>
                                <span class="text-gray-300">100 Smith Street, Collingwood VIC 3066 AU</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div data-aos="fade-left">
                    <div class="bg-white/5 border border-white/10 rounded-3xl p-8 md:p-10 backdrop-blur-sm">
                        @if(session('success'))
                            <div class="bg-green-500/10 border border-green-500 text-green-400 px-4 py-3 rounded-lg mb-6">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-400 mb-2">First
                                        name</label>
                                    <input type="text" name="name" id="name" required
                                        class="w-full bg-dark/50 border border-white/10 rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                        placeholder="John">
                                </div>
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-400 mb-2">Phone</label>
                                    <input type="text" name="phone" id="phone"
                                        class="w-full bg-dark/50 border border-white/10 rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                        placeholder="+62 812...">
                                </div>
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                                <input type="email" name="email" id="email" required
                                    class="w-full bg-dark/50 border border-white/10 rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                    placeholder="john@example.com">
                            </div>

                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-400 mb-2">Subject</label>
                                <input type="text" name="subject" id="subject"
                                    class="w-full bg-dark/50 border border-white/10 rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                    placeholder="Project Inquiry">
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-400 mb-2">Message</label>
                                <textarea name="message" id="message" rows="4" required
                                    class="w-full bg-dark/50 border border-white/10 rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                    placeholder="Tell us about your project..."></textarea>
                            </div>

                            <button type="submit"
                                class="w-full bg-white text-dark font-bold rounded-lg px-4 py-4 hover:bg-gray-200 transition-all transform hover:scale-[1.02]">
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection