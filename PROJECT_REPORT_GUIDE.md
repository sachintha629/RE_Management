# EEI3347 Mini Project 2026 — Project & Report Reference Guide
**Website Brand:** CeylonNest Real Estate (`real-estate-app`)  
**Framework:** Laravel 12 (PHP 8.2) &bull; **Database:** MySQL / MariaDB (`re_management_db`)

---

## 1. Quick Start & Running Locally

1. Open **XAMPP Control Panel** and ensure **MySQL** is running (configured on port `3307`).
2. Double-click `start-website.bat` (or run from PowerShell):
   ```powershell
   cd real-estate-app
   C:\xampp\php\php.exe -d extension=gd -d extension=zip artisan serve --host=127.0.0.1 --port=8000
   ```
3. Visit **http://127.0.0.1:8000** in your browser.

### Pre-Seeded Demo Accounts (for Viva-Voce Demonstration)
| Publisher Name | Email Address | Password | Seeded Listings |
| :--- | :--- | :--- | :--- |
| **Kavindu Perera** | `kavindu@ceylonnest.lk` | `Password@123` | Cinnamon Gardens Courtyard Residence, Skyline Harbour View Apartment |
| **Nethmi Jayawardena** | `nethmi@ceylonnest.lk` | `Password@123` | Thalpe Coastal Boutique Pool Villa, Hantana Misty Ridge Land Plot |
| **Ashan Fernando** | `ashan@ceylonnest.lk` | `Password@123` | Pelawatte Modern Family Home, Nawala Flagship Commercial Space |

---

## 2. System Design Diagrams (for Report Section 3)

### 2.1 System Architecture Diagram (MVC Pattern)
```mermaid
flowchart LR
    Browser["Web Browser (Client)"]
    Middleware["Security Middleware (CSRF, Auth, NoCache, Headers)"]
    Controllers["Controllers (AuthController, PropertyController)"]
    Policy["Authorization (PropertyPolicy & FormRequests)"]
    Models["Eloquent ORM Models (User, Property)"]
    Views["Blade Templates (XSS Auto-Escaped UI)"]
    DB[("MySQL / MariaDB (re_management_db)")]
    Storage[("Public File Storage (Property Images)")]

    Browser <-->|"HTTP Requests / HTML"| Middleware
    Middleware --> Controllers
    Controllers --> Policy
    Controllers <--> Models
    Models <--> DB
    Controllers <--> Storage
    Controllers --> Views
    Views --> Browser
```

