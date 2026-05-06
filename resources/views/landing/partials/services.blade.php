{{-- ─── Services ──────────────────────────────────────────────────────────── --}}
<section id="services" class="bg-slate-50 py-24">
    <div class="max-w-6xl mx-auto px-6">

        {{-- Section header --}}
        <div data-animate="fade-up" class="text-center mb-16">
            <span class="text-xs font-semibold text-indigo-600 uppercase tracking-widest">{{ __('landing.services.badge') }}</span>
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 dark:text-white mt-3 mb-4">{{ __('landing.services.heading') }}</h2>
            <p class="text-slate-500 dark:text-slate-400 max-w-xl mx-auto">{{ __('landing.services.description') }}</p>
        </div>

        {{-- Cards grid with stagger --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8" data-stagger="130">
            @foreach($services as $service)
                <div data-animate="fade-up"
                     class="relative bg-white dark:bg-slate-800/80 rounded-2xl border card-hover
                            {{ $service['featured']
                                ? 'border-indigo-300 dark:border-indigo-500/50 shadow-indigo-100 shadow-xl card-hover-indigo featured-glow'
                                : 'border-slate-200 dark:border-slate-700 shadow-sm card-hover-light' }}
                            p-8 flex flex-col">

                    @if($service['featured'])
                        <div class="absolute -top-3.5 left-1/2 -translate-x-1/2">
                            <span class="bg-indigo-600 text-white text-xs font-semibold px-3 py-1 rounded-full">{{ __('landing.services.most_popular') }}</span>
                        </div>
                    @endif

                    {{-- Icon --}}
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-6 {{ $service['featured'] ? 'bg-indigo-600' : 'bg-slate-100 dark:bg-slate-700' }}">
                        @if($service['slug'] === 'web-basic')
                            <svg class="w-6 h-6 {{ $service['featured'] ? 'text-white' : 'text-slate-600 dark:text-slate-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253M3 12c0 .778.099 1.533.284 2.253"/>
                            </svg>
                        @elseif($service['slug'] === 'web-pro')
                            <svg class="w-6 h-6 {{ $service['featured'] ? 'text-white' : 'text-slate-600 dark:text-slate-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5"/>
                            </svg>
                        @else
                            <svg class="w-6 h-6 {{ $service['featured'] ? 'text-white' : 'text-slate-600 dark:text-slate-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12a7.5 7.5 0 0 0 15 0m-15 0a7.5 7.5 0 1 1 15 0m-15 0H3m16.5 0H21m-1.5 0H12m-8.457 3.077 1.41-.513m14.095-5.13 1.41-.513M5.106 17.785l1.15-.964m11.49-9.642 1.149-.964M7.501 19.795l.75-1.3m7.5-12.99.75-1.3m-6.063 16.658.26-1.477m2.605-14.772.26-1.477m0 17.726-.26-1.477M10.698 4.614l-.26-1.477M16.5 19.794l-.75-1.299M7.5 4.205 12 12m6.894 5.785-1.149-.964M6.256 7.178l-1.15-.964m15.352 8.864-1.41-.513M4.954 9.435l-1.41-.514M12.002 12l-3.75 6.495"/>
                            </svg>
                        @endif
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">{{ $service['name'] }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed mb-6">{{ $service['description'] }}</p>

                    <ul class="space-y-2.5 mb-8 flex-1">
                        @foreach($service['features'] as $feature)
                            <li class="flex items-center gap-2.5 text-sm text-slate-600 dark:text-slate-300">
                                <svg class="w-4 h-4 shrink-0 {{ $service['featured'] ? 'text-indigo-500' : 'text-emerald-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                                </svg>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>

                    <div class="border-t {{ $service['featured'] ? 'border-indigo-100 dark:border-indigo-500/20' : 'border-slate-100 dark:border-slate-700' }} pt-6">
                        <p class="text-2xl font-bold text-slate-900 dark:text-white mb-4">
                            {{ $service['price'] }}
                            @if(!in_array($service['price'], ['Custom', 'Personalizado']))
                                <span class="text-sm font-normal text-slate-400">USD</span>
                            @endif
                        </p>
                        <a href="#contact"
                           class="btn-press block text-center py-2.5 px-5 rounded-xl font-semibold text-sm
                                  {{ $service['featured']
                                     ? 'bg-indigo-600 hover:bg-indigo-700 text-white'
                                     : 'bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-900 dark:text-white' }}">
                            @if($service['slug'] === 'automation')
                                {{ __('landing.services.lets_talk') }}
                            @else
                                {{ __('landing.services.get_started') }}
                            @endif
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
