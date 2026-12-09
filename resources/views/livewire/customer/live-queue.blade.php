<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-24 sm:pt-28 pb-14 space-y-6">
    <div data-reveal>
        <p class="text-xs uppercase tracking-[0.18em] text-gold-dark font-semibold">Real-Time Chair Sync</p>
        <h1 class="font-display text-3xl sm:text-4xl font-semibold text-charcoal mt-1">Live Queue</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left: Status Card + Currently On Chair + Studio Line --}}
        <div data-reveal data-reveal-delay="80" class="lg:col-span-7 space-y-5">
            @if($myTicket)
                <div class="rounded-3xl bg-gradient-to-br from-[#FFFFFF] to-[#F4F1EA] border border-black/[0.08] p-6 sm:p-7 space-y-4 shadow-[0_14px_34px_-16px_rgba(20,20,22,0.12)]">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-sage">
                                <span class="w-2 h-2 rounded-full bg-sage animate-pulse"></span>
                                Your Active Ticket · #{{ $myTicket['code'] }}
                            </div>
                            <h2 class="font-display text-4xl sm:text-5xl font-semibold text-charcoal mt-1.5">{{ $myTicket['eta'] }}</h2>
                            <p class="text-sm text-charcoal-muted mt-1">
                                <strong class="text-charcoal">{{ $aheadCount }} {{ $aheadCount === 1 ? 'person' : 'people' }} ahead of you</strong> · {{ $myTicket['barber_name'] }} · {{ $myTicket['service'] }}
                            </p>
                        </div>
                        <button type="button" wire:click="leaveQueue"
                                class="btn-3d-light min-h-[38px] px-4 py-1.5 rounded-full text-xs font-medium text-charcoal cursor-pointer">
                            Leave Queue
                        </button>
                    </div>

                    <div class="pt-4 border-t border-black/[0.06] grid grid-cols-3 gap-2 text-center text-xs">
                        <div class="py-2 rounded-xl bg-sage-soft text-sage font-semibold">✓ {{ $myTicket['status'] }}</div>
                        <div class="py-2 rounded-xl bg-charcoal text-white font-semibold">● Waiting</div>
                        <div class="py-2 rounded-xl bg-cream-dark text-charcoal-muted">Your Chair</div>
                    </div>

                    <p class="text-xs text-charcoal-muted flex items-center gap-2 pt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-gold-dark"></span>
                        <span>We'll send a WhatsApp alert when only 1 person is left before your turn.</span>
                    </p>
                </div>
            @else
                <div class="rounded-3xl bg-gradient-to-br from-[#FFFFFF] to-[#F4F1EA] border border-black/[0.08] p-5 sm:p-7 space-y-3 shadow-[0_14px_34px_-16px_rgba(20,20,22,0.12)]">
                    <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-sage">
                        <span class="w-2 h-2 rounded-full bg-sage animate-pulse"></span>
                        Live Studio Wait
                    </div>
                    <h2 class="font-display text-4xl sm:text-5xl font-semibold text-charcoal">~15 mins</h2>
                    <p class="text-sm text-charcoal-muted">
                        {{ count($activeChairs) }} chairs currently in session · {{ $aheadCount }} waiting. Check in when you arrive or <a href="{{ route('customer.book') }}" class="text-charcoal font-medium underline underline-offset-4">book a slot</a>.
                    </p>
                    <a href="#walkin-checkin"
                       class="btn-3d-dark lg:hidden inline-flex items-center justify-center min-h-[42px] px-5 py-2 rounded-full text-white text-xs font-semibold">
                        At the Salon? Walk-In Check-In ↓
                    </a>
                </div>
            @endif

            {{-- Currently Running on Chairs (from PDF Screen 2) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                @foreach($activeChairs as $chair)
                    <div class="salon-surface p-4 flex items-center gap-3.5">
                        <img src="{{ $chair['avatar'] }}" alt="{{ $chair['barber'] }}" class="w-11 h-11 rounded-full object-cover shrink-0">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-sage">{{ $chair['chair'] }} · Now</span>
                                <span class="text-[11px] text-charcoal-muted">{{ $chair['remaining'] }}</span>
                            </div>
                            <p class="text-sm font-semibold text-charcoal truncate">{{ $chair['barber'] }}</p>
                            <p class="text-xs text-charcoal-muted truncate">{{ $chair['token'] }} · {{ $chair['service'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Privacy-Safe Anonymized Line --}}
            <div class="salon-surface p-5 sm:p-6">
                <div class="flex items-center justify-between pb-3 border-b border-black/[0.06]">
                    <h3 class="font-semibold text-base text-charcoal">Studio Line Right Now</h3>
                    <span class="text-xs text-charcoal-muted">{{ count($studioQueue) }} active</span>
                </div>
                <div class="divide-y divide-black/[0.06]">
                    @foreach($studioQueue as $item)
                        <div class="py-3.5 flex items-center justify-between gap-3 {{ !empty($item['is_me']) ? 'bg-amber-soft/80 border border-gold/30 -mx-2 px-3 rounded-xl' : '' }}">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-semibold shrink-0 {{ !empty($item['is_me']) ? 'bg-charcoal text-gold' : 'bg-cream-dark text-charcoal' }}">
                                    #{{ $item['position'] }}
                                </span>
                                <div>
                                    <p class="text-sm font-medium text-charcoal">{{ $item['label'] }}</p>
                                    <p class="text-xs text-charcoal-muted">{{ $item['barber_name'] }} · {{ $item['status'] }}</p>
                                </div>
                            </div>
                            <span class="text-xs font-semibold text-charcoal">{{ $item['eta'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right: Clean Walk-In Check-In --}}
        <div id="walkin-checkin" data-reveal data-reveal-delay="140" class="scroll-mt-20 lg:col-span-5 salon-surface p-5 sm:p-6 space-y-4">
            <div>
                <h3 class="font-display text-2xl font-semibold text-charcoal">Walk-In Check-In</h3>
                <p class="text-sm text-charcoal-muted mt-0.5">At the studio? Join the line in 10 seconds.</p>
            </div>

            <form wire:submit="joinWalkInQueue" class="space-y-3.5">
                <div>
                    <label class="block text-xs font-medium text-charcoal-muted mb-1">Your Name</label>
                    <input type="text" wire:model="walkInName" placeholder="Enter your name"
                           class="salon-input w-full min-h-[44px] rounded-xl px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-medium text-charcoal-muted mb-1">Mobile Number</label>
                    <input type="tel" inputmode="tel" wire:model="walkInPhone" placeholder="+91 98..."
                           class="salon-input w-full min-h-[44px] rounded-xl px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-medium text-charcoal-muted mb-1">Service</label>
                    <select wire:model="walkInService"
                            class="salon-input w-full min-h-[44px] rounded-xl px-3 py-2 text-sm">
                        @foreach($services as $srv)
                            <option value="{{ $srv['id'] }}">{{ $srv['name'] }} (₹{{ $srv['price'] }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-charcoal-muted mb-1">Barber</label>
                    <select wire:model="walkInBarber"
                            class="salon-input w-full min-h-[44px] rounded-xl px-3 py-2 text-sm">
                        <option value="any">Any Available Barber (Fastest)</option>
                        @foreach($barbers as $b)
                            <option value="{{ $b['id'] }}">{{ $b['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                @if($walkInMessage)
                    <p class="text-sm font-medium {{ str_contains($walkInMessage, 'confirmed') ? 'text-sage' : 'text-charcoal-muted' }}">
                        {{ $walkInMessage }}
                    </p>
                @endif

                <button type="submit"
                        class="btn-3d-dark w-full min-h-[46px] py-3 rounded-full text-white font-medium text-sm cursor-pointer">
                    Get My Queue Number
                </button>
            </form>
        </div>
    </div>
</div>
