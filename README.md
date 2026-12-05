# CeylonNest — Real Estate Listing Management Website (Laravel)

**EEI3347 Web Technology — Mini Project 2026** (The Open University of Sri Lanka)

A clean, beginner-friendly, database-driven real estate listing management platform built with **Laravel 12** and **MySQL / MariaDB**. Registered users can sign up, log in securely, publish property advertisements with images, browse **All Listings** across all members, and manage (edit/delete) only their own listings from **My Listings**.

---

## Repository Contents

- `real-estate-app/` — Complete Laravel 12 MVC source code
- `re_management_db.sql` — Exported MySQL/MariaDB database schema and seeded sample data
- `PROJECT_REPORT_GUIDE.md` — System architecture, ER diagram, security checklist, and test matrix
- `start-website.bat` — One-click Windows launcher for local XAMPP environment
- `prepare-lms-submission.ps1` — Script to package the LMS Dropbox 1 archive (excluding `vendor` & `node_modules`)

---

## Key Features & Beginner-Friendly Architecture

- **Standard Laravel MVC Structure**:
  - `routes/web.php`: Uses built-in `guest` and `auth` middleware groups plus `Route::resource('properties', PropertyController::class)`.
  - `app/Http/Controllers/AuthController.php`: Handles registration, login, and logout using `$request->validate()`, `Hash::make()`, `Auth::attempt()`, and `$request->session()->invalidate()`.
  - `app/Http/Controllers/PropertyController.php`: Handles CRUD (`index`, `myListings`, `create`, `store`, `show`, `edit`, `update`, `destroy`) with `$request->validate()` and simple owner verification (`abort(403)` if `$property->user_id !== auth()->id()`).
  - `app/Models/User.php` & `app/Models/Property.php`: Clean One-to-Many Eloquent relationship (`hasMany` / `belongsTo`) with `$fillable` mass-assignment protection.
  - `resources/views/`: Clean Blade templates with `{{ ... }}` XSS auto-escaping and `@csrf` tokens.

---

## Local Setup Instructions

1. **Database**:
   - Start MySQL/MariaDB (configured on port `3307` in XAMPP, or update `DB_PORT` in `.env`).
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
