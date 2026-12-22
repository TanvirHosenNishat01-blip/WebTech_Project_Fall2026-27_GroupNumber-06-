# LifeFlow: Blood Link & Emergency Network

A clean MVC web application built for **CSC 3215: Web Technologies** (American International University-Bangladesh) that connects **Patients**, **Blood Banks**, and **Administrators** for real-time blood inventory tracking, request verification, and emergency blood fulfillment.

---

## Project Highlights

- **3 Connected User Roles:** Patient, Blood Bank, and Admin (each with dedicated CSS, JS, Controllers, Registration, Login, and 5 portal pages).
- **End-to-End 3-Role Database Workflow:**
  1. **Blood Bank** adds/updates blood unit inventory and publishes emergency shortage broadcasts.
  2. **Patient** searches available stock via **AJAX + JSON**, submits blood requests (`Pending`), and can update or delete pending requests.
  3. **Admin** audits requests via **AJAX + JSON** (`Verify` / `Reject` / `Delete`), manages users (`Suspend` / `Activate` / `Delete`), monitors blood bank stock, and moderates emergency broadcasts.
  4. **Blood Bank** fulfills Admin-verified requests via **AJAX + JSON** — request status changes to `Fulfilled` and stock units deduct automatically.
- **Course Topics Covered:** Semantic HTML Forms & DOM, External CSS, ES6 JavaScript Form Validation & DOM Manipulation, PHP MVC Architecture, Server-Side PHP Validation, PHP Sessions & Cookies (`Remember Me`), MySQLi OOP CRUD with Foreign Keys, AJAX & JSON, and Core Web Security (`password_hash`/`password_verify`, Prepared Statements, `htmlspecialchars`, `session_regenerate_id`).

---

## Project Screenshots

### 1. Interactive Homepage (`index.html`)
Live MySQL statistics strip, role-wise login cards, interactive 4-step workflow explorer, and live blood group availability preview.

![Interactive Homepage](screenshots/01_homepage.png)

### 2. Common & Role-Wise Login (`View/Pages/Login.php`)
Supports both Common Login (any role) and dedicated role-themed Login pages with `Remember Me` cookie and client + server validation.

![Common Login Page](screenshots/02_login.png)

### 3. Patient Portal — Dashboard (`View/Pages/Patient/Dashboard.php`)
Displays request summary counters, active emergency broadcasts from Blood Banks, and quick portal navigation.

![Patient Dashboard](screenshots/03_patient_dashboard.png)

### 4. Patient Portal — Live AJAX Blood Stock Search (`View/Pages/Patient/SearchStock.php`)
Filters blood inventory across registered Blood Banks in real time using AJAX + JSON without reloading the page.

![Patient Search Stock](screenshots/04_patient_search_stock.png)

### 5. Blood Bank Portal — Dashboard (`View/Pages/BloodBank/Dashboard.php`)
Teal-themed portal for managing blood unit stock (Add/Update/Delete), fulfilling verified requisitions, and posting emergency broadcasts.

![Blood Bank Dashboard](screenshots/05_bloodbank_dashboard.png)

### 6. Admin Portal — Dashboard (`View/Pages/Admin/Dashboard.php`)
Navy-themed administration hub displaying live counts across Patients, Blood Banks, Requests, and Broadcasts.

![Admin Dashboard](screenshots/06_admin_dashboard.png)

### 7. Admin Portal — Verify Patient Requests (`View/Pages/Admin/VerifyRequests.php`)
Live AJAX + JSON search, status filtering, and one-click `Verify`, `Reject`, or `Delete` actions.

![Admin Verify Requests](screenshots/07_admin_verify_requests.png)

---

## MVC Folder Structure

