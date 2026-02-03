# API Structure & Endpoints

## API Architecture

```mermaid
graph TB
    subgraph "Client Layer"
        Browser["Web Browser<br/>(JavaScript/Fetch)"]
    end
    
    subgraph "API Gateway"
        Router["API Router<br/>(api/*)"]
    end
    
    subgraph "Authentication APIs"
        Login["POST /api/auth/login.php"]
        Logout["POST /api/auth/logout.php"]
        Register["POST /api/auth/register.php"]
    end
    
    subgraph "Book Management APIs"
        GetBooks["GET /api/books/get_books.php"]
        AddBook["POST /api/books/add_book.php"]
        EditBook["PUT /api/books/edit_book.php"]
        DeleteBook["DELETE /api/books/delete_book.php"]
        ToggleFav["POST /api/books/toggle_favorite.php"]
        AddReview["POST /api/books/add_review.php"]
    end
    
    subgraph "Admin APIs"
        GetUsers["GET /api/admin/get_users.php"]
        ManageUsers["POST /api/admin/manage_users.php"]
        AddCategory["POST /api/admin/add_category.php"]
        GetLogs["GET /api/admin/get_logs.php"]
        ExportData["GET /api/admin/export_data.php"]
    end
    
    subgraph "Database"
        DB[("MySQL Database")]
    end
    
    Browser --> Router
    Router --> Login
    Router --> Logout
    Router --> Register
    Router --> GetBooks
    Router --> AddBook
    Router --> EditBook
    Router --> DeleteBook
    Router --> ToggleFav
    Router --> AddReview
    Router --> GetUsers
    Router --> ManageUsers
    Router --> AddCategory
    Router --> GetLogs
    Router --> ExportData
    
    Login --> DB
    Register --> DB
    GetBooks --> DB
    AddBook --> DB
    EditBook --> DB
    DeleteBook --> DB
    ToggleFav --> DB
    AddReview --> DB
    GetUsers --> DB
    ManageUsers --> DB
    AddCategory --> DB
    GetLogs --> DB
    ExportData --> DB
    
    style Browser fill:#e3f2fd
    style DB fill:#fff3e0
    style Login fill:#c8e6c9
    style GetBooks fill:#f3e5f5
    style GetUsers fill:#ffecb3
```

## API Endpoints Reference

### 🔐 Authentication APIs

#### 1. Login
**Endpoint**: `POST /api/auth/login.php`

**Request**:
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Response** (Success):
```json
{
  "success": true,
  "message": "Login successful",
  "user": {
    "id": 1,
    "full_name": "John Doe",
    "email": "user@example.com",
    "role": "student"
  }
}
```

**Response** (Error):
```json
{
  "success": false,
  "message": "Invalid credentials"
}
```

---

#### 2. Register
**Endpoint**: `POST /api/auth/register.php`

**Request**:
```json
{
  "full_name": "John Doe",
  "email": "user@example.com",
  "password": "password123",
  "confirm_password": "password123"
}
```

**Response**:
```json
{
  "success": true,
  "message": "Registration successful"
}
```

---

#### 3. Logout
**Endpoint**: `POST /api/auth/logout.php`

**Response**:
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

---

### 📚 Book Management APIs

#### 1. Get Books
**Endpoint**: `GET /api/books/get_books.php`

**Query Parameters**:
- `search` (optional): Search term
- `category` (optional): Category ID
- `page` (optional): Page number (default: 1)
- `limit` (optional): Items per page (default: 12)

**Response**:
```json
{
  "success": true,
  "books": [
    {
      "id": 1,
      "title": "Introduction to PHP",
      "author_name": "John Smith",
      "category_name": "Educational Book",
      "cover_image": "http://localhost/parul-clone/uploads/covers/book1.jpg",
      "file_type": "pdf",
      "is_downloadable": true,
      "views_count": 150,
      "downloads_count": 45,
      "is_favorite": false
    }
  ],
  "categories": [
    {"id": 1, "name": "Educational Book"},
    {"id": 2, "name": "Sample Paper"}
  ],
  "pagination": {
    "current_page": 1,
    "total_pages": 5,
    "total_books": 50
  }
}
```

---

#### 2. Add Book (Admin Only)
**Endpoint**: `POST /api/books/add_book.php`

