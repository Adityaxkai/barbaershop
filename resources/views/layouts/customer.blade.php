<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#F3F2EE">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" type="image/svg+xml" href="/images/pwa-icon.svg">
    <title>{{ $title ?? 'Atelier Trim — Salon Booking' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-cream text-charcoal min-h-screen flex flex-col pb-24 md:pb-0">
    {{-- Fixed Floating Translucent Glass Header --}}
    <header class="fixed top-2.5 sm:top-3.5 inset-x-0 z-40 px-3 sm:px-6 lg:px-10 pointer-events-none" x-data="{ callOpen: false }">
        <div class="max-w-7xl mx-auto glass-header rounded-2xl sm:rounded-full px-3.5 sm:px-5 h-14 sm:h-16 flex items-center justify-between gap-2.5 pointer-events-auto">
            <a href="{{ route('customer.home') }}" class="flex items-center gap-2.5 group scene-3d min-w-0">
                <img src="/images/logo-3d.png"
                     alt="Atelier Trim 3D Emblem"
                     class="w-8 h-8 sm:w-10 sm:h-10 object-contain drop-shadow-sm logo-3d-anim shrink-0">
                <span class="font-display text-xl sm:text-2xl font-semibold tracking-tight text-charcoal truncate">
                    Atelier Trim
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-charcoal-muted">
                <a href="{{ route('customer.home') }}#services" wire:navigate.hover class="hover:text-charcoal transition">Menu</a>
                <a href="{{ route('customer.home') }}#barbers" wire:navigate.hover class="hover:text-charcoal transition">Barbers</a>
                <a href="{{ route('customer.queue') }}" wire:navigate.hover
                   class="hover:text-charcoal transition flex items-center gap-2 {{ request()->routeIs('customer.queue') ? 'text-charcoal font-semibold' : '' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-sage"></span>
                    Live Queue
                </a>
                <a href="{{ route('customer.account') }}" wire:navigate.hover
                   class="hover:text-charcoal transition {{ request()->routeIs('customer.account') ? 'text-charcoal font-semibold' : '' }}">
                    Lookbook
                </a>
            </nav>

            <div class="flex items-center gap-2 relative shrink-0">
                {{-- 3D Call Your Barber Button --}}
                <button type="button"
                        @click="callOpen = !callOpen; const icon = $el.querySelector('.call-3d-anim'); icon.classList.remove('play-3d'); void icon.offsetWidth; icon.classList.add('play-3d');"
                        @keydown.escape.window="callOpen = false"
                        class="btn-3d-light call-trigger scene-3d inline-flex items-center gap-1.5 min-h-[38px] sm:min-h-[40px] px-2.5 sm:px-3.5 py-1.5 rounded-full text-charcoal text-xs sm:text-sm font-medium cursor-pointer">
                    <img src="/images/call-3d.png"
                         alt="Call Barber"
                         class="w-5 h-5 sm:w-6 sm:h-6 object-contain drop-shadow-xs call-3d-anim">
                    <span>Call</span>
                </button>

                <a href="{{ route('customer.book') }}" wire:navigate.hover
                   class="btn-3d-dark inline-flex items-center justify-center min-h-[38px] sm:min-h-[40px] px-4 sm:px-5 py-1.5 sm:py-2 rounded-full text-white text-xs sm:text-sm font-medium">
                    Book Chair
                </a>

                {{-- Responsive Call Your Barber Popover (fits 360px+ viewports cleanly) --}}
                <div x-show="callOpen"
                     x-transition
                     @click.outside="callOpen = false"
                     style="display: none;"
                     class="fixed sm:absolute inset-x-4 sm:inset-x-auto sm:right-0 top-16 sm:top-14 sm:w-80 salon-surface p-4 z-50 space-y-3 shadow-2xl">
                    <div class="flex items-center justify-between gap-2.5 pb-2.5 border-b border-black/[0.06]">
                        <div class="flex items-center gap-2.5">
                            <img src="/images/call-3d.png" alt="Call Barber" class="w-7 h-7 object-contain">
                            <div>
                                <p class="text-sm font-semibold text-charcoal">Call Your Barber</p>
                                <p class="text-xs text-charcoal-muted">Tap to dial directly</p>
                            </div>
                        </div>
                        <button type="button" @click="callOpen = false" class="min-w-[34px] min-h-[34px] inline-flex items-center justify-center text-xs text-charcoal-muted rounded-full hover:bg-cream-dark cursor-pointer">✕</button>
                    </div>

                    <div class="space-y-1.5 max-h-[60vh] overflow-y-auto">
                        @foreach(\App\Support\SalonDemoData::barbers() as $b)
                            <a href="tel:{{ $b['phone'] }}"
                               class="flex items-center justify-between gap-3 p-2.5 rounded-xl hover:bg-cream active:bg-cream-dark transition">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <img src="{{ $b['avatar'] }}" alt="{{ $b['name'] }}" class="w-9 h-9 rounded-full object-cover shrink-0">
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-charcoal truncate">
                                            {{ $b['name'] }}
                                            @if($b['is_regular'])
                                                <span class="text-gold-dark">★</span>
                                            @endif
                                        </p>
                                        <p class="text-[11px] text-charcoal-muted">{{ $b['phone_display'] }}</p>
                                    </div>
                                </div>
                                <span class="px-3 py-1 rounded-full bg-cream-dark text-charcoal text-[11px] font-semibold shrink-0">Call</span>
                            </a>
                        @endforeach

                        <a href="tel:{{ str_replace(' ', '', \App\Support\SalonDemoData::salon()['phone']) }}"
                           class="flex items-center justify-between gap-3 p-2.5 rounded-xl bg-cream/80 hover:bg-cream-dark transition">
                            <div>
                                <p class="text-xs font-semibold text-charcoal">Studio Front Desk</p>
                                <p class="text-[11px] text-charcoal-muted">{{ \App\Support\SalonDemoData::salon()['phone'] }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-charcoal text-white text-[11px] font-semibold">Call</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Quiet Editorial Footer --}}
    <footer class="border-t border-black/[0.06] mt-16 py-8 text-center text-xs text-charcoal-muted">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span class="font-medium text-charcoal">Atelier Trim · Indiranagar, Bengaluru</span>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <span>Open Daily 9:00 AM – 9:00 PM · +91 80 4123 9900</span>
                <a href="/login" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-cream border border-black/[0.08] text-charcoal font-medium hover:border-charcoal/30 transition">
                    Staff &amp; Owner Portal →
                </a>
            </div>
        </div>
    </footer>

    {{-- Safe-Area Mobile Bottom Nav --}}
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white border-t border-black/[0.08] shadow-[0_-8px_24px_-12px_rgba(20,20,22,0.12)] px-2 pt-1.5 pb-[max(0.45rem,env(safe-area-inset-bottom))] flex items-center justify-around">
        <a href="{{ route('customer.home') }}" wire:navigate
           class="flex flex-col items-center justify-center min-h-[44px] min-w-[68px] gap-0.5 px-3 py-1 rounded-xl text-[11px] font-medium transition active:scale-95 {{ request()->routeIs('customer.home') ? 'text-charcoal font-semibold bg-cream' : 'text-charcoal-muted' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5z"/></svg>
            <span>Menu</span>
        </a>
        <a href="{{ route('customer.book') }}" wire:navigate
           class="flex flex-col items-center justify-center min-h-[44px] min-w-[68px] gap-0.5 px-3 py-1 rounded-xl text-[11px] font-medium transition active:scale-95 {{ request()->routeIs('customer.book') ? 'text-charcoal font-semibold bg-cream' : 'text-charcoal-muted' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z"/></svg>
            <span>Book</span>
        </a>
        <a href="{{ route('customer.queue') }}" wire:navigate
           class="flex flex-col items-center justify-center min-h-[44px] min-w-[68px] gap-0.5 px-3 py-1 rounded-xl text-[11px] font-medium relative transition active:scale-95 {{ request()->routeIs('customer.queue') ? 'text-charcoal font-semibold bg-cream' : 'text-charcoal-muted' }}">
            <span class="w-1.5 h-1.5 rounded-full bg-sage absolute top-1.5 right-3.5"></span>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0z"/></svg>
            <span>Queue</span>
        </a>
        <a href="{{ route('customer.account') }}" wire:navigate
           class="flex flex-col items-center justify-center min-h-[44px] min-w-[68px] gap-0.5 px-3 py-1 rounded-xl text-[11px] font-medium transition active:scale-95 {{ request()->routeIs('customer.account') ? 'text-charcoal font-semibold bg-cream' : 'text-charcoal-muted' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0zM4.5 20.118a7.5 7.5 0 0 1 15 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.5-1.632z"/></svg>
            <span>Lookbook</span>
        </a>
    </nav>

    @livewireScripts
    @if(app()->environment('production'))
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js').catch(() => {});
                });
            }
        </script>
    @else
        <script>
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.getRegistrations().then((regs) => {
                    regs.forEach((reg) => reg.unregister());
                });
            }
        </script>
    @endif
</body>
</html>
