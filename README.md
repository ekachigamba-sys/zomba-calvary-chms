# Zomba Calvary Family Church — Church Management Information System

A Laravel 12 Church Management Information System (ChMS) for **Zomba Calvary Family Church (ZCFC)**. It combines a public church website, a member self-service portal, a staff admin panel (Filament), a children's check-in kiosk and reporting/statement generation in one application.

Theme: deep navy blue (`#0B1F3A`) primary with gold (`#C9A227`) and white accents. Currency: **MWK**. Timezone: **Africa/Blantyre**.

---

## Feature overview

| Area | What is included |
| --- | --- |
| People | Households, member profiles, membership status (visitor, attendee, member, inactive), first-time visitor tracking, giving history, children per family |
| Member portal | Self-service profile and password, giving history, online giving (simulated gateway), annual giving statements, event RSVP, volunteer schedule accept/decline, communication list subscriptions, child records |
| Giving | Funds, donations (cash, cheque, bank transfer, online, mobile money), pledges with frequencies, annual tax/giving statements (PDF, email one or email all) |
| Communication | Communication lists with public/private visibility, email & SMS campaigns (draft, scheduled, sent), per-recipient message log, automated scheduled sending, automated first-time-visitor welcome |
| Events & facilities | Public calendar, events with categories/fees/capacity, RSVPs with payment, room bookings with conflict detection |
| Volunteers | Ministries and teams, volunteer shifts with slots, assignments, accept/decline in portal, reminder sending, hours logging |
| Children | Child profiles with allergies and medical notes, Sunday check-in/check-out, printable name badge + pickup security code, check-in roster |
| Reports | Giving, membership, volunteer and check-in summaries with CSV exports, financial reporting and statement generation |
| Access roles | Admin, Staff, Ministry Leader, Member/Attendee, Volunteer, Parent |

---

## Requirements

- PHP **8.2+** with `pdo_mysql`, `gd`, `intl`, `mbstring`, `openssl`, `zip` (XAMPP: enable `gd` and `intl` in `C:\xampp\php\php.ini`)
- MySQL / MariaDB (XAMPP MariaDB works)
- Composer 2
- No Node/npm build step is required — the public site and portal use hand-written Blade + plain CSS.

## Installation (XAMPP, Windows)

The project lives at `C:\xampp\htdocs\zomba-calvary-chms`.

1. Start **Apache** and **MySQL** from the XAMPP control panel.
2. Create the database (phpMyAdmin or CLI):

   ```sql
   CREATE DATABASE zomba_chms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Check `.env` (already configured for local XAMPP):

   ```
   APP_NAME="Zomba Calvary Family Church"
   APP_URL=http://localhost/zomba-calvary-chms/public
   APP_TIMEZONE=Africa/Blantyre

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=zomba_chms
   DB_USERNAME=root
   DB_PASSWORD=

   MAIL_MAILER=log
   ```

4. Install PHP dependencies (already installed in this copy):

   ```bash
   composer install
   ```

5. Generate the app key if needed and build the database with demo data:

   ```bash
   php artisan key:generate
   php artisan migrate:fresh --seed
   ```

6. Open **http://localhost/zomba-calvary-chms/public/**.

### Serving with the built-in PHP server (alternative)

```bash
php artisan serve
```

Then open `http://127.0.0.1:8000`. For this option set `APP_URL=http://127.0.0.1:8000` in `.env`. Filament assets/routes work on either URL; if styles look wrong after switching URLs, run `php artisan filament:assets` and clear caches:

```bash
php artisan optimize:clear
php artisan filament:assets
```

---

## Demo accounts

All demo passwords are `password`.

| Role | Email | Where to sign in |
| --- | --- | --- |
| Administrator / Senior Pastor | `admin@zcfc.org` | `/admin` (Filament) or `/login` → redirected to admin |
| Church staff | `staff@zcfc.org` | `/admin`, `/kiosk`, reports |
| Ministry leader | `leader@zcfc.org` | `/login` → member portal + Filament |
| Member | `grace.banda@example.com` | `/login` → member portal |
| Volunteer | `gift.nkhoma@example.com` | `/login` → member portal |
| Parent | `parent@zcfc.org` | `/login` → member portal + children |

> Portal accounts are linked to member profiles. Staff can create a member in the admin panel and the system creates/resets a linked portal login, showing a temporary password in a notification.

## Key URLs

| URL | Purpose |
| --- | --- |
| `/` | Public home page, service times, plan-a-visit form |
| `/calendar` | Public church calendar |
| `/login` | Portal / staff sign-in |
| `/portal` | Member dashboard (profile, giving, events, schedule, lists, children) |
| `/admin` | Filament admin panel (people, giving, communication, events, rooms, volunteers, children, users, reports) |
| `/admin/reports` | Reports dashboard with CSV exports and statement tools |
| `/admin/reports/financial` | Financial report: income by fund/method, monthly trend, top donors, pledge tracking and exports |
| `/kiosk` | Children's check-in kiosk (staff only) |
| `/kiosk/check-ins/{id}/badge` | Printable child badge with pickup code |

---

## Reports and giving statements

