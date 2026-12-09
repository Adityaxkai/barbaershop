<?php

namespace App\Livewire\Staff;

use App\Support\SalonDemoData;
use App\Support\SalonSessionStore;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.portal')]
#[Title('Barber Console — Atelier Trim')]
class StaffPortal extends Component
{
    public string $activeTab = 'chair';

    public string $selectedBarberId = 'barb-arjun';

    public ?string $rippleBanner = null;

    // 1-Screen Complete Cut Modal state
    public bool $showCompleteModal = false;

    public string $completingBookingId = '';

    public string $assistantBarberId = '';

    public array $selectedGuardTags = ['#1.5 Skin Fade', 'Textured Crop'];

    public string $postCutNotes = '';

    public string $checkoutPaymentMode = 'UPI';

    public ?array $completionReceipt = null;

    // Customer History tab
    public string $customerSearch = '';

    public string $selectedCustomerId = 'cust-abhi';

    public function mount(): void
    {
        SalonSessionStore::bookings();
        SalonSessionStore::ledger();
    }

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function startCut(string $bookingId): void
    {
        $bookings = SalonSessionStore::bookings();

        foreach ($bookings as &$bk) {
            if ($bk['id'] === $bookingId) {
                $bk['status'] = 'in_chair';
                break;
            }
        }
        unset($bk);

        SalonSessionStore::saveBookings($bookings);
        $this->rippleBanner = 'Chair timer started. Reception & Customer Live Queue updated.';
    }

    public function addDelayRipple(int $minutes = 10): void
    {
        $bookings = SalonSessionStore::bookings();
        $affectedNames = [];

        foreach ($bookings as &$bk) {
            if ($bk['barber_id'] === $this->selectedBarberId && $bk['status'] !== 'completed') {
                $bk['delay_mins'] = ($bk['delay_mins'] ?? 0) + $minutes;
                $bk['time'] = SalonSessionStore::shiftMinutes($bk['time'], $minutes);
                $bk['end_time'] = SalonSessionStore::shiftMinutes($bk['end_time'], $minutes);
                $affectedNames[] = $bk['customer_name'];
            }
        }
        unset($bk);

        SalonSessionStore::saveBookings($bookings);

        $barber = collect(SalonDemoData::barbers())->firstWhere('id', $this->selectedBarberId);
        $count = count($affectedNames);
        $this->rippleBanner = '+10 Min Delay applied on ' . ($barber['name'] ?? 'Chair') . ' — ' . $count . ' upcoming guest(s) notified automatically via WhatsApp.';
    }

    public function openCompleteModal(string $bookingId): void
    {
        $bk = collect(SalonSessionStore::bookings())->firstWhere('id', $bookingId);
        if (! $bk) {
            return;
        }

        $this->completingBookingId = $bookingId;
        $this->assistantBarberId = '';
        $this->postCutNotes = $bk['guard_notes'] ?? '';
        $this->checkoutPaymentMode = 'UPI';
        $this->showCompleteModal = true;
    }

    public function toggleGuardTag(string $tag): void
    {
        if (in_array($tag, $this->selectedGuardTags, true)) {
            $this->selectedGuardTags = array_values(array_diff($this->selectedGuardTags, [$tag]));
        } else {
            $this->selectedGuardTags[] = $tag;
        }
    }

