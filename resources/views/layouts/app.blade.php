<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ __('landing.meta.description') }}">
    <title>@yield('title', __('landing.meta.title'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet"/>

    {{-- Anti-flash: apply saved theme before first paint --}}
    <script>if(localStorage.theme==='dark'||(!('theme'in localStorage)&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.classList.add('dark')}</script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-white dark:bg-slate-950 text-slate-900 dark:text-white antialiased">

    {{-- Navbar --}}
    <header class="fixed top-0 inset-x-0 z-50 bg-white/90 dark:bg-slate-950/90 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800/80">
        <nav class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">

            {{-- Logo + dark toggle --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-semibold dark:text-white">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5"/>
                        </svg>
                    </div>
                    <span>WebLab <span class="text-indigo-600 dark:text-indigo-400">MX</span></span>
                </a>

                {{-- Dark mode toggle --}}
                <button id="dark-toggle"
                        class="dark-toggle relative w-8 h-8 rounded-lg flex items-center justify-center overflow-hidden
                               text-slate-500 hover:text-slate-800 hover:bg-slate-100
                               dark:text-slate-400 dark:hover:text-white dark:hover:bg-slate-800
                               transition-colors"
                        aria-label="Toggle dark mode">
                    <span class="icon-sun">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/>
                        </svg>
                    </span>
                    <span class="icon-moon">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/>
                        </svg>
                    </span>
                </button>
            </div>

            <div class="hidden md:flex items-center gap-8">
                <a href="#services"  class="text-sm text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">{{ __('landing.nav.services') }}</a>
                <a href="#portfolio" class="text-sm text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">{{ __('landing.nav.portfolio') }}</a>
                <a href="#contact"   class="text-sm text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">{{ __('landing.nav.contact') }}</a>

                {{-- Language toggle --}}
                @php $currentLocale = app()->getLocale(); @endphp
                <div class="flex items-center gap-1 bg-slate-100 dark:bg-slate-800 rounded-lg p-1 text-xs font-semibold">
                    <a href="{{ route('lang.switch', 'en') }}"
                       class="px-2.5 py-1 rounded-md transition-colors {{ $currentLocale === 'en' ? 'bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-sm' : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200' }}">
                        EN
                    </a>
                    <a href="{{ route('lang.switch', 'es') }}"
                       class="px-2.5 py-1 rounded-md transition-colors {{ $currentLocale === 'es' ? 'bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-sm' : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200' }}">
                        ES
                    </a>
                </div>

                <a href="#contact" class="text-sm bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition-colors font-medium">{{ __('landing.nav.get_quote') }}</a>
            </div>

            <button id="mobile-menu-btn" class="md:hidden p-2 rounded-md text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                <svg id="icon-open"  class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg id="icon-close" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
        </nav>

        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950">
            <div class="max-w-6xl mx-auto px-6 py-4 flex flex-col gap-3">
                <a href="#services"  class="text-sm text-slate-600 dark:text-slate-300 py-2">{{ __('landing.nav.services') }}</a>
                <a href="#portfolio" class="text-sm text-slate-600 dark:text-slate-300 py-2">{{ __('landing.nav.portfolio') }}</a>
                <a href="#contact"   class="text-sm text-slate-600 dark:text-slate-300 py-2">{{ __('landing.nav.contact') }}</a>

                {{-- Mobile language toggle --}}
                <div class="flex items-center gap-2 py-1">
                    <span class="text-xs text-slate-400 font-medium">Lang:</span>
                    <a href="{{ route('lang.switch', 'en') }}"
                       class="text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors {{ $currentLocale === 'en' ? 'bg-indigo-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                        EN
                    </a>
                    <a href="{{ route('lang.switch', 'es') }}"
                       class="text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors {{ $currentLocale === 'es' ? 'bg-indigo-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                        ES
                    </a>
                </div>

                <a href="#contact" class="text-sm bg-indigo-600 text-white px-4 py-2.5 rounded-lg text-center font-medium mt-1">{{ __('landing.nav.get_quote') }}</a>
            </div>
        </div>
    </header>

    <main class="pt-16">
        @yield('content')
    </main>

    {{-- Footer (always dark — no changes needed) --}}
    <footer class="bg-slate-950 text-slate-400 pt-16 pb-8">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-2.5 font-semibold mb-4">
                        <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5"/>
                            </svg>
                        </div>
                        <span class="text-white">WebLab <span class="text-indigo-400">MX</span></span>
                    </div>
                    <p class="text-sm text-slate-500 max-w-xs leading-relaxed">{{ __('landing.footer.tagline') }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-300 uppercase tracking-widest mb-4">{{ __('landing.footer.services_heading') }}</p>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#services" class="hover:text-white transition-colors">Web Basic</a></li>
                        <li><a href="#services" class="hover:text-white transition-colors">Web Pro</a></li>
                        <li><a href="#services" class="hover:text-white transition-colors">{{ app()->getLocale() === 'es' ? 'Automatización' : 'Automation' }}</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-300 uppercase tracking-widest mb-4">{{ __('landing.footer.contact_heading') }}</p>
                    <ul class="space-y-3 text-sm">
                        <li><a href="mailto:hello@weblab.mx" class="hover:text-white transition-colors">hello@weblab.mx</a></li>
                        <li><a href="#contact" class="hover:text-white transition-colors">{{ __('landing.footer.get_quote') }}</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-900 pt-8 text-xs text-slate-600">
                © {{ date('Y') }} WebLab MX. {{ __('landing.footer.rights') }}
            </div>
        </div>
    </footer>


    @stack('scripts')
</body>
</html>
