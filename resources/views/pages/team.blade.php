@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', ($locale === 'id' ? 'Tim Kami' : 'Our Team') . ' - Company')

@section('content')
    <!-- Page Header -->
    <section class="pt-32 pb-16 bg-gradient-to-br from-slate-900 via-slate-800 to-primary-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 right-0 w-96 h-96 bg-primary-500 rounded-full blur-3xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-heading text-4xl sm:text-5xl font-bold text-white mb-4">
                {{ $locale === 'id' ? 'Tim Kami' : 'Our Team' }}
            </h1>
            <p class="text-lg text-slate-300 max-w-2xl mx-auto">
                {{ $locale === 'id' 
                    ? 'Kenali tim profesional kami yang berdedikasi untuk memberikan yang terbaik.'
                    : 'Meet our professional team dedicated to delivering the best.' }}
            </p>
        </div>
    </section>

    <!-- Team Grid -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($teamMembers as $member)
                    <div class="group text-center">
                        <div class="relative mb-6 overflow-hidden rounded-2xl">
                            @if($member->image)
                                <img src="{{ Storage::url($member->image) }}" alt="{{ $member->name }}" class="w-full aspect-square object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full aspect-square bg-gradient-to-br from-primary-400 to-primary-600"></div>
                            @endif
                            @if($member->social_links)
                                <div class="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3">
                                    @if(isset($member->social_links['facebook']))
                                        <a href="{{ $member->social_links['facebook'] }}" class="w-10 h-10 bg-white/20 hover:bg-white/40 rounded-full flex items-center justify-center text-white transition-colors" target="_blank">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 36.6 36.6 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z"/></svg>
                                        </a>
                                    @endif
                                    @if(isset($member->social_links['linkedin']))
                                        <a href="{{ $member->social_links['linkedin'] }}" class="w-10 h-10 bg-white/20 hover:bg-white/40 rounded-full flex items-center justify-center text-white transition-colors" target="_blank">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <h3 class="font-heading text-lg font-semibold text-slate-900">{{ $member->name }}</h3>
                        <p class="text-primary-600 text-sm">{{ $member->getTranslatedPosition($locale) }}</p>
                    </div>
                @empty
                    @php
                        $demoTeam = [
                            ['name' => 'John Doe', 'position' => ['en' => 'CEO & Founder', 'id' => 'CEO & Pendiri']],
                            ['name' => 'Jane Smith', 'position' => ['en' => 'CTO', 'id' => 'CTO']],
                            ['name' => 'Michael Lee', 'position' => ['en' => 'Lead Developer', 'id' => 'Lead Developer']],
                            ['name' => 'Sarah Johnson', 'position' => ['en' => 'UI/UX Designer', 'id' => 'Desainer UI/UX']],
                        ];
                    @endphp
                    @foreach($demoTeam as $member)
                        <div class="text-center">
                            <div class="relative mb-6 overflow-hidden rounded-2xl">
                                <div class="w-full aspect-square bg-gradient-to-br from-primary-400 to-primary-600"></div>
                            </div>
                            <h3 class="font-heading text-lg font-semibold text-slate-900">{{ $member['name'] }}</h3>
                            <p class="text-primary-600 text-sm">{{ $member['position'][$locale] ?? $member['position']['en'] }}</p>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>
@endsection
