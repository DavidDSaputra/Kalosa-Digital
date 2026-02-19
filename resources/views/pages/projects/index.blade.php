@extends('layouts.public')

@section('title', 'Our Work')

@section('content')
    <section class="pt-32 pb-20 bg-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
            <h1 class="text-4xl md:text-5xl font-bold font-heading mb-6">Our Selected Work</h1>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                A showcase of our best projects and digital solutions.
            </p>
        </div>
    </section>

    <section class="pb-24 bg-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                @foreach($projects as $project)
                    <a href="{{ route('projects.show', $project) }}"
                        class="group block relative rounded-2xl overflow-hidden aspect-video bg-gray-800 border border-white/10"
                        data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                        @if($project->image)
                            <img src="{{ Storage::url($project->image) }}" alt="{{ $project->title }}"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 filter group-hover:brightness-75">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-600">No Image</div>
                        @endif
                        <div
                            class="absolute bottom-0 left-0 w-full p-8 bg-gradient-to-t from-black/90 to-transparent translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-500">
                            <span
                                class="text-primary text-xs font-bold uppercase tracking-wider mb-2 block">{{ $project->category }}</span>
                            <h3 class="text-2xl font-bold font-heading text-white">{{ $project->title }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-16">
                {{ $projects->links() }}
            </div>
        </div>
    </section>
@endsection