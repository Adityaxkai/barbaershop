# Salon Queue, Barber Continuity, Style Lookbook & Digital Register Portal

> **Execution Strategy:** Step-by-step build combining the full **11-Screen Salon Blueprint** (Customer, Reception, Staff, Owner/Malik, Unified Login) with **Barber Continuity, Style Lookbook, `+10m Delay Ripple`, and Immutable Digital Register**.  
> **Current Status:** **Step 1 Complete (Customer UI)** → Next: **Step 2 (Unified Login, MySQL Schema & Scheduling Engine)**.

---

## 1. Visual Design Direction
- **Aesthetic:** Warm editorial salon UI (`#FAF8F4` alabaster canvas, `#181613` espresso typography, `#C6A366` champagne gold accents, `#446450` sage live status).
- **Layout:** Mobile-first responsive web app / installable PWA.
- **Locale / Currency:** INR (`₹`), timezone `Asia/Kolkata`, with optional **English + Hindi/Hinglish** switcher planned for Step 4.

---

## 2. Complete 11-Screen Role Map

| Role | Screens | Core Capabilities |
| :--- | :--- | :--- |
| **Customer (3)** | 1. Slot Booking (`/` & `/book`)<br>2. Live Queue (`/queue`)<br>3. Lookbook & Reminder (`/account`) | Service menu + Barber continuity + **full/booked slots shown disabled**, 1-tap **"Repeat My Last Cut"** with quick slot suggestions, Live Queue (`people ahead`, **active chairs**, **"1 left WhatsApp alert"**), Style Lookbook + privacy consent + receipts. |
| **Reception (3)** | 4. Today's Bookings (`Aaj ki Bookings`)<br>5. Walk-In Entry<br>6. Checkout Billing | Total customers (`Booking` vs `Walk-in`), live stylist Busy/Free chips, phone auto-detect returning customer (`last cut` + fastest free stylist), **Dynamic UPI QR code** for exact bill amount + WhatsApp receipt. |
| **Staff / Barber (2)** | 7. Today's Customers<br>8. Customer History | Chair timeline with `ABHI` (current client) pinned on top + last-cut photo & guard notes, `+10 Min Delay` ripple button, `Complete Cut` photo/payment modal, today's earnings count, visit frequency (`every ~30 days`), **hair color formula** + guards. |
| **Owner / Malik (2)** | 9. Daily Earnings (`Roz ki Kamai`)<br>10. Staff Commission & Audit | Live Digital Register, Cash vs UPI split, Booking vs Walk-in split, service-wise revenue bars, **7-day weekly bar chart**, Today/Week/Month commission sheets, **"Send Hisaab to Staff on WhatsApp"**, **Staff Attendance**, and Owner PIN void/refund overrides. |
| **Login (1)** | 11. Unified OTP Login | Single Mobile + 4-digit OTP screen routing cleanly by role (`customer`, `receptionist`, `barber`, `owner`). |

---

## 3. Step-by-Step Build Roadmap

### Step 1: Customer-Side UI *(Completed)*
- `/` — Editorial Landing, Magazine Service Menu, Real Barber Portraits, 1-Tap Repeat Card.
- `/book` — 2-Step Guided Booking, Barber Continuity + Fallback, **booked/full slots shown disabled**, Afternoon/Evening time pills, Phone + OTP confirmation.
- `/queue` — Honest Live Studio Wait vs. Active Ticket (`people ahead`, **"1 left WhatsApp alert"**), **Currently Running on Chairs** cards, Walk-In Check-In.
- `/account` — 3-Angle Studio Lookbook, Saved Clipper Specs Card, Privacy Consent Toggle, Reschedule/Cancel, Expandable Digital Receipts.

### Step 2: Unified Login, MySQL Schema & Scheduling Engine *(Next)*
- **Stack:** PHP 8.5 / Laravel 13+ + MySQL 8.0+ + Laravel Reverb (WebSockets).
- **Schema & Audit Additions:**
  - Core: `salons` (with `off_peak` windows & `commission_basis`), `users` (`UNIQUE(salon_id, phone)`), `barber_profiles`, `staff_attendance`.
  - Services & Schedules: `services` (`buffer_mins` override + **`rebook_reminder_days`** per service), `barber_schedules`, `barber_leaves`.
  - Bookings & Queue: `bookings` (`idempotency_key`, `arrived_at`, `grace_expires_at`), `booking_services`.
  - Lookbook: `customer_style_logs` (**`color_formula`**, `guard_notes`, `hair_type_tags`), `customer_style_photos` (private signed routes respecting `photo_consent`).
  - Packages & Loyalty: **`customer_packages`**, **`package_redemptions`**, loyalty points ledger.
  - Digital Register & Audit: `register_transactions` (`pending` status, `idempotency_key`), `register_payment_splits`, `register_transaction_items` (`commission_rate_snapshot`), `register_audit_logs`, `daily_serial_counters`, `daily_closings`.
  - Auth & Messaging: `otp_verifications` (rate-limited), `notification_logs` (idempotent delivery tracking).
- **Concurrency-Safe `SchedulingEngine`:**
  - Locks `barber_profiles` via `lockForUpdate()` inside `DB::transaction()` to prevent double-bookings across online + walk-in timelines.
  - Supports `+10 Min Delay` downstream ripple calculation & break/closing collision detection.
- **Unified Login (`/login`):** Mobile + OTP auth with role-based middleware.

### Step 3: Reception & Staff Consoles + Auto-Register Checkout
- **Reception Screens:** Today's Bookings (`Booking` vs `Walk-in` + Busy/Free barbers), Walk-In Entry (auto-detect returning client by phone + fastest free chair), Checkout Billing with **Dynamic UPI QR Code** + WhatsApp receipt.
- **Staff / Barber Screens:** Today's Customers (`ABHI` current client + lookbook photo/guard notes + daily work total), Customer History (visit frequency, color formula, guards, photos).
- **Unified 1-Screen `"Complete Cut"` Modal:** Split-barber attribution, client-side WebP compression (~300 KB) + **IndexedDB offline upload queue**, payment settlement -> atomic `#001` daily register entry.

### Step 4: Owner Live Register, Analytics, PIN Audits & Automation
- **Owner Screens:** Daily Earnings (`Cash` vs `UPI`, service bars, **7-day weekly bar chart**), Live Digital Register stream, Staff Commission (`Today/Week/Month` + **Send Hisaab on WhatsApp** + Attendance), Owner PIN void/refund overrides with commission reversal, and `daily_closings` reconciliation.
- **Automated WhatsApp/SMS & Reminders:** Booking confirmation, **1-person-left queue alert**, debounced `+10m` delay alerts, T-2h / T-30m reminders, **per-service rebook nudges (e.g. 30-day haircut / 14-day beard)** + Birthday/Festival offers, and **Hindi + English** localization toggle.
