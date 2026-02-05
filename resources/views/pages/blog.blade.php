@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', 'Blog - Company')

@section('content')
    <!-- Page Header -->
    <section class="pt-32 pb-16 bg-gradient-to-br from-slate-900 via-slate-800 to-primary-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary-500 rounded-full blur-3xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-heading text-4xl sm:text-5xl font-bold text-white mb-4">Blog</h1>
            <p class="text-lg text-slate-300 max-w-2xl mx-auto">
                {{ $locale === 'id' 
                    ? 'Artikel dan berita terbaru dari kami.'
                    : 'Latest articles and news from us.' }}
            </p>
        </div>
    </section>

    <!-- Blog Grid -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($posts as $post)
                    <article class="group bg-white rounded-2xl overflow-hidden shadow-lg shadow-slate-200/50 hover:shadow-xl transition-all duration-300">
                        <a href="{{ route('blog.show', $post->slug) }}" class="block">
                            <div class="aspect-video bg-slate-200 relative overflow-hidden">
                                @if($post->image)
                                    <img src="{{ Storage::url($post->image) }}" alt="{{ $post->getTranslatedTitle($locale) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-primary-400 to-primary-600"></div>
                                @endif
                            </div>
                        </a>
                        <div class="p-6">
                            <div class="flex items-center gap-4 text-sm text-slate-500 mb-3">
                                @if($post->category)
                                    <span class="text-primary-600 font-medium">{{ $post->category->getTranslatedName($locale) }}</span>
                                @endif
                                <span>{{ $post->published_at?->format('M d, Y') }}</span>
                            </div>
                            <a href="{{ route('blog.show', $post->slug) }}">
                                <h2 class="font-heading text-lg font-semibold text-slate-900 mb-3 group-hover:text-primary-600 transition-colors line-clamp-2">
                                    {{ $post->getTranslatedTitle($locale) }}
                                </h2>
                            </a>
                            <p class="text-slate-600 text-sm line-clamp-3">
                                {{ $post->getTranslatedExcerpt($locale) }}
                            </p>
                            <a href="{{ route('blog.show', $post->slug) }}" class="inline-flex items-center gap-2 text-primary-600 font-medium text-sm mt-4 group-hover:gap-3 transition-all">
                                {{ $locale === 'id' ? 'Baca Selengkapnya' : 'Read More' }}
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </a>
                        </div>
                    </article>
                @empty
                    @for($i = 0; $i < 6; $i++)
                        <article class="bg-white rounded-2xl overflow-hidden shadow-lg shadow-slate-200/50">
                            <div class="aspect-video bg-gradient-to-br from-primary-400 to-primary-600"></div>
                            <div class="p-6">
                                <div class="flex items-center gap-4 text-sm text-slate-500 mb-3">
                                    <span class="text-primary-600 font-medium">{{ ['Technology', 'Business', 'Design'][$i % 3] }}</span>
                                    <span>Jan {{ 10 + $i }}, 2024</span>
                                </div>
                                <h2 class="font-heading text-lg font-semibold text-slate-900 mb-3">Sample Blog Post {{ $i + 1 }}</h2>
                                <p class="text-slate-600 text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt.</p>
                            </div>
                        </article>
                    @endfor
                @endforelse
            </div>

            @if(isset($posts) && $posts->hasPages())
                <div class="mt-12">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
