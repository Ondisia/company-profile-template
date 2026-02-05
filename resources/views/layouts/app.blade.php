<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', config('app.name', 'Company Profile'))</title>
    <meta name="description" content="@yield('meta_description', 'Professional company profile website')">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-800">
    <!-- Skip to content -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 bg-primary-600 text-white px-4 py-2 rounded-lg z-50">
        Skip to content
    </a>

    @include('layouts.partials.navbar')

    <main id="main-content">
        @yield('content')
    </main>

    @include('layouts.partials.footer')

    <!-- Language Switcher -->
    <div class="fixed bottom-4 right-4 z-50">
        <div class="relative group">
            <button type="button" class="flex items-center gap-2 bg-white shadow-lg rounded-full px-4 py-2 hover:shadow-xl transition-all duration-300 border border-slate-200">
                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                </svg>
                <span class="text-sm font-medium text-slate-700">{{ strtoupper(app()->getLocale()) }}</span>
            </button>
            <div class="absolute bottom-full right-0 mb-2 hidden group-hover:block">
                <div class="bg-white rounded-lg shadow-xl border border-slate-200 overflow-hidden">
                    <a href="?lang=en" class="block px-4 py-2 text-sm hover:bg-slate-100 {{ app()->getLocale() === 'en' ? 'bg-primary-50 text-primary-600' : 'text-slate-700' }}">English</a>
                    <a href="?lang=id" class="block px-4 py-2 text-sm hover:bg-slate-100 {{ app()->getLocale() === 'id' ? 'bg-primary-50 text-primary-600' : 'text-slate-700' }}">Indonesia</a>
                </div>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
