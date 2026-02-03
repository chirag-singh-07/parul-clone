# 🚀 Parul University Digital Library - Complete Setup Guide

## 📋 Table of Contents
1. [Prerequisites](#prerequisites)
2. [Installation Steps](#installation-steps)
3. [Database Setup](#database-setup)
4. [Configuration](#configuration)
5. [Testing the Installation](#testing-the-installation)
6. [Troubleshooting](#troubleshooting)
7. [Project Structure](#project-structure)

---

## ✅ Prerequisites

Before starting, make sure you have:

- **XAMPP** (or WAMP/LAMP) installed
  - PHP 7.4 or higher
  - MySQL 5.7 or higher
  - Apache Web Server
- A web browser (Chrome, Firefox, Edge, etc.)
- Text editor (VS Code, Notepad++, etc.) - optional

### Download XAMPP
If you don't have XAMPP installed:
1. Download from: https://www.apachefriends.org/
2. Install with default settings
3. Make sure to install Apache and MySQL components

---

## 📦 Installation Steps

### Step 1: Copy Project Files

1. **Locate your XAMPP installation folder**
   - Usually: `C:\xampp\` (Windows) or `/opt/lampp/` (Linux)

2. **Copy the project folder**
   - Copy the entire `parul-clone` folder
   - Paste it into: `C:\xampp\htdocs\`
   - Final path should be: `C:\xampp\htdocs\parul-clone\`

### Step 2: Start XAMPP Services

1. Open **XAMPP Control Panel**
2. Click **Start** for:
   - ✅ Apache
   - ✅ MySQL

3. Wait until both show "Running" status (green background)

---

## 🗄️ Database Setup

### Step 3: Create Database

1. **Open phpMyAdmin**
   - Open your browser
   - Go to: `http://localhost/phpmyadmin`

2. **Create new database**
   - Click on "**New**" in the left sidebar
   - Database name: `parul_library`
   - Collation: `utf8mb4_general_ci`
   - Click "**Create**"

### Step 4: Import Database Schema

1. **Select the database**
   - Click on `parul_library` in the left sidebar

2. **Import SQL file**
   - Click on the "**Import**" tab at the top
   - Click "**Choose File**"
   - Navigate to: `C:\xampp\htdocs\parul-clone\database_schema.sql`
   - Click "**Go**" at the bottom
   - Wait for success message: "Import has been successfully finished"

3. **Import additional tables** (if needed)
   - Repeat the import process for:
     - `add_reviews_table.sql` (for reviews functionality)
     - `fix-sql-schema.sql` (if you encounter any schema issues)

### Step 5: Verify Database Tables

After import, you should see these tables in the left sidebar:
- ✅ `users`
- ✅ `books`
- ✅ `categories`
- ✅ `favorites`
- ✅ `reading_history`
- ✅ `reviews` (if you imported add_reviews_table.sql)
- ✅ `activity_logs` (optional)

---

## ⚙️ Configuration

### Step 6: Update Configuration File

1. **Open config file**
   - Navigate to: `C:\xampp\htdocs\parul-clone\config\config.php`
   - Open with text editor

2. **Update BASE_URL** (IMPORTANT!)
   - Find line 7: `define('BASE_URL', '...');`
   - Update to match your setup:
   
   ```php
   // If project is at: C:\xampp\htdocs\parul-clone\
   define('BASE_URL', 'http://localhost/parul-clone/');
   
   // If you renamed the folder to something else, update accordingly:
   // define('BASE_URL', 'http://localhost/YOUR-FOLDER-NAME/');
   ```

3. **Save the file**

### Step 7: Verify Database Connection

The database connection settings are in `config/database.php`. Default settings:
- **Host**: `localhost`
- **Database**: `parul_library`
- **Username**: `root`
- **Password**: (empty)

**If your MySQL has a password**, update `config/database.php`:
```php
// Line 9-12
define('DB_HOST', 'localhost');
define('DB_NAME', 'parul_library');
define('DB_USER', 'root');
define('DB_PASS', 'your_password_here'); // Add your password
```

---

## 🧪 Testing the Installation

### Step 8: Access the Website

1. **Open your browser**
2. **Go to**: `http://localhost/parul-clone/`
3. **You should see**: The homepage with the Parul University Digital Library

### Step 9: Create Admin Account

1. **Go to**: `http://localhost/parul-clone/admin_register.php`
2. **Fill in the form**:
   - Full Name: Your Name
   - Email: admin@example.com
   - Password: (choose a strong password)
3. **Click "Register as Admin"**
4. **You should see**: Success message

### Step 10: Test Login

1. **Go to**: `http://localhost/parul-clone/login.php`
2. **Login with**:
   - Email: admin@example.com
   - Password: (your password)
3. **Click "Login"**
4. **You should be redirected to**: Homepage (logged in)

### Step 11: Test Admin Panel

1. **Click on your profile** (top right)
2. **Click "Admin Dashboard"**
3. **You should see**: Admin panel with statistics
4. **Try adding a book**:
   - Fill in the form on the left
   - Use "External Link" type for testing
   - Add a sample book URL
   - Click "Add Resource"

### Step 12: Test Book Functionality

**Test these features to ensure everything works:**

✅ **Homepage**
- Books display correctly
- Search works
- Category filters work

✅ **Book Details**
- Click on any book
- Book details page loads
- Cover image displays (or placeholder)

✅ **Book Preview** (if you added a PDF)
- Click "Read Now" button
- PDF viewer opens
- PDF displays correctly

✅ **User Features**
- Add book to favorites (heart icon)
- View profile page
- Check reading history

---

## 🔧 Troubleshooting

### Common Issues and Solutions

#### ❌ "Database connection failed"
**Solution:**
1. Make sure MySQL is running in XAMPP
2. Check database name is `parul_library`
3. Verify credentials in `config/database.php`

#### ❌ "Page not found" or 404 errors
**Solution:**
1. Check BASE_URL in `config/config.php`
2. Make sure it matches your folder name
3. Example: `http://localhost/parul-clone/`

#### ❌ Images not loading
**Solution:**
1. Check BASE_URL is correct
2. Verify `uploads/` folder exists
3. Check folder permissions (should be writable)

#### ❌ "Access denied" when adding books
**Solution:**
1. Make sure you're logged in as admin
2. Check `uploads/books/` and `uploads/covers/` folders exist
3. Ensure folders have write permissions

#### ❌ Blank white page
**Solution:**
1. Enable error reporting (already enabled in config.php)
2. Check Apache error logs: `C:\xampp\apache\logs\error.log`
3. Look for PHP errors

---

## 📁 Project Structure

```
parul-clone/
├── api/                    # API endpoints
│   ├── auth/              # Authentication APIs
│   ├── books/             # Book management APIs
│   └── admin/             # Admin APIs
├── config/                # Configuration files
│   ├── config.php         # Main config (BASE_URL, etc.)
│   └── database.php       # Database connection
├── includes/              # Shared PHP files
│   ├── functions.php      # Helper functions
│   ├── session.php        # Session management
│   └── security.php       # Security functions
├── uploads/               # Uploaded files
│   ├── books/            # PDF files
│   ├── covers/           # Book cover images
│   └── profiles/         # Profile pictures
├── css/                   # Stylesheets
├── index.php             # Homepage
├── login.php             # Login page
├── register.php          # User registration
├── admin_register.php    # Admin registration
├── admin.php             # Admin dashboard
├── book.php              # Book details page
├── book-preview.php      # PDF viewer
├── profile.php           # User profile
├── database_schema.sql   # Main database schema
└── README.md             # Project documentation
```

---

## 🎯 Quick Test Checklist

After setup, verify these work:

- [ ] Homepage loads at `http://localhost/parul-clone/`
- [ ] Can create admin account at `/admin_register.php`
- [ ] Can login successfully
- [ ] Admin dashboard accessible
- [ ] Can add a new book (external link)
- [ ] Book appears on homepage
- [ ] Can click on book to view details
- [ ] Can add book to favorites
- [ ] Profile page shows user info
- [ ] Can logout successfully

---

## 📞 Need Help?

If you encounter any issues:

1. **Check XAMPP logs**:
   - Apache: `C:\xampp\apache\logs\error.log`
   - MySQL: `C:\xampp\mysql\data\*.err`

2. **Enable PHP errors** (already enabled in config.php):
   - Errors will display on the page

3. **Common fixes**:
   - Restart Apache and MySQL in XAMPP
   - Clear browser cache (Ctrl + Shift + Delete)
   - Check file permissions on `uploads/` folder

---

## 🎉 Success!

If all tests pass, your Parul University Digital Library is ready to use!

**Default Admin Credentials** (after registration):
- Email: The one you registered with
- Password: The one you set

**Next Steps:**
- Add categories in admin panel
- Upload books (PDF files or external links)
- Create student accounts for testing
- Customize the appearance if needed

---

**Last Updated**: February 2026  
**Version**: 1.0
