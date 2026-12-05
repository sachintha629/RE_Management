# EEI3347 — Mini Project 2026: CeylonNest Real Estate Listing Management Website

## 1. Introduction
**CeylonNest Real Estate** is a dynamic, relational-database-driven Real Estate Listing Management Website built on **Laravel 12** and **MySQL / MariaDB**.

- **Purpose**: Provide a secure online marketplace where Sri Lankan property owners, buyers, and investors can publish and browse residential, commercial, and land advertisements.
- **Main Objectives**:
  1. Enable user registration with unique email validation and Bcrypt password hashing (`Hash::make()`).
  2. Provide session-based login and clean session invalidation upon logout.
  3. Allow logged-in users to view **All Listings** published across all users while restricting **My Listings**, **Edit**, and **Delete** operations strictly to the original publisher.

---

## 2. System Requirements & Environment
- **Backend Framework**: PHP 8.2+ & Laravel 12 (`laravel/framework ^12.0`)
- **Database**: MySQL 8.0 / MariaDB 10.4 (`re_management_db` via XAMPP on port `3307`)
- **Frontend**: Laravel Blade templates, responsive CSS (`public/css/ceylonnest.css`), vanilla JavaScript (`public/js/ceylonnest.js`)
- **Testing**: PHPUnit 11 (`tests/Feature/RealEstateManagementTest.php` — 11 tests, 67 assertions)

---

## 3. System Design

### 3.1 System Architecture (Standard Laravel MVC)
```mermaid
flowchart LR
    Browser["Web Browser"] -->|HTTP Request + CSRF Token| Middleware["Built-in Laravel Middleware\n(web, auth, guest)"]
    Middleware --> Router["routes/web.php\n(Route::resource)"]
    Router --> Controller["Controllers\n(AuthController, PropertyController)\n+ $request->validate() + Owner Check"]
    Controller --> Models["Eloquent Models\n(User, Property)"]
    Models --> DB[("MySQL / MariaDB\nre_management_db")]
    Controller --> Blade["Blade Views\n(XSS Auto-Escaped HTML)"]
    Blade --> Browser
```

### 3.2 Entity-Relationship (ER) Diagram
```mermaid
erDiagram
    USERS ||--o{ PROPERTIES : "publishes (1:N)"
    USERS {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at
        varchar password
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }
    PROPERTIES {
        bigint id PK
        bigint user_id FK
        varchar title
        varchar property_type
        varchar property_image
        text description
        varchar location
        decimal price
        varchar contact_number
        date listing_date
        tinyint bedrooms
        tinyint bathrooms
        int area_sqft
        timestamp created_at
        timestamp updated_at
    }
```

### 3.3 Use Case Overview
- **Guest (Not Logged In)**:
  - View Welcome Page (`/`)
  - Register Account (`/register`)
  - Log In (`/login`)
  - *Blocked from `/properties`, `/my-listings`, `/properties/create`, etc. (Redirected to `/login` by `auth` middleware)*
- **Authenticated User (Logged In)**:
  - View All Real Estate Listings (`/properties`) — displays publisher's name on each card
  - View Single Property Details (`/properties/{property}`)
  - Create Real Estate Listing with Image Upload (`/properties/create`)
  - View My Listings (`/my-listings`) — shows only the logged-in user's listings
  - Edit Own Listing (`/properties/{property}/edit`) — *HTTP 403 Forbidden if owned by another user*
  - Delete Own Listing (`DELETE /properties/{property}` with confirmation popup) — *HTTP 403 Forbidden if owned by another user*
  - Log Out (`POST /logout`)

---

