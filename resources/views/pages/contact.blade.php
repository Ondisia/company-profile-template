@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', ($locale === 'id' ? 'Kontak' : 'Contact') . ' - Company')

@section('content')
    <!-- Page Header -->
    <section class="pt-32 pb-16 bg-gradient-to-br from-slate-900 via-slate-800 to-primary-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary-500 rounded-full blur-3xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-heading text-4xl sm:text-5xl font-bold text-white mb-4">
                {{ $locale === 'id' ? 'Hubungi Kami' : 'Contact Us' }}
            </h1>
            <p class="text-lg text-slate-300 max-w-2xl mx-auto">
                {{ $locale === 'id' 
                    ? 'Kami siap membantu Anda. Hubungi kami melalui form atau informasi kontak di bawah.'
                    : 'We are ready to help you. Contact us through the form or contact information below.' }}
            </p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16">
                <!-- Contact Form -->
                <div>
                    <h2 class="font-heading text-2xl font-bold text-slate-900 mb-6">
                        {{ $locale === 'id' ? 'Kirim Pesan' : 'Send a Message' }}
                    </h2>
                    
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-slate-700 mb-2">
                                    {{ $locale === 'id' ? 'Nama Lengkap' : 'Full Name' }} *
                                </label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all @error('name') border-red-500 @enderror">
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                                    {{ $locale === 'id' ? 'Email' : 'Email Address' }} *
                                </label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all @error('email') border-red-500 @enderror">
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-slate-700 mb-2">
                                    {{ $locale === 'id' ? 'No. Telepon' : 'Phone Number' }}
                                </label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                            </div>
                            <div>
                                <label for="company" class="block text-sm font-medium text-slate-700 mb-2">
                                    {{ $locale === 'id' ? 'Perusahaan' : 'Company' }}
                                </label>
                                <input type="text" name="company" id="company" value="{{ old('company') }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                            </div>
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-medium text-slate-700 mb-2">
                                {{ $locale === 'id' ? 'Subjek' : 'Subject' }} *
                            </label>
                            <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                                class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all @error('subject') border-red-500 @enderror">
                            @error('subject')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-slate-700 mb-2">
                                {{ $locale === 'id' ? 'Pesan' : 'Message' }} *
                            </label>
                            <textarea name="message" id="message" rows="5" required
                                class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all resize-none @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-primary-600 to-primary-500 text-white px-8 py-4 rounded-xl font-semibold shadow-lg shadow-primary-500/25 hover:shadow-primary-500/40 hover:scale-[1.02] transition-all duration-300">
                            {{ $locale === 'id' ? 'Kirim Pesan' : 'Send Message' }}
                        </button>
                    </form>
                </div>

                <!-- Contact Info -->
                <div>
                    <h2 class="font-heading text-2xl font-bold text-slate-900 mb-6">
                        {{ $locale === 'id' ? 'Informasi Kontak' : 'Contact Information' }}
                    </h2>
                    
                    <div class="space-y-8">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-900 mb-1">{{ $locale === 'id' ? 'Alamat' : 'Address' }}</h3>
                                <p class="text-slate-600">Jl. Contoh No. 123<br>Jakarta, Indonesia 12345</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-900 mb-1">Email</h3>
                                <a href="mailto:info@company.com" class="text-primary-600 hover:text-primary-700">info@company.com</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-900 mb-1">{{ $locale === 'id' ? 'Telepon' : 'Phone' }}</h3>
                                <a href="tel:+6212345678" class="text-primary-600 hover:text-primary-700">+62 123 456 78</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-900 mb-1">{{ $locale === 'id' ? 'Jam Operasional' : 'Business Hours' }}</h3>
                                <p class="text-slate-600">
                                    {{ $locale === 'id' ? 'Senin - Jumat: 09:00 - 18:00' : 'Monday - Friday: 09:00 - 18:00' }}<br>
                                    {{ $locale === 'id' ? 'Sabtu: 09:00 - 14:00' : 'Saturday: 09:00 - 14:00' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Map Placeholder -->
                    <div class="mt-8 bg-slate-100 rounded-2xl h-64 flex items-center justify-center">
                        <p class="text-slate-500">{{ $locale === 'id' ? 'Peta akan ditampilkan di sini' : 'Map will be displayed here' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
