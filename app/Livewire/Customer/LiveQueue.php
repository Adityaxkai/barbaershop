<?php

namespace App\Livewire\Customer;

use App\Support\SalonDemoData;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.customer')]
#[Title('Live Queue — Atelier Trim')]
class LiveQueue extends Component
{
    public ?array $myTicket = null;
    public array $studioQueue = [];

    public string $walkInName = '';
    public string $walkInPhone = '';
    public string $walkInService = 'srv-haircut';
    public string $walkInBarber = 'any';
    public string $walkInMessage = '';

    public function mount(): void
    {
        $this->myTicket = session('active_queue_ticket');
        $this->studioQueue = session('studio_queue', SalonDemoData::anonymousStudioQueue());
    }

    public function joinWalkInQueue(): void
    {
        if (trim($this->walkInName) === '' || trim($this->walkInPhone) === '') {
            $this->walkInMessage = 'Please enter your name and mobile number.';
            return;
        }

        $service = collect(SalonDemoData::services())->firstWhere('id', $this->walkInService);
        $barber = $this->walkInBarber === 'any'
            ? collect(SalonDemoData::barbers())->firstWhere('id', 'barb-rohan')
            : collect(SalonDemoData::barbers())->firstWhere('id', $this->walkInBarber);

        $position = count($this->studioQueue) + 1;
        $code = 'WLK-' . rand(106, 199);

        $ticket = [
            'code' => $code,
            'type' => 'Walk-In',
            'customer' => $this->walkInName,
            'barber_name' => $barber['name'] ?? 'Rohan Kapoor',
            'service' => $service['name'] ?? 'Signature Scissor & Fade Cut',
            'eta' => $barber['next_slot'] ?? '4:50 PM',
            'position' => $position,
            'status' => 'Checked In',
        ];

        $this->myTicket = $ticket;
        session(['active_queue_ticket' => $ticket]);

        $this->studioQueue[] = [
            'position' => $position,
            'label' => $this->walkInName . ' (You)',
            'barber_name' => $ticket['barber_name'],
            'status' => 'Checked In',
            'eta' => $ticket['eta'],
            'is_me' => true,
        ];
        session(['studio_queue' => $this->studioQueue]);

        $this->walkInName = '';
        $this->walkInPhone = '';
        $this->walkInMessage = "You're in! Ticket {$code} is confirmed.";
    }

    public function leaveQueue(): void
    {
        $this->myTicket = null;
        session()->forget('active_queue_ticket');

        $this->studioQueue = array_values(array_filter(
            $this->studioQueue,
            fn (array $item) => empty($item['is_me'])
        ));
        session(['studio_queue' => $this->studioQueue]);
        $this->walkInMessage = 'You left the queue.';
    }

    public function render()
    {
        $aheadCount = $this->myTicket
            ? max(0, ((int) ($this->myTicket['position'] ?? 2)) - 1)
            : count(array_filter($this->studioQueue, fn (array $item) => $item['status'] === 'Waiting'));

        return view('livewire.customer.live-queue', [
            'services' => SalonDemoData::services(),
            'barbers' => SalonDemoData::barbers(),
            'activeChairs' => SalonDemoData::activeChairs(),
            'aheadCount' => $aheadCount,
        ]);
    }
}