## 4. Security Measures Implemented (Section 4 Checklist)
| # | Security Practice | Implementation in CeylonNest |
|---|---|---|
| 1 | **Password Hashing** | `Hash::make()` in `AuthController::register()` + `'password' => 'hashed'` cast on `User` model (`BCRYPT_ROUNDS=12`). |
| 2 | **Input Validation** | `$request->validate(...)` directly in `AuthController` and `PropertyController` (validating unique email, password confirmation, image MIME types `jpg,jpeg,png,webp` up to 5 MB, numeric price, regex contact number, and dates). |
| 3 | **Authentication** | `Auth::attempt()`, `Auth::login()`, `Auth::logout()`, and Laravel's built-in `auth` and `guest` route middleware groups. |
| 4 | **Authorization** | Owner check `authorizeOwner()` in `PropertyController` (`if ((int) $property->user_id !== (int) auth()->id()) abort(403)`) plus `@if ($isOwner)` in Blade views. |
| 5 | **Session Management** | Database session driver, `$request->session()->regenerate()` on login (prevents session fixation), and `invalidate()` + `regenerateToken()` on logout. |
| 6 | **CSRF Protection** | `@csrf` token in every `POST`, `PUT`, and `DELETE` form verified automatically by Laravel's web middleware. |
| 7 | **SQL Injection Prevention** | Eloquent ORM parameterized queries for all reads, searches, inserts, updates, and deletes. |
| 8 | **Mass Assignment Protection** | Explicit `$fillable` array on `User` and `Property` (`user_id` excluded from `$fillable` and assigned strictly via `$request->user()->properties()->create(...)`). |
| 9 | **XSS Prevention** | Blade `{{ ... }}` auto-escaping across all user-entered text. |
| 10 | **Sensitive Info Protection** | `$hidden = ['password', 'remember_token']` on `User` model; `.env` excluded in `.gitignore`. |
| 11 | **Error Handling** | Custom `resources/views/errors/403.blade.php` and `404.blade.php` pages + inline `@error` messages. |
| 12 | **Access Control** | Every property management route is wrapped inside `Route::middleware('auth')` and ownership-checked on `edit`, `update`, and `destroy`. |

---

## 5. Test Cases Matrix (Verified via `php artisan test`)
| ID | Scenario | Input / Action | Expected Result | Status |
|---|---|---|---|---|
| TC-01 | Register new user | Valid Name, unique Email, 8+ char Password + Confirmation | Account created with Bcrypt hash; redirected to `/properties` | PASS |
| TC-02 | Duplicate email registration | Existing `kavindu@ceylonnest.lk` | Rejected with error *"An account with this email address is already registered."* | PASS |
| TC-03 | Valid & invalid login | Wrong password then valid password | Wrong password shows error; valid password logs user in | PASS |
| TC-04 | Create property listing | Valid title, photo `.jpg`, description, address, price, phone, date | Saved under logged-in `user_id`; photo stored in `storage/app/public/properties` | PASS |
| TC-05 | View All vs. My Listings | Sign in as Kavindu (`2` own listings out of `6` total) | `/properties` displays all `6` listings with publisher names; `/my-listings` displays only Kavindu's `2` listings | PASS |
| TC-06 | Update & delete own listing | Edit price/title on own listing; confirm Delete modal | Listing updated in DB; Delete removes DB row after confirmation | PASS |
| TC-07 | Unauthorized edit/delete of another user's listing | User B sends `GET /properties/1/edit`, `PUT /properties/1`, or `DELETE /properties/1` | Blocked with **HTTP 403 Forbidden**; database record untouched | PASS |
| TC-08 | Unauthenticated access to protected pages | Guest visits `/properties`, `/my-listings`, `/properties/create` | Redirected immediately to `/login` | PASS |

---

## 6. Quick Start & LMS Submission Packaging
### Running Locally
Double-click `start-website.bat` (or run from PowerShell):
```powershell
cd real-estate-app
C:\xampp\php\php.exe -d extension=gd -d extension=zip artisan serve
```
Open **http://127.0.0.1:8000**.

**Demo Accounts** (Password for all three: `Password@123`):
- `kavindu@ceylonnest.lk` (2 listings)
- `nethmi@ceylonnest.lk` (2 listings)
- `ashan@ceylonnest.lk` (2 listings)

### Packaging Dropbox 1 ZIP (Excludes `vendor` & `node_modules` + Includes `.sql`)
Run from PowerShell in `RE_Management`:
```powershell
.\prepare-lms-submission.ps1 -RegistrationNumber "YOUR_STUDENT_REG_NO"
```
This exports the latest `re_management_db.sql` and creates `YOUR_STUDENT_REG_NO.zip` ready for LMS Dropbox 1.
