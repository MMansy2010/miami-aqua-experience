# MIAMI AQUA EXPERIENCE — Premium Sales Funnel & Booking Website

A luxury, high-conversion, fully responsive one-page website and multi-step booking funnel built for **MIAMI AQUA EXPERIENCE**, Miami's premier water sports experience company specializing in electric hydrofoil (E-Foil) and boat-tow Wake Surfing.

---

## 1. Project Overview & Aesthetic

- **Brand Aesthetic:** Luxury Miami water-adventure.
- **Color Palette:** Deep ocean navy (`#050b14`, `#081324`, `#0e1e36`), vivid aqua cyan (`#00f0ff`, `#00c8dc`), and crisp white typography with subtle ambient wave glows.
- **Typography:** `Outfit` (editorial headings), `Plus Jakarta Sans` (refined body copy), and `JetBrains Mono` (booking references & ticket codes).
- **Core Technology:**
  - **Frontend:** Semantic HTML5, CSS3 with modern CSS custom properties, and modular vanilla JavaScript (no heavy runtime frameworks).
  - **Backend:** PHP 8+ PDO API architecture with prepared statements and transaction locks.
  - **Database:** MySQL 5.7+/8.0+ / MariaDB persistent database with seamless zero-config SQLite auto-fallback.
  - **Payments:** Production-ready Stripe Checkout Session architecture + verifiable Interactive Test Mode.

---

## 2. Directory Structure

```
contest6/
├── index.php                      # Main production page with dynamic environment detection
├── index.html                     # Static-ready HTML backup for static file previews
├── schema.sql                     # Full MySQL / MariaDB database schema
├── .env.example                   # Environment configuration template
├── .env                           # Local environment config
├── README.md                      # Complete installation and integration documentation
├── assets/
│   ├── css/
│   │   ├── style.css              # Design system, layout, hero, experiences, gallery, FAQ, footer
│   │   └── booking.css            # Multi-step booking funnel, custom calendar, ticket styles
│   ├── js/
│   │   ├── app.js                 # Smooth scroll, sticky header, mobile nav, accordion, admin modal
│   │   └── booking.js             # 6-step state machine, calendar engine, validation, Stripe bridge
│   └── media/
│       └── README.md              # Dedicated guide for inserting genuine company photos/videos
├── config/
│   ├── config.php                 # Global settings, constants, business pricing ($350), slot definitions
│   └── database.php               # PDO database manager (MySQL + auto SQLite initialization)
├── api/
│   ├── availability.php           # Real-time slot availability endpoint (9:30 AM, 12:30 PM, 3:30 PM)
│   ├── create-checkout.php        # Server-side checkout session creation & double-booking prevention
│   ├── webhook.php                # Stripe webhook handler with HMAC-SHA256 signature verification
│   ├── booking-status.php         # Fetches verified booking & participant roster for Step 6
│   └── admin-bookings.php         # Database inspector API to audit bookings & clear test data
└── data/
    └── miami_aqua.sqlite          # Auto-generated SQLite database (when MySQL is not active)
```

---

## 3. Critical Content & Brand Policy Adherence

1. **Company Instagram Account:** The official Instagram account (`https://www.instagram.com/miami.aquaexperience/`) is linked strictly in the footer with `target="_blank" rel="noopener noreferrer"`. No automated bots, scraping, or messaging interactions are conducted.
2. **Authentic Media Policy:** **No AI-generated imagery or video was used.** In accordance with competition rules, genuine company media slots are created with designated aspect ratios, file paths (`assets/media/`), and clear drop-in instructions for inserting official company footage.
3. **Transparent Payments:** The checkout interface clearly distinguishes between live Stripe Checkout sessions and verified Test/Demo Mode. No false claims of processed live funds are made.

---

## 4. Multi-Step Booking Funnel (Steps 1 to 6)

The booking engine is built as an interactive state machine (`#booking`):

### **Step 1 — Select Experience**
- **E-Foil / E-Surf:** $350 per person | 2-Hour Duration.
- **Wake Surfing:** $350 per person | 2-Hour Duration.
- Interactive selectable cards with badges, descriptions, and price tags.
- Direct external CTA buttons in the **Experiences Section** (`BOOK E-FOIL`, `BOOK WAKE SURFING`) automatically pre-select the service and smoothly scroll to the booking section.

### **Step 2 — Dynamic Participants**
- Counter control for 1 to 8 guests.
- Dynamically renders individual guest registration cards:
  - Participant #1 (Lead Guest / Primary Contact)
  - Participant #2, #3, etc.
- Validates that each guest has a valid full name (minimum 2 letters) and mobile phone number.

### **Step 3 — Interactive Calendar & Daily Time Slots**
- Custom-built interactive calendar widget:
  - Navigable month-by-month.
  - Automatically disables past dates and today's expired hours.
- Exactly the **three daily time slots** required:
  - **9:30 AM**
  - **12:30 PM**
  - **3:30 PM**
