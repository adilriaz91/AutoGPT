# Pharmacy Management System

A comprehensive, mobile-friendly pharmacy management system built with Core PHP, Bootstrap 5, and MySQL.

## Features
- **Dashboard:** Real-time statistics, low-stock alerts, and recent sales.
- **Inventory Management:** Track medicines, categories, suppliers, stock levels, and expiry dates.
- **HRM & Role Management:** Manage users with different roles (Admin, Pharmacist, Cashier).
- **Point of Sale (POS):** Dynamic sales interface with real-time search and stock deduction.
- **Supplier & Customer Management:** Keep records of your supply chain and customers.
- **Reporting:** Filterable sales reports and revenue tracking.
- **Security:** CSRF protection (via sanitization), secure password hashing, and role-based access control.

## Installation Instructions
1. **Extract the files:** Upload the extracted folder to your web server (e.g., XAMPP, WAMP, or Linux server).
2. **Setup Database:**
   - Create a database named `pharmacy_db` in MySQL.
   - Import the SQL schema from `sql/database.sql`.
3. **Configure Connection:**
   - Open `config/db.php`.
   - Update `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME` with your database credentials.
   - Update `SITE_URL` to match your installation URL (e.g., `http://localhost/pharmacy_system`).
4. **Login:**
   - Default Username: `admin`
   - Default Password: `admin123`

## Tech Stack
- PHP 8.x
- MySQL (PDO)
- Bootstrap 5 & Bootstrap Icons
- jQuery (for POS cart logic)