### 2.2 Entity-Relationship (ER) Diagram
```mermaid
erDiagram
    USERS ||--o{ PROPERTIES : "publishes (1:N)"

    USERS {
        bigint id PK
        varchar name
        varchar email UK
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

### 2.3 Use Case Summary
- **Guest User**: View Welcome Page, Register Account, Log In.
- **Authenticated User**:
  - View **All Real Estate Listings** (published by all registered users, with search & price/category filtering).
  - View **Property Details** & publisher contact information.
  - **Create Real Estate Listing** (upload image, title, description, location, price, contact number, listing date).
  - View **My Listings** (personal portfolio of own advertisements).
  - **Update Own Listing** (enforced by `PropertyPolicy::update`).
  - **Delete Own Listing** with confirmation modal (enforced by `PropertyPolicy::delete`).
  - **Log Out** (terminates session & invalidates CSRF token).

---

## 3. Security Implementation Mapping (Report Sections 4 & 6)

1. **Password Hashing**: `Hash::make()` (Bcrypt, 12 rounds) in `AuthController::register()` and `'password' => 'hashed'` cast in `App\Models\User`. Plain-text passwords are never stored.
2. **Input Validation**: Dedicated Form Requests (`RegisterRequest`, `LoginRequest`, `StorePropertyRequest`, `UpdatePropertyRequest`) validate types, lengths, unique emails, numeric prices, phone patterns, dates, and image MIME types/sizes (`jpg,jpeg,png,webp`, max 5 MB).
3. **Authentication**: `Auth::attempt()`, `Auth::login()`, `Auth::logout()`, and `auth` / `guest` route middleware groups in `routes/web.php`.
4. **Authorization**: `App\Policies\PropertyPolicy` verifies `$user->id === $property->user_id` via `Gate::authorize('update', $property)` and `Gate::authorize('delete', $property)` (returning HTTP `403 Forbidden` on unauthorized attempts), paired with `@can` directives in Blade views.
5. **Session Management**: Database-backed sessions (`SESSION_DRIVER=database`), `$request->session()->regenerate()` on login (prevents session fixation), `$request->session()->invalidate()` + `regenerateToken()` on logout, and `PreventBackHistory` (`Cache-Control: no-store`) middleware.
6. **CSRF Protection**: `@csrf` tokens embedded in every `POST`, `PUT`, and `DELETE` form, verified by Laravel's `ValidateCsrfToken` middleware.
7. **SQL Injection Prevention**: 100% Eloquent ORM relationships and parameterized query bindings, including wildcard-escaped `LIKE` queries in `Property::scopeFilter()`.
8. **Mass Assignment Protection**: Explicit `$fillable` whitelist on `User` and `Property` (`user_id` is excluded from `$fillable` and bound strictly via `$request->user()->properties()->create(...)`).
9. **XSS Prevention**: All user-supplied values rendered via Blade's escaped `{{ ... }}` syntax plus HTTP security headers in `SecurityHeaders` middleware.
10. **Sensitive Information Protection**: `$hidden = ['password', 'remember_token']` on `User`, `.env` excluded in `.gitignore`, and login brute-force throttling (`RateLimiter`, 5 attempts/minute).
11. **Error Handling**: Custom user-friendly `403` and `404` Blade views (`resources/views/errors/403.blade.php`, `404.blade.php`) and inline field validation messages.
12. **Access Control**: Route-level middleware + Policy-level ownership checks + FormRequest `authorize()` checks.

---

## 4. Test Cases Verified (Report Section 5)

Run automated verification anytime with:
```powershell
cd real-estate-app
C:\xampp\php\php.exe -d extension=gd vendor/bin/phpunit
```

| # | Test Scenario | Input Summary | Expected Result | Status |
| :- | :--- | :--- | :--- | :--- |
| 1 | Register a new user | Valid name, unique email, matching 8+ char password | Account created with Bcrypt hash; redirected to All Listings | PASS |
| 2 | Register with existing email | Email already present in `users` table | Registration rejected; uniqueness error shown on email field | PASS |
| 3 | Login with valid & invalid credentials | Valid email+password vs wrong password | Valid logs in & regenerates session; invalid shows error message | PASS |
| 4 | Create a property listing | Title, JPG image, description, address, price, phone, date | Saved with `user_id = auth()->id()`, image stored on disk | PASS |
| 5 | Update & delete own listing | Owner submits `PUT` update, then `DELETE` after confirmation | Listing updated in DB; then deleted cleanly on confirmation | PASS |
| 6 | Update or delete another user's listing | User B sends `GET /edit`, `PUT`, or `DELETE` on User A's listing | Blocked with **HTTP 403 Forbidden**; database unchanged | PASS |
| 7 | Access protected pages while logged out | Guest visits `/properties`, `/my-listings`, `/properties/create` | Redirected immediately to `/login` page | PASS |

---

## 5. Preparing LMS Dropbox 1 ZIP Submission

Run the included packaging script with your Student Registration Number:
```powershell
powershell -ExecutionPolicy Bypass -File .\prepare-lms-submission.ps1 -RegistrationNumber "YOUR_STUDENT_REG_NO"
```
This automatically generates `YOUR_STUDENT_REG_NO.zip` containing:
- `real-estate-app/` (complete Laravel project **excluding** `vendor` and `node_modules`)
- `re_management_db.sql` (fresh UTF-8 `.sql` database export)
