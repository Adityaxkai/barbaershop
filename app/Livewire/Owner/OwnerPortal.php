<?php

namespace App\Livewire\Owner;

use App\Support\SalonDemoData;
use App\Support\SalonSessionStore;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.portal')]
#[Title('Owner Register & Analytics — Atelier Trim')]
class OwnerPortal extends Component
{
    public string $activeTab = 'earnings';

    public string $commissionPeriod = 'today';

    // PIN Override Modal state
    public bool $showPinModal = false;

    public string $overrideSerial = '';

    public string $overrideAction = 'void';

    public string $overrideReason = '';

    public string $ownerPin = '';

    public string $pinError = '';

    public ?string $whatsappHisaabPreview = null;

    public function mount(): void
    {
        SalonSessionStore::ledger();
        SalonSessionStore::staffCommissions();
    }

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function openPinOverride(string $serial): void
    {
        $this->overrideSerial = $serial;
        $this->overrideAction = 'void';
        $this->overrideReason = '';
        $this->ownerPin = '';
        $this->pinError = '';
        $this->showPinModal = true;
    }

    public function submitPinOverride(): void
    {
        if (trim($this->ownerPin) !== '1234') {
            $this->pinError = 'Incorrect Owner PIN. Use demo PIN 1234.';
            return;
        }

        if (trim($this->overrideReason) === '') {
            $this->pinError = 'Please enter an audit reason before authorizing.';
            return;
        }

        $ledger = SalonSessionStore::ledger();
        foreach ($ledger as &$row) {
            if ($row['serial'] === $this->overrideSerial) {
                $oldStatus = $row['status'];
                if ($this->overrideAction === 'void') {
                    $row['status'] = 'Voided';
                } elseif ($this->overrideAction === 'refund') {
                    $row['status'] = 'Refunded';
                } else {
                    $row['discount'] += 100;
                    $row['final_amount'] = max(0, $row['final_amount'] - 100);
                    $row['discount_reason'] = 'Owner Override (-₹100)';
                }

                SalonSessionStore::appendAuditLog([
                    'serial' => $row['serial'],
                    'action' => $this->overrideAction,
                    'old_status' => $oldStatus,
                    'new_status' => $row['status'],
                    'reason' => trim($this->overrideReason),
                    'authorized_by' => 'Malik (PIN ****)',
                    'time' => date('g:i A'),
                ]);
                break;
            }
        }
        unset($row);

        SalonSessionStore::saveLedger($ledger);
        $this->showPinModal = false;
    }

    public function setAttendance(string $barberId, string $status): void
    {
        $staff = SalonSessionStore::staffCommissions();
        foreach ($staff as &$member) {
            if ($member['barber_id'] === $barberId) {
                $member['attendance'] = $status;
                break;
            }
        }
        unset($member);

        SalonSessionStore::saveStaffCommissions($staff);
    }

    public function sendHisaabWhatsApp(string $barberId): void
    {
        $staff = SalonSessionStore::staffCommissions();
        $member = collect($staff)->firstWhere('barber_id', $barberId);
        if (! $member) {
            return;
        }

        [$cuts, $gross, $payout] = $this->metricsForPeriod($member, $this->commissionPeriod);
        $periodLabel = match ($this->commissionPeriod) {
            'week' => 'This Week',
            'month' => 'This Month',
            default => 'Today',
        };

        $this->whatsappHisaabPreview = "WhatsApp Hisaab sent to {$member['name']} ({$member['phone']}): {$periodLabel} · {$cuts} clients · Gross ₹" . number_format($gross) . " · Commission ({$member['commission_rate']}%) = ₹" . number_format($payout) . " Payout.";
    }

    protected function metricsForPeriod(array $member, string $period): array
    {
        $cuts = match ($period) {
            'week' => (int) $member['week_cuts'],
            'month' => (int) $member['month_cuts'],
            default => (int) $member['today_cuts'],
        };
        $gross = match ($period) {
            'week' => (int) $member['week_gross'],
            'month' => (int) $member['month_gross'],
            default => (int) $member['today_gross'],
        };
        $payout = (int) round($gross * ($member['commission_rate'] / 100));

        return [$cuts, $gross, $payout];
    }

    public function render()
    {
        $ledger = SalonSessionStore::ledger();
        $paidLedger = collect($ledger)->where('status', 'Paid');

        // Baseline day morning revenue + live register rows
        $liveAddedTotal = (int) $paidLedger->filter(fn ($r) => intval(ltrim($r['serial'], '#')) > 42)->sum('final_amount');
        $ledgerSum = (int) $paidLedger->sum('final_amount');

        $upiTotal = (int) $paidLedger->filter(fn ($r) => str_contains(strtoupper($r['payment_mode']), 'UPI'))->sum('final_amount');
        $cashTotal = (int) $paidLedger->filter(fn ($r) => strtoupper($r['payment_mode']) === 'CASH')->sum('final_amount');
        $cardTotal = (int) $paidLedger->filter(fn ($r) => in_array(strtoupper($r['payment_mode']), ['CARD', 'SPLIT'], true))->sum('final_amount');

        $bookingRevenue = (int) $paidLedger->where('visit_type', 'Booking')->sum('final_amount');
        $walkInRevenue = (int) $paidLedger->where('visit_type', 'Walk-In')->sum('final_amount');

        $weekly = SalonDemoData::weeklyEarnings();
        $weekly[count($weekly) - 1]['amount'] += $liveAddedTotal;
        $maxWeeklyAmount = max(1, (int) collect($weekly)->max('amount'));

        $staffList = collect(SalonSessionStore::staffCommissions())->map(function ($member) {
            [$cuts, $gross, $payout] = $this->metricsForPeriod($member, $this->commissionPeriod);
            $member['period_cuts'] = $cuts;
            $member['period_gross'] = $gross;
            $member['period_payout'] = $payout;

            return $member;
        })->values()->all();

        $totalStaffPayout = (int) collect($staffList)->sum('period_payout');

        return view('livewire.owner.owner-portal', [
            'ledger' => $ledger,
            'auditLogs' => SalonSessionStore::auditLogs(),
            'totalDayRevenue' => $ledgerSum,
            'upiTotal' => $upiTotal,
            'cashTotal' => $cashTotal,
            'cardTotal' => $cardTotal,
            'bookingRevenue' => $bookingRevenue,
            'walkInRevenue' => $walkInRevenue,
            'paidCount' => $paidLedger->count(),
            'weeklyEarnings' => $weekly,
            'maxWeeklyAmount' => $maxWeeklyAmount,
            'staffList' => $staffList,
            'totalStaffPayout' => $totalStaffPayout,
            'serviceRevenueBars' => [
                ['label' => 'Haircuts & Fades', 'pct' => 58, 'amount' => (int) round($ledgerSum * 0.58)],
                ['label' => 'Beard Sculpt & Shave', 'pct' => 24, 'amount' => (int) round($ledgerSum * 0.24)],
                ['label' => 'Scalp Spa & Facial', 'pct' => 18, 'amount' => (int) round($ledgerSum * 0.18)],
            ],
        ])->layoutData(['portalLabel' => 'Owner Analytics & Register']);
    }
}
