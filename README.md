# 🩸 Blood Bank Management – Blood Bank Management System

**Made by:** Prakash Parmar & Nitesh Prajapati  
**School:** Adarsh High School  **Group:** No. 6  **Year:** 2026 – 27  
**Technology:** HTML, CSS, PHP 8, MySQL / MariaDB, XAMPP

Blood Bank Management is a web based blood bank system. Visitors can see the blood units available, register as donors, request blood, request a donation camp, send a donation pledge and contact the blood bank. The **Admin** and **Staff** log in to a protected panel to manage donors, staff accounts, stock, requests, camps, centres, funds and messages.

The pages were planned from the Indian Red Cross Society (IRCS) website: *Blood Services*, *Number of Blood Units Available*, *Request for Blood*, *Blood Donation Camp Schedule*, *Request for Blood Donation Camp*, *List of Blood Centres*, *Contact* and *Donate Now*.

---

## 1. Features

### Public website (no login)
| Page | File | What it does |
|---|---|---|
| Home | `index.php` | Blood units for 8 groups, upcoming camps, blood centres |
| Become a Donor | `register_donor.php` | Saves donor details (age 18–65, 10 digit mobile) |
| Request Blood | `request_blood.php` | Saves request, returns reference number |
| Request a Camp | `camp_request.php` | Organisation asks for a camp |
| Donate Now | `donate_fund.php` | Donation pledge form (initials, name, address, PAN, amount …) |
| Contact | `contact.php` | Message to admin |
| **Map** | `map.php` | Blood centres and upcoming camps on a map, directions link, *Find nearest centre* |

### Admin panel (login required)
Dashboard · Donors (view, search, record donation, delete) · Donations history · **Staff Accounts (create, activate/deactivate, reset password, delete)** · Blood Stock · Blood Requests · Donation Camps · Camp Requests · Blood Centres · Fund Donations · Messages · Change Password

### Staff panel
Same panel without: Staff Accounts, Blood Centres, Fund Donations, Messages and deleting donors.

---

## 2. Login details

| Role | Login (e-mail) | Password |
|---|---|---|
| **Admin** | `nd@gmail.com` | set in the code before first run
| Staff | created by admin in *Staff Accounts* | set by admin |

The admin account is created **automatically** (password stored as a hash) the first time any page is opened after the database is imported. No extra install file is needed.

| User | create own account at `user/register.php` | chosen at registration |

**Three separate login pages (each with its own design):**
* User: `http://localhost/blood_bank_management/user/login.php`
* Staff: `http://localhost/blood_bank_management/staff/login.php`
* Admin: `http://localhost/blood_bank_management/admin/login.php`
* Chooser page: `http://localhost/blood_bank_management/login.php`

Users can see stock, send blood requests, and see their own requests and donations.

---

## 3. Installation (XAMPP on Windows)

1. Install **XAMPP** and open the XAMPP Control Panel.
2. Click **Start** for **Apache** and **MySQL**.
3. Copy the folder `blood_bank_management` to `C:\xampp\htdocs\`.
4. Open `http://localhost/phpmyadmin` → **Import** → choose `database/blood_bank.sql` → **Go**.  
   (This creates the database `blood_bank` with 12 tables.)
5. Open `http://localhost/blood_bank_management/` in the browser.
6. Click **Login** and sign in with the admin details above.

> If MySQL has a password, change it in `config.php` (line with `new mysqli('localhost','root','','blood_bank')`).

### Quick first test
1. Login as admin → **Staff Accounts** → create a staff user (e-mail + password).
2. Logout → login with the new staff e-mail and password.
3. Open the public site → *Become a Donor* → register one donor.
4. Login → **Donors** → click **Record Donation** → stock increases on the home page.
5. Public site → *Request Blood* → login → **Blood Requests** → **Approve** → stock decreases.

---

## 4. Project structure

