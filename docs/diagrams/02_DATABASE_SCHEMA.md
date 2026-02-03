# Database Schema Diagram

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ FAVORITES : creates
    USERS ||--o{ READING_HISTORY : has
    USERS ||--o{ REVIEWS : writes
    USERS ||--o{ ACTIVITY_LOGS : generates
    BOOKS ||--o{ FAVORITES : "is favorited"
    BOOKS ||--o{ READING_HISTORY : "is read"
    BOOKS ||--o{ REVIEWS : receives
    CATEGORIES ||--o{ BOOKS : contains
    AUTHORS ||--o{ BOOKS : writes

    USERS {
        int id PK
        string full_name
        string email UK
        string password_hash
        enum role "student/admin"
        string profile_picture
        boolean is_active
        timestamp created_at
        timestamp last_login
    }

    BOOKS {
        int id PK
        string title
        string author_name
        int category_id FK
        text description
        string cover_image
        string file_path
        enum file_type "pdf/link"
        string external_link
        timestamp upload_date
        int downloads_count
        int views_count
        boolean is_downloadable
    }

    CATEGORIES {
        int id PK
        string name UK
        text description
        timestamp created_at
    }

    AUTHORS {
        int id PK
        string name
        text bio
        timestamp created_at
    }

    FAVORITES {
        int id PK
        int user_id FK
        int book_id FK
        timestamp created_at
    }

    READING_HISTORY {
        int id PK
        int user_id FK
        int book_id FK
        timestamp last_read_at
        int progress_percentage
    }

    REVIEWS {
        int id PK
        int user_id FK
        int book_id FK
        int rating "1-5"
        text comment
        timestamp created_at
    }

    ACTIVITY_LOGS {
        int id PK
        int user_id FK
        string action
        text details
        string ip_address
        timestamp created_at
    }
```

## Database Tables Overview

| Table | Purpose | Key Relationships |
|-------|---------|-------------------|
| **users** | Store user accounts (students & admins) | Primary table for authentication |
| **books** | Store book/resource information | Links to categories, favorites, history |
| **categories** | Organize books into categories | One-to-many with books |
| **authors** | Store author information | One-to-many with books |
| **favorites** | Track user's favorite books | Many-to-many (users ↔ books) |
| **reading_history** | Track reading progress | Many-to-many (users ↔ books) |
| **reviews** | Store book reviews and ratings | Many-to-many (users ↔ books) |
| **activity_logs** | System activity logging | Links to users |
