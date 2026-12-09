<?php

namespace App\Livewire\Reception;

use App\Support\SalonDemoData;
use App\Support\SalonSessionStore;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.portal')]
#[Title('Reception Desk — Atelier Trim')]
class ReceptionPortal extends Component
{
    public string $activeTab = 'bookings';

    public string $bookingFilter = 'all';

    // Walk-In form state
    public string $walkInPhone = '';

    public string $walkInName = '';

    public ?array $detectedCustomer = null;

    public array $walkInServices = ['srv-haircut'];

    public string $walkInBarberId = 'barb-vikram';

    public ?array $lastGeneratedToken = null;

    // Checkout form state
    public string $checkoutBookingId = 'bk-103';

    public string $checkoutPackageId = 'pkg-none';

    public string $paymentMode = 'upi';

    public string $upiRef = '';

    public ?array $lastReceipt = null;

    public function mount(): void
    {
        SalonSessionStore::bookings();
        SalonSessionStore::ledger();
        $this->syncFastestFreeBarber();
    }

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function fillDemoPhone(string $phone): void
    {
        $this->walkInPhone = $phone;
        $this->updatedWalkInPhone();
    }

    public function updatedWalkInPhone(): void
    {
        $digits = substr(preg_replace('/\D/', '', $this->walkInPhone), -10);
        $this->detectedCustomer = null;

        if (strlen($digits) >= 4) {
            foreach (SalonDemoData::crmCustomers() as $cust) {
                if (str_contains(preg_replace('/\D/', '', $cust['phone']), $digits)) {
                    $this->detectedCustomer = $cust;
                    $this->walkInName = $cust['name'];
                    $this->walkInServices = $cust['last_service_ids'];
                    $this->walkInBarberId = $cust['last_barber_id'];
                    break;
                }
            }
        }
    }

    public function toggleWalkInService(string $serviceId): void
    {
        if (in_array($serviceId, $this->walkInServices, true)) {
            if (count($this->walkInServices) > 1) {
                $this->walkInServices = array_values(array_diff($this->walkInServices, [$serviceId]));
            }
        } else {
            $this->walkInServices[] = $serviceId;
        }
    }

    public function addWalkIn(): void
    {
        $name = trim($this->walkInName) !== '' ? trim($this->walkInName) : 'Walk-In Guest';
        $phone = trim($this->walkInPhone) !== '' ? trim($this->walkInPhone) : '9800011223';

        $services = collect(SalonDemoData::services())
            ->whereIn('id', $this->walkInServices)
            ->values();

        $totalAmount = (int) $services->sum('price');
        $totalDuration = (int) $services->sum('duration');
        $serviceNames = $services->pluck('name')->implode(' + ');

        $barber = collect(SalonDemoData::barbers())->firstWhere('id', $this->walkInBarberId)
            ?? SalonDemoData::barbers()[0];

        $bookings = SalonSessionStore::bookings();
        $nextNumber = 101 + count($bookings);
        $token = 'AT-' . $nextNumber;
        $etaTime = $barber['next_slot'] !== 'Tomorrow 10:00 AM' ? $barber['next_slot'] : '4:30 PM';

        $newBooking = [
            'id' => 'bk-' . $nextNumber,
            'token' => $token,
            'customer_id' => $this->detectedCustomer['id'] ?? ('cust-' . $nextNumber),
            'customer_name' => $name,
            'customer_phone' => str_starts_with($phone, '+91') ? $phone : '+91 ' . $phone,
            'visit_type' => 'walk_in',
            'barber_id' => $barber['id'],
            'barber_name' => $barber['name'],
            'assistant_barber_id' => null,
            'service_ids' => $this->walkInServices,
            'services_label' => $serviceNames,
            'duration_mins' => $totalDuration,
            'time' => $etaTime,
            'end_time' => SalonSessionStore::shiftMinutes($etaTime, $totalDuration),
            'delay_mins' => 0,
            'status' => 'waiting',
            'amount' => $totalAmount,
            'discount' => 0,
            'guard_notes' => $this->detectedCustomer['guard_notes'] ?? 'Walk-in desk registration.',
            'photo' => $this->detectedCustomer['photos'][0]['url'] ?? '/images/lookbook-front.jpg',
        ];

        $bookings[] = $newBooking;
        SalonSessionStore::saveBookings($bookings);

        $this->lastGeneratedToken = $newBooking;
        $this->walkInPhone = '';
        $this->walkInName = '';
        $this->detectedCustomer = null;
    }

    public function updateBookingStatus(string $bookingId, string $status): void
    {
        $bookings = SalonSessionStore::bookings();

        foreach ($bookings as &$bk) {
            if ($bk['id'] === $bookingId) {
                $bk['status'] = $status;
                break;
            }
        }
        unset($bk);

        SalonSessionStore::saveBookings($bookings);
    }

    public function openCheckoutFor(string $bookingId): void
    {
        $this->checkoutBookingId = $bookingId;
        $this->checkoutPackageId = 'pkg-none';
        $this->lastReceipt = null;
        $this->activeTab = 'checkout';
    }

