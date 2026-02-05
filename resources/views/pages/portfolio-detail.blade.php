@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', $portfolio->getTranslatedTitle($locale) . ' - Company')

@section('content')
    <!-- Page Header -->
    <section class="pt-32 pb-16 bg-gradient-to-br from-slate-900 via-slate-800 to-primary-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary-500 rounded-full blur-3xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-heading text-4xl sm:text-5xl font-bold text-white mb-4">
                {{ $portfolio->getTranslatedTitle($locale) }}
            </h1>
            <div class="flex justify-center items-center gap-2 text-primary-300">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ $locale === 'id' ? 'Beranda' : 'Home' }}</a>
                <span>/</span>
                <a href="{{ route('portfolio') }}" class="hover:text-white transition-colors">{{ $locale === 'id' ? 'Portofolio' : 'Portfolio' }}</a>
                <span>/</span>
                <span class="text-white">Detail</span>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-16">
                <!-- Portfolio Content -->
                <div class="lg:col-span-2">
                    @if($portfolio->image)
                        <div class="rounded-3xl overflow-hidden shadow-2xl mb-12">
                            <img src="{{ Storage::url($portfolio->image) }}" alt="{{ $portfolio->getTranslatedTitle($locale) }}" class="w-full">
                        </div>
                    @endif

                    <div class="prose prose-lg prose-slate max-w-none text-slate-600">
                        {!! $portfolio->getTranslatedContent($locale) ?? $portfolio->getTranslatedDescription($locale) !!}
                    </div>

                    <!-- Gallery -->
                    @if($portfolio->gallery && count($portfolio->gallery) > 0)
                        <div class="mt-16">
                            <h3 class="font-heading text-2xl font-bold text-slate-900 mb-8">
                                {{ $locale === 'id' ? 'Galeri Proyek' : 'Project Gallery' }}
                            </h3>
                            <div class="grid sm:grid-cols-2 gap-6">
                                @foreach($portfolio->gallery as $img)
                                    <div class="rounded-2xl overflow-hidden shadow-lg border border-slate-100">
                                        <img src="{{ Storage::url($img) }}" alt="Gallery" class="w-full hover:scale-105 transition-transform duration-500">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Info Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-slate-50 rounded-3xl p-8 sticky top-32">
                        <h3 class="font-heading text-xl font-bold text-slate-900 mb-6">
                            {{ $locale === 'id' ? 'Informasi Proyek' : 'Project Information' }}
                        </h3>
                        
                        <div class="space-y-6">
                            <div>
                                <h4 class="text-xs uppercase tracking-wider text-slate-500 font-bold mb-1">
                                    {{ $locale === 'id' ? 'Klien' : 'Client' }}
                                </h4>
                                <p class="text-slate-900 font-semibold">{{ $portfolio->client ?? '-' }}</p>
                            </div>
                            
                            <div>
                                <h4 class="text-xs uppercase tracking-wider text-slate-500 font-bold mb-1">
                                    {{ $locale === 'id' ? 'Kategori' : 'Category' }}
                                </h4>
                                <p class="text-slate-900 font-semibold">{{ $portfolio->category ?? '-' }}</p>
                            </div>
                            
                            <div>
                                <h4 class="text-xs uppercase tracking-wider text-slate-500 font-bold mb-1">
                                    {{ $locale === 'id' ? 'Tanggal' : 'Date' }}
                                </h4>
                                <p class="text-slate-900 font-semibold">{{ $portfolio->project_date ? $portfolio->project_date->format('M d, Y') : '-' }}</p>
                            </div>

                            @if($portfolio->project_url)
                                <div class="pt-6 border-t border-slate-200">
                                    <a href="{{ $portfolio->project_url }}" target="_blank" class="flex items-center justify-center gap-2 w-full bg-slate-900 text-white px-6 py-3 rounded-xl font-semibold hover:bg-primary-600 transition-all">
                                        {{ $locale === 'id' ? 'Kunjungi Situs' : 'Visit Website' }}
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                        </svg>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Portfolios -->
            @if($relatedPortfolios->count() > 0)
                <div class="mt-24 pt-16 border-t border-slate-100">
                    <h3 class="font-heading text-2xl font-bold text-slate-900 mb-8">
                        {{ $locale === 'id' ? 'Proyek Lainnya' : 'Other Projects' }}
                    </h3>
                    <div class="grid md:grid-cols-3 gap-8">
                        @foreach($relatedPortfolios as $related)
                            <a href="{{ route('portfolio.show', $related->slug) }}" class="group block">
                                <div class="rounded-2xl overflow-hidden aspect-video relative mb-4">
                                    @if($related->image)
                                        <img src="{{ Storage::url($related->image) }}" alt="{{ $related->getTranslatedTitle($locale) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full bg-slate-100"></div>
                                    @endif
                                </div>
                                <h4 class="font-heading font-semibold text-slate-900 group-hover:text-primary-600 transition-colors">
                                    {{ $related->getTranslatedTitle($locale) }}
                                </h4>
                                <p class="text-slate-500 text-sm">{{ $related->category }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
