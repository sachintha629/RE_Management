# CeylonNest — Real Estate Listing Management Website (Laravel)

**EEI3347 Web Technology — Mini Project 2026** (The Open University of Sri Lanka)

A dynamic, database-driven real estate listing management platform built with **Laravel 12** and **MySQL / MariaDB**. Registered users can register, log in securely, publish property advertisements with images, browse **All Listings** across all members, and manage (edit/delete) only their own listings via **My Listings** and Laravel Policy authorization.

---

## Repository Contents

- `real-estate-app/` — Complete Laravel 12 application source code
- `re_management_db.sql` — Exported MySQL/MariaDB database schema and seeded sample data
- `PROJECT_REPORT_GUIDE.md` — System architecture, ER diagram, security checklist, and test matrix
- `start-website.bat` — One-click Windows launcher for local XAMPP environment
- `prepare-lms-submission.ps1` — Script to package the LMS Dropbox 1 archive (excluding `vendor` & `node_modules`)

---

## Key Features & Security

- **Authentication & Sessions**: User registration (`Hash::make()` Bcrypt with `BCRYPT_ROUNDS=12`), unique email check, login throttling (5 attempts/min), session regeneration, logout invalidation, and back-history cache prevention (`PreventBackHistory`).
- **Property Listing Management (CRUD)**:
  - **Create Listing** (`/properties/create`): Title, property category, validated image upload (`jpg, jpeg, png, webp` max 5 MB), description, location/address, LKR price, contact number, listing date, and optional specs.
  - **All Listings** (`/properties`): Browse all users' listings with keyword search, property type filter, price range filter, sorting, and publisher attribution.
  - **My Listings** (`/my-listings`): Manage only properties published by the currently logged-in user.
  - **Update & Delete**: Protected by `PropertyPolicy` (`HTTP 403` on unauthorized cross-user access) and an accessible confirmation modal before deletion.
- **Database Design**: One-to-many `users` → `properties` Eloquent relationship with foreign key cascade.

---

## Local Setup Instructions

1. **Database**:
   - Start MySQL/MariaDB (configured on port `3307` in XAMPP or update `DB_PORT` in `.env`).
   - Either import `re_management_db.sql`, or create an empty database `re_management_db` and run migrations + seeders below.

2. **Install Dependencies & Configure**:
   ```bash
   cd real-estate-app
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --seed
   ```

3. **Run the Development Server**:
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.

---

## Seeded Demo Accounts

Password for all demo accounts: `Password@123`

- `kavindu@ceylonnest.lk` — Kavindu Perera
- `nethmi@ceylonnest.lk` — Nethmi Jayawardena
- `ashan@ceylonnest.lk` — Ashan Fernando

---

## Automated Tests

```bash
cd real-estate-app
php artisan test
```
Covers registration, duplicate email rejection, login validation, logout session invalidation, guest route protection, listing creation & mass-assignment protection, All vs. My Listings visibility, and cross-user 403 authorization checks (11 tests, 67 assertions).
