<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div data-reveal class="reveal-on-scroll salon-surface p-6 sm:p-10">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-black/[0.06]">
            <div>
                <p class="text-[11px] uppercase tracking-[0.2em] text-gold-dark font-semibold">Passwordless Sign-In</p>
                <h1 class="font-display text-3xl sm:text-4xl font-semibold text-charcoal mt-1">
                    Enter Atelier Trim
                </h1>
                <p class="text-sm text-charcoal-muted mt-1.5">
                    Pick your workspace role and verify with a 4-digit WhatsApp OTP. No passwords to remember.
                </p>
            </div>
            <div class="shrink-0 flex items-center gap-2 px-3.5 py-2 rounded-2xl bg-cream border border-black/[0.06]">
                <span class="w-2 h-2 rounded-full bg-sage"></span>
                <span class="text-xs font-semibold text-charcoal">Demo OTP: 1234</span>
            </div>
        </div>

        {{-- Role Picker --}}
        <div class="mt-6">
            <label class="block text-xs uppercase tracking-[0.14em] text-charcoal-muted font-semibold mb-3">
                1. Choose Workspace
            </label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach($roles as $item)
                    <button type="button"
                            wire:click="selectDemoRole('{{ $item['id'] }}')"
                            class="text-left p-4 rounded-2xl border transition cursor-pointer {{ $role === $item['id'] ? 'bg-charcoal text-white border-charcoal shadow-md' : 'bg-cream border-black/[0.06] hover:border-charcoal/25 text-charcoal' }}">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-display text-base font-semibold">{{ $item['title'] }}</span>
                            <span class="text-[11px] px-2 py-0.5 rounded-full font-medium {{ $role === $item['id'] ? 'bg-white/15 text-white' : 'bg-white text-charcoal-muted border border-black/[0.06]' }}">
                                {{ $item['phone'] }}
                            </span>
                        </div>
                        <p class="text-xs mt-1 {{ $role === $item['id'] ? 'text-white/75' : 'text-charcoal-muted' }}">
                            {{ $item['subtitle'] }}
                        </p>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Phone + OTP Form --}}
        <div class="mt-7 pt-6 border-t border-black/[0.06] space-y-5">
            <div>
                <label class="block text-xs uppercase tracking-[0.14em] text-charcoal-muted font-semibold mb-2">
                    2. Mobile Number
                </label>
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1 flex items-center rounded-xl border border-black/[0.12] bg-white overflow-hidden focus-within:border-charcoal">
                        <span class="px-3.5 py-3 text-sm font-semibold text-charcoal-muted bg-cream border-r border-black/[0.08]">+91</span>
                        <input type="tel"
                               inputmode="tel"
                               wire:model="phone"
                               placeholder="9876541000"
                               class="w-full px-3.5 py-3 text-sm text-charcoal bg-white focus:outline-none">
                    </div>
                    <button type="button"
                            wire:click="sendOtp"
                            class="btn-3d-light text-sm font-semibold px-5 py-3 rounded-xl min-h-[46px] shrink-0 cursor-pointer">
                        {{ $otpSent ? 'Resend OTP' : 'Send OTP' }}
                    </button>
                </div>
            </div>

            @if($otpSent)
                <div class="salon-inset p-4 sm:p-5 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <p class="text-xs font-semibold text-charcoal">Enter 4-Digit WhatsApp OTP</p>
                            <p class="text-xs text-charcoal-muted mt-0.5">Sent to +91 {{ $phone }} · Demo code pre-filled: <strong class="text-charcoal">1234</strong></p>
                        </div>
                        <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-sage-soft text-sage">WhatsApp Ready</span>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="text"
                               inputmode="numeric"
                               maxlength="4"
                               wire:model="otp"
                               class="salon-input sm:w-44 text-center font-display text-xl tracking-[0.35em] font-semibold"
                               placeholder="1234">
                        <button type="button"
                                wire:click="verifyOtp"
                                class="btn-3d-dark flex-1 text-sm font-semibold px-6 py-3 rounded-full min-h-[46px] cursor-pointer">
                            Verify &amp; Open {{ ucfirst($role === 'barber' ? 'Staff' : $role) }} Portal →
                        </button>
                    </div>
                </div>
            @else
                <button type="button"
                        wire:click="verifyOtp"
                        class="btn-3d-dark w-full text-sm font-semibold px-6 py-3.5 rounded-full min-h-[48px] cursor-pointer">
                    1-Tap Demo Enter ({{ ucfirst($role === 'barber' ? 'Staff' : $role) }} · OTP 1234) →
                </button>
            @endif

            @if($errorMessage !== '')
                <p class="text-xs font-semibold text-red-700 bg-red-50 border border-red-200 rounded-xl px-4 py-2.5">
                    {{ $errorMessage }}
                </p>
            @endif
        </div>
    </div>
</div>
