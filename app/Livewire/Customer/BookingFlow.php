<?php

namespace App\Livewire\Customer;

use App\Support\SalonDemoData;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.customer')]
#[Title('Book Chair — Atelier Trim')]
class BookingFlow extends Component
{
    public int $step = 1;
    public bool $showServiceEditor = false;
    public array $selectedServices = [];
    public string $selectedBarber = 'any';
    public string $selectedDate = '';
    public string $selectedSlot = '4:40 PM';
    public bool $attachLookbook = true;
    public bool $isRepeatCut = false;

    public string $phone = '+91 98765 43210';
    public string $customerName = 'Aarav Sharma';
    public bool $otpSent = false;
    public string $otpCode = '';
    public string $otpError = '';
    public string $paymentPreference = 'salon';
    public ?array $confirmedBooking = null;

    public function mount(): void
    {
        $this->selectedDate = request('date', now()->format('Y-m-d'));

        if (request()->boolean('repeat')) {
            $this->applyRepeatLastCut();
            return;
        }

        if (request()->filled('services')) {
            $ids = array_filter(explode(',', (string) request('services')));
            if (! empty($ids)) {
                $this->selectedServices = array_values($ids);
            }
        } elseif (session()->has('selected_services') && ! empty(session('selected_services'))) {
            $this->selectedServices = session('selected_services');
        } else {
            $this->selectedServices = ['srv-haircut'];
            $this->showServiceEditor = true;
        }

        if (request()->filled('barber')) {
            $this->selectedBarber = (string) request('barber');
        } else {
            $this->selectedBarber = 'barb-arjun';
        }

        $slots = $this->allSlotsForSelectedBarber();
        $firstOpen = collect($slots['evening'])->first(fn ($s) => ! $s['booked'])
            ?? collect($slots['afternoon'])->first(fn ($s) => ! $s['booked'])
            ?? ['time' => '4:40 PM'];
        $this->selectedSlot = $firstOpen['time'];
    }

    public function toggleServiceEditor(): void
    {
        $this->showServiceEditor = ! $this->showServiceEditor;
    }

    public function applyRepeatLastCut(): void
    {
        $last = SalonDemoData::customer()['last_visit'];
        $this->selectedServices = $last['service_ids'];
        $this->selectedBarber = $last['barber_id'];
        $this->attachLookbook = true;
        $this->isRepeatCut = true;
        $this->showServiceEditor = false;
        $this->confirmedBooking = null;
        $this->selectedSlot = '4:40 PM';
        session(['selected_services' => $this->selectedServices]);
    }

    public function toggleService(string $serviceId): void
    {
        $this->isRepeatCut = false;
        if (in_array($serviceId, $this->selectedServices, true)) {
            if (count($this->selectedServices) > 1) {
                $this->selectedServices = array_values(array_diff($this->selectedServices, [$serviceId]));
            }
        } else {
            $this->selectedServices[] = $serviceId;
        }
        session(['selected_services' => $this->selectedServices]);
    }

    public function selectBarber(string $barberId): void
    {
        $this->selectedBarber = $barberId;
        $slots = $this->allSlotsForSelectedBarber();
        $firstOpen = collect($slots['evening'])->first(fn ($s) => ! $s['booked'])
            ?? collect($slots['afternoon'])->first(fn ($s) => ! $s['booked'])
            ?? ['time' => '4:40 PM'];
        $this->selectedSlot = $firstOpen['time'];
    }

    public function switchToFallbackBarber(string $barberId): void
    {
        $this->selectBarber($barberId);
        $this->attachLookbook = true;
    }

    public function selectDate(string $date): void
    {
        $this->selectedDate = $date;
    }

    public function selectSlot(string $slot): void
    {
        $this->selectedSlot = $slot;
    }

    public function goToStep(int $target): void
    {
        $this->step = max(1, min(2, $target));
    }

    public function sendOtp(): void
    {
        if (trim($this->customerName) === '' || trim($this->phone) === '') {
            $this->otpError = 'Please enter your name and mobile number.';
            return;
        }

        $this->otpSent = true;
        $this->otpError = '';
        $this->otpCode = '1234';
    }