```text
lifeflow-app/
├── index.html                           # Entry homepage connecting all 3 roles
├── README.md                            # Project documentation & screenshots
├── screenshots/                         # Project screenshots for README
├── Model/
│   ├── db.php                           # Shared OOP Database class (MySQLi prepared statements)
│   └── database.sql                     # MySQL schema (4 tables + 12 seeded users)
├── Controller/
│   ├── HomeController.php               # JSON endpoint for homepage live stats & stock
│   ├── LoginController.php              # Common login for all 3 roles
│   ├── Patient/                         # PatientRegistration, PatientLogin, PatientController
│   ├── BloodBank/                       # BloodBankRegistration, BloodBankLogin, BloodBankController
│   └── Admin/                           # AdminRegistration, AdminLogin, AdminController
└── View/
    ├── Design/
    │   ├── Home.css
    │   ├── Patient/Patient.css          # Crimson theme
    │   ├── BloodBank/BloodBank.css      # Teal theme
    │   └── Admin/Admin.css              # Navy theme
    ├── JS/
    │   ├── Home.js
    │   ├── Patient/Patient.js           # Patient JS validation & AJAX
    │   ├── BloodBank/BloodBank.js       # Blood Bank JS validation & AJAX
    │   └── Admin/Admin.js               # Admin JS validation & AJAX
    └── Pages/
        ├── Login.php                    # Common login page
        ├── Logout.php                   # Session destroy & logout
        ├── Patient/                     # Registration, Login + 5 portal pages
        ├── BloodBank/                   # Registration, Login + 5 portal pages
        └── Admin/                       # Registration, Login + 5 portal pages
```

---

## Database Schema (`lifeflow_app_db`)

| Table | Purpose | Relationships |
|---|---|---|
| `users` | Stores `Patient`, `BloodBank`, and `Admin` accounts with bcrypt hashed passwords | Primary table (`id`) |
| `blood_inventory` | Stores available units per blood group for each Blood Bank | `blood_bank_id` &rarr; `users.id` |
| `blood_requests` | Tracks Patient blood requests (`Pending` &rarr; `Verified` &rarr; `Fulfilled` / `Rejected`) | `patient_id` &rarr; `users.id`, `blood_bank_id` &rarr; `users.id` |
| `emergency_broadcasts` | Stores shortage alerts posted by Blood Banks for Patients & Admin | `blood_bank_id` &rarr; `users.id` |

---

## Local Setup (XAMPP + MySQL)

1. **Copy / Clone into `htdocs`:**
   Place this folder at `C:\xampp\htdocs\lifeflow-app`.
2. **Start Services:**
   Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. **Import Database:**
   - Open `http://localhost/phpmyadmin`
   - Go to the **Import** tab, select `Model/database.sql`, and click **Import** (creates `lifeflow_app_db`, all 4 tables, and 12 demo accounts automatically).
   - *(If your local MySQL `root` user has a password, update `$pass` in `Model/db.php`.)*
4. **Run the Project:**
   Open `http://localhost/lifeflow-app/` in your browser.

---

## Pre-Seeded Test Accounts

All seeded passwords follow the pattern `Username#2027` and are stored as bcrypt hashes in `users`.

### Patients (4)
| Name | Username | Password | Blood Group |
|---|---|---|---|
| Rahim Ahmed | `rahim1234` | `Rahim#2027` | O+ |
| Karim Hossain | `karim1234` | `Karim#2027` | A+ |
| Nusrat Jahan | `nusrat1234` | `Nusrat#2027` | B+ |
| Mitu Akter | `mitu1234` | `Mitu#2027` | AB+ |

### Blood Banks (4)
| Name | Username | Password | Location |
|---|---|---|---|
| Dhaka Medical Blood Bank | `dmcbank1234` | `Dmcbank#2027` | Shahbag, Dhaka |
| Square Hospital Blood Bank | `square1234` | `Square#2027` | Panthapath, Dhaka |
| Red Crescent Blood Center | `redcres1234` | `Redcres#2027` | Mohammadpur, Dhaka |
| Quantum Blood Lab | `quantum1234` | `Quantum#2027` | Shantinagar, Dhaka |

### Admins (4)
| Name | Username | Password | Role |
|---|---|---|---|
| Tanvir Hosen | `tanvir1234` | `Tanvir#2027` | Admin |
| System Admin | `admin1234` | `Admin#2027` | Admin |
| Nadia Islam | `nadia1234` | `Nadia#2027` | Admin |
| Rifat Rahman | `rifat1234` | `Rifat#2027` | Admin |
