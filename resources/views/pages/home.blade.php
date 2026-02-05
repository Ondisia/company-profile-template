@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', $locale === 'id' ? 'Beranda - Company' : 'Home - Company')

@section('content')
    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
        <!-- Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-800 to-primary-900"></div>
        <div class="absolute inset-0 opacity-30">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%239C92AC&quot; fill-opacity=&quot;0.1&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>
        
        <!-- Floating Elements -->
        <div class="absolute top-1/4 left-1/4 w-72 h-72 bg-primary-500/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl animate-pulse delay-1000"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
            <span class="inline-block px-4 py-2 bg-primary-500/20 text-primary-300 text-sm font-medium rounded-full mb-8 animate-fade-in">
                🚀 {{ $locale === 'id' ? 'Selamat Datang di Perusahaan Kami' : 'Welcome to Our Company' }}
            </span>
            
            <h1 class="font-heading text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold text-white mb-6 leading-tight">
                {{ $locale === 'id' ? 'Membangun Masa Depan' : 'Building the Future' }}
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-400 to-blue-400">
                    {{ $locale === 'id' ? 'Digital Anda' : 'of Digital' }}
                </span>
            </h1>
            
            <p class="text-lg sm:text-xl text-slate-300 max-w-2xl mx-auto mb-10">
                {{ $locale === 'id' 
                    ? 'Kami menyediakan solusi digital inovatif untuk mengembangkan bisnis Anda ke level berikutnya dengan teknologi terkini.'
                    : 'We provide innovative digital solutions to grow your business to the next level with cutting-edge technology.' }}
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('services') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-primary-600 to-primary-500 text-white px-8 py-4 rounded-xl font-semibold shadow-xl shadow-primary-500/25 hover:shadow-primary-500/40 hover:scale-105 transition-all duration-300">
                    {{ $locale === 'id' ? 'Lihat Layanan' : 'Explore Services' }}
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 bg-white/10 backdrop-blur text-white border border-white/20 px-8 py-4 rounded-xl font-semibold hover:bg-white/20 transition-all duration-300">
                    {{ $locale === 'id' ? 'Hubungi Kami' : 'Contact Us' }}
                </a>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
            <svg class="w-6 h-6 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>

    <!-- Services Preview -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-3 py-1 bg-primary-100 text-primary-600 text-sm font-medium rounded-full mb-4">
                    {{ $locale === 'id' ? 'Layanan Kami' : 'Our Services' }}
                </span>
                <h2 class="font-heading text-3xl sm:text-4xl font-bold text-slate-900 mb-4">
                    {{ $locale === 'id' ? 'Apa yang Kami Tawarkan' : 'What We Offer' }}
                </h2>
                <p class="text-slate-600 max-w-2xl mx-auto">
                    {{ $locale === 'id' 
                        ? 'Kami menyediakan berbagai layanan profesional untuk memenuhi kebutuhan bisnis Anda.'
                        : 'We provide various professional services to meet your business needs.' }}
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($services as $service)
                    <div class="group bg-slate-50 rounded-2xl p-8 hover:bg-white hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300 border border-transparent hover:border-slate-100">
                        <div class="w-14 h-14 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <span class="text-2xl">{{ $service->icon ?? '💼' }}</span>
                        </div>
                        <h3 class="font-heading text-xl font-semibold text-slate-900 mb-3">
                            {{ $service->getTranslatedTitle($locale) }}
                        </h3>
                        <p class="text-slate-600 leading-relaxed">
                            {{ Str::limit($service->getTranslatedDescription($locale), 120) }}
                        </p>
                        <a href="{{ route('services.show', $service->slug) }}" class="inline-flex items-center gap-2 text-primary-600 font-medium mt-4 group-hover:gap-3 transition-all">
                            {{ $locale === 'id' ? 'Selengkapnya' : 'Learn More' }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>
                @empty
                    @for($i = 0; $i < 3; $i++)
                        <div class="bg-slate-50 rounded-2xl p-8">
                            <div class="w-14 h-14 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center mb-6">
                                <span class="text-2xl">{{ ['💻', '🎨', '📱'][$i] }}</span>
                            </div>
                            <h3 class="font-heading text-xl font-semibold text-slate-900 mb-3">
                                {{ ['Web Development', 'UI/UX Design', 'Mobile Apps'][$i] }}
                            </h3>
                            <p class="text-slate-600 leading-relaxed">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt.
                            </p>
                        </div>
                    @endfor
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-primary-600 font-semibold hover:gap-3 transition-all">
                    {{ $locale === 'id' ? 'Lihat Semua Layanan' : 'View All Services' }}
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-gradient-to-br from-primary-600 to-primary-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="font-heading text-4xl sm:text-5xl font-bold text-white mb-2">50+</div>
                    <div class="text-primary-100">{{ $locale === 'id' ? 'Proyek Selesai' : 'Projects Completed' }}</div>
                </div>
                <div class="text-center">
                    <div class="font-heading text-4xl sm:text-5xl font-bold text-white mb-2">30+</div>
                    <div class="text-primary-100">{{ $locale === 'id' ? 'Klien Puas' : 'Happy Clients' }}</div>
                </div>
                <div class="text-center">
                    <div class="font-heading text-4xl sm:text-5xl font-bold text-white mb-2">5+</div>
                    <div class="text-primary-100">{{ $locale === 'id' ? 'Tahun Pengalaman' : 'Years Experience' }}</div>
                </div>
                <div class="text-center">
                    <div class="font-heading text-4xl sm:text-5xl font-bold text-white mb-2">10+</div>
                    <div class="text-primary-100">{{ $locale === 'id' ? 'Tim Ahli' : 'Expert Team' }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Preview -->
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-3 py-1 bg-primary-100 text-primary-600 text-sm font-medium rounded-full mb-4">
                    {{ $locale === 'id' ? 'Portofolio' : 'Portfolio' }}
                </span>
                <h2 class="font-heading text-3xl sm:text-4xl font-bold text-slate-900 mb-4">
                    {{ $locale === 'id' ? 'Proyek Terbaru Kami' : 'Our Recent Projects' }}
                </h2>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($portfolios as $portfolio)
                    <a href="{{ route('portfolio.show', $portfolio->slug) }}" class="group block bg-white rounded-2xl overflow-hidden shadow-lg shadow-slate-200/50 hover:shadow-xl transition-all duration-300">
                        <div class="aspect-video bg-slate-200 relative overflow-hidden">
                            @if($portfolio->image)
                                <img src="{{ Storage::url($portfolio->image) }}" alt="{{ $portfolio->getTranslatedTitle($locale) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-primary-400 to-primary-600"></div>
                            @endif
                        </div>
                        <div class="p-6">
                            <span class="text-sm text-primary-600 font-medium">{{ $portfolio->category }}</span>
                            <h3 class="font-heading text-lg font-semibold text-slate-900 mt-2 group-hover:text-primary-600 transition-colors">
                                {{ $portfolio->getTranslatedTitle($locale) }}
                            </h3>
                        </div>
                    </a>
                @empty
                    @for($i = 0; $i < 3; $i++)
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg shadow-slate-200/50">
                            <div class="aspect-video bg-gradient-to-br from-primary-400 to-primary-600"></div>
                            <div class="p-6">
                                <span class="text-sm text-primary-600 font-medium">Web Development</span>
                                <h3 class="font-heading text-lg font-semibold text-slate-900 mt-2">Sample Project {{ $i + 1 }}</h3>
                            </div>
                        </div>
                    @endfor
                @endforelse
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-3 py-1 bg-primary-100 text-primary-600 text-sm font-medium rounded-full mb-4">
                    {{ $locale === 'id' ? 'Testimoni' : 'Testimonials' }}
                </span>
                <h2 class="font-heading text-3xl sm:text-4xl font-bold text-slate-900 mb-4">
                    {{ $locale === 'id' ? 'Apa Kata Klien Kami' : 'What Our Clients Say' }}
                </h2>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($testimonials as $testimonial)
                    <div class="bg-slate-50 rounded-2xl p-8 relative">
                        <div class="absolute top-6 right-6 text-5xl text-primary-200">"</div>
                        <div class="flex items-center gap-1 mb-4">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="w-5 h-5 {{ $i < $testimonial->rating ? 'text-yellow-400' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                            @endfor
                        </div>
                        <p class="text-slate-600 leading-relaxed mb-6 relative z-10">
                            "{{ $testimonial->getTranslatedContent($locale) }}"
                        </p>
                        <div class="flex items-center gap-4">
                            @if($testimonial->image)
                                <img src="{{ Storage::url($testimonial->image) }}" alt="{{ $testimonial->name }}" class="w-12 h-12 rounded-full object-cover">
                            @else
                                <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center">
                                    <span class="text-primary-600 font-semibold">{{ substr($testimonial->name, 0, 1) }}</span>
                                </div>
                            @endif
                            <div>
                                <div class="font-semibold text-slate-900">{{ $testimonial->name }}</div>
                                <div class="text-sm text-slate-500">{{ $testimonial->position }} {{ $testimonial->company ? '- ' . $testimonial->company : '' }}</div>
                            </div>
                        </div>
                    </div>
                @empty
                    @for($i = 0; $i < 3; $i++)
                        <div class="bg-slate-50 rounded-2xl p-8 relative">
                            <div class="absolute top-6 right-6 text-5xl text-primary-200">"</div>
                            <div class="flex items-center gap-1 mb-4">
                                @for($j = 0; $j < 5; $j++)
                                    <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-slate-600 leading-relaxed mb-6 relative z-10">
                                "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore."
                            </p>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center">
                                    <span class="text-primary-600 font-semibold">{{ ['J', 'S', 'M'][$i] }}</span>
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-900">{{ ['John Doe', 'Sarah Smith', 'Michael Lee'][$i] }}</div>
                                    <div class="text-sm text-slate-500">{{ ['CEO', 'Marketing Director', 'CTO'][$i] }} - Company</div>
                                </div>
                            </div>
                        </div>
                    @endfor
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 bg-gradient-to-br from-slate-900 via-slate-800 to-primary-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary-500 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-blue-500 rounded-full blur-3xl"></div>
        </div>
        
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">
                {{ $locale === 'id' ? 'Siap Memulai Proyek Anda?' : 'Ready to Start Your Project?' }}
            </h2>
            <p class="text-lg text-slate-300 mb-10 max-w-2xl mx-auto">
                {{ $locale === 'id' 
                    ? 'Hubungi kami sekarang dan dapatkan konsultasi gratis untuk kebutuhan bisnis Anda.'
                    : 'Contact us now and get a free consultation for your business needs.' }}
            </p>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-white text-slate-900 px-8 py-4 rounded-xl font-semibold shadow-xl hover:bg-slate-100 hover:scale-105 transition-all duration-300">
                {{ $locale === 'id' ? 'Mulai Sekarang' : 'Get Started' }}
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>
        </div>
    </section>
@endsection
