<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#F3F2EE">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" type="image/svg+xml" href="/images/pwa-icon.svg">
    <title>{{ $title ?? 'Atelier Trim — Salon Operations' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-cream text-charcoal min-h-screen flex flex-col pb-24 md:pb-0">
    {{-- Solid White Floating Header --}}
    <header class="fixed top-2.5 sm:top-3.5 inset-x-0 z-40 px-3 sm:px-6 lg:px-10 pointer-events-none">
        <div class="max-w-7xl mx-auto glass-header rounded-2xl sm:rounded-full px-3.5 sm:px-5 h-14 sm:h-16 flex items-center justify-between gap-2.5 pointer-events-auto">
            <a href="/" class="flex items-center gap-2.5 group scene-3d min-w-0">
                <img src="/images/logo-3d.png"
                     alt="Atelier Trim 3D Emblem"
                     class="w-8 h-8 sm:w-9 sm:h-9 object-contain drop-shadow-sm logo-3d-anim shrink-0">
                <div class="min-w-0">
                    <span class="font-display text-lg sm:text-xl font-semibold tracking-tight text-charcoal truncate block leading-none">
                        Atelier Trim
                    </span>
                    <span class="text-[10px] uppercase tracking-[0.14em] text-gold-dark font-semibold block mt-0.5">
                        {{ $portalLabel ?? 'Studio Portal' }}
                    </span>
                </div>
            </a>

            {{-- Role Switcher (Desktop) --}}
            <nav class="hidden md:flex items-center gap-1.5 bg-cream p-1 rounded-full border border-black/[0.06]">
                <a href="{{ route('customer.home') }}" wire:navigate.hover
                   class="px-3.5 py-1.5 rounded-full text-xs font-medium text-charcoal-muted hover:text-charcoal transition">
                    Customer
                </a>
                <a href="{{ route('reception.portal') }}" wire:navigate.hover
                   class="px-3.5 py-1.5 rounded-full text-xs font-medium transition {{ request()->routeIs('reception.*') ? 'bg-charcoal text-white shadow-xs' : 'text-charcoal-muted hover:text-charcoal' }}">
                    Reception
                </a>
                <a href="{{ route('staff.portal') }}" wire:navigate.hover
                   class="px-3.5 py-1.5 rounded-full text-xs font-medium transition {{ request()->routeIs('staff.*') ? 'bg-charcoal text-white shadow-xs' : 'text-charcoal-muted hover:text-charcoal' }}">
                    Staff / Barber
                </a>
                <a href="{{ route('owner.portal') }}" wire:navigate.hover
                   class="px-3.5 py-1.5 rounded-full text-xs font-medium transition {{ request()->routeIs('owner.*') ? 'bg-charcoal text-white shadow-xs' : 'text-charcoal-muted hover:text-charcoal' }}">
                    Owner
                </a>
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                <span class="hidden lg:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sage-soft text-sage text-xs font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-sage animate-pulse"></span>
                    Live Sync
                </span>
                <a href="{{ route('auth.login') }}" wire:navigate.hover
                   class="btn-3d-light text-xs font-semibold px-3.5 py-2 rounded-full whitespace-nowrap {{ request()->routeIs('auth.login') ? 'bg-charcoal text-white border-charcoal' : '' }}">
                    Switch Role
                </a>
            </div>
        </div>
    </header>

    {{-- Main Workspace --}}
    <main class="flex-1 pt-22 sm:pt-26 pb-10">
        {{ $slot }}
    </main>

    {{-- Quiet Editorial Footer --}}
    <footer class="border-t border-black/[0.06] mt-10 py-6 text-center text-xs text-charcoal-muted">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span class="font-medium text-charcoal">Atelier Trim · Indiranagar Studio</span>
            <span>Prototype UI · Live session sync across Customer, Reception, Staff &amp; Owner</span>
        </div>
    </footer>

    {{-- Safe-Area Mobile Role Nav --}}
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white border-t border-black/[0.08] shadow-[0_-8px_24px_-12px_rgba(20,20,22,0.12)] px-2 pt-1.5 pb-[max(0.45rem,env(safe-area-inset-bottom))] flex items-center justify-around">
        <a href="{{ route('reception.portal') }}" wire:navigate
           class="flex flex-col items-center justify-center min-h-[44px] min-w-[68px] gap-0.5 px-2.5 py-1 rounded-xl text-[11px] font-medium transition active:scale-95 {{ request()->routeIs('reception.*') ? 'text-charcoal font-semibold bg-cream' : 'text-charcoal-muted' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2"/></svg>
            <span>Reception</span>
        </a>
        <a href="{{ route('staff.portal') }}" wire:navigate
           class="flex flex-col items-center justify-center min-h-[44px] min-w-[68px] gap-0.5 px-2.5 py-1 rounded-xl text-[11px] font-medium transition active:scale-95 {{ request()->routeIs('staff.*') ? 'text-charcoal font-semibold bg-cream' : 'text-charcoal-muted' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 1 1-4.243 4.243 3 3 0 0 1 4.243-4.243zm0-5.758a3 3 0 1 1-4.243-4.243 3 3 0 0 1 4.243 4.243z"/></svg>
            <span>Staff</span>
        </a>
        <a href="{{ route('owner.portal') }}" wire:navigate
           class="flex flex-col items-center justify-center min-h-[44px] min-w-[68px] gap-0.5 px-2.5 py-1 rounded-xl text-[11px] font-medium transition active:scale-95 {{ request()->routeIs('owner.*') ? 'text-charcoal font-semibold bg-cream' : 'text-charcoal-muted' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125z"/></svg>
            <span>Owner</span>
        </a>
        <a href="{{ route('customer.home') }}" wire:navigate
           class="flex flex-col items-center justify-center min-h-[44px] min-w-[68px] gap-0.5 px-2.5 py-1 rounded-xl text-[11px] font-medium text-charcoal-muted transition active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5z"/></svg>
            <span>Customer</span>
        </a>
    </nav>

    @livewireScripts
</body>
</html>
