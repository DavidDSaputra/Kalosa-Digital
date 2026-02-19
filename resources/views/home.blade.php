@extends('layouts.public')

@section('content')
    <!-- Porta-Style Hero Section -->
        <section class="relative min-h-screen flex flex-col justify-center bg-brand-dark overflow-hidden pt-20">
            <!-- Ambient Background -->
            <div class="absolute inset-0 z-0">
                <!-- Smooth Gradient Mesh -->
                <div class="absolute top-1/4 left-1/4 w-[500px] h-[500px] bg-brand-green/20 rounded-full blur-[100px] animate-pulse"></div>
                <div class="absolute bottom-1/4 right-1/4 w-[600px] h-[600px] bg-brand-green/10 rounded-full blur-[120px]" style="animation-delay: 2s"></div>
                <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-[0.03]"></div>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="grid grid-cols-12 gap-6 items-center">
                    <!-- Main Typography L -->
                    <div class="col-span-12 lg:col-span-12 text-center" data-aos="fade-up" data-aos-duration="1200">
                        <h1 class="text-7xl md:text-9xl font-serif font-medium leading-[0.9] text-white tracking-tight mb-8">
                            Where <span class="italic font-light text-brand-gold">creative</span><br>
                            meets <span class="inline-block relative px-4">
                                <!-- Abstract Shape behind text -->
                                <span class="absolute inset-0 bg-brand-green skew-x-12 rounded-lg opacity-50 blur-sm"></span>
                                <span class="relative z-10">business</span>
                            </span>
                        </h1>
                    </div>

                    <!-- Subtext & Abstract Image Pill (Porta Style) -->
                    <div class="col-span-12 flex flex-col md:flex-row justify-center items-center gap-12 mt-12" data-aos="fade-up" data-aos-delay="200">
                        <!-- Image Pill -->
                        <div class="relative w-64 h-24 md:w-80 md:h-32 rounded-full overflow-hidden border border-white/10 group">
                            <img src="https://images.unsplash.com/photo-1497215728101-856f4ea42174?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" 
                                 alt="Creative Office" 
                                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 grayscale hover:grayscale-0">
                        </div>
                        
                        <!-- Text Content -->
                        <div class="max-w-md text-center md:text-left">
                            <p class="text-xl text-gray-300 font-light leading-relaxed">
                                We help you make a sustainable business that resonates with your audience in the Digital Era.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div class="absolute bottom-10 right-10 flex items-center space-x-4 text-white/50">
                 <span class="text-sm uppercase tracking-widest font-sans">Scroll</span>
                 <div class="w-12 h-[1px] bg-white/30"></div>
            </div>
        </section>

    <!-- Services Section -->
    <section class="py-32 bg-brand-dark relative z-10 text-white border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-24" data-aos="fade-up">
                <p class="text-lg text-gray-400 mb-6 font-sans">Through a deep understanding of our audience's makeup and motivations,</p>
                <h2 class="text-5xl md:text-7xl font-serif leading-tight">
                    we design Digital Experiences<br>
                    that <span class="inline-block px-8 py-2 border border-brand-gold rounded-full text-white italic font-light hover:bg-brand-gold hover:text-white transition-colors duration-500">CONNECT</span> with people.
                </h2>
            </div>

            <!-- Services Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-16 gap-y-0">
                
                <!-- Left Column -->
                <div class="flex flex-col">
                    <!-- Item 1 (Expanded) -->
                    <div class="group border-t border-white/20 py-8 cursor-pointer transition-all duration-300 hover:border-brand-gold" data-aos="fade-up">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-2xl font-serif group-hover:pl-4 group-hover:text-brand-gold transition-all duration-300">WEBSITE DESAIN DAN MANAGEMENT</h3>
                            <svg class="w-6 h-6 transform -rotate-45 text-gray-500 group-hover:text-brand-gold group-hover:rotate-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                        <p class="text-gray-400 text-sm md:w-3/4 pl-0 group-hover:pl-4 transition-all duration-300 font-sans">
                            Comprehensive web solutions focusing on aesthetics, functionality, and user experience to drive business growth.
                        </p>
                    </div>

                    <!-- Item 2 -->
                    <div class="group border-t border-white/20 py-8 cursor-pointer transition-all duration-300 hover:border-brand-gold" data-aos="fade-up" data-aos-delay="100">
                        <div class="flex justify-between items-center">
                            <h3 class="text-xl font-serif group-hover:pl-4 group-hover:text-brand-gold transition-all duration-300">STRATEGIC & VISUAL BRANDING</h3>
                            <svg class="w-5 h-5 transform -rotate-45 text-gray-500 group-hover:text-brand-gold group-hover:rotate-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>

                     <!-- Item 3 -->
                     <div class="group border-t border-white/20 py-8 cursor-pointer transition-all duration-300 hover:border-brand-gold" data-aos="fade-up" data-aos-delay="200">
                        <div class="flex justify-between items-center">
                            <h3 class="text-xl font-serif group-hover:pl-4 group-hover:text-brand-gold transition-all duration-300">DIGITAL CAMPAIGN & ADS MANAGEMENT</h3>
                            <svg class="w-5 h-5 transform -rotate-45 text-gray-500 group-hover:text-brand-gold group-hover:rotate-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>
                
                    <!-- Item 4 -->
                    <div class="group border-t border-b md:border-b-0 border-white/20 py-8 cursor-pointer transition-all duration-300 hover:border-brand-gold" data-aos="fade-up" data-aos-delay="300">
                        <div class="flex justify-between items-center">
                            <h3 class="text-xl font-serif group-hover:pl-4 group-hover:text-brand-gold transition-all duration-300">SOCIAL MEDIA MANAGEMENT</h3>
                            <svg class="w-5 h-5 transform -rotate-45 text-gray-500 group-hover:text-brand-gold group-hover:rotate-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="flex flex-col">
                     <!-- Item 5 -->
                     <div class="group border-t border-white/20 py-8 cursor-pointer transition-all duration-300 hover:border-brand-gold" data-aos="fade-up" data-aos-delay="400">
                        <div class="flex justify-between items-center">
                            <h3 class="text-xl font-serif group-hover:pl-4 group-hover:text-brand-gold transition-all duration-300">AI CHAT BOT</h3>
                            <svg class="w-5 h-5 transform -rotate-45 text-gray-500 group-hover:text-brand-gold group-hover:rotate-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>

                    <!-- Item 6 -->
                    <div class="group border-t border-white/20 py-8 cursor-pointer transition-all duration-300 hover:border-brand-gold" data-aos="fade-up" data-aos-delay="500">
                        <div class="flex justify-between items-center">
                            <h3 class="text-xl font-serif group-hover:pl-4 group-hover:text-brand-gold transition-all duration-300">VIDEO PRODUCTION</h3>
                            <svg class="w-5 h-5 transform -rotate-45 text-gray-500 group-hover:text-brand-gold group-hover:rotate-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>

                    <!-- Item 7 -->
                     <div class="group border-t border-b border-white/20 py-8 cursor-pointer transition-all duration-300 hover:border-brand-gold" data-aos="fade-up" data-aos-delay="600">
                        <div class="flex justify-between items-center">
                            <h3 class="text-xl font-serif group-hover:pl-4 group-hover:text-brand-gold transition-all duration-300">PEMBUATAN APLIKASI WEB</h3>
                            <svg class="w-5 h-5 transform -rotate-45 text-gray-500 group-hover:text-brand-gold group-hover:rotate-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

        <!-- Featured Projects (Grid with large imagery) -->
        <section class="py-32 bg-black relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                 <div class="mb-24" data-aos="fade-up">
                    <h2 class="text-5xl md:text-7xl font-serif text-white mb-6">Selected <span class="italic text-brand-gold">Works</span></h2>
                </div>
 
                 <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-24">
                     @forelse($projects as $project)
                         <div class="group {{ $loop->even ? 'md:mt-32' : '' }}" data-aos="fade-up">
                             <a href="{{ route('projects.show', $project) }}" class="block w-full aspect-[4/5] overflow-hidden mb-8 relative">
                                 @if($project->image)
                                     <img src="{{ Storage::url($project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105 opacity-80 group-hover:opacity-100">
                                 @else
                                     <div class="w-full h-full bg-white/5 flex items-center justify-center text-white/20">No Image</div>
                                 @endif
                                 <!-- Hover Overlay -->
                                  <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors"></div>
                             </a>
                             <div class="flex justify-between items-start border-t border-white/10 pt-6">
                                 <div>
                                     <h3 class="text-2xl font-serif text-white mb-2">{{ $project->title }}</h3>
                                     <p class="text-sm font-sans text-gray-500 uppercase tracking-widest">{{ $project->category }}</p>
                                 </div>
                                 <span class="text-gray-600">{{ $project->created_at->format('Y') }}</span>
                             </div>
                         </div>
                     @empty
                         <p class="text-white">Coming soon.</p>
                     @endforelse
                 </div>
                 
                 <div class="mt-32 text-center">
                      <a href="{{ route('projects.index') }}" class="inline-block border border-white/20 text-white px-10 py-4 rounded-full hover:bg-white hover:text-black transition-all">View All Projects</a>
                 </div>
            </div>
        </section>
        
        <!-- Modern Text CTA -->
        <section class="py-40 bg-brand-dark flex items-center justify-center text-center px-4">
            <div data-aos="zoom-in">
                <h2 class="text-5xl md:text-8xl font-serif text-white leading-tight mb-12">
                    Have an idea?<br>
                    <span class="text-gray-600 hover:text-white transition-colors duration-500 cursor-pointer">Let's build it.</span>
                </h2>
                 <a href="{{ route('contact') }}" class="inline-flex items-center text-xl text-brand-gold hover:text-white transition-colors border-b border-brand-gold pb-1">
                    Start a Conversation
                    <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        </section>
@endsection