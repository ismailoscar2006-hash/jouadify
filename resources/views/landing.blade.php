<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }} — {{ __('Smart Flow & Tonnage Management System') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700;800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="safi-landing-body min-h-screen text-slate-100 antialiased" data-page="landing">
        {{-- Animated environment --}}
        <div class="pointer-events-none fixed inset-0 -z-20 safi-landing-bg" aria-hidden="true"></div>
        <div data-safi-blob-a class="safi-blob safi-blob-a pointer-events-none fixed -z-10 h-[42rem] w-[42rem] rounded-full opacity-50 blur-3xl" aria-hidden="true"></div>
        <div data-safi-blob-b class="safi-blob safi-blob-b pointer-events-none fixed -z-10 h-[36rem] w-[36rem] rounded-full opacity-40 blur-3xl" aria-hidden="true"></div>
        <div data-safi-blob-c class="safi-blob safi-blob-c pointer-events-none fixed -z-10 h-[28rem] w-[28rem] rounded-full opacity-35 blur-3xl" aria-hidden="true"></div>

        {{-- Floating glass navbar --}}
        <header
            data-safi-nav
            class="safi-float-nav fixed left-1/2 top-5 z-50 w-[min(94%,1120px)] -translate-x-1/2 rounded-2xl border border-white/10 bg-slate-950/45 px-4 py-3 shadow-[0_8px_40px_-12px_rgba(0,0,0,0.55)] backdrop-blur-2xl transition-shadow duration-500 sm:px-6"
        >
            <div class="flex items-center justify-between gap-3">
                <a href="{{ url('/') }}" class="flex shrink-0 items-center gap-2.5 transition hover:opacity-90">
                    <x-safi-logo class="h-9 w-9 shrink-0" />
                    <span class="hidden text-sm font-bold tracking-tight text-white sm:inline">{{ config('app.name') }}</span>
                </a>
                <nav class="hidden items-center gap-7 text-sm font-semibold text-slate-200/95 md:flex">
                    <a href="#home" class="safi-nav-link">{{ __('Home') }}</a>
                    <a href="#features" class="safi-nav-link">{{ __('Features') }}</a>
                    <a href="#how" class="safi-nav-link">{{ __('About') }}</a>
                    <a href="#contact" class="safi-nav-link">{{ __('Contact') }}</a>
                </nav>
                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}" class="safi-nav-pill hidden rounded-xl border border-white/15 px-3 py-2 text-xs font-semibold text-white transition hover:border-cyan-400/40 hover:bg-white/5 sm:inline-flex sm:px-4 sm:text-sm">{{ __('Login') }}</a>
                    <a href="{{ route('register') }}" class="inline-flex rounded-xl bg-gradient-to-r from-cyan-400 to-blue-600 px-3 py-2 text-xs font-bold text-slate-950 shadow-lg shadow-cyan-500/25 transition hover:brightness-110 sm:px-4 sm:text-sm">{{ __('Sign Up') }}</a>
                </div>
            </div>
        </header>

        {{-- Split hero --}}
        <section id="home" class="relative flex min-h-screen flex-col justify-center px-5 pb-20 pt-28 lg:grid lg:min-h-screen lg:grid-cols-2 lg:items-center lg:gap-16 lg:px-12 xl:mx-auto xl:max-w-[1400px]">
            <div data-split-left class="relative z-10 max-w-xl lg:pr-4">
                <p data-split-eyebrow class="mb-4 inline-flex rounded-full border border-cyan-500/25 bg-cyan-500/10 px-4 py-1.5 text-xs font-bold uppercase tracking-[0.2em] text-cyan-200/90">
                    {{ __('Logistics intelligence') }}
                </p>
                <h1 class="text-4xl font-extrabold leading-[1.05] tracking-tight text-white sm:text-5xl xl:text-6xl">
                    <span class="block">SAFI</span>
                    <span class="block bg-gradient-to-r from-white via-cyan-100 to-sky-300 bg-clip-text text-transparent">Logistics</span>
                </h1>
                <p data-split-tagline class="mt-6 text-lg font-medium leading-relaxed text-slate-300 sm:text-xl">
                    {{ __('Smart Flow & Tonnage Management System') }}
                </p>
                <div data-split-cta class="mt-10 flex flex-col gap-4 sm:flex-row sm:items-center">
                    <a
                        href="{{ route('register') }}"
                        data-magnetic-btn
                        class="safi-glass-btn group relative inline-flex min-h-[52px] min-w-[180px] items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-r from-cyan-400 via-sky-500 to-blue-600 px-8 py-3.5 text-base font-bold text-slate-950 shadow-[0_0_40px_-8px_rgba(34,211,238,0.55)] ring-1 ring-white/20 transition-shadow hover:shadow-[0_0_48px_-4px_rgba(56,189,248,0.65)]"
                    >
                        <span class="relative z-10">{{ __('Get Started') }}</span>
                    </a>
                    <a
                        href="{{ route('login') }}"
                        data-magnetic-btn
                        class="safi-glass-btn group relative inline-flex min-h-[52px] min-w-[180px] items-center justify-center overflow-hidden rounded-2xl border border-white/20 bg-white/[0.06] px-8 py-3.5 text-base font-bold text-white shadow-inner shadow-white/5 ring-1 ring-white/10 backdrop-blur-xl transition hover:border-cyan-400/35 hover:bg-white/[0.1]"
                    >
                        <span class="relative z-10">{{ __('Login') }}</span>
                    </a>
                </div>
            </div>

            <div data-split-right class="relative z-10 mt-16 flex justify-center [perspective:1400px] lg:mt-0 lg:justify-end" data-safi-visual-wrap>
                <div
                    data-safi-visual
                    class="safi-visual-panel relative aspect-[4/5] w-full max-w-md overflow-hidden rounded-3xl border border-white/[0.12] bg-gradient-to-br from-white/[0.08] to-white/[0.02] p-6 shadow-[0_40px_100px_-40px_rgba(6,182,212,0.35)] ring-1 ring-inset ring-white/[0.06] backdrop-blur-2xl will-change-transform [transform-style:preserve-3d] sm:p-8 lg:max-w-lg"
                >
                    <div class="pointer-events-none absolute -right-20 -top-20 h-56 w-56 rounded-full bg-cyan-500/25 blur-3xl" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -bottom-16 -left-10 h-48 w-48 rounded-full bg-blue-600/30 blur-3xl" aria-hidden="true"></div>

                    {{-- Network + globe illustration --}}
                    <div class="relative flex h-full min-h-[280px] flex-col items-center justify-center sm:min-h-[320px]" data-safi-globe-scene>
                        <svg viewBox="0 0 320 320" class="h-full w-full max-h-[340px] text-cyan-300/90" aria-hidden="true" data-safi-svg>
                            <defs>
                                <linearGradient id="safiGlobeGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="rgb(103,232,249)" stop-opacity="0.9" />
                                    <stop offset="100%" stop-color="rgb(59,130,246)" stop-opacity="0.5" />
                                </linearGradient>
                                <filter id="safiGlow" x="-50%" y="-50%" width="200%" height="200%">
                                    <feGaussianBlur stdDeviation="4" result="b" />
                                    <feMerge><feMergeNode in="b" /><feMergeNode in="SourceGraphic" /></feMerge>
                                </filter>
                            </defs>
                            <g data-safi-rotate class="origin-center" style="transform-box: fill-box;">
                                <circle cx="160" cy="160" r="78" fill="none" stroke="url(#safiGlobeGrad)" stroke-width="1.2" opacity="0.85" />
                                <ellipse cx="160" cy="160" rx="78" ry="28" fill="none" stroke="currentColor" stroke-width="0.6" opacity="0.35" />
                                <ellipse cx="160" cy="160" rx="78" ry="28" fill="none" stroke="currentColor" stroke-width="0.6" opacity="0.35" transform="rotate(60 160 160)" />
                                <ellipse cx="160" cy="160" rx="78" ry="28" fill="none" stroke="currentColor" stroke-width="0.6" opacity="0.35" transform="rotate(120 160 160)" />
                            </g>
                            <circle cx="95" cy="200" r="5" fill="rgb(34,211,238)" filter="url(#safiGlow)" class="text-cyan-300" />
                            <circle cx="225" cy="130" r="5" fill="rgb(96,165,250)" filter="url(#safiGlow)" />
                            <path d="M95 200 Q160 120 225 130" fill="none" stroke="rgb(148,163,184)" stroke-width="1" stroke-dasharray="6 6" opacity="0.55" class="safi-route-dash" />
                            <text x="78" y="222" fill="rgb(226,232,240)" font-size="11" font-weight="700" opacity="0.85">Youssoufia</text>
                            <text x="198" y="118" fill="rgb(226,232,240)" font-size="11" font-weight="700" opacity="0.85">Safi</text>
                        </svg>
                        <p class="absolute bottom-2 left-0 right-0 text-center text-[11px] font-semibold uppercase tracking-widest text-slate-400/90">
                            {{ __('Corridor network') }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="relative border-t border-white/5 bg-slate-950/30 py-24 backdrop-blur-sm" data-safi-section>
            <div class="mx-auto max-w-6xl px-5 sm:px-10">
                <h2 class="text-center text-3xl font-bold text-white md:text-4xl" data-safi-reveal>{{ __('Powerful features') }}</h2>
                <p class="mx-auto mt-3 max-w-2xl text-center text-slate-400" data-safi-reveal>{{ __('Everything you need to orchestrate flows, stock, and tonnage at enterprise scale.') }}</p>
                <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ([
                        ['t' => __('Live flows'), 'd' => __('CRUD movements with zones, types, and full audit trail.')],
                        ['t' => __('Stock intelligence'), 'd' => __('Automatic entries minus exits with low & overstock signals.')],
                        ['t' => __('Tonnage analytics'), 'd' => __('Day, week, and month views with cinematic dashboards.')],
                        ['t' => __('Role security'), 'd' => __('Admin and viewer roles with hardened middleware.')],
                        ['t' => __('CSV export'), 'd' => __('Filtered exports for compliance and reporting.')],
                        ['t' => __('Activity log'), 'd' => __('Immutable history of sensitive operations.')],
                    ] as $card)
                        <div
                            data-safi-reveal
                            class="group rounded-2xl border border-white/10 bg-white/[0.04] p-6 shadow-xl backdrop-blur-md transition duration-300 hover:-translate-y-1 hover:border-cyan-500/25 hover:shadow-cyan-500/10"
                        >
                            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-400/30 to-blue-600/40 text-lg font-bold text-white ring-1 ring-white/10">✦</div>
                            <h3 class="text-lg font-semibold text-white">{{ $card['t'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-400">{{ $card['d'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="how" class="relative border-t border-white/5 py-24" data-safi-section>
            <div class="mx-auto max-w-5xl px-5 sm:px-10">
                <h2 class="text-center text-3xl font-bold text-white md:text-4xl" data-safi-reveal>{{ __('How it works') }}</h2>
                <div class="mt-14 grid gap-6 md:grid-cols-3">
                    @foreach ([__('Record flows'), __('Monitor stock'), __('Analyze tonnage')] as $i => $step)
                        <div data-safi-reveal class="rounded-2xl border border-white/10 bg-white/[0.04] p-6 text-center shadow-lg backdrop-blur-md">
                            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-500/20 to-blue-600/30 text-2xl font-black text-cyan-200 ring-1 ring-cyan-400/20">{{ $i + 1 }}</div>
                            <h3 class="text-lg font-semibold text-white">{{ $step }}</h3>
                            <p class="mt-2 text-sm text-slate-400">{{ __('Seamless UX with GSAP-grade motion and glass surfaces.') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="relative border-t border-white/5 py-24" data-safi-section>
            <div class="mx-auto max-w-5xl px-5 sm:px-10">
                <h2 class="text-center text-3xl font-bold text-white md:text-4xl" data-safi-reveal>{{ __('Trusted metrics') }}</h2>
                <div class="mt-14 grid gap-6 sm:grid-cols-3">
                    <div data-safi-reveal class="rounded-2xl border border-white/10 bg-white/[0.04] p-8 text-center shadow-lg backdrop-blur-md">
                        <div class="text-4xl font-black text-cyan-300" data-stat-value="1200">0</div>
                        <div class="mt-2 text-sm font-semibold text-slate-400">{{ __('Tons tracked (demo)') }}</div>
                    </div>
                    <div data-safi-reveal class="rounded-2xl border border-white/10 bg-white/[0.04] p-8 text-center shadow-lg backdrop-blur-md">
                        <div class="text-4xl font-black text-sky-300" data-stat-value="48">0</div>
                        <div class="mt-2 text-sm font-semibold text-slate-400">{{ __('Zones monitored') }}</div>
                    </div>
                    <div data-safi-reveal class="rounded-2xl border border-white/10 bg-white/[0.04] p-8 text-center shadow-lg backdrop-blur-md">
                        <div class="text-4xl font-black text-blue-300" data-stat-value="99">0</div>
                        <div class="mt-2 text-sm font-semibold text-slate-400">{{ __('Uptime focus %') }}</div>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="relative border-t border-white/5 py-24" data-safi-section>
            <div class="mx-auto max-w-3xl px-5 sm:px-10">
                <div data-safi-reveal class="rounded-[2rem] border border-cyan-500/20 bg-gradient-to-br from-cyan-500/10 via-blue-600/10 to-slate-950/90 p-10 text-center shadow-2xl shadow-cyan-500/10 backdrop-blur-xl sm:p-14">
                    <h2 class="text-2xl font-bold text-white sm:text-3xl">{{ __('Ready to modernize logistics?') }}</h2>
                    <p class="mt-3 text-slate-300">{{ __('Deploy SAFI Logistics and elevate your operations team today.') }}</p>
                    <div class="mt-8 flex flex-col justify-center gap-4 sm:flex-row">
                        <a href="{{ route('register') }}" data-magnetic-btn class="safi-glass-btn relative inline-flex justify-center overflow-hidden rounded-2xl bg-white px-8 py-3 text-sm font-bold text-slate-900 shadow-xl ring-1 ring-slate-900/5">{{ __('Get Started') }}</a>
                        <a href="{{ route('login') }}" data-magnetic-btn class="safi-glass-btn relative inline-flex justify-center overflow-hidden rounded-2xl border border-white/25 bg-white/[0.06] px-8 py-3 text-sm font-bold text-white backdrop-blur-md">{{ __('Login') }}</a>
                    </div>
                </div>
            </div>
        </section>

        <footer class="relative border-t border-white/10 py-10 text-center text-xs text-slate-500">
            © {{ date('Y') }} {{ config('app.name') }}. {{ __('All rights reserved.') }}
        </footer>
    </body>
</html>
