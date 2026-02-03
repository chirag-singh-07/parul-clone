# Deployment Diagram

## Server Deployment Architecture

```mermaid
graph TB
    subgraph "Client Devices"
        Desktop["Desktop Browser"]
        Mobile["Mobile Browser"]
        Tablet["Tablet Browser"]
    end
    
    subgraph "Web Server - Apache"
        WebServer["Apache HTTP Server<br/>Port: 80/443"]
        PHP["PHP 7.4+<br/>Runtime Engine"]
    end
    
    subgraph "Application Server"
        AppFiles["Application Files<br/>/xampp/htdocs/parul-clone/"]
        PublicPages["Public Pages<br/>(index.php, login.php, etc.)"]
        API["API Endpoints<br/>(api/*)"]
        Config["Configuration<br/>(config/*)"]
        Includes["Shared Functions<br/>(includes/*)"]
    end
    
    subgraph "Database Server"
        MySQL["MySQL Server<br/>Port: 3306"]
        DB[("parul_library<br/>Database")]
    end
    
    subgraph "File Storage"
        Uploads["Uploads Directory"]
        Books["PDF Files<br/>(uploads/books/)"]
        Covers["Cover Images<br/>(uploads/covers/)"]
        Profiles["Profile Pictures<br/>(uploads/profiles/)"]
    end
    
    subgraph "Static Assets"
        CSS["Stylesheets<br/>(assets/css/)"]
        JS["JavaScript<br/>(assets/js/)"]
        Images["Static Images"]
    end
    
    Desktop --> WebServer
    Mobile --> WebServer
    Tablet --> WebServer
    
    WebServer --> PHP
    PHP --> AppFiles
    AppFiles --> PublicPages
    AppFiles --> API
    AppFiles --> Config
    AppFiles --> Includes
    
    PublicPages --> MySQL
    API --> MySQL
    Includes --> MySQL
    MySQL --> DB
    
    PublicPages --> Uploads
    API --> Uploads
    Uploads --> Books
    Uploads --> Covers
    Uploads --> Profiles
    
    PublicPages --> CSS
    PublicPages --> JS
    PublicPages --> Images
    
    style Desktop fill:#e3f2fd
    style Mobile fill:#e3f2fd
    style Tablet fill:#e3f2fd
    style WebServer fill:#fff3e0
    style MySQL fill:#f3e5f5
    style Uploads fill:#e8f5e9
```

## Deployment Steps

### 1. Local Development (XAMPP)

```mermaid
flowchart LR
    A[Install XAMPP] --> B[Start Apache & MySQL]
    B --> C[Create Database]
    C --> D[Import SQL Schema]
    D --> E[Copy Project Files]
    E --> F[Configure BASE_URL]
    F --> G[Test Application]
    
    style A fill:#e3f2fd
    style G fill:#c8e6c9
```

### 2. Production Deployment

```mermaid
flowchart TD
    Start([Prepare for Deployment]) --> Backup[Backup Current Data]
    Backup --> Server[Setup Production Server]
    
    Server --> InstallStack[Install LAMP/LEMP Stack]
    InstallStack --> ConfigApache[Configure Apache/Nginx]
    ConfigApache --> ConfigPHP[Configure PHP]
    ConfigPHP --> ConfigMySQL[Configure MySQL]
    
    ConfigMySQL --> CreateDB[Create Production Database]
    CreateDB --> ImportSchema[Import Database Schema]
    ImportSchema --> CreateUser[Create Database User]
    CreateUser --> SetPermissions[Set Database Permissions]
    
    SetPermissions --> UploadFiles[Upload Application Files]
    UploadFiles --> SetFilePerms[Set File Permissions]
    SetFilePerms --> ConfigApp[Update config.php]
    
    ConfigApp --> UpdateBaseURL[Update BASE_URL]
    UpdateBaseURL --> UpdateDBCreds[Update DB Credentials]
    UpdateDBCreds --> SetupUploads[Setup Uploads Directory]
    
    SetupUploads --> TestApp[Test Application]
    TestApp --> CheckPages{All Pages Work?}
    CheckPages -->|No| Debug[Debug Issues]
    Debug --> TestApp
    
    CheckPages -->|Yes| TestDB{Database Works?}
    TestDB -->|No| Debug
    TestDB -->|Yes| TestUploads{Uploads Work?}
    TestUploads -->|No| Debug
    
    TestUploads -->|Yes| SSL[Setup SSL Certificate]
    SSL --> ConfigHTTPS[Configure HTTPS]
    ConfigHTTPS --> FinalTest[Final Testing]
    
    FinalTest --> GoLive([Go Live!])
    
    style Start fill:#e3f2fd
    style GoLive fill:#c8e6c9
    style Debug fill:#ffcdd2
```

## Server Requirements

### Minimum Requirements

| Component | Requirement |
|-----------|-------------|
| **Web Server** | Apache 2.4+ or Nginx 1.18+ |
| **PHP** | 7.4 or higher |
| **Database** | MySQL 5.7+ or MariaDB 10.3+ |
| **RAM** | 2 GB minimum, 4 GB recommended |
| **Storage** | 10 GB minimum (depends on PDF uploads) |
| **OS** | Linux (Ubuntu 20.04+), Windows Server, or macOS |

### PHP Extensions Required

- `pdo_mysql` - Database connectivity
- `gd` or `imagick` - Image processing
- `mbstring` - String handling
- `json` - JSON processing
- `session` - Session management
- `fileinfo` - File type detection

### Directory Permissions

```
parul-clone/
├── uploads/           # 755 (writable by web server)
│   ├── books/        # 755
│   ├── covers/       # 755
│   └── profiles/     # 755
├── config/           # 644 (read-only)
├── api/              # 644
├── includes/         # 644
└── *.php             # 644
```

## Environment Configuration

### Development (Local)
```php
// config/config.php
define('BASE_URL', 'http://localhost/parul-clone/');
define('DB_HOST', 'localhost');
define('DB_NAME', 'parul_library');
define('DB_USER', 'root');
define('DB_PASS', '');

// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

### Production (Live Server)
```php
// config/config.php
define('BASE_URL', 'https://yourdomain.com/');
define('DB_HOST', 'localhost');
define('DB_NAME', 'parul_library');
define('DB_USER', 'parul_user');
define('DB_PASS', 'strong_password_here');

// Disable error display
ini_set('display_errors', 0);
error_reporting(0);
```

## Backup Strategy

```mermaid
flowchart LR
    A[Daily Backup] --> B[Database Dump]
    A --> C[File Backup]
    B --> D[Store in Backup Server]
    C --> D
    D --> E[Verify Backup]
    E --> F{Backup Valid?}
    F -->|Yes| G[Rotate Old Backups]
    F -->|No| H[Alert Admin]
    G --> I[Keep Last 30 Days]
    
    style A fill:#e3f2fd
    style G fill:#c8e6c9
    style H fill:#ffcdd2
```