    public function completeCheckout(): void
    {
        $bookings = SalonSessionStore::bookings();
        $targetIndex = null;

        foreach ($bookings as $idx => $bk) {
            if ($bk['id'] === $this->checkoutBookingId) {
                $targetIndex = $idx;
                break;
            }
        }

        if ($targetIndex === null) {
            return;
        }

        $bk = $bookings[$targetIndex];
        $pkg = collect(SalonDemoData::checkoutPackages())->firstWhere('id', $this->checkoutPackageId);
        $pkgDiscount = (int) ($pkg['amount'] ?? 0);
        $totalDiscount = min($bk['amount'], max((int) $bk['discount'], $pkgDiscount));
        $finalAmount = max(0, (int) $bk['amount'] - $totalDiscount);

        $entry = SalonSessionStore::appendLedgerEntry([
            'time' => date('g:i A'),
            'customer_name' => $bk['customer_name'],
            'customer_phone' => $bk['customer_phone'],
            'visit_type' => $bk['visit_type'] === 'walk_in' ? 'Walk-In' : 'Booking',
            'services' => explode(' + ', $bk['services_label']),
            'barber' => $bk['barber_name'],
            'split_barbers' => $bk['barber_name'] . ' (100%)',
            'subtotal' => (int) $bk['amount'],
            'discount' => $totalDiscount,
            'discount_reason' => $pkgDiscount > 0 ? ($pkg['label'] ?? 'Package Discount') : ($bk['discount'] > 0 ? 'Combo Savings' : null),
            'final_amount' => $finalAmount,
            'payment_mode' => strtoupper($this->paymentMode),
            'status' => 'Paid',
        ]);

        $bookings[$targetIndex]['status'] = 'completed';
        SalonSessionStore::saveBookings($bookings);

        $this->lastReceipt = $entry;
        $this->upiRef = '';

        // Select next open booking for convenience
        $nextOpen = collect($bookings)->first(fn ($item) => $item['status'] !== 'completed');
        if ($nextOpen) {
            $this->checkoutBookingId = $nextOpen['id'];
        }
    }

    protected function syncFastestFreeBarber(): void
    {
        $bookings = SalonSessionStore::bookings();
        $busyIds = collect($bookings)
            ->where('status', 'in_chair')
            ->pluck('barber_id')
            ->all();

        $free = collect(SalonDemoData::barbers())
            ->first(fn ($b) => $b['is_available_today'] && ! in_array($b['id'], $busyIds, true));

        if ($free) {
            $this->walkInBarberId = $free['id'];
        }
    }

    protected function buildDeterministicQrMatrix(string $payload): array
    {
        $hash = hash('sha256', $payload);
        $size = 15;
        $grid = [];

        for ($r = 0; $r < $size; $r++) {
            $row = [];
            for ($c = 0; $c < $size; $c++) {
                $isTopLeft = $r < 4 && $c < 4;
                $isTopRight = $r < 4 && $c >= $size - 4;
                $isBottomLeft = $r >= $size - 4 && $c < 4;

                if ($isTopLeft || $isTopRight || $isBottomLeft) {
                    $lr = $r >= $size - 4 ? $r - ($size - 4) : $r;
                    $lc = $c >= $size - 4 ? $c - ($size - 4) : $c;
                    $row[] = ($lr === 0 || $lr === 3 || $lc === 0 || $lc === 3 || ($lr === 1 && $lc === 1) || ($lr === 2 && $lc === 2));
                } else {
                    $idx = ($r * $size + $c) % strlen($hash);
                    $row[] = hexdec($hash[$idx]) >= 7;
                }
            }
            $grid[] = $row;
        }

        return $grid;
    }

    public function render()
    {
        $allBookings = SalonSessionStore::bookings();
        $barbers = SalonDemoData::barbers();

        $busyBarberIds = collect($allBookings)
            ->where('status', 'in_chair')
            ->pluck('barber_id')
            ->all();

        $filteredBookings = collect($allBookings)->filter(function ($bk) {
            if ($this->bookingFilter === 'online') {
                return $bk['visit_type'] === 'booking';
            }
            if ($this->bookingFilter === 'walk_in') {
                return $bk['visit_type'] === 'walk_in';
            }
            if ($this->bookingFilter === 'ready') {
                return in_array($bk['status'], ['ready_for_bill', 'in_chair', 'checked_in'], true);
            }

            return true;
        })->values()->all();

        $checkoutTarget = collect($allBookings)->firstWhere('id', $this->checkoutBookingId)
            ?? collect($allBookings)->first();

        $selectedPkg = collect(SalonDemoData::checkoutPackages())->firstWhere('id', $this->checkoutPackageId);
        $checkoutSubtotal = (int) ($checkoutTarget['amount'] ?? 0);
        $checkoutDiscount = min($checkoutSubtotal, max((int) ($checkoutTarget['discount'] ?? 0), (int) ($selectedPkg['amount'] ?? 0)));
        $checkoutFinal = max(0, $checkoutSubtotal - $checkoutDiscount);

        $upiString = 'upi://pay?pa=ateliertrim@okicici&pn=AtelierTrim&am=' . $checkoutFinal . '&cu=INR';

        $walkInSelectedServices = collect(SalonDemoData::services())
            ->whereIn('id', $this->walkInServices);

        return view('livewire.reception.reception-portal', [
            'bookings' => $filteredBookings,
            'allBookings' => $allBookings,
            'barbers' => $barbers,
            'busyBarberIds' => $busyBarberIds,
            'services' => SalonDemoData::services(),
            'packages' => SalonDemoData::checkoutPackages(),
            'walkInTotalAmount' => (int) $walkInSelectedServices->sum('price'),
            'walkInTotalDuration' => (int) $walkInSelectedServices->sum('duration'),
            'checkoutTarget' => $checkoutTarget,
            'checkoutSubtotal' => $checkoutSubtotal,
            'checkoutDiscount' => $checkoutDiscount,
            'checkoutFinal' => $checkoutFinal,
            'qrMatrix' => $this->buildDeterministicQrMatrix($upiString),
            'upiString' => $upiString,
            'bookingCount' => collect($allBookings)->where('visit_type', 'booking')->count(),
            'walkInCount' => collect($allBookings)->where('visit_type', 'walk_in')->count(),
            'readyCount' => collect($allBookings)->where('status', 'ready_for_bill')->count(),
        ])->layoutData(['portalLabel' => 'Reception Desk']);
    }
}
