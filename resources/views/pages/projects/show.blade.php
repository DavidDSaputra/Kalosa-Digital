@extends('layouts.public')

@section('title', $project->title)

@section('content')
    <section class="relative pt-32 pb-20 bg-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
                <span
                    class="inline-block py-1 px-3 rounded-full border border-white/20 text-sm font-medium text-primary mb-6">{{ $project->category }}</span>
                <h1 class="text-4xl md:text-6xl font-bold font-heading mb-8">{{ $project->title }}</h1>
                @if($project->client)
                    <p class="text-xl text-gray-400">Client: <span class="text-white">{{ $project->client }}</span></p>
                @endif
            </div>
        </div>
    </section>

    <section class="pb-24 bg-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($project->image)
                <div class="mb-16 rounded-3xl overflow-hidden border border-white/10 shadow-2xl" data-aos="zoom-in">
                    <img src="{{ Storage::url($project->image) }}" alt="{{ $project->title }}" class="w-full">
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mb-20">
                <div class="lg:col-span-1 space-y-8" data-aos="fade-right">
                    <div class="p-8 rounded-2xl bg-white/5 border border-white/10">
                        <h3 class="text-lg font-bold text-white mb-6 border-b border-white/10 pb-4">Project Info</h3>
                        <ul class="space-y-4 text-sm text-gray-400">
                            <li class="flex justify-between">
                                <span>Client</span>
                                <span class="text-white">{{ $project->client ?? 'Confidential' }}</span>
                            </li>
                            <li class="flex justify-between">
                                <span>Date</span>
                                <span
                                    class="text-white">{{ $project->completion_date ? $project->completion_date->format('M Y') : 'Ongoing' }}</span>
                            </li>
                            <li class="flex justify-between">
                                <span>Services</span>
                                <span class="text-white">{{ $project->category }}</span>
                            </li>
                            @if($project->url)
                                <li class="pt-4">
                                    <a href="{{ $project->url }}" target="_blank"
                                        class="block w-full text-center py-3 border border-white/20 rounded-lg text-white hover:bg-white hover:text-black transition-all">
                                        Visit Live Site
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>

                <div class="lg:col-span-2 prose prose-lg prose-invert max-w-none text-gray-300" data-aos="fade-left">
                    {!! nl2br(e($project->description)) !!}
                </div>
            </div>

            <!-- Gallery -->
            @if($project->gallery && count($project->gallery) > 0)
                <div class="space-y-8">
                    <h3 class="text-2xl font-bold font-heading text-white text-center mb-8">Project Gallery</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($project->gallery as $img)
                            <div class="rounded-2xl overflow-hidden border border-white/10 hover:border-primary/50 transition-colors"
                                data-aos="fade-up">
                                <img src="{{ Storage::url($img) }}" loading="lazy" class="w-full">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-20 text-center border-t border-white/10 pt-16">
                <h3 class="text-2xl font-bold text-white mb-6">Next Project</h3>
                <a href="{{ route('projects.index') }}"
                    class="inline-flex items-center text-primary font-medium hover:text-white transition-colors">
                    View All Projects <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3">
                        </path>
                    </svg>
                </a>
            </div>
        </div>
    </section>
@endsection