<?php

namespace App\Support;

class SalonSessionStore
{
    public static function bookings(): array
    {
        if (! session()->has('salon_today_bookings')) {
            session()->put('salon_today_bookings', SalonDemoData::todayBookings());
        }

        return session('salon_today_bookings', []);
    }

    public static function saveBookings(array $bookings): void
    {
        session()->put('salon_today_bookings', array_values($bookings));
    }

    public static function ledger(): array
    {
        if (! session()->has('salon_register_ledger')) {
            session()->put('salon_register_ledger', SalonDemoData::initialRegisterLedger());
        }

        return session('salon_register_ledger', []);
    }

    public static function appendLedgerEntry(array $entry): array
    {
        $ledger = self::ledger();
        $nextNumber = 42 + count(array_filter($ledger, fn ($row) => intval(ltrim($row['serial'], '#')) > 42)) + 1;

        $entry['serial'] = $entry['serial'] ?? ('#' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT));
        $entry['status'] = $entry['status'] ?? 'Paid';

        array_unshift($ledger, $entry);
        session()->put('salon_register_ledger', $ledger);

        return $entry;
    }

    public static function saveLedger(array $ledger): void
    {
        session()->put('salon_register_ledger', array_values($ledger));
    }

    public static function auditLogs(): array
    {
        return session('salon_register_audit_logs', []);
    }

    public static function appendAuditLog(array $log): void
    {
        $logs = self::auditLogs();
        array_unshift($logs, $log);
        session()->put('salon_register_audit_logs', $logs);
    }

    public static function staffCommissions(): array
    {
        if (! session()->has('salon_staff_commissions')) {
            session()->put('salon_staff_commissions', SalonDemoData::staffCommissions());
        }

        return session('salon_staff_commissions', []);
    }

    public static function saveStaffCommissions(array $staff): void
    {
        session()->put('salon_staff_commissions', array_values($staff));
    }

    public static function shiftMinutes(string $timeStr, int $minutes): string
    {
        $timestamp = strtotime($timeStr);
        if ($timestamp === false) {
            return $timeStr;
        }

        return date('g:i A', $timestamp + ($minutes * 60));
    }
}
