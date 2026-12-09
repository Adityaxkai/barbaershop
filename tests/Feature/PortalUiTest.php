<?php

namespace Tests\Feature;

use App\Livewire\Auth\LoginPage;
use App\Livewire\Owner\OwnerPortal;
use App\Livewire\Reception\ReceptionPortal;
use App\Livewire\Staff\StaffPortal;
use App\Support\SalonSessionStore;
use Livewire\Livewire;
use Tests\TestCase;

class PortalUiTest extends TestCase
{
    public function test_all_portal_routes_render_successfully(): void
    {
        $this->get('/login')->assertStatus(200)->assertSee('Enter Atelier Trim');
        $this->get('/reception')->assertStatus(200)->assertSee('Reception & Queue Desk');
        $this->get('/staff')->assertStatus(200)->assertSee('ABHI');
        $this->get('/owner')->assertStatus(200)->assertSee('Roz ki Kamai');
    }

    public function test_otp_login_redirects_by_selected_role(): void
    {
        Livewire::test(LoginPage::class)
            ->call('selectDemoRole', 'owner')
            ->call('sendOtp')
            ->set('otp', '1234')
            ->call('verifyOtp')
            ->assertRedirect(route('owner.portal'));
    }

    public function test_reception_walkin_detection_and_checkout_updates_register(): void
    {
        Livewire::test(ReceptionPortal::class)
            ->call('switchTab', 'walkin')
            ->call('fillDemoPhone', '9876543210')
            ->assertSet('walkInName', 'Aarav Mehta')
            ->call('addWalkIn')
            ->assertSee('Token AT-107 Created')
            ->call('openCheckoutFor', 'bk-103')
            ->set('paymentMode', 'upi')
            ->call('completeCheckout')
            ->assertSee('Bill #043 Saved');

        $ledger = SalonSessionStore::ledger();
        $this->assertEquals('#043', $ledger[0]['serial']);
        $this->assertEquals('UPI', $ledger[0]['payment_mode']);
    }

    public function test_staff_delay_ripple_and_complete_cut_flow(): void
    {
        Livewire::test(StaffPortal::class)
            ->call('addDelayRipple', 10)
            ->assertSee('+10 Min Delay applied on Arjun Verma')
            ->call('openCompleteModal', 'bk-101')
            ->set('assistantBarberId', 'barb-vikram')
            ->set('checkoutPaymentMode', 'Cash')
            ->call('finalizeCutAndLogRegister')
            ->assertSee('bill #043');

        $ledger = SalonSessionStore::ledger();
        $this->assertStringContainsString('Vikram Nair', $ledger[0]['split_barbers']);
    }

    public function test_owner_pin_override_and_attendance_toggle(): void
    {
        Livewire::test(OwnerPortal::class)
            ->call('openPinOverride', '#042')
            ->set('overrideAction', 'void')
            ->set('overrideReason', 'Duplicate entry test')
            ->set('ownerPin', '1234')
            ->call('submitPinOverride')
            ->assertSet('showPinModal', false)
            ->assertSee('Duplicate entry test')
            ->call('switchTab', 'commission')
            ->call('setAttendance', 'barb-kabir', 'Half-Day')
            ->call('sendHisaabWhatsApp', 'barb-arjun')
            ->assertSee('WhatsApp Hisaab sent to Arjun Verma');
    }
}
