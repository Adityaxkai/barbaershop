<div x-data="{ tab: $wire.entangle('activeTab') }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 space-y-6">
    {{-- Top Barber Bar + Work Counter + 2-Screen Switcher --}}
    <div class="salon-surface p-5 sm:p-7 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div class="flex items-center gap-4">
            <img src="{{ $selectedBarber['avatar'] }}" alt="{{ $selectedBarber['name'] }}" class="w-14 h-14 rounded-2xl object-cover border border-black/10 shrink-0">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <p class="text-[11px] uppercase tracking-[0.16em] text-gold-dark font-semibold">{{ $selectedBarber['role'] }}</p>
                    <span class="px-2.5 py-0.5 rounded-full bg-sage-soft text-sage text-[11px] font-semibold">
                        Today: {{ $dailyCutsCount }} cuts · ₹{{ number_format($dailyGrossRevenue) }}
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-3 mt-1.5">
                    <select wire:model.live="selectedBarberId" class="salon-input !py-1.5 !px-3 !w-auto text-sm font-semibold">
                        @foreach($barbers as $b)
                            <option value="{{ $b['id'] }}">{{ $b['name'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 bg-cream p-1.5 rounded-2xl border border-black/[0.06]">
            <button type="button"
                    @click="tab = 'chair'"
                    :class="tab === 'chair' ? 'bg-charcoal text-white shadow-sm' : 'text-charcoal-muted hover:text-charcoal'"
                    class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold min-h-[42px] transition cursor-pointer active:scale-95">
                Today’s Customers
            </button>
            <button type="button"
                    @click="tab = 'history'"
                    :class="tab === 'history' ? 'bg-charcoal text-white shadow-sm' : 'text-charcoal-muted hover:text-charcoal'"
                    class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold min-h-[42px] transition cursor-pointer active:scale-95">
                Customer History &amp; Formulas
            </button>
        </div>
    </div>

    @if($rippleBanner)
        <div class="salon-surface p-4 border border-gold/40 bg-amber-soft/60 flex items-center justify-between gap-3">
            <p class="text-xs sm:text-sm font-semibold text-charcoal">{{ $rippleBanner }}</p>
            <button type="button" wire:click="$set('rippleBanner', null)" class="text-xs font-semibold text-charcoal-muted hover:text-charcoal cursor-pointer">Dismiss</button>
        </div>
    @endif

    {{-- SCREEN 1: TODAY'S CUSTOMERS (CURRENT CLIENT PINNED + TIMELINE) --}}
    <div x-show="tab === 'chair'" class="space-y-6">
        @if($currentClient)
            <div class="salon-surface p-6 sm:p-8 border border-black/[0.08]">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-black/[0.06]">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 rounded-full bg-charcoal text-white text-xs font-semibold uppercase tracking-wide">
                                {{ $currentClient['status'] === 'in_chair' ? 'Currently in Chair' : 'Next in Chair' }}
                            </span>
                            <span class="text-xs font-semibold text-charcoal-muted">
                                Token {{ $currentClient['token'] }} · {{ $currentClient['time'] }} – {{ $currentClient['end_time'] }}
                            </span>
                            @if(($currentClient['delay_mins'] ?? 0) > 0)
                                <span class="px-2.5 py-0.5 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                                    +{{ $currentClient['delay_mins'] }}m Ripple Active
                                </span>
                            @endif
                        </div>
                        <h2 class="font-display text-3xl sm:text-4xl font-semibold text-charcoal mt-2">
                            {{ strtoupper($currentClient['customer_name']) }}
                        </h2>
                        <p class="text-sm text-charcoal-muted mt-1">{{ $currentClient['services_label'] }} · ₹{{ number_format(max(0, $currentClient['amount'] - $currentClient['discount'])) }}</p>
                    </div>

                    {{-- Primary Barber Actions --}}
                    <div class="flex flex-wrap items-center gap-2.5">
                        @if($currentClient['status'] !== 'in_chair')
                            <button type="button"
                                    wire:click="startCut('{{ $currentClient['id'] }}')"
                                    class="btn-3d-light px-5 py-3 rounded-full text-xs sm:text-sm font-semibold min-h-[44px] cursor-pointer">
                                ▶ Start Cut
                            </button>
                        @endif

                        <button type="button"
                                wire:click="addDelayRipple(10)"
                                class="btn-3d-light px-4 py-3 rounded-full text-xs sm:text-sm font-semibold min-h-[44px] text-gold-dark cursor-pointer">
                            +10 Min Delay
                        </button>

                        <button type="button"
                                wire:click="openCompleteModal('{{ $currentClient['id'] }}')"
                                class="btn-3d-dark px-6 py-3 rounded-full text-xs sm:text-sm font-semibold min-h-[44px] cursor-pointer">
                            Complete Cut &amp; Bill →
                        </button>
                    </div>
                </div>

                {{-- Client's Last Cut Lookbook + Guard Notes in Backlit Salon Mirror --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-6 items-center">
                    <div class="lg:col-span-5 flex justify-center">
                        <div class="salon-mirror-frame w-60 sm:w-64">
                            <div class="salon-mirror-glass">
                                <img src="{{ $currentClient['photo'] }}"
                                     alt="{{ $currentClient['customer_name'] }} Last Cut"
                                     class="w-full h-full object-cover">
                                <span class="salon-mirror-tag">Last Cut Reference</span>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7 space-y-4">
                        <div class="salon-inset p-5 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] uppercase tracking-[0.16em] text-gold-dark font-semibold">Clipper Guard Notes</span>
                                @if($currentCrmProfile)
                                    <span class="text-xs font-semibold text-charcoal-muted">{{ $currentCrmProfile['visit_count'] }} Visits · {{ $currentCrmProfile['frequency'] }}</span>
                                @endif
                            </div>

                            @if($currentCrmProfile)
                                <div class="flex flex-wrap gap-2">
                                    @foreach($currentCrmProfile['guard_specs'] as $spec)
                                        <span class="px-3 py-1 rounded-full bg-white border border-black/[0.08] text-xs font-semibold text-charcoal">{{ $spec }}</span>
                                    @endforeach
                                </div>
                                <div class="p-3 rounded-xl bg-white border border-black/[0.06] text-xs text-charcoal-muted">
                                    <strong class="text-charcoal">Hair Color Formula:</strong> {{ $currentCrmProfile['color_formula'] }}
                                </div>
                            @endif

                            <p class="text-sm text-charcoal leading-relaxed">
                                “{{ $currentClient['guard_notes'] }}”
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="salon-surface p-8 text-center">
                <h2 class="font-display text-2xl font-semibold text-charcoal">Chair #{{ $selectedBarber['name'] }} is Clear</h2>
                <p class="text-sm text-charcoal-muted mt-1">All scheduled cuts for this barber are complete.</p>
            </div>
        @endif

        {{-- Upcoming Queue for Selected Barber --}}
        <div class="salon-surface p-5 sm:p-6">
            <h3 class="font-display text-xl font-semibold text-charcoal mb-4">Upcoming Queue for {{ $selectedBarber['name'] }}</h3>
            @if(count($upcomingQueue) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    @foreach($upcomingQueue as $item)
                        <div class="salon-inset p-4 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ $item['photo'] }}" alt="{{ $item['customer_name'] }}" class="w-12 h-12 rounded-xl object-cover border border-black/10 shrink-0">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-charcoal truncate">{{ $item['customer_name'] }} · {{ $item['time'] }}</p>
                                    <p class="text-xs text-charcoal-muted truncate">{{ $item['services_label'] }}</p>
                                </div>
                            </div>
                            <button type="button"
                                    wire:click="startCut('{{ $item['id'] }}')"
                                    class="btn-3d-light px-3.5 py-2 rounded-full text-xs font-semibold shrink-0 cursor-pointer">
                                Start Next
                            </button>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-charcoal-muted">No pending guests queued behind your current client.</p>
            @endif
        </div>
    </div>

    {{-- SCREEN 2: CUSTOMER HISTORY & HAIR COLOR FORMULAS --}}
    <div x-show="tab === 'history'" style="display: none;" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-4 salon-surface p-5 space-y-4">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.16em] text-gold-dark font-semibold">Client Lookbook Directory</p>
                    <h2 class="font-display text-xl font-semibold text-charcoal mt-1">Find Customer</h2>
                </div>
                <input type="text"
                       wire:model.live.debounce.200ms="customerSearch"
                       placeholder="Search by name or phone..."
                       class="salon-input">

                <div class="space-y-2">
                    @foreach($filteredCustomers as $cust)
                        <button type="button"
                                wire:click="$set('selectedCustomerId', '{{ $cust['id'] }}')"
                                class="w-full text-left p-3.5 rounded-xl border transition cursor-pointer flex items-center gap-3 {{ $selectedCustomer['id'] === $cust['id'] ? 'bg-charcoal text-white border-charcoal' : 'bg-cream border-black/[0.06] text-charcoal hover:border-charcoal/25' }}">
                            <img src="{{ $cust['photos'][0]['url'] }}" alt="{{ $cust['name'] }}" class="w-10 h-10 rounded-full object-cover shrink-0">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold truncate">{{ $cust['name'] }}</p>
                                <p class="text-[11px] {{ $selectedCustomer['id'] === $cust['id'] ? 'text-white/75' : 'text-charcoal-muted' }} truncate">{{ $cust['frequency'] }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-8 salon-surface p-6 sm:p-7 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 border-b border-black/[0.06]">
                    <div>
                        <span class="px-3 py-1 rounded-full bg-amber-soft text-gold-dark text-xs font-semibold">{{ $selectedCustomer['tier'] }} · {{ $selectedCustomer['visit_count'] }} Visits</span>
                        <h3 class="font-display text-2xl sm:text-3xl font-semibold text-charcoal mt-2">{{ $selectedCustomer['name'] }}</h3>
                        <p class="text-xs text-charcoal-muted mt-0.5">{{ $selectedCustomer['phone_display'] }} · {{ $selectedCustomer['frequency'] }}</p>
                    </div>
                    <div class="salon-inset px-4 py-3 text-right">
                        <p class="text-[10px] uppercase tracking-[0.14em] text-charcoal-muted font-semibold">Regular Barber</p>
                        <p class="text-sm font-semibold text-charcoal mt-0.5">{{ $selectedCustomer['last_barber_name'] }}</p>
                    </div>
                </div>

                {{-- Color Formula + Guard Specs --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="salon-inset p-4">
                        <p class="text-[11px] uppercase tracking-[0.14em] text-gold-dark font-semibold">Hair Color Formula</p>
                        <p class="text-sm font-semibold text-charcoal mt-1.5">{{ $selectedCustomer['color_formula'] }}</p>
                    </div>
                    <div class="salon-inset p-4">
                        <p class="text-[11px] uppercase tracking-[0.14em] text-gold-dark font-semibold">Clipper Guards</p>
                        <div class="flex flex-wrap gap-1.5 mt-1.5">
                            @foreach($selectedCustomer['guard_specs'] as $spec)
                                <span class="px-2.5 py-1 rounded-full bg-white border border-black/[0.08] text-[11px] font-semibold text-charcoal">{{ $spec }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Salon Mirror Photos --}}
                <div>
                    <p class="text-xs font-semibold text-charcoal mb-3">Saved Post-Cut Photos</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach($selectedCustomer['photos'] as $photo)
                            <div class="salon-mirror-frame">
                                <div class="salon-mirror-glass">
                                    <img src="{{ $photo['url'] }}" alt="{{ $photo['angle'] }}" class="w-full h-full object-cover">
                                    <span class="salon-mirror-tag">{{ $photo['angle'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Past Visit Ledger --}}
                <div>
                    <p class="text-xs font-semibold text-charcoal mb-3">Visit History</p>
                    <div class="divide-y divide-black/[0.06] border border-black/[0.06] rounded-2xl bg-white">
                        @foreach($selectedCustomer['history'] as $hist)
                            <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <p class="text-sm font-semibold text-charcoal">{{ $hist['services'] }}</p>
                                    <p class="text-xs text-charcoal-muted mt-0.5">{{ $hist['date'] }} · {{ $hist['barber'] }} · “{{ $hist['note'] }}”</p>
                                </div>
                                <span class="font-display text-base font-semibold text-charcoal shrink-0">₹{{ number_format($hist['amount']) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 1-SCREEN COMPLETE CUT MODAL (PHOTO + SPLIT-BARBER + REGISTER SETTLEMENT) --}}
    @if($showCompleteModal)
        <div class="fixed inset-0 z-50 bg-black/45 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="salon-surface w-full max-w-xl p-6 sm:p-7 space-y-5 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-3 border-b border-black/[0.06]">
                    <div>
                        <p class="text-[11px] uppercase tracking-[0.16em] text-gold-dark font-semibold">1-Screen Checkout &amp; Photo</p>
                        <h3 class="font-display text-2xl font-semibold text-charcoal">Complete Cut &amp; Log Register</h3>
                    </div>
                    <button type="button" wire:click="$set('showCompleteModal', false)" class="px-3 py-1.5 rounded-full bg-cream text-xs font-semibold text-charcoal cursor-pointer">Close</button>
                </div>

                {{-- Post-Cut Photo Upload (Native Camera Hook) --}}
                <div class="salon-inset p-4 space-y-2">
                    <label class="block text-xs font-semibold text-charcoal">1. Post-Cut Photo (Optional Camera Capture · Auto-Compressed ~300 KB)</label>
                    <input type="file"
                           accept="image/*"
                           capture="environment"
                           class="block w-full text-xs text-charcoal-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-charcoal file:text-white cursor-pointer">
                </div>

                {{-- Quick Guard Tags + Notes --}}
                <div>
                    <label class="block text-xs font-semibold text-charcoal mb-2">2. Quick Guard Specs &amp; Style Notes</label>
                    <div class="flex flex-wrap gap-1.5 mb-2.5">
                        @foreach($guardTagOptions as $tag)
                            @php $activeTag = in_array($tag, $selectedGuardTags, true); @endphp
                            <button type="button"
                                    wire:click="toggleGuardTag('{{ $tag }}')"
                                    class="px-3 py-1 rounded-full text-xs font-semibold transition cursor-pointer {{ $activeTag ? 'bg-charcoal text-white' : 'bg-cream text-charcoal-muted border border-black/[0.08]' }}">
                                {{ $tag }}
                            </button>
                        @endforeach
                    </div>
                    <textarea wire:model="postCutNotes" rows="2" class="salon-input text-xs" placeholder="Any clipper or color tweak for next visit..."></textarea>
                </div>

                {{-- Split-Barber Attribution --}}
                <div>
                    <label class="block text-xs font-semibold text-charcoal mb-1.5">3. Split-Barber Assistant (Optional Commission Share)</label>
                    <select wire:model="assistantBarberId" class="salon-input text-xs">
                        <option value="">None — 100% {{ $selectedBarber['name'] }}</option>
                        @foreach($allBarbers as $assistant)
                            @if($assistant['id'] !== $selectedBarberId)
                                <option value="{{ $assistant['id'] }}">Assisted by {{ $assistant['name'] }} (25% Assist Share)</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                {{-- Payment Mode --}}
                <div>
                    <label class="block text-xs font-semibold text-charcoal mb-2">4. Payment Collected</label>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach(['UPI', 'Cash', 'Card'] as $pm)
                            <button type="button"
                                    wire:click="$set('checkoutPaymentMode', '{{ $pm }}')"
                                    class="py-2.5 rounded-xl border text-xs font-semibold transition cursor-pointer {{ $checkoutPaymentMode === $pm ? 'bg-charcoal text-white border-charcoal' : 'bg-white border-black/[0.08] text-charcoal' }}">
                                {{ $pm }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <button type="button"
                        wire:click="finalizeCutAndLogRegister"
                        class="btn-3d-dark w-full py-3.5 px-6 rounded-full text-sm font-semibold min-h-[48px] cursor-pointer">
                    Save Photo &amp; Log to Digital Register →
                </button>
            </div>
        </div>
    @endif
</div>
