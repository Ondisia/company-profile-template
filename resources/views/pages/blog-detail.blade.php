@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', $post->getTranslatedTitle($locale) . ' - Blog')

@section('content')
    <!-- Page Header -->
    <section class="pt-32 pb-16 bg-gradient-to-br from-slate-900 via-slate-800 to-primary-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary-500 rounded-full blur-3xl"></div>
        </div>
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            @if($post->category)
                <span class="inline-block px-3 py-1 bg-primary-500/20 text-primary-300 text-xs font-bold uppercase tracking-wider rounded-full mb-6">
                    {{ $post->category->getTranslatedName($locale) }}
                </span>
            @endif
            <h1 class="font-heading text-3xl sm:text-4xl md:text-5xl font-bold text-white mb-6 leading-tight">
                {{ $post->getTranslatedTitle($locale) }}
            </h1>
            <div class="flex items-center justify-center gap-6 text-slate-400 text-sm">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ $post->published_at?->format('M d, Y') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    <span>{{ $post->views }} {{ $locale === 'id' ? 'dilihat' : 'views' }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Featured Image -->
            @if($post->image)
                <div class="rounded-3xl overflow-hidden shadow-2xl mb-16 -mt-32 relative z-10">
                    <img src="{{ Storage::url($post->image) }}" alt="{{ $post->getTranslatedTitle($locale) }}" class="w-full h-auto">
                </div>
            @endif

            <!-- Article Content -->
            <article class="prose prose-lg prose-primary max-w-none text-slate-600">
                {!! $post->getTranslatedContent($locale) !!}
            </article>

            <!-- Social Share Placeholder -->
            <div class="mt-16 pt-8 border-t border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <span class="text-sm font-bold text-slate-900 uppercase tracking-wider">{{ $locale === 'id' ? 'Bagikan:' : 'Share:' }}</span>
                    <div class="flex gap-2">
                        @for($i = 0; $i < 3; $i++)
                            <button class="w-10 h-10 rounded-full border border-slate-200 flex items-center justify-center text-slate-400 hover:text-primary-600 hover:border-primary-600 transition-all">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm-2 16h-2v-6h2v6zm-1-6.891c-.607 0-1.1-.496-1.1-1.109 0-.612.493-1.109 1.1-1.109s1.1.497 1.1 1.109c0 .613-.493 1.109-1.1 1.109zm8 6.891h-1.998v-2.861c0-1.881-2.002-1.722-2.002 0v2.861h-2v-6h2v1.093c.872-1.616 4-1.736 4 1.548v3.359z"/></svg>
                            </button>
                        @endfor
                    </div>
                </div>
            </div>

            <!-- Author Placeholder -->
            @if($post->author)
                <div class="mt-16 bg-slate-50 rounded-3xl p-8 flex flex-col sm:flex-row items-center gap-8 text-center sm:text-left">
                    <div class="w-24 h-24 bg-primary-100 rounded-2xl flex items-center justify-center flex-shrink-0 text-3xl">
                        👤
                    </div>
                    <div>
                        <h4 class="font-heading font-bold text-slate-900 text-lg mb-2">{{ $post->author->name }}</h4>
                        <p class="text-slate-500 leading-relaxed italic">
                            {{ $locale === 'id' ? 'Penulis artikel ini.' : 'The author of this article.' }}
                        </p>
                    </div>
                </div>
            @endif

            <!-- Related Posts -->
            @if($relatedPosts->count() > 0)
                <div class="mt-24">
                    <h3 class="font-heading text-2xl font-bold text-slate-900 mb-8">
                        {{ $locale === 'id' ? 'Artikel Terkait' : 'Related Articles' }}
                    </h3>
                    <div class="grid md:grid-cols-2 gap-8">
                        @foreach($relatedPosts as $related)
                            <a href="{{ route('blog.show', $related->slug) }}" class="group flex gap-4">
                                <div class="w-24 h-24 bg-slate-100 rounded-xl overflow-hidden flex-shrink-0">
                                    @if($related->image)
                                        <img src="{{ Storage::url($related->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                                    @endif
                                </div>
                                <div class="flex flex-col justify-center">
                                    <h4 class="font-bold text-slate-900 group-hover:text-primary-600 transition-colors line-clamp-2">
                                        {{ $related->getTranslatedTitle($locale) }}
                                    </h4>
                                    <span class="text-xs text-slate-500 mt-1">{{ $related->published_at?->format('M d, Y') }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
