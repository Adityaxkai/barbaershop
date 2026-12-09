<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-24 sm:pt-28 pb-14 space-y-6">
    {{-- Editorial Profile Header --}}
    <div data-reveal class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-[0.18em] text-gold-dark font-semibold">{{ $customer['tier'] }}</p>
            <h1 class="font-display text-3xl sm:text-4xl font-semibold text-charcoal mt-1">{{ $customer['name'] }}</h1>
            <p class="text-sm text-charcoal-muted mt-0.5">
                {{ $customer['package']['remaining'] }} free visits left in {{ $customer['package']['name'] }} · {{ $customer['reward_hint'] }}
            </p>
        </div>

        <a href="{{ route('customer.book', ['repeat' => 1]) }}"
           class="btn-3d-dark min-h-[44px] inline-flex items-center px-6 py-2.5 rounded-full text-white text-sm font-medium self-start">
            Repeat Last Cut →
        </a>
    </div>

    {{-- Clean Segmented Tabs (Full-Width 3-Col on Mobile) --}}
    <div class="grid grid-cols-3 sm:inline-flex items-center gap-1 p-1 rounded-full bg-cream-dark">
        @foreach(['lookbook' => 'Lookbook', 'upcoming' => 'Upcoming', 'bills' => 'Past Bills'] as $key => $label)
            <button type="button" wire:click="setTab('{{ $key }}')"
                    class="min-h-[40px] px-2 sm:px-5 py-1.5 rounded-full text-xs sm:text-sm font-medium text-center transition cursor-pointer {{ $activeTab === $key ? 'bg-white text-charcoal shadow-xs font-semibold' : 'text-charcoal-muted hover:text-charcoal' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    @if($statusToast)
        <div class="rounded-2xl bg-sage-soft px-4 py-3 text-sm font-medium text-sage flex items-center justify-between">
            <span>{{ $statusToast }}</span>
            <button type="button" wire:click="$set('statusToast', null)" class="underline cursor-pointer text-xs">Dismiss</button>
        </div>
    @endif

    {{-- Tab 1: Style Lookbook --}}
    @if($activeTab === 'lookbook')
        <section data-reveal data-reveal-delay="80" class="salon-surface p-5 sm:p-7 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-lg text-charcoal">Last Cut · {{ $customer['last_visit']['date'] }}</h2>
                    <p class="text-sm text-charcoal-muted">Cut by {{ $customer['last_visit']['barber_name'] }}</p>
                </div>

                <label class="inline-flex items-center gap-2.5 text-sm font-medium text-charcoal cursor-pointer">
                    <input type="checkbox" wire:model.live="photoConsent" class="accent-sage w-4 h-4">
                    <span>Share photos with my barber</span>
                </label>
            </div>

            @if($photoConsent)
                <div class="flex items-center justify-between sm:hidden text-xs text-charcoal-muted -mb-3">
                    <span>Tap mirror to zoom</span>
                    <span>Swipe →</span>
                </div>
                <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 pb-2 -mx-1 px-1 sm:mx-0 sm:px-0 sm:grid sm:grid-cols-3 sm:gap-5 sm:overflow-visible">
                    @foreach($customer['last_visit']['photos'] as $photo)
                        <button type="button"
                                wire:click="openPhoto('{{ $photo['path'] }}', '{{ $photo['angle'] }} — {{ $photo['caption'] }}')"
                                class="w-[78%] sm:w-auto shrink-0 snap-center group rounded-3xl salon-mirror-stage border border-black/[0.06] p-5 sm:p-6 text-center transition hover:-translate-y-0.5 hover:border-gold/60 cursor-pointer flex flex-col items-center">
                            {{-- Backlit Circular Salon Mirror --}}
                            <div class="salon-mirror-frame w-44 h-44 sm:w-48 sm:h-48 lg:w-52 lg:h-52 transition duration-300 group-hover:scale-[1.03]">
                                <div class="salon-mirror-glass w-full h-full bg-cream-dark">
                                    <img src="{{ $photo['path'] }}"
                                         alt="{{ $photo['angle'] }}"
                                         class="w-full h-full object-cover object-top scale-[1.03] group-hover:scale-108 transition duration-500">
                                    {{-- Subtle Mirror Glass Reflection Sheen --}}
                                    <div class="salon-mirror-sheen pointer-events-none absolute inset-0"></div>
                                </div>
                            </div>

                            {{-- Oak Salon Vanity Ledge Caption --}}
                            <div class="mt-4 w-full max-w-[210px] pt-2.5 border-t-2 border-[#D4B88A]/60">
                                <p class="text-sm font-semibold text-charcoal">{{ $photo['angle'] }}</p>
                                <p class="text-xs text-charcoal-muted mt-0.5 line-clamp-1">{{ $photo['caption'] }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>

                {{-- Structured Barber Guard Card --}}
                <div class="salon-inset p-4 sm:p-5">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-charcoal-muted mb-3">Saved Clipper &amp; Styling Specs</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach($customer['last_visit']['guard_specs'] as $part => $spec)
                            <div class="bg-white border border-black/[0.05] rounded-xl p-3">
                                <span class="text-xs text-charcoal-muted block">{{ $part }}</span>
                                <span class="text-sm font-semibold text-charcoal mt-0.5 block">{{ $spec }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="salon-inset p-8 text-center text-sm text-charcoal-muted">
                    Lookbook photos are hidden. Turn on "Share photos with my barber" anytime to view them.
                </div>
            @endif
        </section>
    @endif

    {{-- Tab 2: Upcoming Appointments --}}
    @if($activeTab === 'upcoming')
        <section data-reveal data-reveal-delay="80" class="space-y-4">
            @foreach($upcomingBookings as $booking)
                <div class="salon-surface p-5 sm:p-6 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $booking['status'] === 'Cancelled' ? 'bg-red-100 text-red-700' : 'bg-sage-soft text-sage' }}">
                                {{ $booking['status'] }}
                            </span>
                            <h3 class="font-semibold text-base text-charcoal mt-2">{{ implode(' + ', $booking['services']) }}</h3>
                            <p class="text-sm text-charcoal-muted mt-0.5">{{ $booking['date_label'] }} at <strong class="text-charcoal">{{ $booking['slot'] }}</strong> · {{ $booking['barber_name'] }}</p>
                        </div>
                        <span class="font-semibold text-base">₹{{ $booking['total'] }}</span>
                    </div>

                    @if($booking['status'] !== 'Cancelled')
                        <div class="pt-3 border-t border-black/[0.06] flex flex-wrap items-center gap-2">
                            <button type="button" wire:click="startReschedule('{{ $booking['code'] }}')"
                                    class="btn-3d-light min-h-[40px] px-4 py-1.5 rounded-full text-xs font-medium text-charcoal cursor-pointer">
                                Reschedule
                            </button>
                            <button type="button" wire:click="cancelBooking('{{ $booking['code'] }}')"
                                    class="min-h-[40px] px-4 py-1.5 rounded-full border border-red-200 text-xs font-medium text-red-700 hover:bg-red-50 transition cursor-pointer">
                                Cancel
                            </button>
                            <a href="{{ route('customer.queue') }}"
                               class="min-h-[38px] inline-flex items-center px-4 py-1.5 rounded-full text-xs font-medium text-charcoal underline underline-offset-4 ml-auto">
                                Live Queue →
                            </a>
                        </div>
                    @else
                        <div class="pt-2">
                            <a href="{{ route('customer.book') }}" class="text-xs font-semibold underline text-charcoal">Book a new time →</a>
                        </div>
                    @endif

                    @if($rescheduleCode === $booking['code'])
                        <div class="salon-inset p-3.5 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="date" wire:model="newDate" class="salon-input min-h-[38px] rounded-xl px-3 py-1.5 text-xs font-medium">
                                <select wire:model="newSlot" class="salon-input min-h-[38px] rounded-xl px-3 py-1.5 text-xs font-medium">
                                    <option value="5:20 PM">5:20 PM</option>
                                    <option value="6:05 PM">6:05 PM</option>
                                    <option value="6:50 PM">6:50 PM</option>
                                </select>
                            </div>
                            <button type="button" wire:click="confirmReschedule"
                                    class="btn-3d-dark min-h-[40px] px-4 py-1.5 rounded-full text-white text-xs font-medium cursor-pointer">
                                Save New Time
                            </button>
                        </div>
                    @endif
                </div>
            @endforeach
        </section>
    @endif

    {{-- Tab 3: Past Bills --}}
    @if($activeTab === 'bills')
        <section data-reveal data-reveal-delay="80" class="salon-surface p-5 sm:p-6 divide-y divide-black/[0.06]">
            @foreach($receipts as $receipt)
                <div class="py-4 first:pt-0 last:pb-0 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-charcoal">{{ implode(' · ', $receipt['services']) }}</p>
                            <p class="text-xs text-charcoal-muted mt-0.5">{{ $receipt['date'] }} · {{ $receipt['barber'] }} · {{ $receipt['payment_mode'] }}</p>
                        </div>
                        <div class="flex items-center justify-between sm:justify-end gap-2.5 pt-1 sm:pt-0">
                            <span class="font-semibold text-base sm:text-sm text-charcoal">₹{{ $receipt['final_amount'] }}</span>
                            <div class="flex items-center gap-2">
                                <button type="button" wire:click="toggleReceipt('{{ $receipt['serial'] }}')"
                                        class="btn-3d-light min-h-[38px] px-3.5 py-1 rounded-full text-xs font-medium text-charcoal cursor-pointer">
                                    {{ $expandedReceiptSerial === $receipt['serial'] ? 'Hide' : 'Receipt' }}
                                </button>
                                <a href="{{ route('customer.book', ['repeat' => 1]) }}"
                                   class="btn-3d-dark min-h-[38px] inline-flex items-center px-3.5 py-1 rounded-full text-white text-xs font-medium">
                                    Book Again
                                </a>
                            </div>
                        </div>
                    </div>

                    @if($expandedReceiptSerial === $receipt['serial'])
                        <div class="salon-inset p-3.5 text-xs space-y-1.5">
                            <div class="flex justify-between text-charcoal-muted">
                                <span>Register Serial</span>
                                <span class="font-mono font-semibold text-charcoal">{{ $receipt['serial'] }}</span>
                            </div>
                            <div class="flex justify-between text-charcoal-muted">
                                <span>Subtotal</span>
                                <span>₹{{ $receipt['subtotal'] }}</span>
                            </div>
                            @if($receipt['discount'] > 0)
                                <div class="flex justify-between text-sage font-medium">
                                    <span>Discount ({{ $receipt['discount_label'] }})</span>
                                    <span>-₹{{ $receipt['discount'] }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between font-semibold text-charcoal pt-1.5 border-t border-black/[0.06]">
                                <span>Paid ({{ $receipt['payment_mode'] }})</span>
                                <span>₹{{ $receipt['final_amount'] }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </section>
    @endif

    {{-- Backlit Salon Mirror Lightbox --}}
    @if($selectedPhotoPath)
        <div class="fixed inset-0 z-50 bg-charcoal/85 backdrop-blur-sm flex items-center justify-center p-4" wire:click="closePhoto">
            <div class="salon-surface salon-mirror-stage max-w-md w-full p-6 sm:p-8 flex flex-col items-center text-center shadow-2xl" wire:click.stop>
                <div class="salon-mirror-frame w-64 h-64 sm:w-72 sm:h-72">
                    <div class="salon-mirror-glass w-full h-full bg-cream-dark">
                        <img src="{{ $selectedPhotoPath }}" alt="Lookbook mirror view" class="w-full h-full object-cover object-top">
                        <div class="salon-mirror-sheen pointer-events-none absolute inset-0"></div>
                    </div>
                </div>
                <div class="mt-5 w-full flex items-center justify-between gap-3 pt-4 border-t border-black/[0.08]">
                    <span class="text-sm font-medium text-charcoal text-left">{{ $selectedPhotoCaption }}</span>
                    <button type="button" wire:click="closePhoto" class="btn-3d-dark min-h-[40px] px-5 py-1.5 rounded-full text-white text-xs font-medium cursor-pointer shrink-0">Close</button>
                </div>
            </div>
        </div>
    @endif
</div>
