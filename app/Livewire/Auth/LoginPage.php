<?php

namespace App\Livewire\Auth;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.portal')]
#[Title('OTP Login — Atelier Trim')]
class LoginPage extends Component
{
    public string $role = 'receptionist';

    public string $phone = '9876541000';

    public bool $otpSent = false;

    public string $otp = '1234';

    public string $errorMessage = '';

    public function selectDemoRole(string $role): void
    {
        $this->role = $role;
        $this->errorMessage = '';
        $this->phone = match ($role) {
            'customer' => '9876543210',
            'receptionist' => '9876541000',
            'barber' => '9876541001',
            'owner' => '9876500001',
            default => '9876541000',
        };
    }

    public function sendOtp(): void
    {
        $digits = preg_replace('/\D/', '', $this->phone);
        if (strlen($digits) < 10) {
            $this->errorMessage = 'Enter a valid 10-digit mobile number.';
            return;
        }

        $this->errorMessage = '';
        $this->otpSent = true;
        $this->otp = '1234';
    }

    public function verifyOtp(): mixed
    {
        if (trim($this->otp) !== '1234') {
            $this->errorMessage = 'Invalid OTP. Use demo code 1234.';
            return null;
        }

        session([
            'salon_active_role' => $this->role,
            'salon_auth_phone' => '+91' . substr(preg_replace('/\D/', '', $this->phone), -10),
        ]);

        return match ($this->role) {
            'customer' => $this->redirectRoute('customer.home'),
            'receptionist' => $this->redirectRoute('reception.portal'),
            'barber' => $this->redirectRoute('staff.portal'),
            'owner' => $this->redirectRoute('owner.portal'),
            default => $this->redirectRoute('customer.home'),
        };
    }

    public function render()
    {
        return view('livewire.auth.login-page', [
            'roles' => [
                [
                    'id' => 'receptionist',
                    'title' => 'Reception / Desk',
                    'subtitle' => 'Bookings · Walk-In · UPI QR Billing',
                    'phone' => '98765 41000',
                ],
                [
                    'id' => 'barber',
                    'title' => 'Barber / Staff',
                    'subtitle' => 'My Chair · Lookbook · Delay · Checkout',
                    'phone' => '98765 41001',
                ],
                [
                    'id' => 'owner',
                    'title' => 'Salon Owner / Malik',
                    'subtitle' => 'Live Register · Weekly Chart · Commission',
                    'phone' => '98765 00001',
                ],
                [
                    'id' => 'customer',
                    'title' => 'Customer Portal',
                    'subtitle' => '1-Tap Rebook · Live Queue · Lookbook',
                    'phone' => '98765 43210',
                ],
            ],
        ])->layoutData(['portalLabel' => 'Unified OTP Access']);
    }
}
