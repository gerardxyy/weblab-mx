{{-- ─── Contact ─────────────────────────────────────────────────────────────── --}}
<section id="contact" class="bg-slate-950 py-24">
    <div class="max-w-6xl mx-auto px-6">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">

            {{-- Left: Info --}}
            <div data-animate="fade-right">
                <span class="text-xs font-semibold text-indigo-400 uppercase tracking-widest">{{ __('landing.contact.badge') }}</span>
                <h2 class="text-3xl md:text-4xl font-bold text-white mt-3 mb-4">
                    {{ __('landing.contact.h2_line1') }}<br>
                    <span class="text-indigo-400">{{ __('landing.contact.h2_accent') }}</span>
                </h2>
                <p class="text-slate-400 leading-relaxed mb-10 max-w-md">
                    {{ __('landing.contact.description') }}
                </p>

                <div class="space-y-5">
                    {{-- Email --}}
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-indigo-600/20 border border-indigo-500/30 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 uppercase tracking-widest font-medium mb-0.5">{{ __('landing.contact.email_label') }}</p>
                            <a href="mailto:hello@weblab.mx" class="text-slate-300 hover:text-white transition-colors text-sm">hello@weblab.mx</a>
                        </div>
                    </div>

                    {{-- Response time --}}
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-indigo-600/20 border border-indigo-500/30 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 uppercase tracking-widest font-medium mb-0.5">{{ __('landing.contact.response_label') }}</p>
                            <p class="text-slate-300 text-sm">{{ __('landing.contact.response_value') }}</p>
                        </div>
                    </div>

                    {{-- Location --}}
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-indigo-600/20 border border-indigo-500/30 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 uppercase tracking-widest font-medium mb-0.5">{{ __('landing.contact.location_label') }}</p>
                            <p class="text-slate-300 text-sm">{{ __('landing.contact.location_value') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Steps --}}
                <div class="border-t border-slate-800 mt-10 pt-10">
                    <p class="text-xs text-slate-600 uppercase tracking-widest font-medium mb-5">{{ __('landing.contact.next_heading') }}</p>
                    <ol class="space-y-4" data-stagger="110">
                        <li data-animate="fade-up" class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-indigo-600/30 border border-indigo-500/40 text-indigo-400 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                            <p class="text-slate-400 text-sm">{{ __('landing.contact.step_1') }}</p>
                        </li>
                        <li data-animate="fade-up" class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-indigo-600/30 border border-indigo-500/40 text-indigo-400 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                            <p class="text-slate-400 text-sm">{{ __('landing.contact.step_2') }}</p>
                        </li>
                        <li data-animate="fade-up" class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-indigo-600/30 border border-indigo-500/40 text-indigo-400 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                            <p class="text-slate-400 text-sm">{{ __('landing.contact.step_3') }}</p>
                        </li>
                    </ol>
                </div>
            </div>

            {{-- Right: Form --}}
            <div data-animate="fade-left" class="bg-slate-900 rounded-2xl border border-slate-800 p-8">

                {{-- Success message --}}
                @if(session('success'))
                    <div class="flex items-start gap-3 bg-emerald-500/10 border border-emerald-500/30 rounded-xl p-4 mb-6">
                        <svg class="w-5 h-5 text-emerald-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                        <p class="text-emerald-300 text-sm">{{ session('success') }}</p>
                    </div>
                @endif

                <form action="{{ route('contact') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Name + Email --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="name" class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">{{ __('landing.contact.form.name_label') }}</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                placeholder="{{ __('landing.contact.form.name_placeholder') }}"
                                autocomplete="name"
                                class="w-full bg-slate-800 border {{ $errors->has('name') ? 'border-red-500/60' : 'border-slate-700' }} rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/50 transition-colors"
                            >
                            @error('name')
                                <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">{{ __('landing.contact.form.email_label') }}</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                placeholder="{{ __('landing.contact.form.email_placeholder') }}"
                                autocomplete="email"
                                class="w-full bg-slate-800 border {{ $errors->has('email') ? 'border-red-500/60' : 'border-slate-700' }} rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/50 transition-colors"
                            >
                            @error('email')
                                <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Service --}}
                    <div>
                        <label for="service" class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">{{ __('landing.contact.form.service_label') }}</label>
                        <div class="relative">
                            <select
                                id="service"
                                name="service"
                                class="w-full appearance-none bg-slate-800 border {{ $errors->has('service') ? 'border-red-500/60' : 'border-slate-700' }} rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/50 transition-colors pr-10
                                       {{ old('service') ? 'text-white' : 'text-slate-500' }}"
                            >
                                <option value="" disabled {{ old('service') ? '' : 'selected' }} class="text-slate-500">{{ __('landing.contact.form.service_placeholder') }}</option>
                                <option value="web-basic"  {{ old('service') === 'web-basic'   ? 'selected' : '' }} class="text-white">{{ __('landing.contact.form.service_basic') }}</option>
                                <option value="web-pro"    {{ old('service') === 'web-pro'     ? 'selected' : '' }} class="text-white">{{ __('landing.contact.form.service_pro') }}</option>
                                <option value="automation" {{ old('service') === 'automation'  ? 'selected' : '' }} class="text-white">{{ __('landing.contact.form.service_automation') }}</option>
                                <option value="other"      {{ old('service') === 'other'       ? 'selected' : '' }} class="text-white">{{ __('landing.contact.form.service_other') }}</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center">
                                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                                </svg>
                            </div>
                        </div>
                        @error('service')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Message --}}
                    <div>
                        <label for="message" class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">{{ __('landing.contact.form.message_label') }}</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="5"
                            placeholder="{{ __('landing.contact.form.message_placeholder') }}"
                            class="w-full bg-slate-800 border {{ $errors->has('message') ? 'border-red-500/60' : 'border-slate-700' }} rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/50 transition-colors resize-none"
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Submit --}}
                    <button
                        type="submit"
                        class="btn-press w-full flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 text-white font-semibold py-3 px-6 rounded-xl text-sm"
                    >
                        {{ __('landing.contact.form.submit') }}
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/>
                        </svg>
                    </button>

                    <p class="text-center text-xs text-slate-600">{{ __('landing.contact.form.no_spam') }}</p>
                </form>
            </div>

        </div>
    </div>
</section>
