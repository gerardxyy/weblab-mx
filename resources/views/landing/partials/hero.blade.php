{{-- ─── Hero ─────────────────────────────────────────────────────────────── --}}
<section class="relative bg-slate-950 text-white overflow-hidden">

    {{-- Background grid --}}
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff08_1px,transparent_1px),linear-gradient(to_bottom,#ffffff08_1px,transparent_1px)] bg-[size:64px_64px]"></div>

    {{-- Gradient glow --}}
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[400px] bg-indigo-600/20 rounded-full blur-3xl pointer-events-none"></div>

    {{-- Aurora orbs --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="aurora-orb aurora-orb--1"></div>
        <div class="aurora-orb aurora-orb--2"></div>
        <div class="aurora-orb aurora-orb--3"></div>
        <div class="aurora-orb aurora-orb--4"></div>
    </div>

    <div class="relative max-w-6xl mx-auto px-6 pt-24 pb-20 md:pt-32 md:pb-28">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- Copy --}}
            <div>
                {{-- Badge --}}
                <span data-animate="fade-up"
                      class="inline-flex items-center gap-2 text-xs font-semibold text-indigo-400 uppercase tracking-widest mb-6 bg-indigo-400/10 px-3 py-1.5 rounded-full border border-indigo-400/20">
                    <span class="w-1.5 h-1.5 bg-indigo-400 rounded-full animate-ping-slow"></span>
                    {{ __('landing.hero.badge') }}
                </span>

                {{-- H1 --}}
                <h1 data-animate="fade-up" style="transition-delay:140ms"
                    class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight tracking-tight mb-6">
                    {{ __('landing.hero.h1_before_accent') }}<br>
                    <span class="text-indigo-400 accent-in">{{ __('landing.hero.h1_accent') }}</span> {{ __('landing.hero.h1_after_accent') }}<br>
                    {{ __('landing.hero.h1_last_line') }}
                </h1>

                {{-- Description --}}
                <p data-animate="fade-up" style="transition-delay:260ms"
                   class="text-lg text-slate-400 leading-relaxed mb-10 max-w-lg">
                    {{ __('landing.hero.description') }}
                </p>

                {{-- CTAs --}}
                <div data-animate="fade-up" style="transition-delay:370ms"
                     class="flex flex-wrap gap-4">
                    <a href="#portfolio"
                       class="btn-press inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-6 py-3 rounded-xl transition-colors">
                        {{ __('landing.hero.cta_primary') }}
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                        </svg>
                    </a>
                    <a href="#contact"
                       class="btn-press inline-flex items-center gap-2 border border-slate-700 hover:border-slate-500 text-slate-300 hover:text-white font-semibold px-6 py-3 rounded-xl transition-colors">
                        {{ __('landing.hero.cta_secondary') }}
                    </a>
                </div>
            </div>

            {{-- Browser mockup --}}
            <div data-animate="fade-left" style="transition-delay:200ms" class="hidden lg:block">
                <div class="relative bg-slate-900 rounded-2xl border border-slate-800 shadow-2xl overflow-hidden">
                    {{-- Browser chrome --}}
                    <div class="flex items-center gap-2 px-4 py-3 bg-slate-800/80 border-b border-slate-700">
                        <div class="flex gap-1.5">
                            <div class="w-3 h-3 rounded-full bg-red-500/80"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500/80"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500/80"></div>
                        </div>
                        <div class="flex-1 bg-slate-700 rounded-md text-xs text-slate-400 px-3 py-1 ml-2">
                            laburger.mx
                        </div>
                    </div>
                    {{-- Simulated page content --}}
                    <div class="p-0 bg-amber-950 aspect-video relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-orange-900 via-red-900 to-slate-900"></div>
                        <div class="relative p-8 flex flex-col justify-end h-full">
                            <div class="w-24 h-2.5 bg-orange-400/80 rounded mb-2"></div>
                            <div class="w-40 h-4 bg-white/90 rounded mb-3"></div>
                            <div class="w-32 h-2 bg-white/40 rounded mb-1"></div>
                            <div class="w-24 h-2 bg-white/30 rounded mb-6"></div>
                            <div class="flex gap-3">
                                <div class="w-24 h-8 bg-orange-500 rounded-lg"></div>
                                <div class="w-20 h-8 border border-white/30 rounded-lg"></div>
                            </div>
                        </div>
                        <div class="absolute top-6 right-8 text-5xl opacity-40">🍔</div>
                    </div>
                </div>

                {{-- Floating metric card --}}
                <div data-animate="fade-in" style="transition-delay:520ms"
                     class="absolute top-8 -right-4">
                    <div class="animate-float bg-white rounded-xl shadow-xl p-3 flex items-center gap-3 border border-slate-100">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">{{ __('landing.hero.conversions_label') }}</p>
                            <p class="text-sm font-bold text-slate-900">+340%</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Stats bar --}}
        <div class="grid grid-cols-3 gap-8 mt-20 pt-10 border-t border-slate-800" data-stagger="140">
            <div data-animate="fade-up">
                <p class="text-3xl font-bold text-white mb-1" data-counter>{{ __('landing.hero.stat_projects_value') }}</p>
                <p class="text-sm text-slate-500">{{ __('landing.hero.stat_projects_label') }}</p>
            </div>
            <div data-animate="fade-up">
                <p class="text-3xl font-bold text-white mb-1" data-counter>{{ __('landing.hero.stat_sat_value') }}</p>
                <p class="text-sm text-slate-500">{{ __('landing.hero.stat_sat_label') }}</p>
            </div>
            <div data-animate="fade-up">
                <p class="text-3xl font-bold text-white mb-1" data-counter>{{ __('landing.hero.stat_years_value') }}</p>
                <p class="text-sm text-slate-500">{{ __('landing.hero.stat_years_label') }}</p>
            </div>
        </div>
    </div>
</section>
