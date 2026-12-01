# 🩸 DonorNexa – Emergency Blood Donor Management System

DonorNexa is a web-based emergency blood donor management system developed to connect hospitals with eligible blood donors. It provides a centralized platform for managing blood requests, finding compatible donors, tracking donations, and responding to emergency blood requirements.

The system aims to make blood donation coordination faster, more organized, and secure through role-based access and automated donor matching.


## 📸 Project Screenshots

### Homepage
![DonorNexa Homepage](screenshots/homepage.png)

### Donor Dashboard
![Donor Dashboard](screenshots/donor-dashboard.png)

### Hospital Dashboard
![Hospital Dashboard](screenshots/hospital-dashboard.png)

### Admin Dashboard
![Admin Dashboard](screenshots/admin-dashboard.png)


## ✨ Key Features

DonorNexa consists of four main modules:

### 1. Public / Guest Module
- View the homepage and live system statistics.
- Browse emergency blood requests.
- Explore blood group compatibility information.
- Register as a donor or hospital.
- Access public information about the platform.

### 2. Donor Module
- Register and manage donor profiles.
- Upload and update profile photos.
- Set blood donation availability (ON/OFF).
- View eligibility status and next eligible donation date.
- Receive matched blood requests.
- Accept or decline donation requests.
- View donation history and achievement badges.

### 3. Hospital Module
- Register and submit hospital licence documents for verification.
- Create emergency blood requests.
- View ranked and compatible donors.
- Receive donor responses.
- Record completed donations.
- Manage blood inventory.
- View donation records and request status.

### 4. Administrator Module
- Manage donors, hospitals, and users.
- Verify hospital registrations.
- Block or unblock user accounts.
- Manage blood requests.
- Search and filter donor records.
- View system statistics and analytical charts.
- Manage cities and system settings.
- Generate CSV reports.
- Monitor system activities through audit logs.

## ⚙️ Main System Features

- **Automated Donor Matching:** Finds eligible donors based on blood group compatibility and other criteria.
- **Donor Ranking:** Prioritizes donors using compatibility, city, donation history, and response rate.
- **Eligibility Checking:** Applies age, weight, availability, account status, and donation cooldown rules.
- **Emergency Request Management:** Supports critical and normal blood requests.
- **Privacy Protection:** Hospital users can view donor phone numbers only after the donor accepts a request.
- **Donation Tracking:** Records completed donations and maintains donation history.
- **Request Expiry:** Automatically expires requests that pass their required-by time.
- **Audit Logging:** Records important system activities and status changes.

## 🛠️ Technologies Used

| Category | Technology |
|---|---|
| Frontend | HTML5, CSS3, JavaScript |
| Backend | Core PHP |
| Database | MySQL |
| Database Connectivity | PDO |
| Server | Apache |
| Local Development | XAMPP |
| Charts | JavaScript and SVG |

## 🔐 Security Features

- Password hashing using PHP `password_hash()`.
- Password verification using `password_verify()`.
- PDO prepared statements to prevent SQL injection.
- CSRF protection for forms and AJAX requests.
- Role-based access control.
- Input validation and output escaping.
- Secure session management.
- Login rate limiting.
- Server-side file type and size validation.
- Protected hospital licence documents.
- Audit logging for important activities.

## 📁 Project Structure

```text
DonorNexa/
│
├── api/                  # AJAX and JSON endpoints
│
├── config/               # Application and database configuration
│
├── public/               # Public entry point and assets
│   ├── assets/
│   │   ├── css/
│   │   ├── img/
│   │   └── js/
│   ├── uploads/
│   └── index.php
│
├── sql/                  # Database scripts
│   ├── schema.sql
│   └── seed.sql
│
├── src/                  # Application backend
│   ├── Contracts/
│   ├── Controllers/
│   ├── Core/
│   ├── Exceptions/
│   ├── Models/
│   ├── Repositories/
│   ├── Services/
│   └── Traits/
│
├── templates/            # User interface templates
│   ├── admin/
│   ├── donor/
│   ├── hospital/
│   ├── public/
│   ├── errors/
│   └── partials/
│
├── logs/                 # Application logs
├── README.md
└── .gitignore
```

## 💻 Installation and Setup

Follow these steps to run DonorNexa locally.

### Prerequisites

Install the following:

- XAMPP
- PHP 8.1 or newer
- MySQL 8 or MariaDB 10.5+
- A modern web browser

Required PHP extensions:
- PDO MySQL
- mbstring
- fileinfo
- GD
- session

### Step 1: Clone or Download the Repository

Download the project from GitHub:

[DonorNexa GitHub Repository](https://github.com/FatimaFatah/DonorNexa)

Extract the project and place the `DonorNexa` folder inside:

```text
C:\xampp\htdocs\
```

### Step 2: Start XAMPP

Open XAMPP Control Panel and start:

- Apache
- MySQL

### Step 3: Create the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Import the following SQL files in this order:

1. `sql/schema.sql`
2. `sql/seed.sql`

**Important:** `schema.sql` drops and recreates the `donornexa` database. Do not run it against a database containing data you want to preserve.

### Step 4: Configure the Database

Inside the `config` folder:

1. Copy `db.example.php`.
2. Rename the copied file to `db.php`.
3. Update the database credentials according to your local MySQL configuration.

Example local configuration:

```php
<?php

return [
    'host'     => '127.0.0.1',
    'port'     => '3306',
    'database' => 'donornexa',
    'username' => 'root',
    'password' => '',
    'charset'  => 'utf8mb4'
];
```

Never upload your actual database credentials to GitHub.

### Step 5: Configure the Application

Open `config/app.php` and check the application URL:

```php
define('APP_URL', 'http://localhost/DonorNexa/public');
```

For local testing, keep debug mode enabled only when needed. Disable it for deployment.

### Step 6: Run the Project

Open your browser and visit:

```text
http://localhost/DonorNexa/public/
```

DonorNexa should now be accessible locally.

## 🧪 Demo Database

The `sql/seed.sql` file includes sample users and records for testing the different modules.

The seeded demo accounts use a shared default password:

```text
password
```

Use these accounts only in a local testing environment. Never use the seeded credentials in a live deployment.

## ⚠️ Current Limitations

- Email and SMS notifications are not implemented; notifications are in-app.
- Email-based password recovery is not implemented.
- The system uses Apache-specific `.htaccess` rules for certain access restrictions.
- Photo compression requires the PHP GD extension.

## 🎓 Project Information

**Project Name:** DonorNexa – Emergency Blood Donor Management System

**Project Type:** Web Engineering / Complex Engineering Problem (CEP)

**Purpose:** To improve emergency blood donation coordination by connecting hospitals with eligible blood donors through a centralized web-based platform.

## 👩‍💻 Repository

GitHub: https://github.com/FatimaFatah/DonorNexa

---

*DonorNexa – Connecting Donors, Hospitals, and Lives.* ❤️
