@php
    $navItems = [
        ['route' => 'home', 'label' => ['en' => 'Home', 'id' => 'Beranda']],
        ['route' => 'about', 'label' => ['en' => 'About', 'id' => 'Tentang']],
        ['route' => 'services', 'label' => ['en' => 'Services', 'id' => 'Layanan']],
        ['route' => 'portfolio', 'label' => ['en' => 'Portfolio', 'id' => 'Portofolio']],
        ['route' => 'team', 'label' => ['en' => 'Team', 'id' => 'Tim']],
        ['route' => 'blog', 'label' => ['en' => 'Blog', 'id' => 'Blog']],
        ['route' => 'contact', 'label' => ['en' => 'Contact', 'id' => 'Kontak']],
    ];
    $locale = app()->getLocale();
@endphp

<header class="fixed top-0 left-0 right-0 z-40 bg-white/80 backdrop-blur-lg border-b border-slate-200/50 transition-all duration-300" id="navbar">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 lg:h-20">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center shadow-lg shadow-primary-500/25 group-hover:shadow-primary-500/40 transition-shadow">
                    <span class="text-white font-heading font-bold text-xl">C</span>
                </div>
                <span class="hidden sm:block font-heading font-bold text-xl text-slate-800">Company</span>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center gap-8">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}" 
                       class="relative text-sm font-medium text-slate-600 hover:text-primary-600 transition-colors py-2 {{ request()->routeIs($item['route']) ? 'text-primary-600' : '' }}">
                        {{ $item['label'][$locale] ?? $item['label']['en'] }}
                        @if(request()->routeIs($item['route']))
                            <span class="absolute bottom-0 left-0 right-0 h-0.5 bg-primary-600 rounded-full"></span>
                        @endif
                    </a>
                @endforeach
            </div>

            <!-- CTA Button -->
            <div class="hidden lg:block">
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-primary-600 to-primary-500 text-white px-5 py-2.5 rounded-xl font-medium text-sm shadow-lg shadow-primary-500/25 hover:shadow-primary-500/40 hover:scale-105 transition-all duration-300">
                    {{ $locale === 'id' ? 'Hubungi Kami' : 'Get in Touch' }}
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button type="button" class="lg:hidden p-2 rounded-lg hover:bg-slate-100 transition-colors" id="mobile-menu-btn" aria-label="Toggle menu">
                <svg class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="lg:hidden hidden" id="mobile-menu">
        <div class="px-4 py-6 space-y-3 bg-white border-t border-slate-200">
            @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}" 
                   class="block px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-100 hover:text-primary-600 transition-colors {{ request()->routeIs($item['route']) ? 'bg-primary-50 text-primary-600' : '' }}">
                    {{ $item['label'][$locale] ?? $item['label']['en'] }}
                </a>
            @endforeach
            <div class="pt-4">
                <a href="{{ route('contact') }}" class="block w-full text-center bg-gradient-to-r from-primary-600 to-primary-500 text-white px-5 py-3 rounded-xl font-medium shadow-lg shadow-primary-500/25">
                    {{ $locale === 'id' ? 'Hubungi Kami' : 'Get in Touch' }}
                </a>
            </div>
        </div>
    </div>
</header>

<script>
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
