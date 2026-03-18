# UniK Hostel Admin Portal — XAMPP Setup Guide

## 📁 Project Structure
```
unik_hostel/
├── index.php          ← Main app (open this in browser)
├── config.php         ← Database connection settings
├── unik_hostel.sql    ← Database + seed data
└── api/
    ├── auth.php       ← Login / Signup / Logout
    ├── data.php       ← CRUD for all modules
    └── stats.php      ← Dashboard statistics
```

---

## 🚀 Setup Steps

### Step 1 — Copy files to XAMPP
Copy the entire `unik_hostel` folder to:
```
C:\xampp\htdocs\unik_hostel\
```

### Step 2 — Start XAMPP
Open XAMPP Control Panel and start:
- ✅ **Apache**
- ✅ **MySQL**

### Step 3 — Import the Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click **"New"** in the left sidebar
3. Name the database: `unik_hostel` → click **Create**
4. Click the **Import** tab
5. Choose file: `unik_hostel.sql`
6. Click **Go**

### Step 4 — Open the App
Go to: **http://localhost/unik_hostel/**

---

## 🔑 Default Login
| Email              | Password  | Role  |
|--------------------|-----------|-------|
| m.semuga@unik.ac.ug   | admin123  | Admin |
| grace@unik.ac.ug   | admin123  | Warden|

---

## ⚙️ Database Config
If your XAMPP MySQL uses a different user/password,
edit `config.php`:
```php
define('DB_USER', 'root');  // your MySQL username
define('DB_PASS', '');      // your MySQL password (empty by default)
```

---

## ✅ Features
- 🔐 Secure PHP session-based login & signup (bcrypt passwords)
- 📋 Bookings — approve / reject with live DB updates
- 💰 Payments — verify payments, auto-updates student status
- 🏢 Hostels & Rooms — full CRUD with real-time counts
- 👨‍🎓 Students — search, filter, send demand notes
- 🔧 Maintenance — log issues, resolve, track priority
- 📄 Demand Notes — generate & store payment notices
- 📊 Dashboard — live stats from MySQL

---

## 🛠️ Requirements
- XAMPP with PHP 8.1+ and MySQL 5.7+
- Internet connection (for Google Fonts & Font Awesome CDN)