**Request** (multipart/form-data):
```
title: "Introduction to PHP"
author_name: "John Smith"
category_id: 1
description: "A comprehensive guide to PHP"
file_type: "pdf"
file: [PDF file upload]
cover: [Image file upload]
is_downloadable: true
```

**Response**:
```json
{
  "success": true,
  "message": "Book added successfully",
  "book_id": 123
}
```

---

#### 3. Toggle Favorite
**Endpoint**: `POST /api/books/toggle_favorite.php`

**Request**:
```json
{
  "book_id": 1
}
```

**Response**:
```json
{
  "success": true,
  "is_favorite": true,
  "message": "Added to favorites"
}
```

---

#### 4. Add Review
**Endpoint**: `POST /api/books/add_review.php`

**Request**:
```json
{
  "book_id": 1,
  "rating": 5,
  "comment": "Excellent book!"
}
```

**Response**:
```json
{
  "success": true,
  "message": "Review added successfully"
}
```

---

### 👤 Admin APIs

#### 1. Get Users (Admin Only)
**Endpoint**: `GET /api/admin/get_users.php`

**Response**:
```json
{
  "success": true,
  "users": [
    {
      "id": 1,
      "full_name": "John Doe",
      "email": "john@example.com",
      "role": "student",
      "is_active": true,
      "created_at": "2026-01-01 10:00:00",
      "last_login": "2026-02-04 01:00:00"
    }
  ]
}
```

---

#### 2. Manage Users (Admin Only)
**Endpoint**: `POST /api/admin/manage_users.php`

**Request** (Block User):
```json
{
  "action": "block",
  "user_id": 5
}
```

**Request** (Delete User):
```json
{
  "action": "delete",
  "user_id": 5
}
```

**Response**:
```json
{
  "success": true,
  "message": "User blocked successfully"
}
```

---

#### 3. Add Category (Admin Only)
**Endpoint**: `POST /api/admin/add_category.php`

**Request**:
```json
{
  "name": "Research Papers",
  "description": "Academic research papers"
}
```

**Response**:
```json
{
  "success": true,
  "message": "Category added successfully",
  "category_id": 7
}
```

---

#### 4. Get Activity Logs (Admin Only)
**Endpoint**: `GET /api/admin/get_logs.php`

**Query Parameters**:
- `limit` (optional): Number of logs (default: 100)
- `user_id` (optional): Filter by user

**Response**:
```json
{
  "success": true,
  "logs": [
    {
      "id": 1,
      "user_id": 5,
      "action": "login",
      "details": "User logged in",
      "ip_address": "192.168.1.1",
      "created_at": "2026-02-04 01:00:00"
    }
  ]
}
```

---

## API Response Codes

| Code | Meaning | Description |
|------|---------|-------------|
| **200** | OK | Request successful |
| **201** | Created | Resource created successfully |
| **400** | Bad Request | Invalid input data |
| **401** | Unauthorized | Authentication required |
| **403** | Forbidden | Insufficient permissions |
| **404** | Not Found | Resource not found |
| **500** | Server Error | Internal server error |

---

## API Security

### Authentication
- Session-based authentication using PHP sessions
- Login required for most endpoints
- Admin role required for admin endpoints

### Input Validation
- All inputs sanitized using `sanitizeInput()` function
- SQL injection prevention using prepared statements
- XSS prevention using `h()` (htmlspecialchars) function

### CSRF Protection
- CSRF tokens for form submissions
- Token validation on API requests

### Rate Limiting
- Implement rate limiting for login attempts
- Prevent brute force attacks

---

## API Usage Examples

### JavaScript (Fetch API)

```javascript
// Login Example
async function login(email, password) {
    const response = await fetch('api/auth/login.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ email, password })
    });
    
    const data = await response.json();
    return data;
}

// Get Books Example
async function getBooks(search = '', category = '', page = 1) {
    const params = new URLSearchParams({
        search,
        category,
        page
    });
    
    const response = await fetch(`api/books/get_books.php?${params}`);
    const data = await response.json();
    return data;
}

// Toggle Favorite Example
async function toggleFavorite(bookId) {
    const response = await fetch('api/books/toggle_favorite.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ book_id: bookId })
    });
    
    const data = await response.json();
    return data;
}
```

---

**Last Updated**: February 2026  
**Version**: 1.0
