@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', ($locale === 'id' ? 'Layanan' : 'Services') . ' - Company')

@section('content')
    <!-- Page Header -->
    <section class="pt-32 pb-16 bg-gradient-to-br from-slate-900 via-slate-800 to-primary-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary-500 rounded-full blur-3xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-heading text-4xl sm:text-5xl font-bold text-white mb-4">
                {{ $locale === 'id' ? 'Layanan Kami' : 'Our Services' }}
            </h1>
            <p class="text-lg text-slate-300 max-w-2xl mx-auto">
                {{ $locale === 'id' 
                    ? 'Kami menyediakan berbagai layanan profesional untuk memenuhi kebutuhan bisnis Anda.'
                    : 'We provide various professional services to meet your business needs.' }}
            </p>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($services as $service)
                    <div class="group bg-slate-50 rounded-2xl p-8 hover:bg-white hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300 border border-transparent hover:border-slate-100">
                        <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <span class="text-3xl">{{ $service->icon ?? '💼' }}</span>
                        </div>
                        <h3 class="font-heading text-xl font-semibold text-slate-900 mb-4">
                            {{ $service->getTranslatedTitle($locale) }}
                        </h3>
                        <p class="text-slate-600 leading-relaxed mb-6">
                            {{ $service->getTranslatedDescription($locale) }}
                        </p>
                        <a href="{{ route('services.show', $service->slug) }}" class="inline-flex items-center gap-2 text-primary-600 font-medium group-hover:gap-3 transition-all">
                            {{ $locale === 'id' ? 'Selengkapnya' : 'Learn More' }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>
                @empty
                    @php
                        $demoServices = [
                            ['icon' => '💻', 'title' => ['en' => 'Web Development', 'id' => 'Pengembangan Web'], 'desc' => ['en' => 'Custom web applications built with modern technologies.', 'id' => 'Aplikasi web kustom dengan teknologi modern.']],
                            ['icon' => '🎨', 'title' => ['en' => 'UI/UX Design', 'id' => 'Desain UI/UX'], 'desc' => ['en' => 'Beautiful and intuitive user interface designs.', 'id' => 'Desain antarmuka yang indah dan intuitif.']],
                            ['icon' => '📱', 'title' => ['en' => 'Mobile Apps', 'id' => 'Aplikasi Mobile'], 'desc' => ['en' => 'Native and cross-platform mobile applications.', 'id' => 'Aplikasi mobile native dan cross-platform.']],
                            ['icon' => '🔒', 'title' => ['en' => 'Cybersecurity', 'id' => 'Keamanan Siber'], 'desc' => ['en' => 'Protect your digital assets from threats.', 'id' => 'Lindungi aset digital Anda dari ancaman.']],
                            ['icon' => '☁️', 'title' => ['en' => 'Cloud Solutions', 'id' => 'Solusi Cloud'], 'desc' => ['en' => 'Scalable cloud infrastructure and services.', 'id' => 'Infrastruktur cloud yang skalabel.']],
                            ['icon' => '📊', 'title' => ['en' => 'Data Analytics', 'id' => 'Analitik Data'], 'desc' => ['en' => 'Turn your data into actionable insights.', 'id' => 'Ubah data menjadi wawasan yang dapat ditindaklanjuti.']],
                        ];
                    @endphp
                    @foreach($demoServices as $service)
                        <div class="group bg-slate-50 rounded-2xl p-8 hover:bg-white hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300 border border-transparent hover:border-slate-100">
                            <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                                <span class="text-3xl">{{ $service['icon'] }}</span>
                            </div>
                            <h3 class="font-heading text-xl font-semibold text-slate-900 mb-4">
                                {{ $service['title'][$locale] ?? $service['title']['en'] }}
                            </h3>
                            <p class="text-slate-600 leading-relaxed mb-6">
                                {{ $service['desc'][$locale] ?? $service['desc']['en'] }}
                            </p>
                            <span class="inline-flex items-center gap-2 text-primary-600 font-medium">
                                {{ $locale === 'id' ? 'Selengkapnya' : 'Learn More' }}
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </span>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-20 bg-gradient-to-br from-primary-600 to-primary-700">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-heading text-3xl sm:text-4xl font-bold text-white mb-6">
                {{ $locale === 'id' ? 'Butuh Layanan Khusus?' : 'Need Custom Services?' }}
            </h2>
            <p class="text-lg text-primary-100 mb-8">
                {{ $locale === 'id' 
                    ? 'Hubungi kami untuk konsultasi gratis dan dapatkan solusi terbaik untuk kebutuhan Anda.'
                    : 'Contact us for a free consultation and get the best solution for your needs.' }}
            </p>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-white text-primary-600 px-8 py-4 rounded-xl font-semibold shadow-xl hover:bg-slate-100 hover:scale-105 transition-all duration-300">
                {{ $locale === 'id' ? 'Hubungi Kami' : 'Contact Us' }}
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>
        </div>
    </section>
@endsection