    public function finalizeCutAndLogRegister(): void
    {
        $bookings = SalonSessionStore::bookings();
        $targetIndex = null;

        foreach ($bookings as $idx => $bk) {
            if ($bk['id'] === $this->completingBookingId) {
                $targetIndex = $idx;
                break;
            }
        }

        if ($targetIndex === null) {
            $this->showCompleteModal = false;
            return;
        }

        $bk = $bookings[$targetIndex];
        $assistant = $this->assistantBarberId !== ''
            ? collect(SalonDemoData::barbers())->firstWhere('id', $this->assistantBarberId)
            : null;

        $splitSummary = $assistant
            ? $bk['barber_name'] . ' (Cut 75%) · ' . $assistant['name'] . ' (Assist 25%)'
            : $bk['barber_name'] . ' (100%)';

        $finalAmount = max(0, (int) $bk['amount'] - (int) $bk['discount']);

        $entry = SalonSessionStore::appendLedgerEntry([
            'time' => date('g:i A'),
            'customer_name' => $bk['customer_name'],
            'customer_phone' => $bk['customer_phone'],
            'visit_type' => $bk['visit_type'] === 'walk_in' ? 'Walk-In' : 'Booking',
            'services' => explode(' + ', $bk['services_label']),
            'barber' => $bk['barber_name'],
            'split_barbers' => $splitSummary,
            'subtotal' => (int) $bk['amount'],
            'discount' => (int) $bk['discount'],
            'discount_reason' => $bk['discount'] > 0 ? 'Combo Savings' : null,
            'final_amount' => $finalAmount,
            'payment_mode' => $this->checkoutPaymentMode,
            'status' => 'Paid',
        ]);

        $bookings[$targetIndex]['status'] = 'completed';
        if (trim($this->postCutNotes) !== '') {
            $bookings[$targetIndex]['guard_notes'] = trim($this->postCutNotes);
        }
        SalonSessionStore::saveBookings($bookings);

        $this->showCompleteModal = false;
        $this->completionReceipt = $entry;
        $this->rippleBanner = 'Cut completed & bill ' . $entry['serial'] . ' (₹' . number_format($entry['final_amount']) . ') logged to Digital Register.';
    }

    public function render()
    {
        $barbers = collect(SalonDemoData::barbers())->where('is_available_today', true)->values()->all();
        $selectedBarber = collect(SalonDemoData::barbers())->firstWhere('id', $this->selectedBarberId) ?? SalonDemoData::barbers()[0];

        $allBookings = SalonSessionStore::bookings();
        $barberBookings = collect($allBookings)
            ->where('barber_id', $this->selectedBarberId)
            ->values();

        $currentClient = $barberBookings->firstWhere('status', 'in_chair')
            ?? $barberBookings->first(fn ($b) => $b['status'] !== 'completed');

        $upcomingQueue = $barberBookings
            ->filter(fn ($b) => $b['status'] !== 'completed' && (! $currentClient || $b['id'] !== $currentClient['id']))
            ->values()
            ->all();

        $completedToday = $barberBookings->where('status', 'completed')->values()->all();

        // CRM Customer matching
        $customers = collect(SalonDemoData::crmCustomers());
        $filteredCustomers = $customers->filter(function ($cust) {
            if (trim($this->customerSearch) === '') {
                return true;
            }
            $q = strtolower(trim($this->customerSearch));

            return str_contains(strtolower($cust['name']), $q) || str_contains($cust['phone'], $q);
        })->values()->all();

        $selectedCustomer = $customers->firstWhere('id', $this->selectedCustomerId) ?? $customers->first();

        $currentCrmProfile = $currentClient
            ? $customers->firstWhere('id', $currentClient['customer_id'])
            : null;

        // Calculate Barber Daily Stat
        $ledgerToday = collect(SalonSessionStore::ledger())
            ->filter(fn ($row) => str_contains($row['barber'], $selectedBarber['name']));
        $dailyCutsCount = 8 + count($completedToday);
        $dailyGrossRevenue = 4300 + (int) $ledgerToday->filter(fn ($r) => intval(ltrim($r['serial'], '#')) > 42)->sum('final_amount');

        return view('livewire.staff.staff-portal', [
            'barbers' => $barbers,
            'allBarbers' => SalonDemoData::barbers(),
            'selectedBarber' => $selectedBarber,
            'currentClient' => $currentClient,
            'currentCrmProfile' => $currentCrmProfile,
            'upcomingQueue' => $upcomingQueue,
            'completedToday' => $completedToday,
            'dailyCutsCount' => $dailyCutsCount,
            'dailyGrossRevenue' => $dailyGrossRevenue,
            'filteredCustomers' => $filteredCustomers,
            'selectedCustomer' => $selectedCustomer,
            'guardTagOptions' => ['#0.5 Foil Fade', '#1.5 Skin Fade', '#2 Guard Sides', 'Scissor Crop', 'Hard Part Left', '#2 Beard Taper', 'Matte Clay'],
        ])->layoutData(['portalLabel' => 'Barber Console']);
    }
}
