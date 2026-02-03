# Project Diagrams Index

Welcome to the Parul University Digital Library project diagrams! This folder contains comprehensive visual documentation of the entire system.

## 📋 Available Diagrams

### 1. [System Architecture](01_ARCHITECTURE.md)
**What it shows**: Overall system architecture with all layers
- Client layer (browsers)
- Presentation layer (PHP pages, assets)
- Application layer (API endpoints)
- Business logic layer (functions, security)
- Data layer (database, file storage)

**When to use**: Understanding how the entire system fits together

---

### 2. [Database Schema](02_DATABASE_SCHEMA.md)
**What it shows**: Complete database structure
- Entity Relationship Diagram (ERD)
- All tables and their relationships
- Field types and constraints
- Primary and foreign keys

**When to use**: 
- Database design and modifications
- Understanding data relationships
- Writing SQL queries

---

### 3. [User Flows](03_USER_FLOWS.md)
**What it shows**: How users interact with the system
- Student user flow
- Admin user flow
- Book reading flow
- Authentication flow

**When to use**:
- Understanding user journeys
- Designing new features
- Testing workflows

---

### 4. [Deployment](04_DEPLOYMENT.md)
**What it shows**: How to deploy the application
- Server deployment architecture
- Deployment steps (local & production)
- Server requirements
- Environment configuration
- Backup strategy

**When to use**:
- Setting up new environments
- Deploying to production
- Server configuration
- Troubleshooting deployment issues

---

### 5. [Folder Structure](05_FOLDER_STRUCTURE.md)
**What it shows**: Complete project organization
- Directory tree
- File purposes
- Permissions
- Organization guidelines

**When to use**:
- Navigating the codebase
- Adding new files
- Understanding project layout
- Setting file permissions

---

### 6. [API Structure](06_API_STRUCTURE.md)
**What it shows**: All API endpoints and their usage
- API architecture
- Endpoint reference
- Request/response formats
- Security details
- Usage examples

**When to use**:
- Integrating with APIs
- Understanding backend functionality
- Testing API endpoints
- Building new features

---

## 🎯 Quick Navigation

### For New Developers:
1. Start with [Folder Structure](05_FOLDER_STRUCTURE.md)
2. Then read [System Architecture](01_ARCHITECTURE.md)
3. Review [Database Schema](02_DATABASE_SCHEMA.md)
4. Study [User Flows](03_USER_FLOWS.md)

### For Deployment:
1. Read [Deployment](04_DEPLOYMENT.md)
2. Check [Folder Structure](05_FOLDER_STRUCTURE.md) for permissions
3. Review [System Architecture](01_ARCHITECTURE.md) for requirements

### For API Integration:
1. Start with [API Structure](06_API_STRUCTURE.md)
2. Reference [System Architecture](01_ARCHITECTURE.md) for context
3. Check [Database Schema](02_DATABASE_SCHEMA.md) for data structure

### For Feature Development:
1. Review [User Flows](03_USER_FLOWS.md)
2. Check [API Structure](06_API_STRUCTURE.md)
3. Reference [Database Schema](02_DATABASE_SCHEMA.md)
4. Follow [Folder Structure](05_FOLDER_STRUCTURE.md) guidelines

---

## 📝 Diagram Formats

All diagrams use **Mermaid** syntax, which renders beautifully in:
- GitHub
- GitLab
- VS Code (with Mermaid extension)
- Many markdown viewers

If your viewer doesn't support Mermaid, you can:
1. Copy the mermaid code
2. Paste it into [Mermaid Live Editor](https://mermaid.live)
3. Export as PNG/SVG

---

## 🔄 Keeping Diagrams Updated

When making changes to the project:

| Change Type | Update These Diagrams |
|-------------|----------------------|
| **New API endpoint** | API Structure |
| **Database table change** | Database Schema |
| **New user feature** | User Flows |
| **Folder reorganization** | Folder Structure |
| **Architecture change** | System Architecture |
| **Deployment process** | Deployment |

---

## 📚 Additional Documentation

- [Setup Guide](../SETUP_GUIDE.md) - Complete installation instructions
- [Quick Reference](../QUICK_REFERENCE.md) - Quick lookup for common tasks
- [README](../../README.md) - Project overview

---

**Last Updated**: February 2026  
**Maintained by**: Development Team
