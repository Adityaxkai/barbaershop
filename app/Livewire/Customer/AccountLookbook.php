<?php

namespace App\Livewire\Customer;

use App\Support\SalonDemoData;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.customer')]
#[Title('My Lookbook & Bookings — Atelier Trim')]
class AccountLookbook extends Component
{
    public string $activeTab = 'lookbook';
    public bool $photoConsent = true;
    public array $upcomingBookings = [];
    public ?string $selectedPhotoPath = null;
    public ?string $selectedPhotoCaption = null;
    public ?string $rescheduleCode = null;
    public string $newDate = '';
    public string $newSlot = '6:05 PM';
    public ?string $expandedReceiptSerial = null;
    public ?string $statusToast = null;

    public function mount(): void
    {
        $this->photoConsent = (bool) session('photo_consent', true);
        $this->newDate = now()->format('Y-m-d');

        $defaultUpcoming = [
            [
                'code' => 'BKG-219',
                'barber_name' => 'Arjun Verma',
                'date_label' => 'Today',
                'slot' => '4:40 PM',
                'services' => ['Textured Crop & Skin Fade', 'Beard Sculpt & Razor Lineup'],
                'duration' => 55,
                'total' => 799,
                'status' => 'Confirmed',
            ],
        ];

        $this->upcomingBookings = session('upcoming_bookings', $defaultUpcoming);

        if (! empty(session('upcoming_bookings')) && ! request()->has('tab')) {
            $this->activeTab = 'upcoming';
        }
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function updatedPhotoConsent(bool $value): void
    {
        session(['photo_consent' => $value]);
        $this->statusToast = $value
            ? 'Lookbook sharing is ON for your barber.'
            : 'Privacy mode ON: your photos are hidden from barbers.';
    }

    public function openPhoto(string $path, string $caption): void
    {
        $this->selectedPhotoPath = $path;
        $this->selectedPhotoCaption = $caption;
    }

    public function closePhoto(): void
    {
        $this->selectedPhotoPath = null;
        $this->selectedPhotoCaption = null;
    }

    public function startReschedule(string $code): void
    {
        $this->rescheduleCode = $code;
    }

    public function confirmReschedule(): void
    {
        $dateLabel = \Carbon\Carbon::parse($this->newDate)->isToday()
            ? 'Today'
            : \Carbon\Carbon::parse($this->newDate)->format('D, d M');

        foreach ($this->upcomingBookings as &$booking) {
            if ($booking['code'] === $this->rescheduleCode) {
                $booking['date_label'] = $dateLabel;
                $booking['slot'] = $this->newSlot;
                $booking['status'] = 'Rescheduled';
            }
        }
        session(['upcoming_bookings' => $this->upcomingBookings]);
        $this->statusToast = "Moved to {$dateLabel} at {$this->newSlot}.";
        $this->rescheduleCode = null;
    }

    public function cancelBooking(string $code): void
    {
        foreach ($this->upcomingBookings as &$booking) {
            if ($booking['code'] === $code) {
                $booking['status'] = 'Cancelled';
            }
        }
        session(['upcoming_bookings' => $this->upcomingBookings]);
        $this->statusToast = 'Appointment cancelled.';
    }

    public function toggleReceipt(string $serial): void
    {
        $this->expandedReceiptSerial = $this->expandedReceiptSerial === $serial ? null : $serial;
    }

    public function render()
    {
        return view('livewire.customer.account-lookbook', [
            'customer' => SalonDemoData::customer(),
            'receipts' => SalonDemoData::pastReceipts(),
        ]);
    }
}
