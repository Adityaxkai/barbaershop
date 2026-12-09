<div x-data="{ tab: $wire.entangle('activeTab') }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 space-y-6">
    {{-- Top Workspace Header + 3-Screen Sub-Tabs --}}
    <div class="salon-surface p-5 sm:p-7 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div>
            <p class="text-[11px] uppercase tracking-[0.18em] text-gold-dark font-semibold">Front Desk Console</p>
            <h1 class="font-display text-2xl sm:text-3xl font-semibold text-charcoal mt-1">
                Reception &amp; Queue Desk
            </h1>
            <p class="text-xs sm:text-sm text-charcoal-muted mt-1">
                Aaj ke appointments, 2-tap walk-in entry, and instant UPI QR billing synced with barbers.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 bg-cream p-1.5 rounded-2xl border border-black/[0.06]">
            <button type="button"
                    @click="tab = 'bookings'"
                    :class="tab === 'bookings' ? 'bg-charcoal text-white shadow-sm' : 'text-charcoal-muted hover:text-charcoal'"
                    class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold min-h-[42px] transition cursor-pointer active:scale-95">
                Today’s Bookings ({{ count($allBookings) }})
            </button>
            <button type="button"
                    @click="tab = 'walkin'"
                    :class="tab === 'walkin' ? 'bg-charcoal text-white shadow-sm' : 'text-charcoal-muted hover:text-charcoal'"
                    class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold min-h-[42px] transition cursor-pointer active:scale-95">
                + Walk-In Entry
            </button>
            <button type="button"
                    @click="tab = 'checkout'"
                    :class="tab === 'checkout' ? 'bg-charcoal text-white shadow-sm' : 'text-charcoal-muted hover:text-charcoal'"
                    class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold min-h-[42px] transition cursor-pointer active:scale-95">
                Checkout Billing
                @if($readyCount > 0)
                    <span :class="tab === 'checkout' ? 'bg-gold text-charcoal' : 'bg-amber-soft text-gold-dark'" class="ml-1.5 px-1.5 py-0.5 rounded-full text-[10px]">{{ $readyCount }}</span>
                @endif
            </button>
        </div>
    </div>

    {{-- SCREEN 1: TODAY'S BOOKINGS (AAJ KI BOOKINGS) --}}
    <div x-show="tab === 'bookings'" class="space-y-6">
        {{-- KPI Cards + Live Chair Bar --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="salon-surface p-4 sm:p-5">
                <p class="text-[11px] uppercase tracking-[0.14em] text-charcoal-muted font-semibold">Total Today</p>
                <p class="font-display text-2xl sm:text-3xl font-semibold text-charcoal mt-1">{{ count($allBookings) }} Guests</p>
                <p class="text-xs text-charcoal-muted mt-1">{{ $bookingCount }} Online · {{ $walkInCount }} Walk-In</p>
            </div>
            <div class="salon-surface p-4 sm:p-5">
                <p class="text-[11px] uppercase tracking-[0.14em] text-charcoal-muted font-semibold">Free Chairs Right Now</p>
                <p class="font-display text-2xl sm:text-3xl font-semibold text-sage mt-1">
                    {{ collect($barbers)->filter(fn ($b) => $b['is_available_today'] && !in_array($b['id'], $busyBarberIds, true))->count() }} Open
                </p>
                <p class="text-xs text-charcoal-muted mt-1">Vikram &amp; Rohan free next</p>
            </div>
            <div class="salon-surface p-4 sm:p-5">
                <p class="text-[11px] uppercase tracking-[0.14em] text-charcoal-muted font-semibold">Ready for Bill</p>
                <p class="font-display text-2xl sm:text-3xl font-semibold text-gold-dark mt-1">{{ $readyCount }} Pending</p>
                <p class="text-xs text-charcoal-muted mt-1">Tap Bill Now to generate QR</p>
            </div>
            <div class="salon-surface p-4 sm:p-5 flex flex-col justify-between">
                <p class="text-[11px] uppercase tracking-[0.14em] text-charcoal-muted font-semibold">Quick Action</p>
                <button type="button"
                        wire:click="switchTab('walkin')"
                        class="btn-3d-dark mt-2 w-full py-2.5 px-4 rounded-full text-xs font-semibold cursor-pointer">
                    + New Walk-In Guest
                </button>
            </div>
        </div>

        {{-- Live Staff Busy / Free Status Strip --}}
        <div class="salon-surface p-5">
            <div class="flex items-center justify-between gap-2 mb-3.5">
                <h2 class="font-display text-lg font-semibold text-charcoal">Live Chair Board</h2>
                <span class="text-xs text-charcoal-muted">Auto-updates from Barber Console</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach($barbers as $barber)
                    @php
                        $isBusy = in_array($barber['id'], $busyBarberIds, true);
                    @endphp
                    <div class="salon-inset p-3.5 flex items-center gap-3">
                        <img src="{{ $barber['avatar'] }}" alt="{{ $barber['name'] }}" class="w-11 h-11 rounded-full object-cover border border-black/10 shrink-0">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-charcoal truncate">{{ $barber['name'] }}</p>
                            <p class="text-[11px] text-charcoal-muted truncate">{{ $barber['role'] }}</p>
                        </div>
                        @if(!$barber['is_available_today'])
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-black/[0.06] text-charcoal-muted shrink-0">Leave</span>
                        @elseif($isBusy)
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-soft text-gold-dark shrink-0">Busy</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-sage-soft text-sage shrink-0">Free</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Chronological Bookings & Walk-Ins Timeline --}}
        <div class="salon-surface p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-black/[0.06]">
                <h2 class="font-display text-xl font-semibold text-charcoal">Today’s Queue &amp; Bookings</h2>
                <div class="flex flex-wrap gap-1.5">
                    @foreach(['all' => 'All', 'online' => 'Online Booking', 'walk_in' => 'Walk-In', 'ready' => 'Active / Bill'] as $key => $label)
                        <button type="button"
                                wire:click="$set('bookingFilter', '{{ $key }}')"
                                class="px-3 py-1.5 rounded-full text-xs font-semibold transition cursor-pointer {{ $bookingFilter === $key ? 'bg-charcoal text-white' : 'bg-cream text-charcoal-muted hover:text-charcoal' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="divide-y divide-black/[0.06] mt-2">
                @foreach($bookings as $bk)
                    @php
                        $badgeClass = match($bk['status']) {
                            'in_chair' => 'bg-amber-soft text-gold-dark',
                            'ready_for_bill' => 'bg-gold text-charcoal',
                            'completed' => 'bg-sage-soft text-sage',
                            'checked_in' => 'bg-charcoal text-white',
                            default => 'bg-cream-dark text-charcoal',
                        };
                        $statusText = match($bk['status']) {
                            'in_chair' => 'In Chair',
                            'ready_for_bill' => 'Ready for Bill',
                            'completed' => 'Paid & Closed',
                            'checked_in' => 'Checked In',
                            'waiting' => 'Waiting',
                            default => 'Booked',
                        };
                    @endphp
                    <div class="py-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <div class="w-16 shrink-0 text-center px-2 py-2 rounded-xl bg-cream border border-black/[0.06]">
                                <span class="text-xs font-semibold text-charcoal block">{{ $bk['time'] }}</span>
                                <span class="text-[10px] text-charcoal-muted">{{ $bk['token'] }}</span>
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-display text-base font-semibold text-charcoal">{{ $bk['customer_name'] }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wide {{ $bk['visit_type'] === 'walk_in' ? 'bg-amber-soft text-gold-dark' : 'bg-cream border border-black/[0.08] text-charcoal-muted' }}">
                                        {{ $bk['visit_type'] === 'walk_in' ? 'Walk-In' : 'Booking' }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $badgeClass }}">
                                        {{ $statusText }}
                                    </span>
                                    @if(($bk['delay_mins'] ?? 0) > 0)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-red-50 text-red-700">
                                            +{{ $bk['delay_mins'] }}m delay
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-charcoal-muted mt-1">
                                    {{ $bk['services_label'] }} · <strong class="text-charcoal font-medium">{{ $bk['barber_name'] }}</strong> ({{ $bk['duration_mins'] }} min)
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 lg:shrink-0">
                            <span class="font-display text-base font-semibold text-charcoal mr-2">
                                ₹{{ number_format(max(0, $bk['amount'] - $bk['discount'])) }}
                            </span>

                            @if($bk['status'] === 'booked' || $bk['status'] === 'waiting')
                                <button type="button"
                                        wire:click="updateBookingStatus('{{ $bk['id'] }}', 'checked_in')"
                                        class="btn-3d-light px-3.5 py-2 rounded-full text-xs font-semibold min-h-[38px] cursor-pointer">
                                    Check In
                                </button>
                            @endif

                            @if($bk['status'] === 'checked_in' || $bk['status'] === 'waiting')
                                <button type="button"
                                        wire:click="updateBookingStatus('{{ $bk['id'] }}', 'in_chair')"
                                        class="btn-3d-light px-3.5 py-2 rounded-full text-xs font-semibold min-h-[38px] cursor-pointer">
                                    Seat in Chair
                                </button>
                            @endif

                            @if($bk['status'] !== 'completed')
                                <button type="button"
                                        wire:click="openCheckoutFor('{{ $bk['id'] }}')"
                                        class="btn-3d-dark px-4 py-2 rounded-full text-xs font-semibold min-h-[38px] cursor-pointer">
                                    Bill Now →
                                </button>
                            @else
                                <span class="text-xs font-semibold text-sage">Logged in Register</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- SCREEN 2: 2-TAP WALK-IN ENTRY --}}
    <div x-show="tab === 'walkin'" style="display: none;" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 salon-surface p-5 sm:p-7 space-y-6">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.16em] text-gold-dark font-semibold">2-Tap Desk Entry</p>
                    <h2 class="font-display text-2xl font-semibold text-charcoal mt-1">Add Walk-In Customer</h2>
                    <p class="text-xs text-charcoal-muted mt-1">Entering a returning client’s phone pulls their last cut &amp; favorite barber automatically.</p>
                </div>

                {{-- Demo Quick-Fill Client Chips --}}
                <div>
                    <span class="text-[11px] uppercase tracking-[0.14em] text-charcoal-muted font-semibold block mb-2">Quick-Detect Demo Numbers</span>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" wire:click="fillDemoPhone('9820411220')" class="px-3 py-1.5 rounded-full bg-cream border border-black/[0.08] text-xs font-medium hover:border-charcoal cursor-pointer">Abhi (98204 11220)</button>
                        <button type="button" wire:click="fillDemoPhone('9876543210')" class="px-3 py-1.5 rounded-full bg-cream border border-black/[0.08] text-xs font-medium hover:border-charcoal cursor-pointer">Aarav (98765 43210)</button>
                        <button type="button" wire:click="fillDemoPhone('9845099881')" class="px-3 py-1.5 rounded-full bg-cream border border-black/[0.08] text-xs font-medium hover:border-charcoal cursor-pointer">Siddharth (98450 99881)</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-charcoal mb-1.5">Customer Mobile</label>
                        <input type="tel"
                               inputmode="tel"
                               wire:model.live.debounce.250ms="walkInPhone"
                               placeholder="98XXXXXXXX"
                               class="salon-input">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-charcoal mb-1.5">Customer Name</label>
                        <input type="text"
                               wire:model="walkInName"
                               placeholder="Full name"
                               class="salon-input">
                    </div>
                </div>

                @if($detectedCustomer)
                    <div class="salon-inset p-4 flex items-center gap-3.5 border border-gold/30 bg-amber-soft/50">
                        <img src="{{ $detectedCustomer['photos'][0]['url'] }}" alt="{{ $detectedCustomer['name'] }}" class="w-12 h-12 rounded-full object-cover border border-gold/40 shrink-0">
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold text-charcoal">Returning Client Detected · {{ $detectedCustomer['visit_count'] }} Visits</p>
                            <p class="text-xs text-charcoal-muted mt-0.5 truncate">
                                Regular: <strong class="text-charcoal">{{ $detectedCustomer['last_barber_name'] }}</strong> · {{ $detectedCustomer['guard_notes'] }}
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Services Selector --}}
                <div>
                    <label class="block text-xs font-semibold text-charcoal mb-2">Select Services</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($services as $srv)
                            @php $selected = in_array($srv['id'], $walkInServices, true); @endphp
                            <button type="button"
                                    wire:click="toggleWalkInService('{{ $srv['id'] }}')"
                                    class="text-left p-3 rounded-xl border transition cursor-pointer flex items-center justify-between gap-2 {{ $selected ? 'bg-charcoal text-white border-charcoal' : 'bg-white border-black/[0.08] text-charcoal hover:border-charcoal/30' }}">
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold truncate">{{ $srv['name'] }}</p>
                                    <p class="text-[11px] {{ $selected ? 'text-white/75' : 'text-charcoal-muted' }}">{{ $srv['duration'] }} min</p>
                                </div>
                                <span class="text-xs font-semibold shrink-0">₹{{ $srv['price'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Barber Selector --}}
                <div>
                    <label class="block text-xs font-semibold text-charcoal mb-2">Assign Chair (Fastest Free Pre-Selected)</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        @foreach($barbers as $barber)
                            @if($barber['is_available_today'])
                                <button type="button"
                                        wire:click="$set('walkInBarberId', '{{ $barber['id'] }}')"
                                        class="p-3 rounded-xl border text-left transition cursor-pointer {{ $walkInBarberId === $barber['id'] ? 'border-charcoal bg-cream-dark ring-1 ring-charcoal' : 'border-black/[0.08] bg-white hover:border-charcoal/25' }}">
                                    <p class="text-xs font-semibold text-charcoal truncate">{{ $barber['name'] }}</p>
                                    <p class="text-[11px] text-sage font-medium mt-0.5">Next: {{ $barber['next_slot'] }}</p>
                                </button>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-black/[0.06]">
                    <div>
                        <p class="text-xs text-charcoal-muted">Estimated Visit</p>
                        <p class="font-display text-xl font-semibold text-charcoal">₹{{ number_format($walkInTotalAmount) }} · {{ $walkInTotalDuration }} mins</p>
                    </div>
                    <button type="button"
                            wire:click="addWalkIn"
                            class="btn-3d-dark px-6 py-3.5 rounded-full text-sm font-semibold min-h-[46px] cursor-pointer">
                        Add to Queue &amp; Generate Token →
                    </button>
                </div>
            </div>

            {{-- Token + WhatsApp Queue Link Preview --}}
            <div class="lg:col-span-5 salon-surface p-5 sm:p-7 space-y-4">
                <p class="text-[11px] uppercase tracking-[0.16em] text-gold-dark font-semibold">Live Token Preview</p>
                @if($lastGeneratedToken)
                    <div class="salon-inset p-5 border border-sage/30 bg-sage-soft/50 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 rounded-full bg-sage text-white text-xs font-semibold">Token {{ $lastGeneratedToken['token'] }} Created</span>
                            <span class="text-xs font-semibold text-charcoal">{{ $lastGeneratedToken['time'] }}</span>
                        </div>
                        <h3 class="font-display text-2xl font-semibold text-charcoal">{{ $lastGeneratedToken['customer_name'] }}</h3>
                        <p class="text-xs text-charcoal-muted">{{ $lastGeneratedToken['services_label'] }} with <strong class="text-charcoal">{{ $lastGeneratedToken['barber_name'] }}</strong></p>
                        <div class="p-3 rounded-xl bg-white border border-black/[0.06] text-xs text-charcoal-muted">
                            <p class="font-semibold text-charcoal mb-1">WhatsApp Queue Link Sent:</p>
                            <p>“Hi {{ $lastGeneratedToken['customer_name'] }}, your Atelier Trim token is <strong>{{ $lastGeneratedToken['token'] }}</strong>. Chair ready ~<strong>{{ $lastGeneratedToken['time'] }}</strong>. Track live wait: ateliertrim.in/queue”</p>
                        </div>
                    </div>
                @else
                    <div class="salon-inset p-6 text-center space-y-2">
                        <p class="font-display text-lg font-semibold text-charcoal">Instant Token &amp; WhatsApp Sync</p>
                        <p class="text-xs text-charcoal-muted leading-relaxed">
                            Once added, the guest immediately enters Today’s Timeline, updates the Barber’s phone queue, and receives a live wait-time link.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- SCREEN 3: CHECKOUT BILLING & DYNAMIC UPI QR --}}
    <div x-show="tab === 'checkout'" style="display: none;" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 salon-surface p-5 sm:p-7 space-y-6">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.16em] text-gold-dark font-semibold">Automated POS Checkout</p>
                    <h2 class="font-display text-2xl font-semibold text-charcoal mt-1">Settle Bill &amp; Log Digital Register</h2>
                </div>

                {{-- Select Guest to Bill --}}
                <div>
                    <label class="block text-xs font-semibold text-charcoal mb-2">Choose Guest</label>
                    <select wire:model.live="checkoutBookingId" class="salon-input">
                        @foreach($allBookings as $bk)
                            @if($bk['status'] !== 'completed')
                                <option value="{{ $bk['id'] }}">
                                    {{ $bk['token'] }} · {{ $bk['customer_name'] }} ({{ $bk['barber_name'] }} — ₹{{ number_format($bk['amount']) }})
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                @if($checkoutTarget)
                    <div class="salon-inset p-4 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="font-display text-lg font-semibold text-charcoal">{{ $checkoutTarget['customer_name'] }}</span>
                            <span class="text-xs font-semibold text-charcoal-muted">{{ $checkoutTarget['barber_name'] }}</span>
                        </div>
                        <p class="text-xs text-charcoal-muted">{{ $checkoutTarget['services_label'] }}</p>
                        <div class="pt-2 border-t border-black/[0.06] flex items-center justify-between text-sm">
                            <span class="text-charcoal-muted">Services Subtotal</span>
                            <span class="font-semibold text-charcoal">₹{{ number_format($checkoutSubtotal) }}</span>
                        </div>
                    </div>
                @endif

                {{-- Package / Coupon Discount --}}
                <div>
                    <label class="block text-xs font-semibold text-charcoal mb-2">Package / Loyalty Savings</label>
                    <select wire:model.live="checkoutPackageId" class="salon-input">
                        @foreach($packages as $pkg)
                            <option value="{{ $pkg['id'] }}">{{ $pkg['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Payment Mode --}}
                <div>
                    <label class="block text-xs font-semibold text-charcoal mb-2">Payment Mode</label>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach(['upi' => 'UPI QR', 'cash' => 'Cash', 'card' => 'Card', 'split' => 'Split'] as $modeKey => $modeLabel)
                            <button type="button"
                                    wire:click="$set('paymentMode', '{{ $modeKey }}')"
                                    class="py-3 px-2 rounded-xl border text-xs font-semibold transition cursor-pointer {{ $paymentMode === $modeKey ? 'bg-charcoal text-white border-charcoal' : 'bg-white border-black/[0.08] text-charcoal' }}">
                                {{ $modeLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Bill Breakdown & CTA --}}
                <div class="salon-inset p-4 space-y-2">
                    <div class="flex justify-between text-xs text-charcoal-muted">
                        <span>Subtotal</span>
                        <span>₹{{ number_format($checkoutSubtotal) }}</span>
                    </div>
                    <div class="flex justify-between text-xs text-sage font-medium">
                        <span>Discount / Combo Applied</span>
                        <span>-₹{{ number_format($checkoutDiscount) }}</span>
                    </div>
                    <div class="flex justify-between items-baseline pt-2 border-t border-black/[0.08]">
                        <span class="font-display text-base font-semibold text-charcoal">Final Payable</span>
                        <span class="font-display text-2xl font-semibold text-charcoal">₹{{ number_format($checkoutFinal) }}</span>
                    </div>
                </div>

                <button type="button"
                        wire:click="completeCheckout"
                        class="btn-3d-dark w-full py-3.5 px-6 rounded-full text-sm font-semibold min-h-[48px] cursor-pointer">
                    Generate Bill &amp; Send WhatsApp Receipt →
                </button>
            </div>

            {{-- Dynamic Scannable UPI QR Code + Instant Receipt Card --}}
            <div class="lg:col-span-5 space-y-5">
                @if(in_array($paymentMode, ['upi', 'split'], true))
                    <div class="salon-surface p-6 text-center space-y-4">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cream border border-black/[0.06] text-[11px] font-semibold text-charcoal">
                            Dynamic UPI QR · Locked Amount
                        </div>
                        <p class="font-display text-3xl font-semibold text-charcoal">₹{{ number_format($checkoutFinal) }}</p>

                        <div class="inline-block p-4 rounded-2xl bg-white border border-black/[0.08] shadow-sm">
                            <svg width="165" height="165" viewBox="0 0 15 15" shape-rendering="crispEdges" aria-label="UPI Payment QR Code">
                                <rect width="15" height="15" fill="#FFFFFF"/>
                                @foreach($qrMatrix as $r => $cols)
                                    @foreach($cols as $c => $filled)
                                        @if($filled)
                                            <rect x="{{ $c }}" y="{{ $r }}" width="1" height="1" fill="#141416"/>
                                        @endif
                                    @endforeach
                                @endforeach
                            </svg>
                        </div>

                        <p class="text-xs text-charcoal-muted">
                            Scan with GPay, PhonePe, or Paytm · <span class="font-medium text-charcoal">ateliertrim@okicici</span>
                        </p>
                    </div>
                @endif

                @if($lastReceipt)
                    <div class="salon-surface p-5 border border-sage/30 bg-sage-soft/40 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full bg-sage text-white text-xs font-semibold">Bill {{ $lastReceipt['serial'] }} Saved</span>
                            <span class="text-xs font-semibold text-charcoal">{{ $lastReceipt['payment_mode'] }}</span>
                        </div>
                        <p class="font-display text-lg font-semibold text-charcoal">{{ $lastReceipt['customer_name'] }} — ₹{{ number_format($lastReceipt['final_amount']) }}</p>
                        <p class="text-xs text-charcoal-muted">Immutable entry synced to Owner’s Live Register &amp; WhatsApp receipt dispatched.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
