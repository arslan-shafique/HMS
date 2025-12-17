# Hospital Management System (HMS)

A complete Hospital Management System with a PHP backend and Vanilla HTML/CSS/JS frontend.

## 📁 Project Structure

```
HMS/
├── api/                # Backend PHP API
│   ├── config.php      # Database connection
│   ├── login.php       # Authentication
│   ├── patients.php    # Patients CRUD
│   ├── doctors.php     # Doctors CRUD
│   ├── appointments.php# Appointments CRUD
│   ├── visits.php      # Visits & Diagnosis
│   └── billing.php     # Billing Logic
├── css/
│   └── styles.css      # Global Styles (Glassmorphism)
├── js/
│   ├── login.js        # Login Logic
│   └── dashboard.js    # Dashboard SPA Logic
├── database/
│   └── hospital.sql    # Database Schema
├── index.html          # Login Page
└── dashboard.html      # Main Dashboard
```

## 🚀 How to Run

### 1. Prerequisites
You need a local server environment that supports PHP and MySQL, such as:
- **XAMPP** (Windows/Linux/Mac)
- **MAMP** (Mac)
- **WAMP** (Windows)

### 2. Database Setup
1. Open **phpMyAdmin** (usually at `http://localhost/phpmyadmin`).
2. Create a new database named `hospital_db` (or just import the file, it handles creation).
3. Import the `database/hospital.sql` file provided in this project.
   - Go to the **Import** tab.
   - Select `database/hospital.sql`.
   - Click **Go**.
   *Note: If you already imported the database, please DROP it and re-import `hospital.sql` as we have updated the users table to support plain text passwords.*

### 3. Configuration
The default database credentials are set in `api/config.php`:
```php
$host = 'localhost';
$db_name = 'hospital_db';
$username = 'root';
$password = ''; // Default for XAMPP
```
**MAMP Users:** You might need to change `$password` to `'root'` and `$port` to `8889` if configured that way.

### 4. Deploying
1. Copy the entire `HMS` folder to your server's root directory:
   - **XAMPP**: `C:\xampp\htdocs\`
   - **MAMP**: `/Applications/MAMP/htdocs/`
2. Start Apache and MySQL from your server control panel.

### 5. Accessing the App
Open your browser and navigate to:
`http://localhost/HMS/`

### 6. Login Credentials
Use the sample data provided in `hospital.sql`:
- **Username**: `receptionist`
- **Password**: `password123`
- **Username**: `admin`
- **Password**: `admin123`
