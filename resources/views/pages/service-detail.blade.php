@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', $service->getTranslatedTitle($locale) . ' - Company')

@section('content')
    <!-- Page Header -->
    <section class="pt-32 pb-16 bg-gradient-to-br from-slate-900 via-slate-800 to-primary-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary-500 rounded-full blur-3xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-heading text-4xl sm:text-5xl font-bold text-white mb-4">
                {{ $service->getTranslatedTitle($locale) }}
            </h1>
            <div class="flex justify-center items-center gap-2 text-primary-300">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ $locale === 'id' ? 'Beranda' : 'Home' }}</a>
                <span>/</span>
                <a href="{{ route('services') }}" class="hover:text-white transition-colors">{{ $locale === 'id' ? 'Layanan' : 'Services' }}</a>
                <span>/</span>
                <span class="text-white">{{ $service->getTranslatedTitle($locale) }}</span>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16">
                <!-- Image -->
                <div class="rounded-3xl overflow-hidden shadow-2xl">
                    @if($service->image)
                        <img src="{{ Storage::url($service->image) }}" alt="{{ $service->getTranslatedTitle($locale) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full aspect-video bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center text-8xl">
                            {{ $service->icon ?? '💼' }}
                        </div>
                    @endif
                </div>

                <!-- Content -->
                <div>
                    <h2 class="font-heading text-3xl font-bold text-slate-900 mb-6">
                        {{ $service->getTranslatedTitle($locale) }}
                    </h2>
                    <div class="prose prose-lg prose-slate max-w-none text-slate-600">
                        {!! $service->getTranslatedContent($locale) ?? $service->getTranslatedDescription($locale) !!}
                    </div>

                    <!-- Benefits / Features Placeholder -->
                    <div class="mt-10 grid sm:grid-cols-2 gap-6">
                        @for($i = 0; $i < 4; $i++)
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center text-primary-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <span class="text-slate-700 font-medium">Feature/Benefit {{ $i + 1 }}</span>
                            </div>
                        @endfor
                    </div>

                    <div class="mt-12">
                        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-primary-600 text-white px-8 py-4 rounded-xl font-semibold shadow-lg shadow-primary-500/25 hover:bg-primary-700 transition-all">
                            {{ $locale === 'id' ? 'Konsultasi Gratis' : 'Free Consultation' }}
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Related Services -->
            @if($relatedServices->count() > 0)
                <div class="mt-24">
                    <h3 class="font-heading text-2xl font-bold text-slate-900 mb-8 text-center">
                        {{ $locale === 'id' ? 'Layanan Terkait' : 'Related Services' }}
                    </h3>
                    <div class="grid md:grid-cols-3 gap-8">
                        @foreach($relatedServices as $related)
                            <a href="{{ route('services.show', $related->slug) }}" class="group bg-slate-50 rounded-2xl p-6 hover:bg-white hover:shadow-xl transition-all border border-transparent hover:border-slate-100">
                                <div class="w-12 h-12 bg-primary-500 rounded-lg flex items-center justify-center mb-4 text-white text-xl">
                                    {{ $related->icon ?? '💼' }}
                                </div>
                                <h4 class="font-heading font-semibold text-slate-900 mb-2 group-hover:text-primary-600 transition-colors">
                                    {{ $related->getTranslatedTitle($locale) }}
                                </h4>
                                <p class="text-slate-600 text-sm line-clamp-2">
                                    {{ $related->getTranslatedDescription($locale) }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
