@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', ($locale === 'id' ? 'Tentang Kami' : 'About Us') . ' - Company')

@section('content')
    <!-- Page Header -->
    <section class="pt-32 pb-16 bg-gradient-to-br from-slate-900 via-slate-800 to-primary-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary-500 rounded-full blur-3xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-heading text-4xl sm:text-5xl font-bold text-white mb-4">
                {{ $locale === 'id' ? 'Tentang Kami' : 'About Us' }}
            </h1>
            <p class="text-lg text-slate-300 max-w-2xl mx-auto">
                {{ $locale === 'id' 
                    ? 'Kenali lebih dekat tentang perusahaan kami dan komitmen kami untuk memberikan yang terbaik.'
                    : 'Get to know more about our company and our commitment to delivering excellence.' }}
            </p>
        </div>
    </section>

    <!-- About Content -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <span class="inline-block px-3 py-1 bg-primary-100 text-primary-600 text-sm font-medium rounded-full mb-6">
                        {{ $locale === 'id' ? 'Cerita Kami' : 'Our Story' }}
                    </span>
                    <h2 class="font-heading text-3xl sm:text-4xl font-bold text-slate-900 mb-6">
                        {{ $locale === 'id' ? 'Membangun Solusi Digital Sejak 2019' : 'Building Digital Solutions Since 2019' }}
                    </h2>
                    <p class="text-slate-600 leading-relaxed mb-6">
                        {{ $locale === 'id' 
                            ? 'Kami adalah tim profesional yang berdedikasi untuk membantu bisnis berkembang melalui solusi digital inovatif. Dengan pengalaman bertahun-tahun, kami telah melayani berbagai klien dari berbagai industri.'
                            : 'We are a team of dedicated professionals committed to helping businesses grow through innovative digital solutions. With years of experience, we have served various clients from different industries.' }}
                    </p>
                    <p class="text-slate-600 leading-relaxed mb-8">
                        {{ $locale === 'id' 
                            ? 'Fokus kami adalah memberikan hasil yang berkualitas tinggi dengan pendekatan yang personal dan berorientasi pada hasil.'
                            : 'Our focus is to deliver high-quality results with a personal and results-oriented approach.' }}
                    </p>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-primary-600 to-primary-500 text-white px-6 py-3 rounded-xl font-medium shadow-lg shadow-primary-500/25 hover:shadow-primary-500/40 transition-all">
                        {{ $locale === 'id' ? 'Hubungi Kami' : 'Contact Us' }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                </div>
                <div class="relative">
                    <div class="aspect-square bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl"></div>
                    <div class="absolute -bottom-8 -left-8 w-48 h-48 bg-slate-900 rounded-2xl flex items-center justify-center text-white">
                        <div class="text-center">
                            <div class="font-heading text-4xl font-bold">5+</div>
                            <div class="text-sm text-slate-400">{{ $locale === 'id' ? 'Tahun' : 'Years' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-white rounded-2xl p-10 shadow-lg shadow-slate-200/50">
                    <div class="w-14 h-14 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <h3 class="font-heading text-2xl font-bold text-slate-900 mb-4">
                        {{ $locale === 'id' ? 'Visi Kami' : 'Our Vision' }}
                    </h3>
                    <p class="text-slate-600 leading-relaxed">
                        {{ $locale === 'id' 
                            ? 'Menjadi perusahaan digital terdepan yang memberikan solusi inovatif dan berkualitas untuk membantu bisnis berkembang di era digital.'
                            : 'To become a leading digital company that provides innovative and quality solutions to help businesses grow in the digital era.' }}
                    </p>
                </div>
                <div class="bg-white rounded-2xl p-10 shadow-lg shadow-slate-200/50">
                    <div class="w-14 h-14 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="font-heading text-2xl font-bold text-slate-900 mb-4">
                        {{ $locale === 'id' ? 'Misi Kami' : 'Our Mission' }}
                    </h3>
                    <p class="text-slate-600 leading-relaxed">
                        {{ $locale === 'id' 
                            ? 'Memberikan layanan profesional dengan standar kualitas tinggi, membangun hubungan jangka panjang dengan klien, dan terus berinovasi mengikuti perkembangan teknologi.'
                            : 'To provide professional services with high quality standards, build long-term relationships with clients, and continue to innovate following technological developments.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-3 py-1 bg-primary-100 text-primary-600 text-sm font-medium rounded-full mb-4">
                    {{ $locale === 'id' ? 'Nilai Kami' : 'Our Values' }}
                </span>
                <h2 class="font-heading text-3xl sm:text-4xl font-bold text-slate-900">
                    {{ $locale === 'id' ? 'Nilai yang Kami Pegang' : 'Values We Hold' }}
                </h2>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @php
                    $values = [
                        ['icon' => '💎', 'title' => ['en' => 'Quality', 'id' => 'Kualitas'], 'desc' => ['en' => 'We deliver excellence in every project', 'id' => 'Kami memberikan keunggulan di setiap proyek']],
                        ['icon' => '🤝', 'title' => ['en' => 'Trust', 'id' => 'Kepercayaan'], 'desc' => ['en' => 'Building lasting relationships with clients', 'id' => 'Membangun hubungan jangka panjang dengan klien']],
                        ['icon' => '🚀', 'title' => ['en' => 'Innovation', 'id' => 'Inovasi'], 'desc' => ['en' => 'Always exploring new technologies', 'id' => 'Selalu mengeksplorasi teknologi baru']],
                        ['icon' => '⏰', 'title' => ['en' => 'Commitment', 'id' => 'Komitmen'], 'desc' => ['en' => 'Delivering on time, every time', 'id' => 'Tepat waktu, setiap saat']],
                    ];
                @endphp

                @foreach($values as $value)
                    <div class="text-center">
                        <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4 text-3xl">
                            {{ $value['icon'] }}
                        </div>
                        <h3 class="font-heading text-lg font-semibold text-slate-900 mb-2">{{ $value['title'][$locale] }}</h3>
                        <p class="text-slate-600 text-sm">{{ $value['desc'][$locale] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
