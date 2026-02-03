# User Flow Diagrams

## 1. Student User Flow

```mermaid
flowchart TD
    Start([Student Visits Website]) --> Guest{Logged In?}
    Guest -->|No| Browse[Browse Books as Guest]
    Guest -->|No| Register[Register Account]
    Guest -->|Yes| Dashboard[View Homepage]
    
    Browse --> ViewBook[View Book Details]
    ViewBook --> LoginPrompt{Want to Read?}
    LoginPrompt -->|Yes| Login[Login Required]
    Login --> Dashboard
    
    Register --> VerifyEmail[Verify Email]
    VerifyEmail --> Login
    
    Dashboard --> Search[Search Books]
    Dashboard --> Filter[Filter by Category]
    Dashboard --> ViewDetails[View Book Details]
    
    ViewDetails --> AddFav[Add to Favorites]
    ViewDetails --> ReadBook[Read Book/PDF]
    ViewDetails --> Download[Download PDF]
    ViewDetails --> WriteReview[Write Review]
    
    ReadBook --> TrackHistory[Update Reading History]
    Download --> TrackDownload[Track Download Count]
    
    AddFav --> Profile[View Profile]
    TrackHistory --> Profile
    Profile --> ViewFavorites[View Favorites]
    Profile --> ViewHistory[View Reading History]
    
    Profile --> Logout[Logout]
    Logout --> Start
    
    style Start fill:#e3f2fd
    style Dashboard fill:#c8e6c9
    style Profile fill:#fff9c4
    style Logout fill:#ffcdd2
```

## 2. Admin User Flow

```mermaid
flowchart TD
    Start([Admin Visits Website]) --> AdminLogin[Admin Login]
    AdminLogin --> AdminDash[Admin Dashboard]
    
    AdminDash --> ViewStats[View Statistics]
    AdminDash --> ManageBooks[Manage Books]
    AdminDash --> ManageUsers[Manage Users]
    AdminDash --> ManageCategories[Manage Categories]
    AdminDash --> ViewLogs[View Activity Logs]
    AdminDash --> ExportData[Export Reports]
    
    ManageBooks --> AddBook[Add New Book]
    ManageBooks --> EditBook[Edit Book]
    ManageBooks --> DeleteBook[Delete Book]
    
    AddBook --> UploadPDF{Upload Type?}
    UploadPDF -->|PDF File| UploadFile[Upload PDF File]
    UploadPDF -->|External Link| AddLink[Add External Link]
    UploadFile --> ExtractCover[Auto-Extract Cover]
    AddLink --> ManualCover[Add Cover URL]
    ExtractCover --> SaveBook[Save Book to Database]
    ManualCover --> SaveBook
    
    ManageUsers --> BlockUser[Block/Unblock User]
    ManageUsers --> DeleteUser[Delete User]
    ManageUsers --> ViewUserActivity[View User Activity]
    
    ManageCategories --> AddCategory[Add Category]
    ManageCategories --> EditCategory[Edit Category]
    
    ExportData --> ExportBooks[Export Books Report]
    ExportData --> ExportUsers[Export Users Report]
    
    AdminDash --> Logout[Logout]
    Logout --> Start
    
    style Start fill:#e3f2fd
    style AdminDash fill:#ffecb3
    style ManageBooks fill:#c8e6c9
    style ManageUsers fill:#f8bbd0
    style Logout fill:#ffcdd2
```

## 3. Book Reading Flow

```mermaid
flowchart TD
    Start([User Clicks Read Book]) --> CheckAuth{Authenticated?}
    CheckAuth -->|No| RedirectLogin[Redirect to Login]
    CheckAuth -->|Yes| CheckType{Book Type?}
    
    RedirectLogin --> Login[User Logs In]
    Login --> CheckType
    
    CheckType -->|PDF File| LoadPDF[Load PDF Viewer]
    CheckType -->|External Link| OpenExternal[Open External Resource]
    
    LoadPDF --> DisplayPDF[Display PDF in iframe]
    DisplayPDF --> UpdateViews[Update View Count]
    DisplayPDF --> RecordHistory[Record in Reading History]
    
    OpenExternal --> UpdateViews
    OpenExternal --> RecordHistory
    
    RecordHistory --> CheckExisting{History Exists?}
    CheckExisting -->|Yes| UpdateTimestamp[Update last_read_at]
    CheckExisting -->|No| CreateHistory[Create New History Entry]
    
    UpdateTimestamp --> Done([Reading Session Active])
    CreateHistory --> Done
    
    Done --> DownloadOption{Downloadable?}
    DownloadOption -->|Yes| ShowDownload[Show Download Button]
    DownloadOption -->|No| HideDownload[Hide Download Button]
    
    ShowDownload --> UserDownload{User Downloads?}
    UserDownload -->|Yes| TrackDownload[Increment Download Count]
    UserDownload -->|No| ContinueReading[Continue Reading]
    
    style Start fill:#e3f2fd
    style Done fill:#c8e6c9
    style LoadPDF fill:#fff9c4
    style RecordHistory fill:#f8bbd0
```

## 4. Authentication Flow

```mermaid
flowchart TD
    Start([User Visits Login Page]) --> EnterCreds[Enter Email & Password]
    EnterCreds --> Submit[Submit Form]
    
    Submit --> ValidateInput{Valid Input?}
    ValidateInput -->|No| ShowError[Show Validation Error]
    ShowError --> EnterCreds
    
    ValidateInput -->|Yes| CheckDB[Query Database]
    CheckDB --> UserExists{User Exists?}
    
    UserExists -->|No| InvalidCreds[Show Invalid Credentials]
    InvalidCreds --> EnterCreds
    
    UserExists -->|Yes| VerifyPassword{Password Correct?}
    VerifyPassword -->|No| InvalidCreds
    
    VerifyPassword -->|Yes| CheckActive{Account Active?}
    CheckActive -->|No| BlockedMsg[Show Account Blocked]
    BlockedMsg --> End([Login Failed])
    
    CheckActive -->|Yes| CreateSession[Create Session]
    CreateSession --> UpdateLastLogin[Update last_login]
    UpdateLastLogin --> LogActivity[Log Login Activity]
    
    LogActivity --> CheckRole{User Role?}
    CheckRole -->|Student| StudentDash[Redirect to Homepage]
    CheckRole -->|Admin| AdminDash[Redirect to Admin Dashboard]
    
    StudentDash --> Success([Login Successful])
    AdminDash --> Success
    
    style Start fill:#e3f2fd
    style Success fill:#c8e6c9
    style End fill:#ffcdd2
    style CreateSession fill:#fff9c4
```
