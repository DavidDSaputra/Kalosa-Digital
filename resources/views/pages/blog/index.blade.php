@extends('layouts.public')

@section('title', 'Our Blog')

@section('content')
    <section class="pt-32 pb-20 bg-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
            <h1 class="text-4xl md:text-5xl font-bold font-heading mb-6">Insights & News</h1>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                Latest trends, strategies, and updates from our team.
            </p>
        </div>
    </section>

    <section class="pb-24 bg-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($blogs as $blog)
                    <a href="{{ route('blog.show', $blog) }}"
                        class="group block bg-white/5 rounded-2xl overflow-hidden border border-white/10 hover:border-primary/50 transition-all duration-300 hover:-translate-y-2"
                        data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                        <div class="aspect-video overflow-hidden">
                            @if($blog->image)
                                <img src="{{ Storage::url($blog->image) }}" alt="{{ $blog->title }}"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            @else
                                <div class="w-full h-full bg-gray-800 flex items-center justify-center text-gray-600">No Image</div>
                            @endif
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-xs text-gray-400 mb-4 space-x-4">
                                <span
                                    class="px-2 py-1 bg-white/10 rounded-full text-white">{{ $blog->category ?? 'General' }}</span>
                                <span>{{ $blog->published_at ? $blog->published_at->format('M d, Y') : $blog->created_at->format('M d, Y') }}</span>
                            </div>
                            <h3
                                class="text-xl font-bold font-heading text-white mb-3 group-hover:text-primary transition-colors line-clamp-2">
                                {{ $blog->title }}</h3>
                            <p class="text-gray-400 text-sm line-clamp-3 mb-4">
                                {{ $blog->excerpt ?? Str::limit(strip_tags($blog->content), 100) }}
                            </p>
                            <span class="text-primary text-sm font-medium flex items-center">
                                Read More <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-16">
                {{ $blogs->links() }}
            </div>
        </div>
    </section>
@endsection