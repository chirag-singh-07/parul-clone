# 📚 Parul University Digital Library

<div align="center">

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

**A modern, feature-rich digital library management system for educational institutions**

[Features](#-features) • [Demo](#-demo) • [Installation](#-installation) • [Documentation](#-documentation) • [Contributing](#-contributing)

</div>

---

## 📖 Table of Contents

- [About](#-about)
- [Features](#-features)
- [Screenshots](#-screenshots)
- [Tech Stack](#-tech-stack)
- [System Architecture](#-system-architecture)
- [Installation](#-installation)
- [Configuration](#-configuration)
- [Usage](#-usage)
- [API Documentation](#-api-documentation)
- [Project Structure](#-project-structure)
- [Database Schema](#-database-schema)
- [Contributing](#-contributing)
- [Testing](#-testing)
- [Deployment](#-deployment)
- [Troubleshooting](#-troubleshooting)
- [Roadmap](#-roadmap)
- [License](#-license)
- [Acknowledgments](#-acknowledgments)

---

## 🎯 About

The **Parul University Digital Library** is a comprehensive web-based library management system designed specifically for educational institutions. It provides students and faculty with easy access to digital resources including textbooks, research papers, e-journals, and sample papers.

### Why This Project?

- **Centralized Access**: All educational resources in one place
- **User-Friendly**: Intuitive interface for both students and administrators
- **Efficient Management**: Streamlined book cataloging and user management
- **Modern Design**: Responsive, mobile-friendly interface
- **Scalable**: Built to handle thousands of books and users

---

## ✨ Features

### 👨‍🎓 For Students

- 🔍 **Advanced Search & Filtering**
  - Search by title, author, or keywords
  - Filter by categories (Educational Books, Sample Papers, Research Papers, etc.)
  - Real-time search results

- 📖 **Book Management**
  - View detailed book information
  - Read PDFs directly in browser
  - Download books (if permitted)
  - Track reading history
  - Add books to favorites

- 👤 **User Profile**
  - Personalized dashboard
  - Reading history tracking
  - Favorites collection
  - Profile customization

- ⭐ **Reviews & Ratings**
  - Rate books (1-5 stars)
  - Write detailed reviews
  - View community ratings

### 👨‍💼 For Administrators

- 📊 **Dashboard Analytics**
  - Total books, users, and downloads statistics
  - Recent activity monitoring
  - Popular books tracking

- 📚 **Book Management**
  - Add new books (PDF upload or external links)
  - Edit book details
  - Delete books
  - Manage book categories
  - Bulk operations

- 👥 **User Management**
  - View all registered users
  - Block/unblock users
  - Delete user accounts
  - Monitor user activity

- 📁 **Category Management**
  - Create custom categories
  - Edit existing categories
  - Organize books efficiently

- 📈 **Activity Logs**
  - Track all system activities
  - Monitor user actions
  - Export reports

### 🔐 Security Features

- Secure authentication system
- Password hashing (bcrypt)
- Session management
- SQL injection prevention
- XSS protection
- CSRF token validation
- Role-based access control (Student/Admin)

---

## 📸 Screenshots

### Homepage
*Browse and search through the digital library collection*

### Book Details
*View comprehensive book information with reading options*

### Admin Dashboard
*Manage books, users, and monitor system statistics*

### User Profile
*Track reading history and manage favorites*

---

## 🛠️ Tech Stack

### Backend
- **PHP 7.4+** - Server-side scripting
- **MySQL 5.7+** - Database management
- **Apache** - Web server

### Frontend
- **HTML5** - Structure
- **CSS3** - Styling
- **JavaScript (ES6+)** - Interactivity
- **Bootstrap 5.3** - UI framework
- **Font Awesome 6.4** - Icons

### Libraries & Tools
- **PDO** - Database abstraction
- **Sessions** - User authentication
- **AJAX/Fetch API** - Asynchronous requests

---

## 🏗️ System Architecture

```
┌─────────────────────────────────────────────────────────┐
│                    Client Layer                         │
│              (Web Browsers - Desktop/Mobile)            │
└─────────────────────────────────────────────────────────┘
                          ↓
┌─────────────────────────────────────────────────────────┐
│                 Presentation Layer                      │
│        (PHP Pages, HTML, CSS, JavaScript)               │
└─────────────────────────────────────────────────────────┘
                          ↓
┌─────────────────────────────────────────────────────────┐
│                 Application Layer                       │
│           (API Endpoints, Business Logic)               │
└─────────────────────────────────────────────────────────┘
                          ↓
┌─────────────────────────────────────────────────────────┐
│                    Data Layer                           │
│         (MySQL Database + File Storage)                 │
└─────────────────────────────────────────────────────────┘
```

For detailed architecture diagrams, see [docs/diagrams/01_ARCHITECTURE.md](docs/diagrams/01_ARCHITECTURE.md)

---

## 🚀 Installation

### Prerequisites

Before you begin, ensure you have:

- **XAMPP** (or WAMP/LAMP) installed
  - PHP 7.4 or higher
  - MySQL 5.7 or higher
  - Apache 2.4 or higher
- A modern web browser
- Text editor (optional)

### Quick Start

1. **Clone or Download the Repository**
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/yourusername/parul-clone.git
   # OR download and extract the ZIP file
   ```

2. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Start **Apache** and **MySQL**

3. **Create Database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Create database: `parul_library`
   - Import schema: `database/schema/database_schema.sql`

4. **Configure Application**
   - Open `config/config.php`
   - Update `BASE_URL` to match your setup:
     ```php
     define('BASE_URL', 'http://localhost/parul-clone/');
     ```

5. **Access the Application**
   - Open browser: `http://localhost/parul-clone/`
   - Create admin account: `http://localhost/parul-clone/admin_register.php`

### Detailed Installation

For step-by-step installation instructions, see [docs/SETUP_GUIDE.md](docs/SETUP_GUIDE.md)

---

## ⚙️ Configuration

### Environment Configuration

Edit `config/config.php`:

```php
// Base URL (IMPORTANT: Must match your folder name)
define('BASE_URL', 'http://localhost/parul-clone/');

// Application Name
define('APP_NAME', 'Parul Institute Digital Library');

// Upload Directories
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('BOOK_UPLOAD_DIR', UPLOAD_DIR . 'books/');
define('COVER_UPLOAD_DIR', UPLOAD_DIR . 'covers/');
define('PROFILE_UPLOAD_DIR', UPLOAD_DIR . 'profiles/');

// File Limits
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50MB
```

### Database Configuration

Edit `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'parul_library');
define('DB_USER', 'root');
define('DB_PASS', ''); // Add password if needed
```

---

## 📘 Usage

### For Students

1. **Register an Account**
   - Go to registration page
   - Fill in your details
   - Verify email (if enabled)

2. **Browse Books**
   - Use search bar for specific books
   - Filter by categories
   - Click on books for details

3. **Read Books**
   - Click "Read Now" to open PDF viewer
   - Use "Download" to save locally (if permitted)

4. **Manage Favorites**
   - Click heart icon to add to favorites
   - View all favorites in your profile

### For Administrators

1. **Register Admin Account**
   - Go to `admin_register.php`
   - Create admin credentials

2. **Add Books**
   - Login to admin dashboard
   - Fill in book details
   - Upload PDF or add external link
   - Upload cover image

3. **Manage Users**
   - View all registered users
   - Block/unblock accounts
   - Monitor user activity

4. **View Analytics**
   - Check dashboard statistics
   - Monitor popular books
   - Export reports

---

## 🔌 API Documentation

### Authentication Endpoints

```
POST /api/auth/login.php       - User login
POST /api/auth/logout.php      - User logout
POST /api/auth/register.php    - User registration
```

### Book Endpoints

```
GET  /api/books/get_books.php         - Fetch books list
POST /api/books/add_book.php          - Add new book (admin)
PUT  /api/books/edit_book.php         - Edit book (admin)
DELETE /api/books/delete_book.php     - Delete book (admin)
POST /api/books/toggle_favorite.php   - Toggle favorite
POST /api/books/add_review.php        - Add review
```

### Admin Endpoints

```
GET  /api/admin/get_users.php      - Fetch users (admin)
POST /api/admin/manage_users.php   - Manage users (admin)
POST /api/admin/add_category.php   - Add category (admin)
GET  /api/admin/get_logs.php       - Fetch logs (admin)
```

For complete API documentation, see [docs/diagrams/06_API_STRUCTURE.md](docs/diagrams/06_API_STRUCTURE.md)

---

## 📁 Project Structure

```
parul-clone/
├── api/                    # Backend API endpoints
│   ├── auth/              # Authentication APIs
│   ├── books/             # Book management APIs
│   └── admin/             # Admin APIs
├── assets/                # Static assets
│   └── css/              # Stylesheets
├── config/                # Configuration files
├── database/              # Database files
│   ├── schema/           # SQL schema files
│   └── migrations/       # Migration scripts
├── docs/                  # Documentation
│   └── diagrams/         # Project diagrams
├── includes/              # Shared PHP functions
├── uploads/               # User uploads
│   ├── books/            # PDF files
│   ├── covers/           # Cover images
│   └── profiles/         # Profile pictures
├── utils/                 # Utility scripts
│   ├── debug/            # Debug scripts
│   └── setup/            # Setup scripts
├── index.php             # Homepage
├── login.php             # Login page
├── admin.php             # Admin dashboard
└── README.md             # This file
```

For detailed structure, see [docs/diagrams/05_FOLDER_STRUCTURE.md](docs/diagrams/05_FOLDER_STRUCTURE.md)

---

## 🗄️ Database Schema

### Main Tables

- **users** - User accounts (students & admins)
- **books** - Book/resource information
- **categories** - Book categories
- **favorites** - User favorites
- **reading_history** - Reading tracking
- **reviews** - Book reviews and ratings
- **activity_logs** - System activity logs

### Entity Relationships

```
users ──┬── favorites ──── books
        ├── reading_history ── books
        ├── reviews ──── books
        └── activity_logs

categories ──── books
```

For complete ERD, see [docs/diagrams/02_DATABASE_SCHEMA.md](docs/diagrams/02_DATABASE_SCHEMA.md)

---

## 🤝 Contributing

We welcome contributions! Here's how you can help:

### Getting Started

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Contribution Guidelines

- Follow PSR-12 coding standards for PHP
- Write clear, descriptive commit messages
- Add comments for complex logic
- Update documentation for new features
- Test thoroughly before submitting

### Code of Conduct

- Be respectful and inclusive
- Provide constructive feedback
- Help others learn and grow

---

## 🧪 Testing

### Manual Testing Checklist

- [ ] User registration works
- [ ] Login/logout functions correctly
- [ ] Books display on homepage
- [ ] Search and filters work
- [ ] Book details page loads
- [ ] PDF viewer works
- [ ] Download functionality works
- [ ] Favorites can be added/removed
- [ ] Admin can add/edit/delete books
- [ ] Admin can manage users
- [ ] Profile page displays correctly

### Test Accounts

After setup, create test accounts:

```
Admin:
- Email: admin@example.com
- Password: (set during registration)

Student:
- Email: student@example.com
- Password: (set during registration)
```

---

## 🌐 Deployment

### Local Development

Already covered in [Installation](#-installation)

### Production Deployment

1. **Server Requirements**
   - Linux server (Ubuntu 20.04+ recommended)
   - PHP 7.4+
   - MySQL 5.7+
   - Apache/Nginx
   - SSL certificate (recommended)

2. **Deployment Steps**
   - Upload files to server
   - Create production database
   - Update `config/config.php` with production settings
   - Set proper file permissions
   - Configure SSL/HTTPS
   - Test thoroughly

For detailed deployment guide, see [docs/diagrams/04_DEPLOYMENT.md](docs/diagrams/04_DEPLOYMENT.md)

---

## 🔧 Troubleshooting

### Common Issues

**Database Connection Failed**
- Check MySQL is running
- Verify credentials in `config/database.php`
- Ensure database exists

**Images Not Loading**
- Check `BASE_URL` in `config/config.php`
- Verify `uploads/` folder permissions (755)
- Clear browser cache

**Page Not Found (404)**
- Verify `BASE_URL` matches folder name
- Check Apache is running
- Ensure `.htaccess` is present

**Can't Upload Books**
- Check `uploads/` folder permissions
- Verify `MAX_FILE_SIZE` in config
- Check PHP upload limits in `php.ini`

For more solutions, see [docs/QUICK_REFERENCE.md](docs/QUICK_REFERENCE.md)

---

## 🗺️ Roadmap

### Version 2.0 (Planned)

- [ ] Multi-language support
- [ ] Advanced analytics dashboard
- [ ] Email notifications
- [ ] Book recommendations (AI-powered)
- [ ] Mobile app (React Native)
- [ ] REST API with authentication tokens
- [ ] Elasticsearch integration for better search
- [ ] Dark mode
- [ ] Social features (book clubs, discussions)
- [ ] E-book reader with annotations

### Version 1.1 (In Progress)

- [x] Improved folder structure
- [x] Comprehensive documentation
- [x] Project diagrams
- [ ] Unit tests
- [ ] Automated backups
- [ ] Performance optimization

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

```
MIT License

Copyright (c) 2026 Parul University Digital Library

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.
```

---

## 🙏 Acknowledgments

### Built With

- [Bootstrap](https://getbootstrap.com/) - UI Framework
- [Font Awesome](https://fontawesome.com/) - Icons
- [PHP](https://www.php.net/) - Backend Language
- [MySQL](https://www.mysql.com/) - Database

### Inspiration

This project was inspired by the need for accessible digital education resources in academic institutions.

### Contributors

Thanks to all contributors who have helped shape this project!

---

## 📞 Support

### Documentation

- [Setup Guide](docs/SETUP_GUIDE.md) - Complete installation instructions
- [Quick Reference](docs/QUICK_REFERENCE.md) - Quick lookup guide
- [Diagrams](docs/diagrams/) - Visual documentation

### Contact

- **Project Maintainer**: [Your Name]
- **Email**: your.email@example.com
- **GitHub**: [@yourusername](https://github.com/yourusername)

### Reporting Issues

Found a bug? Have a feature request?

1. Check existing issues first
2. Create a new issue with detailed description
3. Include steps to reproduce (for bugs)
4. Add screenshots if applicable

---

## 📊 Project Stats

![GitHub stars](https://img.shields.io/github/stars/yourusername/parul-clone?style=social)
![GitHub forks](https://img.shields.io/github/forks/yourusername/parul-clone?style=social)
![GitHub issues](https://img.shields.io/github/issues/yourusername/parul-clone)
![GitHub pull requests](https://img.shields.io/github/issues-pr/yourusername/parul-clone)

---

<div align="center">

**Made with ❤️ for Education**

⭐ Star this repo if you find it helpful!

[Back to Top](#-parul-university-digital-library)

</div>
