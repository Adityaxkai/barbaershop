<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-24 sm:pt-28 pb-32 lg:pb-12">
    @if($confirmedBooking)
        <div class="max-w-lg mx-auto salon-surface p-7 sm:p-9 text-center space-y-6">
            <div class="w-12 h-12 rounded-full bg-sage-soft text-sage mx-auto flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-sage">Booked · {{ $confirmedBooking['code'] }}</p>
                <h1 class="font-display text-3xl sm:text-4xl font-semibold text-charcoal mt-1">You're All Set!</h1>
                <p class="text-sm text-charcoal-muted mt-1.5">
                    {{ $confirmedBooking['date_label'] }} · <strong class="text-charcoal">{{ $confirmedBooking['slot'] }} – {{ $confirmedBooking['end_slot'] }}</strong> with {{ $confirmedBooking['barber_name'] }}
                </p>
            </div>

            <div class="salon-inset p-4 text-left text-sm space-y-2">
                <div class="flex justify-between gap-4">
                    <span class="text-charcoal-muted">Services</span>
                    <span class="font-medium text-right">{{ implode(', ', $confirmedBooking['services']) }}</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-black/[0.06]">
                    <span class="text-charcoal-muted">Total</span>
                    <span class="font-semibold">₹{{ $confirmedBooking['total'] }}</span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row justify-center gap-3">
                <a href="{{ route('customer.queue') }}" wire:navigate.hover
                   class="btn-3d-dark min-h-[46px] inline-flex items-center justify-center px-6 py-2.5 rounded-full text-white text-sm font-medium">
                    Track My Turn
                </a>
                <a href="{{ route('customer.account') }}" wire:navigate.hover
                   class="btn-3d-light min-h-[46px] inline-flex items-center justify-center px-6 py-2.5 rounded-full text-charcoal text-sm font-medium">
                    View My Bookings
                </a>
            </div>
        </div>
    @else
        {{-- Clean Header --}}
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="font-display text-3xl sm:text-4xl font-semibold text-charcoal">Book Your Chair</h1>
                <div class="flex items-center gap-2 mt-2.5 text-xs font-medium">
                    <button type="button" wire:click="goToStep(1)"
                            class="min-h-[38px] px-4 py-1.5 rounded-full cursor-pointer transition {{ $step === 1 ? 'bg-charcoal text-white font-semibold' : 'bg-sage-soft text-sage' }}">
                        {{ $step > 1 ? '✓ 1. Barber & Time' : '1. Barber & Time' }}
                    </button>
                    <button type="button" wire:click="goToStep(2)"
                            class="min-h-[38px] px-4 py-1.5 rounded-full cursor-pointer transition {{ $step === 2 ? 'bg-charcoal text-white font-semibold' : 'bg-white border border-black/[0.08] text-charcoal-muted' }}">
                        2. Quick Confirm
                    </button>
                </div>
            </div>

            <button type="button" wire:click="applyRepeatLastCut"
                    class="min-h-[42px] inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition cursor-pointer self-start {{ $isRepeatCut ? 'bg-amber-soft text-charcoal ring-1 ring-gold' : 'btn-3d-light text-charcoal' }}">
                <span>{{ $isRepeatCut ? '✓ Last Cut Selected' : '★ Repeat My Last Cut' }}</span>
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div data-reveal data-reveal-delay="80" class="lg:col-span-8 space-y-5">
                @if($step === 1)
                    {{-- Compact Services Strip --}}
                    <div class="salon-surface p-4 sm:p-5">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-charcoal-muted">Selected Services</p>
                                <p class="text-sm font-medium text-charcoal mt-0.5">
                                    {{ $summary['services']->pluck('name')->implode(' + ') }}
                                    <span class="text-charcoal-muted">({{ $summary['duration'] }}m · ₹{{ $summary['total'] }})</span>
                                </p>
                            </div>
                            <button type="button" wire:click="toggleServiceEditor"
                                    class="btn-3d-light min-h-[38px] px-4 py-1.5 rounded-full text-xs font-medium text-charcoal cursor-pointer shrink-0">
                                {{ $showServiceEditor ? 'Done' : 'Change' }}
                            </button>
                        </div>

                        @if($showServiceEditor)
                            <div class="mt-4 pt-4 border-t border-black/[0.06] grid grid-cols-1 sm:grid-cols-2 gap-2">
                                @foreach($allServices as $service)
                                    @php $checked = in_array($service['id'], $selectedServices, true); @endphp
                                    <button type="button" wire:click="toggleService('{{ $service['id'] }}')"
                                            class="p-3 rounded-xl text-left transition cursor-pointer flex items-center justify-between gap-2 border {{ $checked ? 'bg-amber-soft border-gold' : 'bg-[#F7F6F3] border-black/[0.06] hover:border-black/20' }}">
                                        <div>
                                            <p class="text-sm font-medium text-charcoal">{{ $service['name'] }}</p>
                                            <p class="text-xs text-charcoal-muted">₹{{ $service['price'] }} · {{ $service['duration'] }}m</p>
                                        </div>
                                        <span class="text-xs font-semibold {{ $checked ? 'text-sage' : 'text-charcoal-muted' }}">
                                            {{ $checked ? '✓' : '+' }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Barber & Time --}}
                    <div class="salon-surface p-5 sm:p-6 space-y-7">
                        <div>
                            <h2 class="font-semibold text-base text-charcoal mb-3">Choose Barber</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <button type="button" wire:click="selectBarber('any')"
                                        class="min-h-[62px] p-3.5 rounded-2xl text-left transition cursor-pointer flex items-center justify-between border {{ $selectedBarber === 'any' ? 'bg-amber-soft border-gold ring-1 ring-gold' : 'bg-[#F7F6F3] border-black/[0.06] hover:border-black/20' }}">
                                    <div>
                                        <p class="text-sm font-semibold text-charcoal">No Preference</p>
                                        <p class="text-xs text-sage font-medium">Earliest open chair</p>
                                    </div>
                                    <span class="text-xs font-medium text-charcoal-muted">Fastest</span>
                                </button>

                                @foreach($barbers as $barber)
                                    @php $isSelected = $selectedBarber === $barber['id']; @endphp
                                    <button type="button" wire:click="selectBarber('{{ $barber['id'] }}')"
                                            class="min-h-[62px] p-3.5 rounded-2xl text-left transition cursor-pointer flex items-center gap-3 border {{ $isSelected ? 'bg-amber-soft border-gold ring-1 ring-gold' : 'bg-[#F7F6F3] border-black/[0.06] hover:border-black/20' }}">
                                        <img src="{{ $barber['avatar'] }}"
                                             alt="{{ $barber['name'] }}"
                                             class="w-10 h-10 rounded-full object-cover shrink-0">
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-charcoal truncate">
                                                {{ $barber['name'] }}
                                                @if($barber['is_regular'])
                                                    <span class="text-gold-dark text-xs">★</span>
                                                @endif
                                            </p>
                                            <p class="text-xs {{ $barber['is_available_today'] ? 'text-sage font-medium' : 'text-charcoal-muted' }}">
                                                {{ $barber['is_available_today'] ? 'Free ' . $barber['next_slot'] : $barber['next_slot'] }}
                                            </p>
                                        </div>
                                    </button>
                                @endforeach
                            </div>

                            @if($selectedBarber === 'barb-kabir')
                                <div class="mt-3 p-3.5 rounded-xl bg-amber-soft flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <span>Kabir is on break right now. Switch to an open chair with your lookbook attached?</span>
                                    <button type="button" wire:click="switchToFallbackBarber('barb-rohan')"
                                            class="btn-3d-dark min-h-[36px] px-4 py-1.5 rounded-full text-white font-medium cursor-pointer">
                                        Switch to Rohan (4:15 PM)
                                    </button>
                                </div>
                            @endif
                        </div>

                        <div>
                            <h2 class="font-semibold text-base text-charcoal mb-3">Choose Day &amp; Time</h2>
                            <div class="flex gap-2 overflow-x-auto pb-2 mb-4">
                                @foreach($dates as $d)
                                    <button type="button" wire:click="selectDate('{{ $d['value'] }}')"
                                            class="min-h-[42px] px-4 py-2 rounded-full text-xs sm:text-sm font-medium whitespace-nowrap cursor-pointer transition {{ $selectedDate === $d['value'] ? 'bg-charcoal text-white font-semibold shadow-xs' : 'bg-[#F7F6F3] border border-black/[0.07] text-charcoal hover:border-gold' }}">
                                        {{ $d['day'] }} · {{ $d['label'] }}
                                    </button>
                                @endforeach
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-charcoal-muted">Afternoon</p>
                                        <span class="text-[11px] text-charcoal-muted">Crossed out = Full</span>
                                    </div>
                                    <div class="grid grid-cols-3 sm:flex sm:flex-wrap gap-2">
                                        @foreach($timeSlots['afternoon'] as $slotItem)
                                            @if($slotItem['booked'])
                                                <button type="button" disabled
                                                        class="min-h-[42px] px-2 sm:px-4 py-2 rounded-xl sm:rounded-full text-xs sm:text-sm font-medium bg-cream-dark/70 text-charcoal-muted/50 line-through cursor-not-allowed text-center">
                                                    {{ $slotItem['time'] }}
                                                </button>
                                            @else
                                                <button type="button" wire:click="selectSlot('{{ $slotItem['time'] }}')"
                                                        class="min-h-[42px] px-2 sm:px-4 py-2 rounded-xl sm:rounded-full text-xs sm:text-sm font-medium cursor-pointer transition text-center {{ $selectedSlot === $slotItem['time'] ? 'bg-charcoal text-white font-semibold' : 'bg-[#F7F6F3] border border-black/[0.07] text-charcoal hover:border-gold' }}">
                                                    {{ $slotItem['time'] }}
                                                </button>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>

                                <div>
                                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-charcoal-muted mb-2">Evening</p>
                                    <div class="grid grid-cols-3 sm:flex sm:flex-wrap gap-2">
                                        @foreach($timeSlots['evening'] as $slotItem)
                                            @if($slotItem['booked'])
                                                <button type="button" disabled
                                                        class="min-h-[42px] px-2 sm:px-4 py-2 rounded-xl sm:rounded-full text-xs sm:text-sm font-medium bg-cream-dark/70 text-charcoal-muted/50 line-through cursor-not-allowed text-center">
                                                    {{ $slotItem['time'] }}
                                                </button>
                                            @else
                                                <button type="button" wire:click="selectSlot('{{ $slotItem['time'] }}')"
                                                        class="min-h-[42px] px-2 sm:px-4 py-2 rounded-xl sm:rounded-full text-xs sm:text-sm font-medium cursor-pointer transition text-center {{ $selectedSlot === $slotItem['time'] ? 'bg-charcoal text-white font-semibold' : 'bg-[#F7F6F3] border border-black/[0.07] text-charcoal hover:border-gold' }}">
                                                    {{ $slotItem['time'] }}
                                                </button>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <label class="flex items-center gap-2.5 text-sm text-charcoal-muted cursor-pointer">
                            <input type="checkbox" wire:model.live="attachLookbook" class="accent-gold w-4 h-4">
                            <span>Share my last haircut photo &amp; clipper notes with the barber</span>
                        </label>

                        <div class="hidden lg:flex justify-end pt-1">
                            <button type="button" wire:click="goToStep(2)"
                                    class="btn-3d-dark min-h-[44px] px-7 py-2.5 rounded-full text-white text-sm font-medium cursor-pointer">
                                Continue →
                            </button>
                        </div>
                    </div>
                @endif

                @if($step === 2)
                    <div class="salon-surface p-5 sm:p-6 space-y-5">
                        <h2 class="font-semibold text-lg text-charcoal">Enter Your Mobile to Lock Chair</h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-charcoal-muted mb-1.5">Your Name</label>
                                <input type="text" wire:model="customerName"
                                       class="salon-input w-full min-h-[46px] rounded-xl px-3.5 py-2.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-charcoal-muted mb-1.5">Mobile Number</label>
                                <input type="tel" inputmode="tel" wire:model="phone"
                                       class="salon-input w-full min-h-[46px] rounded-xl px-3.5 py-2.5 text-sm">
                            </div>
                        </div>

                        @if($otpSent)
                            <div class="salon-inset p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-charcoal">Enter 4-digit OTP sent to {{ $phone }}</p>
                                    <p class="text-xs text-charcoal-muted">Demo code: 1234</p>
                                </div>
                                <input type="text" inputmode="numeric" wire:model="otpCode" maxlength="4"
                                       class="salon-input w-28 min-h-[44px] rounded-xl px-3 py-2 text-center font-mono text-base tracking-widest">
                            </div>
                        @endif

                        @if($otpError)
                            <p class="text-sm text-red-600 font-medium">{{ $otpError }}</p>
                        @endif

                        <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between pt-2 gap-3">
                            <button type="button" wire:click="goToStep(1)"
                                    class="btn-3d-light w-full sm:w-auto min-h-[46px] px-5 py-2.5 rounded-full text-sm font-medium text-charcoal cursor-pointer">
                                ← Back
                            </button>

                            <button type="button" wire:click="verifyAndConfirm"
                                    wire:loading.attr="disabled"
                                    wire:loading.class="opacity-75"
                                    class="btn-3d-dark w-full sm:w-auto min-h-[48px] px-7 py-3 rounded-full text-white text-sm font-semibold cursor-pointer">
                                <span wire:loading.remove wire:target="verifyAndConfirm">{{ $otpSent ? 'Verify & Confirm Chair · ₹' . $summary['total'] : 'Send OTP & Continue →' }}</span>
                                <span wire:loading wire:target="verifyAndConfirm">Confirming…</span>
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Quiet Desktop Summary --}}
            <aside data-reveal data-reveal-delay="140" class="hidden lg:block lg:col-span-4 salon-surface p-6 space-y-3.5 text-sm lg:sticky lg:top-24">
                <h3 class="font-display text-2xl font-semibold text-charcoal pb-2 border-b border-black/[0.06]">Summary</h3>
                <div class="flex justify-between">
                    <span class="text-charcoal-muted">Barber</span>
                    <span class="font-medium">{{ $summary['barber']['name'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-charcoal-muted">Time</span>
                    <span class="font-medium">{{ \Carbon\Carbon::parse($selectedDate)->format('d M') }} · {{ $selectedSlot }} – {{ $summary['end_slot'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-charcoal-muted">Duration</span>
                    <span class="font-medium">{{ $summary['duration'] }} mins</span>
                </div>
                <div class="pt-3 border-t border-black/[0.06] flex justify-between items-baseline">
                    <span class="font-medium">Total</span>
                    <span class="text-xl font-semibold">₹{{ $summary['total'] }}</span>
                </div>
            </aside>
        </div>

        {{-- Mobile Sticky Bottom Price Bar (Step 1) --}}
        @if($step === 1)
            <div class="lg:hidden fixed bottom-[4.65rem] md:bottom-5 inset-x-3 z-40">
                <div class="bg-charcoal/95 backdrop-blur-md text-white rounded-2xl pl-4 pr-2.5 py-2 shadow-2xl flex items-center justify-between gap-3 border border-white/10">
                    <div class="text-xs leading-tight">
                        <span class="font-bold text-sm">₹{{ $summary['total'] }}</span>
                        <span class="text-white/75 ml-1">· {{ $selectedSlot }} ({{ $summary['duration'] }}m)</span>
                    </div>
                    <button type="button" wire:click="goToStep(2)"
                            wire:loading.attr="disabled"
                            wire:loading.class="opacity-75"
                            class="btn-gold min-h-[40px] px-5 py-1.5 rounded-xl text-xs sm:text-sm font-semibold cursor-pointer shrink-0">
                        <span wire:loading.remove wire:target="goToStep(2)">Continue →</span>
                        <span wire:loading wire:target="goToStep(2)">Loading…</span>
                    </button>
                </div>
            </div>
        @endif
    @endif
</div>
