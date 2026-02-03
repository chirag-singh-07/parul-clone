# 📋 Quick Reference Card - Parul Digital Library

## 🔗 Important URLs

| Page | URL |
|------|-----|
| **Homepage** | `http://localhost/parul-clone/` |
| **Login** | `http://localhost/parul-clone/login.php` |
| **Register Student** | `http://localhost/parul-clone/register.php` |
| **Register Admin** | `http://localhost/parul-clone/admin_register.php` |
| **Admin Dashboard** | `http://localhost/parul-clone/admin.php` |
| **User Profile** | `http://localhost/parul-clone/profile.php` |
| **phpMyAdmin** | `http://localhost/phpmyadmin` |

---

## ⚙️ Configuration Files

| File | Purpose | Key Settings |
|------|---------|--------------|
| `config/config.php` | Main configuration | BASE_URL, upload directories |
| `config/database.php` | Database connection | DB credentials |

### Important Settings:

**BASE_URL** (in `config/config.php`):
```php
define('BASE_URL', 'http://localhost/parul-clone/');
```
⚠️ **Must match your folder name!**

**Database** (in `config/database.php`):
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'parul_library');
define('DB_USER', 'root');
define('DB_PASS', ''); // Empty by default
```

---

## 🗄️ Database Information

| Setting | Value |
|---------|-------|
| **Database Name** | `parul_library` |
| **Collation** | `utf8mb4_general_ci` |
| **SQL File** | `database_schema.sql` |

### Tables Created:
- `users` - User accounts (students & admins)
- `books` - Book/resource information
- `categories` - Book categories
- `authors` - Author information
- `favorites` - User's favorite books
- `reading_history` - Reading tracking
- `reviews` - Book reviews (optional)
- `activity_logs` - System logs (optional)

---

## 📁 Important Directories

| Directory | Purpose | Permissions |
|-----------|---------|-------------|
| `uploads/books/` | PDF files | Read/Write |
| `uploads/covers/` | Book cover images | Read/Write |
| `uploads/profiles/` | Profile pictures | Read/Write |
| `api/` | Backend API endpoints | Read |
| `config/` | Configuration files | Read |
| `includes/` | Shared PHP functions | Read |

---

## 🧪 Testing Checklist

### After Fresh Install:

- [ ] 1. XAMPP Apache & MySQL running
- [ ] 2. Database `parul_library` created
- [ ] 3. SQL schema imported successfully
- [ ] 4. Homepage loads: `http://localhost/parul-clone/`
- [ ] 5. Admin account created
- [ ] 6. Can login successfully
- [ ] 7. Admin dashboard accessible
- [ ] 8. Can add a test book
- [ ] 9. Book appears on homepage
- [ ] 10. Can view book details

### Feature Testing:

- [ ] Search functionality works
- [ ] Category filters work
- [ ] Add to favorites works
- [ ] Profile page displays correctly
- [ ] Reading history tracks views
- [ ] PDF preview works (if PDF uploaded)
- [ ] Download works (if enabled)
- [ ] Logout works

---

## 🚨 Common Issues & Quick Fixes

| Problem | Quick Fix |
|---------|-----------|
| **Database connection failed** | 1. Check MySQL is running<br>2. Verify DB name is `parul_library`<br>3. Check credentials in `config/database.php` |
| **Page not found (404)** | 1. Check BASE_URL in `config/config.php`<br>2. Ensure folder name matches URL |
| **Images not loading** | 1. Verify BASE_URL is correct<br>2. Check `uploads/` folder exists<br>3. Clear browser cache |
| **Can't add books** | 1. Login as admin<br>2. Check `uploads/` folders exist<br>3. Verify folder permissions |
| **Blank white page** | 1. Check Apache error logs<br>2. Enable error display in PHP<br>3. Look for syntax errors |

---

## 🔑 Default Credentials

### After Registration:
- **Email**: The one you registered with
- **Password**: The one you set
- **Role**: Admin (if using `admin_register.php`)

### Database Access (phpMyAdmin):
- **Username**: `root`
- **Password**: (empty by default)

---

## 📞 File Locations for Troubleshooting

| Log File | Location |
|----------|----------|
| **Apache Error Log** | `C:\xampp\apache\logs\error.log` |
| **MySQL Error Log** | `C:\xampp\mysql\data\*.err` |
| **PHP Error Log** | Displayed on page (if enabled) |

---

## 🎯 Key Files to Know

### Main Pages:
- `index.php` - Homepage with book listing
- `book.php` - Book details page
- `book-preview.php` - PDF viewer
- `admin.php` - Admin dashboard
- `profile.php` - User profile

### API Endpoints:
- `api/auth/` - Login, logout, registration
- `api/books/` - Book CRUD operations
- `api/admin/` - Admin functions

### Database Files:
- `database_schema.sql` - Main schema
- `add_reviews_table.sql` - Reviews feature
- `fix-sql-schema.sql` - Schema fixes

---

## 💡 Pro Tips

1. **Always update BASE_URL** when moving to a new server
2. **Backup database** before making changes
3. **Check error logs** when something doesn't work
4. **Clear browser cache** if changes don't appear
5. **Use phpMyAdmin** to verify database content
6. **Test with external links** before uploading large PDFs

---

## 📚 Documentation Files

- `SETUP_GUIDE.md` - Complete installation guide
- `QUICK_REFERENCE.md` - This file
- `README.md` - Project overview

---

**Last Updated**: February 2026  
**For**: Parul University Digital Library v1.0
