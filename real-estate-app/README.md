# CeylonNest — Real Estate Listing Management Website (Laravel 12)

A dynamic, database-driven **Real Estate Listing Management Website** built with the **Laravel PHP Framework** for **EEI3347 — Web Technology (Mini Project 2026)**, Bachelor of Software Engineering, The Open University of Sri Lanka.

---

## Key Functionalities

1. **User Registration (`/register`)**: Full Name, unique Email Address, Password & Confirmation with server-side `RegisterRequest` validation and Laravel Bcrypt hashing (`Hash::make`).
2. **User Login & Rate Limiting (`/login`)**: Credential verification via `Auth::attempt`, session regeneration (`session()->regenerate()`), and brute-force throttling (5 attempts/minute).
3. **Secure Logout (`POST /logout`)**: Session invalidation (`session()->invalidate()`), CSRF token rotation (`session()->regenerateToken()`), and `PreventBackHistory` cache-control headers preventing back-button access after logout.
4. **Create Real Estate Listings (`/properties/create`)**: Authenticated publishing form with Property Title, Property Image upload (`jpg, jpeg, png, webp`), Description, Location/Address, Price (LKR), Contact Number, Listing Date, plus optional category/specs, automatically linked to the logged-in user.
5. **View All Real Estate Listings (`/properties`)**: Protected marketplace displaying advertisements from all registered publishers with publisher attribution, keyword/location search, category & price-range filtering, and sorting.
6. **View My Listings (`/my-listings`)**: Dedicated personal portfolio dashboard displaying exclusively the logged-in user's advertisements and total portfolio metrics.
7. **Update Real Estate Listings (`/properties/{property}/edit`)**: Pre-filled edit form with optional photo replacement, restricted strictly to the listing owner via `PropertyPolicy`.
8. **Delete Real Estate Listings (`DELETE /properties/{property}`)**: Accessible confirmation modal before deletion and strict owner-only policy enforcement (`HTTP 403` for non-owners).

---

## Quick Start (Windows + XAMPP)

1. Start **MySQL / MariaDB** in XAMPP Control Panel (configured on port `3307`, database `re_management_db`).
2. Double-click `..\start-website.bat` or run:
   ```powershell
   C:\xampp\php\php.exe -d extension=gd -d extension=zip artisan serve --host=127.0.0.1 --port=8000
   ```
3. Visit **http://127.0.0.1:8000** in your browser.

### Demo Accounts (Seeded)
All demo accounts use password: `Password@123`
- **Kavindu Perera**: `kavindu@ceylonnest.lk`
- **Nethmi Jayawardena**: `nethmi@ceylonnest.lk`
- **Ashan Fernando**: `ashan@ceylonnest.lk`

### Running Automated Tests
```powershell
C:\xampp\php\php.exe -d extension=gd artisan test
```
