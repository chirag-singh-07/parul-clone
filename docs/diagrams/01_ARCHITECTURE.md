# Project Architecture Diagrams

## 1. System Architecture Diagram

```mermaid
graph TB
    subgraph "Client Layer"
        Browser["Web Browser"]
    end
    
    subgraph "Presentation Layer"
        Pages["PHP Pages<br/>(index, book, admin, etc.)"]
        Assets["Static Assets<br/>(CSS, JS, Images)"]
    end
    
    subgraph "Application Layer"
        API["API Endpoints"]
        Auth["Authentication"]
        BookMgmt["Book Management"]
        AdminMgmt["Admin Management"]
    end
    
    subgraph "Business Logic Layer"
        Functions["Helper Functions"]
        Session["Session Management"]
        Security["Security Functions"]
    end
    
    subgraph "Data Layer"
        Database[("MySQL Database<br/>parul_library")]
        Uploads["File Storage<br/>(uploads/)"]
    end
    
    Browser --> Pages
    Browser --> Assets
    Pages --> API
    API --> Auth
    API --> BookMgmt
    API --> AdminMgmt
    Auth --> Functions
    BookMgmt --> Functions
    AdminMgmt --> Functions
    Functions --> Session
    Functions --> Security
    Functions --> Database
    BookMgmt --> Uploads
    Database --> Uploads
    
    style Browser fill:#e3f2fd
    style Database fill:#fff3e0
    style Uploads fill:#fff3e0
    style API fill:#f3e5f5
    style Functions fill:#e8f5e9
