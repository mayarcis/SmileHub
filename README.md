# SmileHub – Dental Clinic Appointment Booking System

A PHP + MySQL dental clinic web application starter with a bilingual (English/Arabic) responsive interface.

## Stack
- HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons
- Vanilla JavaScript (Fetch API)
- PHP 7.4+
- MySQL 8+
- Google Identity Services (Google sign-in UI; server-side ID token verification endpoint)

## Requirements
- XAMPP (Apache + PHP + MySQL) or PHP 7.4+ with MySQL
- PHP extensions: PDO MySQL, cURL, OpenSSL
- Google OAuth Web Client ID for real Google sign-in

## Run locally (one-click install)
1. Extract the `SmileHub` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open `http://localhost/SmileHub/` – the installer (`install.php`) creates the database, tables, sample data and demo accounts. It is localhost-only and locks itself afterwards.
4. Log in with the demo accounts below. A step-by-step Arabic guide is in `README_AR.md`.

| Role | Email | Password |
|---|---|---|
| Admin | admin@smilehub.example | Admin@12345 |
| Doctor | doctor@smilehub.example | Doctor@12345 |
| Patient | patient@smilehub.example | Patient@12345 |

Change these demo passwords before any real use. Database credentials live in `config/config.php` (or `SMILEHUB_DB_*` environment variables).

## Configure Google sign-in
1. Create a Web OAuth client in Google Cloud Console.
2. Add your local origin (for example `http://localhost`) to Authorized JavaScript origins.
3. Copy the Client ID into `config/config.php` as `google_client_id`.
4. The frontend sends the Google credential to `api/auth/google.php`; the PHP endpoint verifies it with Google's tokeninfo endpoint and then creates or signs in the user.
5. For production, use HTTPS and configure the exact production domain in Google Cloud Console.

## Important setup notes
- Demo accounts are created by the installer with hashed passwords; change them before real use.
- Optional: create another admin with the CLI script:
  `php scripts/create_admin.php "Clinic Admin" "admin@example.com" "StrongPassword123!"`
- Change the sample doctor/service details before real use.
- Sample doctor schedule: Sunday-Thursday, 09:00-17:00. Admins edit schedules from the Doctors tab.
- The appointment API performs an availability check and inserts the appointment in a transaction. For a production system with high concurrency, add a dedicated slot-locking strategy and review isolation/locking for your chosen scheduling granularity.
- Email verification and password-reset email delivery require an SMTP provider and are left as integration steps; the reset endpoint is intentionally not exposed as a fake working flow.

## Main folders
- `public/` – public pages and assets
- `api/` – PHP JSON endpoints
- `config/` – configuration and database connection
- `database/` – schema and sample data
- `includes/` – shared layout and helpers
- `scripts/` – secure admin setup utility

## Features
- Patient: register/login, book with live availability, cancel, profile and password change.
- Admin: stats, appointment workflow (pending→confirmed→completed/cancelled), doctor/service/patient management, contact messages.
- Doctor: own schedule, mark appointments completed.
- Full English/Arabic (RTL) UI, including database content (`*_ar` columns).
- Login throttling, CSRF protection, role checks, prepared statements.

## API overview
- `POST api/auth/register.php`
- `POST api/auth/login.php`
- `POST api/auth/google.php`
- `POST api/auth/logout.php`
- `GET api/auth/me.php`
- `GET api/doctors/list.php`
- `GET api/services/list.php`
- `GET api/appointments/availability.php?doctor_id=1&service_id=1&date=2026-11-20`
- `POST api/appointments/create.php`
- `GET api/appointments/mine.php`
- `POST api/appointments/cancel.php`
- `GET api/admin/appointments.php`
- `POST api/admin/update_appointment.php`
- `GET/POST api/admin/doctors.php`, `GET/POST api/admin/services.php`, `GET api/admin/patients.php`, `POST api/admin/patient_status.php`, `GET/POST api/admin/messages.php`, `GET api/admin/summary.php`
- `POST api/doctor/update.php`, `GET api/doctor/appointments.php`
- `POST api/profile/update.php`, `POST api/profile/password.php`, `POST api/contact/send.php`

## Security baseline
- PDO prepared statements
- `password_hash()` / `password_verify()`
- Session cookie HttpOnly, SameSite=Lax, Secure on HTTPS
- CSRF token required for state-changing authenticated requests
- Role checks for admin and doctor endpoints
- Server-side validation for appointment availability
"# SmileHub" 
