{{-- ─── Portfolio ─────────────────────────────────────────────────────────── --}}
<section id="portfolio" class="bg-white dark:bg-slate-950 py-24">
    <div class="max-w-6xl mx-auto px-6">

        {{-- Section header --}}
        <div data-animate="fade-up" class="text-center mb-16">
            <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 uppercase tracking-widest">{{ __('landing.portfolio.badge') }}</span>
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white mt-3 mb-4">{{ __('landing.portfolio.heading') }}</h2>
            <p class="text-slate-500 dark:text-slate-400 max-w-xl mx-auto">{{ __('landing.portfolio.description') }}</p>
        </div>

        @foreach($portfolio as $project)
        <div class="bg-slate-950 rounded-3xl overflow-hidden border border-slate-800">
            <div class="grid grid-cols-1 lg:grid-cols-2">

                {{-- Project preview panel --}}
                <div data-animate="fade-right"
                     class="relative bg-gradient-to-br from-orange-900 via-red-900 to-slate-900 p-10 flex flex-col justify-between min-h-80">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-orange-500/10 rounded-full -translate-y-1/2 translate-x-1/4 blur-2xl"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-red-500/10 rounded-full translate-y-1/2 -translate-x-1/4 blur-2xl"></div>

                    <div class="relative">
                        <span class="text-xs font-semibold text-orange-400 uppercase tracking-widest">{{ $project['category'] }}</span>
                        <h3 class="text-3xl font-bold text-white mt-2">{{ $project['name'] }}</h3>
                    </div>

                    {{-- Simulated page mockup --}}
                    <a href="{{ $project['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer"
                       class="block relative mt-8 bg-black/30 rounded-xl border border-white/10 overflow-hidden backdrop-blur-sm transition-transform hover:scale-[1.02]">
                        <div class="flex items-center gap-1.5 px-4 py-2.5 border-b border-white/10">
                            <div class="flex gap-1">
                                <div class="w-2.5 h-2.5 rounded-full bg-red-400/70"></div>
                                <div class="w-2.5 h-2.5 rounded-full bg-yellow-400/70"></div>
                                <div class="w-2.5 h-2.5 rounded-full bg-green-400/70"></div>
                            </div>
                            <div class="flex-1 bg-white/10 rounded text-xs text-white/50 px-3 py-0.5 ml-2">laburger.mx</div>
                        </div>
                        <div class="p-5 space-y-2">
                            <div class="flex gap-3 items-center mb-4">
                                <div class="text-2xl">🍔</div>
                                <div>
                                    <div class="w-20 h-2 bg-orange-400/60 rounded mb-1"></div>
                                    <div class="w-14 h-1.5 bg-white/20 rounded"></div>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach(['Classic Burger', 'BBQ Special', 'Veggie Delight'] as $item)
                                <div class="bg-white/10 rounded-lg p-3">
                                    <div class="w-full h-8 bg-orange-800/50 rounded mb-2 flex items-center justify-center text-sm">🍔</div>
                                    <div class="w-full h-1.5 bg-white/30 rounded mb-1"></div>
                                    <div class="w-2/3 h-1.5 bg-orange-400/40 rounded"></div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </a>
                </div>

                {{-- Project details --}}
                <div data-animate="fade-left" class="p-10 flex flex-col justify-between">
                    <div>
                        <p class="text-slate-400 leading-relaxed mb-8">{{ $project['description'] }}</p>

                        {{-- Metrics with stagger --}}
                        <div class="grid grid-cols-3 gap-4 mb-8" data-stagger="100">
                            @foreach($project['metrics'] as $metric)
                            <div data-animate="scale-up"
                                 class="text-center bg-slate-900 rounded-xl p-4 border border-slate-800 card-hover card-hover-light">
                                <p class="text-2xl font-bold text-indigo-400 mb-1" data-counter>{{ $metric['value'] }}</p>
                                <p class="text-xs text-slate-500">{{ $metric['label'] }}</p>
                            </div>
                            @endforeach
                        </div>

                        {{-- Tech stack --}}
                        <div data-animate="fade-up">
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest mb-3">{{ __('landing.portfolio.tech_stack') }}</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($project['tech'] as $tag)
                                <span class="text-xs text-slate-300 bg-slate-800 border border-slate-700 px-3 py-1.5 rounded-full">{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div data-animate="fade-up" class="mt-8 pt-8 border-t border-slate-800 flex items-center justify-between gap-3 flex-wrap">
                        <p class="text-sm text-slate-500">{{ __('landing.portfolio.want_results') }}</p>
                        <div class="flex items-center gap-2">
                            @if(!empty($project['url']))
                            <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer"
                               class="btn-press inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-600 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
                                {{ __('landing.portfolio.view_site') }}
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                                </svg>
                            </a>
                            @endif
                            <a href="#contact"
                               class="btn-press inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
                                {{ __('landing.portfolio.start_project') }}
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

    </div>
</section>
