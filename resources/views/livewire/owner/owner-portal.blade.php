<div x-data="{ tab: $wire.entangle('activeTab') }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 space-y-6">
    {{-- Header + 2-Screen Switcher --}}
    <div class="salon-surface p-5 sm:p-7 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div>
            <p class="text-[11px] uppercase tracking-[0.18em] text-gold-dark font-semibold">Owner / Malik Dashboard</p>
            <h1 class="font-display text-2xl sm:text-3xl font-semibold text-charcoal mt-1">
                Roz ki Kamai &amp; Automated Digital Register
            </h1>
            <p class="text-xs sm:text-sm text-charcoal-muted mt-1">
                Live cash/UPI totals, tamper-proof serial register, 7-day chart &amp; barber commission hisaab.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 bg-cream p-1.5 rounded-2xl border border-black/[0.06]">
            <button type="button"
                    @click="tab = 'earnings'"
                    :class="tab === 'earnings' ? 'bg-charcoal text-white shadow-sm' : 'text-charcoal-muted hover:text-charcoal'"
                    class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold min-h-[42px] transition cursor-pointer active:scale-95">
                Daily Earnings &amp; Register
            </button>
            <button type="button"
                    @click="tab = 'commission'"
                    :class="tab === 'commission' ? 'bg-charcoal text-white shadow-sm' : 'text-charcoal-muted hover:text-charcoal'"
                    class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold min-h-[42px] transition cursor-pointer active:scale-95">
                Staff Commission &amp; Attendance
            </button>
        </div>
    </div>

    {{-- SCREEN 1: DAILY EARNINGS + 7-DAY CHART + LIVE REGISTER --}}
    <div x-show="tab === 'earnings'" class="space-y-6">
        {{-- KPI Grid --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="salon-surface p-4 sm:p-5">
                <p class="text-[11px] uppercase tracking-[0.14em] text-charcoal-muted font-semibold">Register Total</p>
                <p class="font-display text-2xl sm:text-3xl font-semibold text-charcoal mt-1">₹{{ number_format($totalDayRevenue) }}</p>
                <p class="text-xs text-sage font-medium mt-1">{{ $paidCount }} settled bills</p>
            </div>
            <div class="salon-surface p-4 sm:p-5">
                <p class="text-[11px] uppercase tracking-[0.14em] text-charcoal-muted font-semibold">Cash in Drawer</p>
                <p class="font-display text-2xl sm:text-3xl font-semibold text-charcoal mt-1">₹{{ number_format($cashTotal) }}</p>
                <p class="text-xs text-charcoal-muted mt-1">Hand-counted match</p>
            </div>
            <div class="salon-surface p-4 sm:p-5">
                <p class="text-[11px] uppercase tracking-[0.14em] text-charcoal-muted font-semibold">UPI &amp; Card Bank</p>
                <p class="font-display text-2xl sm:text-3xl font-semibold text-charcoal mt-1">₹{{ number_format($upiTotal + $cardTotal) }}</p>
                <p class="text-xs text-charcoal-muted mt-1">UPI ₹{{ number_format($upiTotal) }} · Card ₹{{ number_format($cardTotal) }}</p>
            </div>
            <div class="salon-surface p-4 sm:p-5">
                <p class="text-[11px] uppercase tracking-[0.14em] text-charcoal-muted font-semibold">Source Split</p>
                <p class="font-display text-xl sm:text-2xl font-semibold text-charcoal mt-1">
                    {{ $totalDayRevenue > 0 ? round(($bookingRevenue / $totalDayRevenue) * 100) : 0 }}% Online
                </p>
                <p class="text-xs text-charcoal-muted mt-1">Booking ₹{{ number_format($bookingRevenue) }} · Walk-In ₹{{ number_format($walkInRevenue) }}</p>
            </div>
        </div>

        {{-- 7-Day Earnings Bar Chart + Service Breakdown --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 salon-surface p-5 sm:p-6">
                <div class="flex items-center justify-between gap-2 mb-5">
                    <div>
                        <p class="text-[11px] uppercase tracking-[0.16em] text-gold-dark font-semibold">7-Day Studio Trend</p>
                        <h2 class="font-display text-xl font-semibold text-charcoal">Weekly Collections</h2>
                    </div>
                    <span class="text-xs text-charcoal-muted">Peak: Saturday ₹19,400</span>
                </div>

                <div class="h-48 flex items-end justify-between gap-2 sm:gap-3 pt-4 border-b border-black/[0.08] pb-2">
                    @foreach($weeklyEarnings as $day)
                        @php $heightPct = max(14, round(($day['amount'] / $maxWeeklyAmount) * 100)); @endphp
                        <div class="flex-1 flex flex-col items-center justify-end h-full gap-1.5">
                            <span class="text-[10px] font-semibold text-charcoal-muted hidden sm:block">₹{{ number_format($day['amount'] / 1000, 1) }}k</span>
                            <div class="w-full max-w-[42px] rounded-t-xl transition-all {{ $day['day'] === 'Today' ? 'bg-gold' : 'bg-charcoal' }}"
                                 style="height: {{ $heightPct }}%">
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="flex items-center justify-between gap-2 sm:gap-3 pt-2">
                    @foreach($weeklyEarnings as $day)
                        <div class="flex-1 text-center">
                            <span class="text-xs font-semibold {{ $day['day'] === 'Today' ? 'text-gold-dark' : 'text-charcoal-muted' }}">{{ $day['day'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 salon-surface p-5 sm:p-6 flex flex-col justify-between space-y-5">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.16em] text-gold-dark font-semibold">Category Mix</p>
                    <h2 class="font-display text-xl font-semibold text-charcoal">Service Revenue Split</h2>
                </div>

                <div class="space-y-4">
                    @foreach($serviceRevenueBars as $bar)
                        <div>
                            <div class="flex items-center justify-between text-xs font-semibold text-charcoal mb-1.5">
                                <span>{{ $bar['label'] }}</span>
                                <span>₹{{ number_format($bar['amount']) }} ({{ $bar['pct'] }}%)</span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-cream-dark overflow-hidden">
                                <div class="h-full rounded-full bg-charcoal" style="width: {{ $bar['pct'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="salon-inset p-3.5 text-xs text-charcoal-muted">
                    Daily closing summary auto-sends at 9:15 PM to Owner WhatsApp.
                </div>
            </div>
        </div>

        {{-- Immutable Live Digital Register Table --}}
        <div class="salon-surface p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-black/[0.06]">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.16em] text-gold-dark font-semibold">Tamper-Proof Paperless Book</p>
                    <h2 class="font-display text-xl font-semibold text-charcoal">Live Digital Register (Serial #038–Latest)</h2>
                </div>
                <span class="px-3 py-1 rounded-full bg-cream border border-black/[0.08] text-xs font-semibold text-charcoal">
                    Staff Cannot Edit · Owner PIN 1234
                </span>
            </div>

            <div class="overflow-x-auto mt-4">
                <table class="w-full text-left border-collapse min-w-[760px]">
                    <thead>
                        <tr class="border-b border-black/[0.08] text-[11px] uppercase tracking-[0.12em] text-charcoal-muted">
                            <th class="py-3 px-2 font-semibold">Serial #</th>
                            <th class="py-3 px-2 font-semibold">Guest &amp; Time</th>
                            <th class="py-3 px-2 font-semibold">Type</th>
                            <th class="py-3 px-2 font-semibold">Services &amp; Barber(s)</th>
                            <th class="py-3 px-2 font-semibold">Final Paid</th>
                            <th class="py-3 px-2 font-semibold">Mode</th>
                            <th class="py-3 px-2 font-semibold">Status</th>
                            <th class="py-3 px-2 font-semibold text-right">Audit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/[0.05] text-xs">
                        @foreach($ledger as $row)
                            <tr class="hover:bg-cream/60 transition">
                                <td class="py-3.5 px-2 font-display text-sm font-semibold text-charcoal">{{ $row['serial'] }}</td>
                                <td class="py-3.5 px-2">
                                    <p class="font-semibold text-charcoal">{{ $row['customer_name'] }}</p>
                                    <p class="text-[11px] text-charcoal-muted">{{ $row['time'] }}</p>
                                </td>
                                <td class="py-3.5 px-2">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $row['visit_type'] === 'Walk-In' ? 'bg-amber-soft text-gold-dark' : 'bg-cream border border-black/[0.08] text-charcoal' }}">
                                        {{ $row['visit_type'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-2">
                                    <p class="font-medium text-charcoal">{{ implode(' + ', $row['services']) }}</p>
                                    <p class="text-[11px] text-charcoal-muted">{{ $row['split_barbers'] }}</p>
                                </td>
                                <td class="py-3.5 px-2">
                                    <p class="font-display text-sm font-semibold text-charcoal">₹{{ number_format($row['final_amount']) }}</p>
                                    @if(($row['discount'] ?? 0) > 0)
                                        <p class="text-[10px] text-sage">-₹{{ $row['discount'] }} {{ $row['discount_reason'] }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-2 font-semibold text-charcoal">{{ $row['payment_mode'] }}</td>
                                <td class="py-3.5 px-2">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $row['status'] === 'Paid' ? 'bg-sage-soft text-sage' : 'bg-red-50 text-red-700' }}">
                                        {{ $row['status'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-2 text-right">
                                    @if($row['status'] === 'Paid')
                                        <button type="button"
                                                wire:click="openPinOverride('{{ $row['serial'] }}')"
                                                class="px-3 py-1.5 rounded-full bg-cream border border-black/[0.08] text-[11px] font-semibold text-charcoal hover:border-charcoal cursor-pointer">
                                            PIN Void / Adjust
                                        </button>
                                    @else
                                        <span class="text-[11px] text-charcoal-muted">Audited</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(count($auditLogs) > 0)
                <div class="mt-5 pt-4 border-t border-black/[0.06] space-y-2">
                    <p class="text-[11px] uppercase tracking-[0.14em] text-gold-dark font-semibold">Owner PIN Audit Trail</p>
                    @foreach($auditLogs as $log)
                        <div class="salon-inset px-4 py-2.5 text-xs flex flex-wrap items-center justify-between gap-2">
                            <span><strong>{{ $log['serial'] }}</strong> · {{ strtoupper($log['action']) }} ({{ $log['old_status'] }} → {{ $log['new_status'] }}) — “{{ $log['reason'] }}”</span>
                            <span class="text-charcoal-muted">{{ $log['authorized_by'] }} · {{ $log['time'] }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- SCREEN 2: STAFF COMMISSION & ATTENDANCE --}}
    <div x-show="tab === 'commission'" style="display: none;" class="space-y-6">
        <div class="salon-surface p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-[11px] uppercase tracking-[0.16em] text-gold-dark font-semibold">Payout Period</p>
                <h2 class="font-display text-2xl font-semibold text-charcoal mt-0.5">
                    Total Staff Commission: ₹{{ number_format($totalStaffPayout) }}
                </h2>
            </div>

            <div class="flex items-center gap-1.5 bg-cream p-1 rounded-full border border-black/[0.06]">
                @foreach(['today' => 'Today', 'week' => 'This Week', 'month' => 'This Month'] as $pKey => $pLabel)
                    <button type="button"
                            wire:click="$set('commissionPeriod', '{{ $pKey }}')"
                            class="px-4 py-2 rounded-full text-xs font-semibold transition cursor-pointer {{ $commissionPeriod === $pKey ? 'bg-charcoal text-white' : 'text-charcoal-muted hover:text-charcoal' }}">
                        {{ $pLabel }}
                    </button>
                @endforeach
            </div>
        </div>

        @if($whatsappHisaabPreview)
            <div class="salon-surface p-4 border border-sage/30 bg-sage-soft/50 flex items-center justify-between gap-3">
                <p class="text-xs sm:text-sm font-semibold text-charcoal">{{ $whatsappHisaabPreview }}</p>
                <button type="button" wire:click="$set('whatsappHisaabPreview', null)" class="text-xs font-semibold text-charcoal-muted cursor-pointer">Dismiss</button>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach($staffList as $member)
                <div class="salon-surface p-5 sm:p-6 space-y-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3.5">
                            <img src="{{ $member['avatar'] }}" alt="{{ $member['name'] }}" class="w-14 h-14 rounded-2xl object-cover border border-black/10 shrink-0">
                            <div>
                                <h3 class="font-display text-xl font-semibold text-charcoal">{{ $member['name'] }}</h3>
                                <p class="text-xs text-charcoal-muted">{{ $member['role'] }} · {{ $member['commission_rate'] }}% Share</p>
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-[11px] uppercase tracking-[0.12em] text-charcoal-muted font-semibold">Payout</p>
                            <p class="font-display text-2xl font-semibold text-sage">₹{{ number_format($member['period_payout']) }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="salon-inset p-3.5">
                            <p class="text-[11px] text-charcoal-muted">Customers Served</p>
                            <p class="font-display text-lg font-semibold text-charcoal mt-0.5">{{ $member['period_cuts'] }} Clients</p>
                        </div>
                        <div class="salon-inset p-3.5">
                            <p class="text-[11px] text-charcoal-muted">Gross Service Work</p>
                            <p class="font-display text-lg font-semibold text-charcoal mt-0.5">₹{{ number_format($member['period_gross']) }}</p>
                        </div>
                    </div>

                    {{-- Attendance Status Toggle --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-black/[0.06]">
                        <div class="flex items-center gap-1.5">
                            @foreach(['Present', 'Half-Day', 'Leave'] as $att)
                                <button type="button"
                                        wire:click="setAttendance('{{ $member['barber_id'] }}', '{{ $att }}')"
                                        class="px-3 py-1.5 rounded-full text-xs font-semibold transition cursor-pointer {{ $member['attendance'] === $att ? 'bg-charcoal text-white' : 'bg-cream text-charcoal-muted border border-black/[0.08]' }}">
                                    {{ $att }}
                                </button>
                            @endforeach
                        </div>

                        <button type="button"
                                wire:click="sendHisaabWhatsApp('{{ $member['barber_id'] }}')"
                                class="btn-3d-light px-4 py-2 rounded-full text-xs font-semibold cursor-pointer">
                            Send Hisaab on WhatsApp
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- OWNER PIN AUDIT OVERRIDE MODAL --}}
    @if($showPinModal)
        <div class="fixed inset-0 z-50 bg-black/45 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="salon-surface w-full max-w-md p-6 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-black/[0.06]">
                    <div>
                        <p class="text-[11px] uppercase tracking-[0.16em] text-gold-dark font-semibold">Protected Audit Action</p>
                        <h3 class="font-display text-xl font-semibold text-charcoal">Authorize Override · {{ $overrideSerial }}</h3>
                    </div>
                    <button type="button" wire:click="$set('showPinModal', false)" class="px-3 py-1 rounded-full bg-cream text-xs font-semibold cursor-pointer">Close</button>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-charcoal mb-1.5">Action Type</label>
                    <select wire:model="overrideAction" class="salon-input text-xs">
                        <option value="void">Void Entry (Customer Cancelled)</option>
                        <option value="refund">Refund Bill</option>
                        <option value="discount_override">Post-Checkout Discount (-₹100)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-charcoal mb-1.5">Audit Reason</label>
                    <input type="text" wire:model="overrideReason" class="salon-input text-xs" placeholder="e.g. Duplicate UPI scan refunded">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-charcoal mb-1.5">Owner Security PIN (Demo: 1234)</label>
                    <input type="password" inputmode="numeric" maxlength="4" wire:model="ownerPin" class="salon-input text-center tracking-[0.35em] font-semibold" placeholder="••••">
                </div>

                @if($pinError !== '')
                    <p class="text-xs font-semibold text-red-700 bg-red-50 border border-red-200 rounded-xl px-3.5 py-2">{{ $pinError }}</p>
                @endif

                <button type="button"
                        wire:click="submitPinOverride"
                        class="btn-3d-dark w-full py-3 rounded-full text-sm font-semibold cursor-pointer">
                    Authorize &amp; Log Audit Entry
                </button>
            </div>
        </div>
    @endif
</div>
