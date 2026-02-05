@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', ($locale === 'id' ? 'Portofolio' : 'Portfolio') . ' - Company')

@section('content')
    <!-- Page Header -->
    <section class="pt-32 pb-16 bg-gradient-to-br from-slate-900 via-slate-800 to-primary-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary-500 rounded-full blur-3xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-heading text-4xl sm:text-5xl font-bold text-white mb-4">
                {{ $locale === 'id' ? 'Portofolio Kami' : 'Our Portfolio' }}
            </h1>
            <p class="text-lg text-slate-300 max-w-2xl mx-auto">
                {{ $locale === 'id' 
                    ? 'Lihat proyek-proyek yang telah kami kerjakan untuk berbagai klien.'
                    : 'See the projects we have completed for various clients.' }}
            </p>
        </div>
    </section>

    <!-- Portfolio Grid -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($portfolios as $portfolio)
                    <a href="{{ route('portfolio.show', $portfolio->slug) }}" class="group block bg-white rounded-2xl overflow-hidden shadow-lg shadow-slate-200/50 hover:shadow-xl transition-all duration-300">
                        <div class="aspect-video bg-slate-200 relative overflow-hidden">
                            @if($portfolio->image)
                                <img src="{{ Storage::url($portfolio->image) }}" alt="{{ $portfolio->getTranslatedTitle($locale) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-primary-400 to-primary-600"></div>
                            @endif
                            <div class="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="text-white font-medium">{{ $locale === 'id' ? 'Lihat Detail' : 'View Details' }}</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <span class="text-sm text-primary-600 font-medium">{{ $portfolio->category }}</span>
                            <h3 class="font-heading text-lg font-semibold text-slate-900 mt-2 group-hover:text-primary-600 transition-colors">
                                {{ $portfolio->getTranslatedTitle($locale) }}
                            </h3>
                            @if($portfolio->client)
                                <p class="text-slate-500 text-sm mt-2">{{ $portfolio->client }}</p>
                            @endif
                        </div>
                    </a>
                @empty
                    @for($i = 0; $i < 6; $i++)
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg shadow-slate-200/50">
                            <div class="aspect-video bg-gradient-to-br from-primary-{{ 400 + ($i * 50) }} to-primary-600"></div>
                            <div class="p-6">
                                <span class="text-sm text-primary-600 font-medium">{{ ['Web Development', 'Mobile App', 'UI/UX Design'][$i % 3] }}</span>
                                <h3 class="font-heading text-lg font-semibold text-slate-900 mt-2">Project {{ $i + 1 }}</h3>
                                <p class="text-slate-500 text-sm mt-2">Client Name</p>
                            </div>
                        </div>
                    @endfor
                @endforelse
            </div>

            @if(isset($portfolios) && $portfolios->hasPages())
                <div class="mt-12">
                    {{ $portfolios->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
