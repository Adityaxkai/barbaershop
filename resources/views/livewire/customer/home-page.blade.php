<div class="{{ $selectedCount > 0 ? 'pb-28 md:pb-14' : 'pb-14' }}">
    {{-- Clean Light Hero --}}
    <section class="bg-gradient-to-b from-[#EAE8E1] via-cream to-cream border-b border-black/[0.06] pt-20 sm:pt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-4 pb-10 sm:pb-14 grid grid-cols-1 lg:grid-cols-12 gap-7 sm:gap-10 lg:gap-12 items-center">
            <div data-reveal class="lg:col-span-6 space-y-4 sm:space-y-6">
                <p class="text-xs font-medium tracking-wide text-charcoal-muted">
                    100ft Rd, Indiranagar · Open daily till 9 PM
                </p>

                <h1 class="font-display text-[2.35rem] sm:text-5xl lg:text-[3.45rem] font-bold text-charcoal leading-[1.03]">
                    Walk in when your<br>chair’s ready.
                </h1>

                <p class="text-charcoal-muted text-sm sm:text-base leading-relaxed max-w-md">
                    Book your regular barber in seconds, check live wait times from home, and keep your exact haircut notes.
                </p>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-5 pt-3 scene-3d">
                    <a href="#services"
                       class="btn-3d-dark relative inline-flex items-center justify-center gap-2 min-h-[48px] px-6 sm:px-7 py-3 rounded-full text-white text-sm font-medium">
                        <img src="/images/scissor-3d.png"
                             alt="3D Scissors"
                             class="corner-badge-3d pointer-events-none absolute -top-3.5 -left-2.5 z-10 w-8 h-8 sm:w-9 sm:h-9 object-contain">
                        <span>Book an Appointment</span>
                        <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                    <a href="{{ route('customer.queue') }}" wire:navigate.hover
                       class="btn-3d-light relative inline-flex items-center justify-center min-h-[48px] px-6 sm:px-7 py-3 rounded-full text-charcoal text-sm font-medium">
                        <img src="/images/comb-3d.png"
                             alt="3D Comb"
                             class="corner-badge-3d pointer-events-none absolute -top-3.5 -left-2.5 z-10 w-8 h-8 sm:w-9 sm:h-9 object-contain">
                        <span>Walk-In Check-In</span>
                    </a>
                </div>
            </div>

            <div data-reveal data-reveal-delay="120" class="lg:col-span-6 relative">
                <div class="rounded-2xl sm:rounded-[1.75rem] overflow-hidden shadow-[0_20px_50px_-20px_rgba(24,22,19,0.2)] aspect-[16/9] sm:aspect-[16/11] bg-cream-dark">
                    <img src="/images/salon-hero.jpg"
                         alt="Atelier Trim sunlit grooming studio"
                         class="w-full h-full object-cover">
                </div>

                {{-- Overlapping Returning-Client Quick Rebook --}}
                <a href="{{ route('customer.book', ['repeat' => 1]) }}" wire:navigate.hover
                   class="mt-3.5 sm:mt-0 sm:absolute sm:-bottom-5 sm:left-5 sm:right-5 bg-white/95 backdrop-blur-md border border-black/[0.08] rounded-2xl p-3 sm:p-3.5 shadow-[0_14px_34px_-12px_rgba(20,20,22,0.14)] flex items-center justify-between gap-3 hover:border-gold transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <img src="{{ $customer['last_visit']['photos'][0]['path'] }}"
                             alt="Your last haircut"
                             class="w-11 h-11 rounded-xl object-cover shrink-0">
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-gold-dark">
                                {{ explode(' ', $customer['name'])[0] }}’s Regular Cut
                            </p>
                            <p class="text-xs sm:text-sm font-semibold text-charcoal truncate">
                                With {{ $customer['last_visit']['barber_name'] }} · ₹{{ $customer['last_visit']['amount'] }}
                            </p>
                        </div>
                    </div>
                    <span class="btn-3d-dark px-3.5 py-2 rounded-full text-white text-xs font-medium shrink-0">
                        Book Again →
                    </span>
                </a>
            </div>
        </div>
    </section>

    {{-- Mobile-First & Desktop Service Menu --}}
    <section id="services" data-reveal class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-10 sm:pt-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5">
            <div>
                <p class="text-xs uppercase tracking-[0.16em] text-gold-dark font-semibold">Menu</p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-charcoal mt-1">Cuts, Shaves &amp; Grooming</h2>
                <p class="text-xs sm:text-sm text-charcoal-muted mt-1">Tap any service to add it to your booking.</p>
            </div>

            <div class="inline-flex items-center gap-1 p-1 rounded-full bg-cream-dark overflow-x-auto max-w-full self-start sm:self-auto">
                @foreach($categories as $category)
                    @php $catCount = $categoryCounts[$category] ?? 0; @endphp
                    <button type="button"
                            wire:click="setCategory('{{ $category }}')"
                            wire:loading.class="opacity-70 scale-95"
                            wire:target="setCategory('{{ $category }}')"
                            class="min-h-[38px] px-3.5 sm:px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium whitespace-nowrap transition cursor-pointer inline-flex items-center gap-1.5 {{ $activeCategory === $category ? 'bg-white text-charcoal shadow-xs font-semibold' : 'text-charcoal-muted hover:text-charcoal' }}">
                        <span>{{ $category }}</span>
                        @if($catCount > 0)
                            <span class="w-4 h-4 rounded-full bg-gold text-charcoal text-[10px] font-bold inline-flex items-center justify-center">{{ $catCount }}</span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Removable Selected Chips (Visible on BOTH Mobile and Desktop when items selected) --}}
        @if($selectedCount > 0)
            <div class="mb-4 rounded-2xl bg-amber-soft/70 border border-gold/40 px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-gold-dark mr-1">Selected:</span>
                    @foreach($selectedServiceItems as $item)
                        <button type="button"
                                wire:click="toggleService('{{ $item['id'] }}')"
                                title="Remove {{ $item['name'] }}"
                                class="min-h-[34px] inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-black/10 text-xs font-medium text-charcoal hover:border-red-400 transition cursor-pointer">
                            <span>{{ $item['name'] }}</span>
                            <span class="text-charcoal-muted font-bold">×</span>
                        </button>
                    @endforeach
                    <button type="button" wire:click="clearServices" class="text-xs text-charcoal-muted underline hover:text-charcoal ml-1 cursor-pointer">
                        Clear
                    </button>
                </div>

                <div class="hidden md:flex items-center gap-4 ml-auto">
                    <div class="text-right">
                        <span class="text-xs text-charcoal-muted block">{{ $totalDuration }} mins total</span>
                        <span class="text-lg font-bold text-charcoal">₹{{ $totalPrice }}</span>
                    </div>
                    <button type="button"
                            wire:click="continueToBook"
                            wire:loading.attr="disabled"
                            wire:loading.class="opacity-75"
                            class="btn-3d-dark min-h-[44px] px-6 py-2.5 rounded-full text-white text-sm font-medium cursor-pointer">
                        <span wire:loading.remove wire:target="continueToBook">Pick Barber &amp; Time →</span>
                        <span wire:loading wire:target="continueToBook">Opening…</span>
                    </button>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 sm:gap-4">
            @foreach($services as $service)
                @php $isSelected = in_array($service['id'], $selectedServices, true); @endphp
                <button type="button"
                        wire:click="toggleService('{{ $service['id'] }}')"
                        wire:loading.class="opacity-80 scale-[0.985]"
                        wire:target="toggleService('{{ $service['id'] }}')"
                        class="text-left rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-5 transition cursor-pointer border active:scale-[0.99] {{ $isSelected ? 'bg-amber-soft border-gold ring-1 ring-gold shadow-[0_10px_26px_-12px_rgba(194,150,83,0.35)]' : 'bg-white border-black/[0.07] hover:border-gold/60 hover:-translate-y-0.5 shadow-[0_6px_20px_-10px_rgba(20,20,22,0.06)]' }}">
                    <div class="min-w-0 space-y-1">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="font-semibold text-[15px] sm:text-base text-charcoal leading-snug">{{ $service['name'] }}</h3>
                            <span class="sm:hidden text-base font-bold text-charcoal shrink-0">₹{{ $service['price'] }}</span>
                        </div>
                        <p class="text-xs sm:text-sm text-charcoal-muted leading-relaxed">{{ $service['description'] }}</p>
                    </div>

                    <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-center gap-2 pt-2 sm:pt-0 border-t sm:border-t-0 border-black/[0.06] shrink-0">
                        <span class="sm:hidden px-2.5 py-0.5 rounded-full bg-cream-dark text-[11px] font-medium text-charcoal-muted">{{ $service['duration'] }} min</span>
                        <span class="hidden sm:inline text-lg font-semibold text-charcoal">₹{{ $service['price'] }}</span>
                        <div class="flex items-center gap-2">
                            <span class="hidden sm:inline px-2 py-0.5 rounded-full bg-cream-dark text-[11px] font-medium text-charcoal-muted">{{ $service['duration'] }} min</span>
                            <span class="min-h-[34px] inline-flex items-center justify-center px-4 py-1 rounded-full text-xs font-semibold transition {{ $isSelected ? 'bg-charcoal text-white' : 'bg-cream-dark text-charcoal' }}">
                                {{ $isSelected ? 'Added ✓' : '+ Add' }}
                            </span>
                        </div>
                    </div>
                </button>
            @endforeach
        </div>
    </section>

    {{-- Barbers: Horizontal Swipe Carousel on Mobile, 4-Col Grid on Desktop --}}
    <section id="barbers" data-reveal class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-12 sm:pt-14">
        <div class="flex items-end justify-between pb-5">
            <div>
                <p class="text-xs uppercase tracking-[0.16em] text-gold-dark font-semibold">The Chairs</p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-charcoal mt-1">Pick Your Barber</h2>
            </div>
            <span class="sm:hidden text-xs text-charcoal-muted">Swipe →</span>
        </div>

        <div class="flex overflow-x-auto snap-x snap-mandatory gap-3.5 pb-2 -mx-4 px-4 sm:mx-0 sm:px-0 sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:gap-4 sm:overflow-visible">
            @foreach($barbers as $barber)
                <div class="w-[78%] xs:w-[70%] sm:w-auto shrink-0 snap-start salon-surface p-4 sm:p-5 hover:-translate-y-0.5 hover:border-gold/60 transition flex flex-col justify-between gap-4">
                    <a href="{{ route('customer.book', ['barber' => $barber['id']]) }}" class="flex items-center gap-3.5">
                        <img src="{{ $barber['avatar'] }}"
                             alt="{{ $barber['name'] }}"
                             class="w-14 h-14 rounded-full object-cover shrink-0 {{ $barber['is_regular'] ? 'ring-2 ring-gold ring-offset-2 ring-offset-white' : 'ring-1 ring-black/10' }}">
                        <div class="min-w-0">
                            <p class="font-semibold text-sm text-charcoal truncate">{{ $barber['name'] }}</p>
                            <p class="text-xs text-charcoal-muted truncate">{{ $barber['specialty'] }}</p>
                            <p class="text-[11px] text-gold-dark font-semibold mt-0.5">★ {{ $barber['rating'] }}</p>
                        </div>
                    </a>

                    <div class="flex items-center justify-between gap-2 text-xs pt-3 border-t border-black/[0.06]">
                        <span class="{{ $barber['is_available_today'] ? 'text-sage font-semibold' : 'text-charcoal-muted' }}">
                            {{ $barber['is_available_today'] ? 'Free ' . $barber['next_slot'] : $barber['next_slot'] }}
                        </span>
                        <div class="flex items-center gap-2">
                            <a href="tel:{{ $barber['phone'] }}"
                               title="Call {{ $barber['name'] }}"
                               class="btn-3d-light call-trigger scene-3d inline-flex items-center gap-1.5 min-h-[34px] px-3 py-1 rounded-full text-charcoal font-medium">
                                <img src="/images/call-3d.png" alt="Call" class="w-4 h-4 object-contain call-3d-anim">
                                <span>Call</span>
                            </a>
                            <a href="{{ route('customer.book', ['barber' => $barber['id']]) }}" wire:navigate.hover
                               class="btn-3d-dark min-h-[34px] inline-flex items-center px-3.5 py-1 rounded-full text-white font-medium">
                                Book
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Mobile-Only Bottom Cart Pill (Safe Gap Above Mobile Nav) --}}
    @if($selectedCount > 0)
        <div class="md:hidden fixed bottom-[4.65rem] inset-x-3 z-40">
            <div class="bg-charcoal/95 backdrop-blur-md text-white rounded-2xl pl-4 pr-2.5 py-2 shadow-2xl flex items-center justify-between gap-3 border border-white/10">
                <div class="text-xs leading-tight">
                    <span class="font-bold text-sm">₹{{ $totalPrice }}</span>
                    <span class="text-white/75 ml-1">· {{ $selectedCount }} {{ $selectedCount === 1 ? 'service' : 'services' }} ({{ $totalDuration }}m)</span>
                </div>
                <button type="button"
                        wire:click="continueToBook"
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-75"
                        class="btn-gold min-h-[40px] px-4 py-1.5 rounded-xl text-xs font-semibold cursor-pointer shrink-0">
                    <span wire:loading.remove wire:target="continueToBook">Pick Time →</span>
                    <span wire:loading wire:target="continueToBook">Opening…</span>
                </button>
            </div>
        </div>
    @endif
</div>
