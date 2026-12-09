<?php

namespace Tests\Feature;

use App\Livewire\Customer\AccountLookbook;
use App\Livewire\Customer\BookingFlow;
use App\Livewire\Customer\HomePage;
use App\Livewire\Customer\LiveQueue;
use Livewire\Livewire;
use Tests\TestCase;

class CustomerUiTest extends TestCase
{
    public function test_customer_pages_render_successfully(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Atelier Trim')
            ->assertSee('logo-3d.png')
            ->assertSee('call-3d.png')
            ->assertSee('scissor-3d.png')
            ->assertSee('comb-3d.png')
            ->assertSee('Call Barber');
        $this->get('/book')->assertOk()->assertSee('Book Your Chair')->assertSee('Crossed out = Full');
        $this->get('/book?repeat=1')->assertOk()->assertSee('Last Cut Selected');
        $this->get('/queue')->assertOk()->assertSee('Live Studio Wait')->assertSee('Chair #1');
        $this->get('/account')->assertOk()->assertSee('Lookbook');
    }

    public function test_home_page_service_cart_toggles(): void
    {
        Livewire::test(HomePage::class)
            ->call('setCategory', 'Beard')
            ->assertSee('Beard Sculpt')
            ->call('toggleService', 'srv-hot-shave')
            ->assertSee('1 service');
    }

    public function test_booking_flow_repeat_and_two_step_otp_confirmation(): void
    {
        Livewire::test(BookingFlow::class)
            ->call('applyRepeatLastCut')
            ->assertSet('isRepeatCut', true)
            ->assertSet('selectedBarber', 'barb-arjun')
            ->call('goToStep', 2)
            ->call('sendOtp')
            ->assertSet('otpSent', true)
            ->call('verifyAndConfirm')
            ->assertSee("You're All Set!", false);
    }

    public function test_live_queue_honest_wait_and_walkin_ticket(): void
    {
        Livewire::test(LiveQueue::class)
            ->assertSee('Live Studio Wait')
            ->set('walkInName', 'Karan Gill')
            ->set('walkInPhone', '+91 99887 76655')
            ->call('joinWalkInQueue')
            ->assertSee('Your Active Ticket')
            ->assertSee('ahead of you')
            ->assertSee('Karan Gill (You)')
            ->call('leaveQueue')
            ->assertSee('Live Studio Wait');
    }

    public function test_account_lookbook_privacy_consent_and_receipt_expand(): void
    {
        Livewire::test(AccountLookbook::class)
            ->assertSee('Saved Clipper')
            ->set('photoConsent', false)
            ->assertSee('Lookbook photos are hidden')
            ->call('setTab', 'bills')
            ->call('toggleReceipt', '#042')
            ->assertSee('Register Serial');
    }
}