- **`/admin/reports`** - filter by date range and fund; view giving totals by fund/method, membership breakdown, volunteer hours, and check-in counts. Export buttons produce CSV files (`members`, `giving`, `volunteers`, `check-ins`) via `ReportController`.
- **`/admin/reports/financial`** - financial report with total income, same-period-last-year comparison, average/largest gift, unique and anonymous donors, income by fund and method, monthly trend, top donors, and pledge commitment vs fulfilment. Exports: `financial-summary`, `fund-summary` and `pledges` CSV, plus a print view. All figures are derived from completed donations and active pledges (no expense ledger is included).
- **Annual statements** — on the reports page, download a PDF statement per member per year (`admin/statements/{member}/{year}`), email a single statement, or email all statements for a year. Members can download their own statement from the portal (`/portal/statements/{year}`).
- PDFs are rendered with `barryvdh/laravel-dompdf` from `resources/views/statements/pdf.blade.php` and use church identity/tax details from `config/church.php`.

## Simulated integrations

Everything external is simulated so the demo runs offline:

- **Payment gateway** — `App\Services\PaymentGateway::charge()` always succeeds and returns a `PAY-…` reference. Replace the method body with a real gateway (Stripe, PayChangu, Airtel Money, TNM Mpamba, etc.) while keeping the same return contract. Used for portal giving and event RSVP fees.
- **SMS gateway** — `App\Services\SmsGateway` logs messages instead of sending. Swap in a provider client behind the same method.
- **Email** — `MAIL_MAILER=log`; emails are written to `storage/logs/laravel.log`. Message delivery is also recorded in the `message_logs` table and visible under a campaign in the admin panel.
- **Automated workflows**
  - Creating a first-time visitor (public plan-a-visit form or admin) triggers `MemberObserver` → welcome message.
  - Volunteer reminders: `php artisan chms:send-volunteer-reminders` notifies assignments for shifts in the next 24 hours and stamps `reminder_sent_at`.
  - Scheduled campaigns: `php artisan chms:send-scheduled-campaigns` sends any campaign whose `scheduled_at` has passed.

### Running the scheduler

The two commands are registered in `routes/console.php` (hourly reminders, every-minute campaigns). Run the scheduler while the demo is active:

```bash
php artisan schedule:work
```

On a server, add the usual cron entry: `* * * * * php /path/to/artisan schedule:run`.

---

## Roles and access

- **Admin / Staff** — full Filament admin panel, reports, statements and kiosk. Admin, staff and ministry-leader accounts pass the `staff` middleware alias (`EnsureStaff` → `User::canAccessAdminPanel()`), which guards `/admin/reports`, statement routes and `/kiosk`.
- **Member / Attendee / Volunteer / Parent** — member portal only. Portal controllers resolve the signed-in user's linked `Member` profile; users without a profile see a "contact the office" page.
- Filament panel access is limited to active users with a staff-type role (`canAccessPanel`).

## Project structure highlights

```
app/
  Console/Commands/        SendVolunteerReminders, SendScheduledCampaigns
  Filament/Resources/      Admin CRUD for every domain (hand-written)
  Filament/Pages/Reports   Reports dashboard
  Filament/Pages/FinancialReport  Financial reporting
  Filament/Widgets/        ChurchStats, GivingChart, FundPerformance,
                           LatestDonations, UpcomingEvents
  Http/Controllers/        Public, Portal/*, Kiosk, Statement, Report, Auth
  Http/Middleware/         EnsureStaff ('staff' alias)
  Models/                  Household, Member, Fund, Donation, Pledge, Campaign,
                           MessageLog, Room, Event, EventRsvp, RoomBooking,
                           Ministry, VolunteerShift, ShiftAssignment, Child, CheckIn
  Observers/MemberObserver First-time visitor welcome automation
  Services/                PaymentGateway, SmsGateway, CampaignSender,
                           AutomationService, VolunteerNotifier
config/church.php          Church identity, currency, tax and statement footer
public/css/chms.css        Navy/gold/white public + portal styling
resources/views/           public, portal, kiosk, statements/pdf, filament/pages
routes/web.php             Public, auth, portal, admin reporting, kiosk routes
routes/console.php         Scheduled commands
database/seeders/          Full Zomba Calvary demo dataset
```

## Resetting the demo

```bash
php artisan migrate:fresh --seed
```

This rebuilds all tables and reseeds households, 14 members, 8 months of giving (196 donations), pledges, communication lists/campaigns, rooms/events/RSVPs/bookings, ministries/shifts/assignments and children/check-ins. The seeder is idempotent (`updateOrCreate`) except for generated donations, so a fresh migration is the cleanest reset.

## Tests / checks

```bash
php artisan route:list
php artisan about
```

A quick manual smoke test: sign in as `grace.banda@example.com` and try online giving, event RSVP, accepting a shift, updating communication lists, adding a child and downloading the annual statement; then sign in as `admin@zcfc.org` and open `/admin/reports`, export a CSV and download a statement PDF. Open `/kiosk` as staff to check a child in and print a badge.

## Troubleshooting

- **Composer exits non-zero but packages install** — an audit/script quirk in this environment; verify with `php artisan --version`.
- **Blank/ugly admin panel** — run `php artisan filament:assets` and `php artisan optimize:clear`, then hard-refresh the browser.
- **`gd`/`intl` missing** — enable `extension=gd` and `extension=intl` in `php.ini` and restart Apache/PHP.
- **Scheduled messages not sending** — start `php artisan schedule:work` or set up cron; also confirm `scheduled_at` is in the past.
- **Photos/PDF errors** — dompdf requires `gd`; both are enabled in the provided setup.