```
blood_bank_management/
├── config.php            database connection + helper functions + default admin
├── pub.php               header / footer / form helpers of public site
├── index.php  register_donor.php  request_blood.php
├── camp_request.php  donate_fund.php  contact.php
├── login.php  logout.php
├── assets/style.css      one stylesheet for site and panel
├── database/blood_bank.sql
└── panel/
    ├── inc.php           panel layout, menu, role guard, CSRF check
    ├── index.php         dashboard
    ├── donors.php  donations.php  staff.php  stock.php
    ├── requests.php  camps.php  camp_requests.php
    └── centres.php  funds.php  messages.php  password.php
```

---

## 5. Database (12 tables)

| # | Table | Purpose |
|---|---|---|
| 1 | `admins` | Admin login (email, hashed password) |
| 2 | `staff` | Staff login created by admin (status Active / Inactive) |
| 3 | `donors` | Donor details: name, gender, age, blood group, mobile, address … |
| 4 | `blood_units` | Units available for A+, A-, B+, B-, AB+, AB-, O+, O- |
| 5 | `donations` | Each recorded donation (`donor_id` → `donors.id`) |
| 6 | `blood_requests` | Blood requests with status Pending / Approved / Rejected |
| 7 | `camps` | Camp schedule shown on home page |
| 8 | `camp_requests` | Camp requests from organisations |
| 9 | `blood_centres` | Blood centre list |
| 10 | `fund_donations` | Donate Now form data |
| 11 | `messages` | Contact page messages |
| 12 | `users` | User login accounts (linked to `donors`) |

Relationship: `donors (1) ──< donations (N)`. Donations and approved requests change `blood_units` through `blood_group`.

---

## 6. How the important parts work

**Password working** – `config.php` inserts the default admin if the `admins` table is empty, using `password_hash('n@d123', PASSWORD_DEFAULT)`. `login.php` checks the e-mail in `admins`, then in `staff`, and compares the typed password with `password_verify()`. Staff created by the admin are saved with a hashed password. Inactive staff cannot log in. *Change Password* asks for the old password first.

**Stock update** – *Record Donation* adds units to `blood_units`. *Approve* on a blood request checks that enough units exist, then subtracts them; otherwise it shows "Not enough stock".

**Role control** – every panel page calls `top()`; admin-only pages call `top('Title',['admin'])`, so staff are sent back to login.

**Security** – prepared statements for every query, `htmlspecialchars` for output (`e()`), CSRF token on every panel form, `session_regenerate_id()` at login, server side validation (age, mobile, PAN, amount, date).

---

## 6A. Location map (new)
* Uses **Leaflet + OpenStreetMap** - free, **no API key**. Internet is needed to load the map.
* `blood_centres` and `camps` have new columns `latitude` and `longitude` (added automatically by `config.php` on old databases; also see `database/add_map_columns.sql`).
* **Admin:** *Blood Centres* and *Donation Camps* forms now have a map picker - click the map, drag the pin, press *Find address on map*, or *Use my location*. Location is optional.
* **Public:** `map.php` shows centres (red pin) and upcoming camps (blue pin), with filters, popups and *Get directions*. *Find nearest centre* uses the visitor's GPS (works on `localhost`). Home page tables also have a *Directions* link.
* **Satellite view:** top-right layer button on the map switches *Street map* / *Satellite* (Esri imagery, free).
* **Live location:** *Start live location* shows the visitor's moving blue dot with accuracy circle and the nearest centre; *Follow me* keeps the map centred. Needs GPS permission and `localhost` or HTTPS.
* The sample centre *Balaji* has **approximate** coordinates - correct them if needed.

## 7. Diagrams
The report and presentation contain: DFD Level 0, DFD Level 1, ER diagram and login flowchart.

## 8. Limitations / future scope
* The Donate Now page records a pledge only – no payment gateway.
* Donors do not have their own login.
* Future: donor login, SMS / e-mail alerts, payment gateway, PDF / Excel reports, charts.

## 9. Troubleshooting
| Problem | Fix |
|---|---|
| "Database connection failed" | Start MySQL in XAMPP and import `blood_bank.sql` |
| Blank page / PHP error | Use PHP 7.4 or newer (XAMPP 8.x recommended) |
| Cannot login as admin | Make sure the database was imported, then open any page once and try `nd@gmail.com` / `n@d123` |
| Styles missing | Keep the folder name `blood_bank_management` and open via `http://localhost/…`, not by double-clicking files |