    public function verifyAndConfirm(): void
    {
        if (! $this->otpSent) {
            $this->sendOtp();
            return;
        }

        if (trim($this->otpCode) !== '1234') {
            $this->otpError = 'Please enter OTP 1234 to confirm.';
            return;
        }

        $this->otpError = '';
        $summary = $this->summary();
        $code = 'BKG-' . rand(310, 989);

        $booking = [
            'code' => $code,
            'customer_name' => $this->customerName,
            'phone' => $this->phone,
            'barber_id' => $summary['barber']['id'],
            'barber_name' => $summary['barber']['name'],
            'date' => $this->selectedDate,
            'date_label' => Carbon::parse($this->selectedDate)->format('D, d M'),
            'slot' => $this->selectedSlot,
            'end_slot' => $summary['end_slot'],
            'services' => $summary['services']->pluck('name')->all(),
            'duration' => $summary['duration'],
            'total' => $summary['total'],
            'attach_lookbook' => $this->attachLookbook,
            'payment_preference' => $this->paymentPreference,
            'status' => 'Confirmed',
        ];

        $existing = session('upcoming_bookings', []);
        array_unshift($existing, $booking);
        session(['upcoming_bookings' => $existing]);

        // Set real active ticket so /queue reflects this user's actual booking
        session(['active_queue_ticket' => [
            'code' => $code,
            'type' => 'Online Booking',
            'customer' => $this->customerName,
            'barber_name' => $summary['barber']['name'],
            'service' => implode(', ', $booking['services']),
            'eta' => $this->selectedSlot,
            'position' => 2,
            'status' => 'Booked',
        ]]);

        $this->confirmedBooking = $booking;
    }

    public function allSlotsForSelectedBarber(): array
    {
        if ($this->selectedBarber === 'any') {
            $booked = ['1:00 PM', '5:45 PM'];
            $afternoon = ['12:30 PM', '1:00 PM', '1:45 PM', '3:15 PM'];
            $evening = ['4:15 PM', '4:40 PM', '5:20 PM', '5:45 PM', '6:20 PM'];
        } else {
            $barber = collect(SalonDemoData::barbers())->firstWhere('id', $this->selectedBarber);
            $booked = $barber['booked_slots'] ?? [];
            $afternoon = $barber['slots_afternoon'] ?? ['1:00 PM', '2:30 PM'];
            $evening = $barber['slots_evening'] ?? ['4:40 PM', '5:30 PM', '6:30 PM'];
        }

        $map = fn (string $slot): array => [
            'time' => $slot,
            'booked' => in_array($slot, $booked, true),
        ];

        return [
            'afternoon' => array_map($map, $afternoon),
            'evening' => array_map($map, $evening),
        ];
    }

    public function summary(): array
    {
        $allServices = collect(SalonDemoData::services());
        $services = $allServices->whereIn('id', $this->selectedServices)->values();

        $barbers = collect(SalonDemoData::barbers());
        $barber = $this->selectedBarber === 'any'
            ? $barbers->firstWhere('id', 'barb-rohan')
            : ($barbers->firstWhere('id', $this->selectedBarber) ?? $barbers->first());

        $duration = (int) $services->sum('duration');
        $endSlot = Carbon::createFromFormat('g:i A', $this->selectedSlot)->addMinutes($duration)->format('g:i A');

        return [
            'services' => $services,
            'barber' => $barber,
            'duration' => $duration,
            'total' => (int) $services->sum('price'),
            'end_slot' => $endSlot,
        ];
    }

    public function render()
    {
        $dates = collect(range(0, 4))->map(function (int $offset) {
            $d = now()->addDays($offset);
            return [
                'value' => $d->format('Y-m-d'),
                'day' => $offset === 0 ? 'Today' : ($offset === 1 ? 'Tomorrow' : $d->format('D')),
                'label' => $d->format('d M'),
            ];
        });

        return view('livewire.customer.booking-flow', [
            'customer' => SalonDemoData::customer(),
            'allServices' => SalonDemoData::services(),
            'barbers' => SalonDemoData::barbers(),
            'dates' => $dates,
            'timeSlots' => $this->allSlotsForSelectedBarber(),
            'summary' => $this->summary(),
        ]);
    }
}
