<?php

namespace App\Livewire\Customer;

use App\Support\SalonDemoData;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.customer')]
#[Title('Atelier Trim — Book Your Cut')]
class HomePage extends Component
{
    public string $activeCategory = 'Hair';
    public array $selectedServices = [];

    public function mount(): void
    {
        $this->selectedServices = session('selected_services', []);
    }

    public function setCategory(string $category): void
    {
        $this->activeCategory = $category;
    }

    public function toggleService(string $serviceId): void
    {
        if (in_array($serviceId, $this->selectedServices, true)) {
            $this->selectedServices = array_values(array_diff($this->selectedServices, [$serviceId]));
        } else {
            $this->selectedServices[] = $serviceId;
        }

        session(['selected_services' => $this->selectedServices]);
    }

    public function clearServices(): void
    {
        $this->selectedServices = [];
        session(['selected_services' => []]);
    }

    public function continueToBook()
    {
        session(['selected_services' => $this->selectedServices]);

        return $this->redirect(route('customer.book', [
            'services' => implode(',', $this->selectedServices),
            'from_home' => 1,
        ]), navigate: false);
    }

    public function render()
    {
        $allServices = collect(SalonDemoData::services());
        $categories = ['Hair', 'Beard', 'Skin & Spa', 'Combos'];
        $filteredServices = $allServices->where('category', $this->activeCategory)->values();
        $selectedServiceItems = $allServices->whereIn('id', $this->selectedServices)->values();

        $categoryCounts = [];
        foreach ($categories as $cat) {
            $categoryCounts[$cat] = $selectedServiceItems->where('category', $cat)->count();
        }

        return view('livewire.customer.home-page', [
            'customer' => SalonDemoData::customer(),
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
            'services' => $filteredServices,
            'barbers' => SalonDemoData::barbers(),
            'selectedServiceItems' => $selectedServiceItems,
            'selectedCount' => $selectedServiceItems->count(),
            'totalDuration' => $selectedServiceItems->sum('duration'),
            'totalPrice' => $selectedServiceItems->sum('price'),
        ]);
    }
}
