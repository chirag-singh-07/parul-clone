# Folder Structure Diagram

## Complete Project Structure

```
parul-clone/
│
├── 📁 api/                          # Backend API Endpoints
│   ├── 📁 auth/                     # Authentication APIs
│   │   ├── login.php               # User login
│   │   ├── logout.php              # User logout
│   │   └── register.php            # User registration
│   ├── 📁 books/                    # Book management APIs
│   │   ├── get_books.php           # Fetch books list
│   │   ├── add_book.php            # Add new book (admin)
│   │   ├── edit_book.php           # Edit book (admin)
│   │   ├── delete_book.php         # Delete book (admin)
│   │   ├── toggle_favorite.php     # Add/remove favorite
│   │   └── add_review.php          # Add book review
│   └── 📁 admin/                    # Admin-specific APIs
│       ├── get_users.php           # Fetch users list
│       ├── manage_users.php        # Block/delete users
│       ├── add_category.php        # Add category
│       ├── get_logs.php            # Fetch activity logs
│       └── export_data.php         # Export reports
│
├── 📁 assets/                       # Static Assets
│   └── 📁 css/                      # Stylesheets
│       ├── style.css               # Main stylesheet
│       └── (other css files)       # Additional styles
│
├── 📁 config/                       # Configuration Files
│   ├── config.php                  # Main config (BASE_URL, etc.)
│   └── database.php                # Database connection
│
├── 📁 database/                     # Database Files
│   ├── 📁 schema/                   # SQL Schema Files
│   │   ├── database_schema.sql     # Main database schema
│   │   ├── add_reviews_table.sql   # Reviews table
│   │   └── fix-sql-schema.sql      # Schema fixes
│   └── 📁 migrations/               # Migration Scripts
│       └── migrate_db.php          # Database migration tool
│
├── 📁 docs/                         # Documentation
│   ├── 📁 diagrams/                 # Project Diagrams
│   │   ├── 01_ARCHITECTURE.md      # System architecture
│   │   ├── 02_DATABASE_SCHEMA.md   # Database ERD
│   │   ├── 03_USER_FLOWS.md        # User flow diagrams
│   │   ├── 04_DEPLOYMENT.md        # Deployment diagram
│   │   └── 05_FOLDER_STRUCTURE.md  # This file
│   ├── SETUP_GUIDE.md              # Installation guide
│   └── QUICK_REFERENCE.md          # Quick reference
│
├── 📁 download-books/               # Book Downloads (if any)
│
├── 📁 includes/                     # Shared PHP Functions
│   ├── functions.php               # Helper functions
│   ├── session.php                 # Session management
│   ├── security.php                # Security functions
│   └── logger.php                  # Logging functions
│
├── 📁 uploads/                      # User Uploads
│   ├── 📁 books/                    # PDF files
│   ├── 📁 covers/                   # Book cover images
│   └── 📁 profiles/                 # Profile pictures
│
├── 📁 utils/                        # Utility Scripts
│   ├── 📁 debug/                    # Debug Scripts
│   │   ├── check_covers.php        # Check cover images
│   │   ├── check_db.php            # Check database
│   │   ├── check_ids.php           # Check IDs
│   │   └── debug_sql.php           # SQL debugging
│   └── 📁 setup/                    # Setup Scripts
│       └── setup_logs.php          # Setup activity logs
│
├── 📄 admin.php                     # Admin dashboard
├── 📄 admin_register.php            # Admin registration
├── 📄 book.php                      # Book details page
├── 📄 book-preview.php              # PDF viewer
├── 📄 index.php                     # Homepage
├── 📄 login.php                     # Login page
├── 📄 profile.php                   # User profile
├── 📄 register.php                  # Student registration
└── 📄 README.md                     # Project overview
```

## Folder Purpose & Permissions

| Folder/File | Purpose | Permissions | Notes |
|-------------|---------|-------------|-------|
| **api/** | Backend API endpoints | 644 (read) | No direct browser access needed |
| **assets/css/** | Stylesheets | 644 (read) | Public access required |
| **config/** | Configuration files | 644 (read) | Contains sensitive data |
| **database/schema/** | SQL schema files | 644 (read) | For database setup |
| **database/migrations/** | Migration scripts | 644 (read) | Run manually when needed |
| **docs/** | Documentation | 644 (read) | For developers |
| **docs/diagrams/** | Project diagrams | 644 (read) | Visual documentation |
| **includes/** | Shared PHP functions | 644 (read) | Included by other files |
| **uploads/** | User-uploaded files | 755 (write) | **Must be writable** |
| **uploads/books/** | PDF files | 755 (write) | **Must be writable** |
| **uploads/covers/** | Cover images | 755 (write) | **Must be writable** |
| **uploads/profiles/** | Profile pictures | 755 (write) | **Must be writable** |
| **utils/debug/** | Debug scripts | 644 (read) | For development only |
| **utils/setup/** | Setup scripts | 644 (read) | Run once during setup |
| **Root PHP files** | Public pages | 644 (read) | Main application pages |

## File Organization Guidelines

### ✅ DO:
- Keep all SQL files in `database/schema/`
- Keep all debug scripts in `utils/debug/`
- Keep all documentation in `docs/`
- Keep all diagrams in `docs/diagrams/`
- Keep all stylesheets in `assets/css/`
- Keep all API endpoints in `api/`

### ❌ DON'T:
- Don't put SQL files in root directory
- Don't put debug files in root directory
- Don't put temporary files in uploads/
- Don't put configuration in public folders
- Don't mix production and debug code

## Quick Navigation

### For Developers:
- **Start here**: `docs/SETUP_GUIDE.md`
- **Architecture**: `docs/diagrams/01_ARCHITECTURE.md`
- **Database**: `docs/diagrams/02_DATABASE_SCHEMA.md`
- **User Flows**: `docs/diagrams/03_USER_FLOWS.md`

### For Deployment:
- **Deployment Guide**: `docs/diagrams/04_DEPLOYMENT.md`
- **Quick Reference**: `docs/QUICK_REFERENCE.md`
- **Database Schema**: `database/schema/database_schema.sql`

### For Debugging:
- **Check Database**: `utils/debug/check_db.php`
- **Check Covers**: `utils/debug/check_covers.php`
- **Debug SQL**: `utils/debug/debug_sql.php`

## Maintenance

### Regular Tasks:
1. **Backup uploads/** folder weekly
2. **Check logs** in `utils/debug/` for errors
3. **Update documentation** when adding features
4. **Clean old files** from `uploads/` if needed

### Before Deployment:
1. Remove all files from `utils/debug/`
2. Disable error display in `config/config.php`
3. Set proper file permissions
4. Test all functionality

---

**Last Updated**: February 2026  
**Version**: 1.0
