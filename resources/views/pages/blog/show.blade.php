@extends('layouts.public')

@section('title', $blog->title)

@section('content')
    <div class="pt-32 pb-20 bg-dark">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-up">
                <div class="flex items-center justify-center space-x-4 text-sm text-gray-400 mb-6">
                    <span class="px-3 py-1 bg-white/10 rounded-full text-white">{{ $blog->category ?? 'General' }}</span>
                    <span>•</span>
                    <span>{{ $blog->published_at ? $blog->published_at->format('F d, Y') : $blog->created_at->format('F d, Y') }}</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold font-heading text-white mb-8 leading-tight">{{ $blog->title }}
                </h1>

                <div class="flex items-center justify-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center text-white font-bold">
                        {{ substr($blog->author->name ?? 'Admin', 0, 1) }}
                    </div>
                    <div class="text-left">
                        <p class="text-white font-medium text-sm">{{ $blog->author->name ?? 'Admin' }}</p>
                        <p class="text-gray-500 text-xs">Author</p>
                    </div>
                </div>
            </div>

            @if($blog->image)
                <div class="rounded-2xl overflow-hidden border border-white/10 shadow-2xl mb-12" data-aos="zoom-in">
                    <img src="{{ Storage::url($blog->image) }}" alt="{{ $blog->title }}" class="w-full">
                </div>
            @endif

            <div class="prose prose-lg prose-invert max-w-none text-gray-300" data-aos="fade-up">
                {!! $blog->content !!}
            </div>

            <div class="mt-20 border-t border-white/10 pt-12 flex justify-between items-center">
                <a href="{{ route('blog.index') }}"
                    class="text-gray-400 hover:text-white flex items-center transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Blog
                </a>
                <!-- Share buttons placeholder -->
                <div class="flex space-x-4 text-gray-400">
                    <span>Share:</span>
                    <a href="#" class="hover:text-white">Twitter</a>
                    <a href="#" class="hover:text-white">LinkedIn</a>
                </div>
            </div>
        </div>
    </div>
@endsection