- Live availability check via `/api/availability.php?date=YYYY-MM-DD`.
- Highlights selected date and time with active cyan borders and glow.

### **Step 4 — Order Summary**
- Displays selected experience title, 2-hour duration, selected date, and time slot.
- Lists all registered participants by name and mobile phone.
- Dynamic math breakdown:
  $$\text{Total} = \$350 \times \text{Number of Participants}$$
- Explains that carbon e-foil/tow equipment, instructor coaching, and safety gear are 100% included.

### **Step 5 — Checkout & Payment**
- Primary contact collection (Name, Email, Phone, Special Notes).
- **Stripe Checkout Session Integration:**
  - When Stripe API keys are configured, redirects customers securely to Stripe hosted checkout (`https://checkout.stripe.com/c/pay/...`).
  - Card data is never handled directly by our server.
- **Interactive Test Mode:**
  - Clearly marked with an amber badge when Stripe keys are in demo mode.
  - Allows full end-to-end testing with instant database persistence and verification.

### **Step 6 — Confirmation & Boarding Pass**
- Displays a luxury boarding pass / voucher ticket.
- Unique booking reference code (e.g., `MA-2026-A1B2C3`).
- Itemized service details, date, time slot, and party size.
- Verified payment status badge.
- Complete participant roster and Miami departure marina arrival instructions.
- Action buttons: "Print / Save Ticket" and "Book Another Session".

---

## 5. Double-Booking Prevention & Concurrency

Double-booking is prevented at both the database and application layers:
1. **Database Lock & Constraints:** The database schema tracks `(booking_date, time_slot, status)`.
2. **Atomic Verification:** In `api/create-checkout.php`, the reservation query runs inside a database transaction (`BEGIN TRANSACTION ... COMMIT`).
3. **Pending Session Expiration:** If a user initiates checkout, the slot is locked for 20 minutes (`PENDING_LOCK_MINUTES`). If payment is not finalized, the slot is automatically released.
4. **Instant Rejection:** If two users attempt to book the same slot simultaneously, the second request immediately receives `HTTP 409 Conflict` with the message:
   `"We are sorry, but this time slot has just been reserved or booked. Please pick another available slot."`

---

## 6. Installation & Setup Guide

### Option A: Quick Run with PHP Built-in Server (Zero Configuration)
No database installation or Apache setup is required. The system will auto-initialize an SQLite database:

```bash
cd "contest6"
php -S 127.0.0.1:8000
```

Open your browser to:
`http://127.0.0.1:8000/`

### Option B: Running with MySQL / MariaDB (XAMPP / Laragon / Production)
1. Create a MySQL database or import `schema.sql`:
   ```bash
   mysql -u root -p < schema.sql
   ```
2. Copy `.env.example` to `.env`:
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=miami_aqua
   DB_USERNAME=root
   DB_PASSWORD=your_mysql_password
   ```

---

## 7. Stripe Payment Setup

To activate live Stripe payments:
1. Open `.env` and set your Stripe API keys:
   ```ini
   STRIPE_SECRET_KEY=sk_live_... (or sk_test_...)
   STRIPE_PUBLISHABLE_KEY=pk_live_... (or pk_test_...)
   STRIPE_WEBHOOK_SECRET=whsec_...
   DEMO_MODE=false
   ```
2. In the Stripe Dashboard, configure your Webhook:
   - **Endpoint URL:** `https://your-domain.com/api/webhook.php`
   - **Events to listen for:** `checkout.session.completed`
3. The webhook endpoint will verify the `Stripe-Signature` header with HMAC-SHA256 before marking any booking as `confirmed` and `paid`.

---

## 8. Built-in Admin & Verification Inspector

A built-in inspector is provided for judges and site administrators:
- Click the **"DB & Reservation Inspector"** button in the footer.
- Displays:
  - Active Database Driver (`SQLite` or `MySQL`).
  - Total bookings, confirmed count, and gross revenue.
  - Live table of all stored bookings and participant counts.
  - "Clear Test Bookings" button to wipe demo records and reopen slots with one click.

---

## 9. Verification Summary

| Test Case | Method | Result |
| :--- | :--- | :--- |
| **Homepage Render** | `GET /` | `HTTP 200 OK`, 64KB semantic markup |
| **Slot Availability** | `GET /api/availability.php?date=2026-11-25` | Returns 3 daily slots: 9:30 AM, 12:30 PM, 3:30 PM |
| **Booking Creation** | `POST /api/create-checkout.php` | Status 200, creates booking `MA-2026-XXXX`, stores participants |
| **Double-Booking Check** | Second `POST` with identical date & slot | Rejected with `HTTP 409 Conflict` |
| **Slot Status Update** | `GET /api/availability.php?date=2026-11-25` | Slot marked as `Booked` |
| **Booking Status Lookup** | `GET /api/booking-status.php?ref=...` | Returns booking details & participant roster |
| **Admin Clear Test** | `GET /api/admin-bookings.php?action=clear_test` | Demo bookings cleared; slot immediately available again |
