# Multi-Tenant HR Outsourcing Platform

## 📋 Table of Contents

1. [Overview](#overview)
2. [Features](#features)
3. [Technology Stack](#technology-stack)
4. [System Requirements](#system-requirements)
5. [Installation](#installation)
6. [Architecture](#architecture)
7. [Database Schema](#database-schema)
8. [API Documentation](#api-documentation)
9. [Authentication & Authorization](#authentication--authorization)
10. [Multi-Tenancy Implementation](#multi-tenancy-implementation)
11. [Testing](#testing)
12. [Seeded User Credentials](#seeded-user-credentials)

---

## Overview

A comprehensive **Multi-Tenant HR Outsourcing Platform** built with Laravel 11, designed to manage multiple companies from a single application instance. Each company operates in complete isolation with its own employees, positions, vacancies, leave requests, and attendance records.

## [🔴 Live Demo](https://nexus.hackers.ge/)

### Key Capabilities

- **Multi-Company Management**: Manage unlimited companies with complete data isolation
- **Role-Based Access Control**: 4 distinct roles (Admin, HR, Company Admin, Employee)
- **Public Job Board**: RESTful API for publishing vacancies
- **Leave Management**: Request, approve/reject leave request
- **Attendance Tracking**: Daily check-in/check-out with duration calculation
- **Organization Hierarchy**: Manager-employee relationships with visual org chart
- **Self-Service Portal**: Employee dashboard for personal data and requests

---

## Features

### ✅ Completed Features

#### 1. Multi-Tenancy
- [x] Company isolation using Global Scopes
- [x] Automatic tenant filtering on queries
- [x] Cross-tenant access prevention
- [x] Global Admin access to all companies

#### 2. Role Management
- [x] Admin (Global - sees all companies)
- [x] HR (Can be global or company-specific)
- [x] Company Admin (Manages one company)
- [x] Employee (Regular user)

#### 3. Vacancies Module
- [x] Public API endpoints (GET /api/v1/public/vacancies)
- [x] Protected API (POST /api/v1/companies/{company}/vacancies)
- [x] Draft/Published status workflow
- [x] Expiration date handling
- [x] Employment type filtering

#### 4. Leave Management
- [x] Employee leave request submission
- [x] HR/Admin approval workflow
- [x] Overlap detection
- [x] Leave balance calculation
- [x] Multiple leave types (Vacation, Sick, Unpaid, etc.)

#### 5. Attendance System
- [x] Daily check-in/check-out
- [x] One attendance per day validation
- [x] Duration auto-calculation
- [x] Attendance reports for managers
- [x] Personal attendance history

#### 6. Organizational Structure
- [x] Position management
- [x] Hierarchical position relationships
- [x] Manager-employee assignments
- [x] Visual organization chart
- [x] Subordinate listing

#### 7. UI Components
- [x] Modern responsive Blade templates
- [x] Tailwind CSS styling
- [x] Alpine.js interactivity
- [x] Lucide icons
- [x] Dashboard with role-specific widgets

---

## Technology Stack

### Backend
- **Framework**: Laravel 11.x
- **PHP**: 8.2+
- **Database**: MySQL 8.0+ / SQLite (development)
- **Authentication**: Laravel Sanctum

---

## System Requirements

### Minimum Requirements
- PHP 8.2 or higher
- Composer 2.x
- Node.js 18.x or higher
- MySQL 8.0+ or SQLite 3.x
- Web Server (Apache/Nginx)

### Recommended
- PHP 8.3
- MySQL 8.0
- 2GB RAM minimum
- SSL Certificate for production

### PHP Extensions Required
```
- OpenSSL
- PDO
- Mbstring
- Tokenizer
- XML
- Ctype
- JSON
- BCMath
```

---

## Installation

### 1. Clone Repository

```bash
git clone https://github.com/kuduxaaa/nexus-hr-platform.git
cd nexus-hr-platform
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Database

Edit `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nexus_hr
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Run Migrations & Seeders

```bash
# Create database tables
php artisan migrate

# Seed with demo data
php artisan db:seed
```

### 6. Build Frontend Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 7. Start Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

### 8. Storage Link (for file uploads)

```bash
php artisan storage:link
```

---

## Architecture

### System Architecture Diagram


```mermaid
flowchart TB
    subgraph CL[CLIENT LAYER]
        Browser["Browser<br/>(Blade UI)"]
        Mobile["Mobile App<br/>(Future)"]
        APIClient["API Client<br/>(Public)"]
    end

    subgraph AL[APPLICATION LAYER]
        subgraph Routes["Laravel Routes"]
            WebRoutes["web.php<br/>(Blade UI)"]
            ApiRoutes["api.php<br/>(REST API)"]
        end

        subgraph Middleware["Middleware"]
            Auth["Authentication<br/>(Sanctum)"]
            PoliciesMW["Authorization<br/>(Policies)"]
            CSRF["CSRF Protection"]
        end

        subgraph Controllers["Controllers"]
            DashboardCtrl["DashboardController"]
            VacancyCtrl["VacancyController"]
            EmployeeCtrl["EmployeeController"]
            LeaveCtrl["LeaveRequestController"]
            AttendanceCtrl["AttendanceController"]
            ApiCtrl["API Controllers"]
        end
    end

    subgraph BL[BUSINESS LOGIC LAYER]
        subgraph Models["Eloquent Models"]
            User["User"]
            Company["Company"]
            Position["Position"]
            Vacancy["Vacancy"]
            Leave["LeaveRequest"]
            Attendance["Attendance"]
        end

        subgraph Tenancy["Multi-Tenancy"]
            Scope["BelongsToCompany<br/>(Global Scope)"]
            AutoAssign["Auto company_id"]
        end

        subgraph Policies["Policies"]
            VacancyPolicy
            UserPolicy
            CompanyPolicy
            AbsencePolicy
        end
    end

    subgraph DL[DATA LAYER]
        DB["MySQL<br/><br/>companies<br/>users<br/>positions<br/>vacancies<br/>leave_requests<br/>attendances<br/>absences"]
    end

    Browser --> WebRoutes
    Mobile --> ApiRoutes
    APIClient --> ApiRoutes

    WebRoutes --> Middleware
    ApiRoutes --> Middleware

    Middleware --> Controllers
    Controllers --> Models
    Models --> Tenancy
    Models --> Policies

    Models --> DB
```

### Multi-Tenancy Flow

## Request Lifecycle

```mermaid
flowchart TD
    A["1. User Login<br/>(Company Admin: IT Connect)"]

    B["2. Middleware<br/>Authenticate User"]

    C["3. Controller<br/>VacancyController@index"]

    D["4. Model<br/>Vacancy::all()"]

    E["5. BelongsToCompany Trait<br/>(Global Scope)"]

    F{"Is user Admin / HR?"}

    G["YES<br/>No filtering<br/>(Sees all)"]
    H["NO<br/>Filter by company_id"]

    I["6. Query Executed<br/>SELECT * FROM vacancies<br/>WHERE company_id = 1"]

    J["7. Result<br/>Only IT Connect vacancies"]

    K["8. View<br/>Blade renders data"]

    A --> B
    B --> C
    C --> D
    D --> E
    E --> F

    F -->|YES| G
    F -->|NO| H

    G --> K
    H --> I
    I --> J
    J --> K
```

### Request Flow Diagram

```mermaid
flowchart TD
    A["HTTP Request"]

    B["Router<br/>(web.php / api.php)"]

    C["Middleware<br/>(auth, sanctum)"]

    D["Controller<br/>(VacancyController)"]

    E["Policy<br/>(Authorization)"]

    F["Model<br/>(Eloquent + Global Scope)"]

    G["Database<br/>(MySQL)"]

    H["Response<br/>(JSON / Blade View)"]

    A --> B
    B --> C
    C --> D
    D --> E
    E --> F
    F --> G
    G --> H
```

---

## Database Schema

### Entity Relationship Diagram
```mermaid
erDiagram
    COMPANIES {
        int id PK
        string name
        string subdomain
        string logo
        datetime created_at
        datetime updated_at
    }

    USERS {
        int id PK
        int company_id FK
        int manager_id FK
        int position_id FK
        string name
        string email
        string password
        string role
        boolean is_active
        datetime created_at
        datetime deleted_at
    }

    POSITIONS {
        int id PK
        int company_id FK
        int parent_id FK
        string title
        datetime created_at
    }

    VACANCIES {
        int id PK
        int company_id FK
        string title
        string description
        string location
        string employment_type
        string status
        datetime published_at
        datetime expiration_date
        datetime created_at
    }

    LEAVE_REQUESTS {
        int id PK
        int user_id FK
        int company_id FK
        int approved_by FK
        string type
        date start_date
        date end_date
        string reason
        string status
        datetime approved_at
        datetime created_at
    }

    ATTENDANCES {
        int id PK
        int user_id FK
        int company_id FK
        date date
        time check_in
        time check_out
        int duration_min
        datetime created_at
    }

    ABSENCES {
        int id PK
        int user_id FK
        int company_id FK
        int recorded_by FK
        date date
        string type
        string notes
        datetime created_at
    }

    %% Relationships
    COMPANIES ||--o{ USERS : has
    COMPANIES ||--o{ POSITIONS : has
    COMPANIES ||--o{ VACANCIES : has
    COMPANIES ||--o{ LEAVE_REQUESTS : has
    COMPANIES ||--o{ ATTENDANCES : has
    COMPANIES ||--o{ ABSENCES : has

    USERS ||--o{ LEAVE_REQUESTS : requests
    USERS ||--o{ ATTENDANCES : logs
    USERS ||--o{ ABSENCES : has

    USERS ||--o{ USERS : manages
    POSITIONS ||--o{ POSITIONS : parent_of

    USERS ||--o{ ABSENCES : records
    USERS ||--o{ LEAVE_REQUESTS : approves
```

### Table Descriptions

#### `companies`
Stores tenant company information.

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | varchar(255) | Company legal name |
| subdomain | varchar(50) | Unique subdomain identifier |
| logo | varchar(255) | Path to logo file (nullable) |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Last update timestamp |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE (subdomain)

---

#### `users`
Stores all system users (employees, admins, HR).

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| company_id | bigint | Foreign key to companies (nullable for global admins) |
| name | varchar(255) | Full name |
| email | varchar(255) | Unique email address |
| password | varchar(255) | Hashed password |
| role | varchar(50) | User role (admin, hr, company_admin, employee) |
| manager_id | bigint | Foreign key to users (nullable) |
| position_id | bigint | Foreign key to positions (nullable) |
| is_active | boolean | Account status |
| email_verified_at | timestamp | Email verification timestamp |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Last update timestamp |
| deleted_at | timestamp | Soft delete timestamp (nullable) |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE (email)
- INDEX (company_id)
- INDEX (manager_id)
- INDEX (position_id)

**Foreign Keys:**
- company_id → companies(id) ON DELETE SET NULL
- manager_id → users(id) ON DELETE SET NULL
- position_id → positions(id) ON DELETE SET NULL

---

#### `positions`
Job positions within each company.

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| company_id | bigint | Foreign key to companies |
| title | varchar(255) | Position title |
| parent_id | bigint | Foreign key to positions (hierarchical structure) |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Last update timestamp |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (company_id)
- INDEX (parent_id)

**Foreign Keys:**
- company_id → companies(id) ON DELETE CASCADE
- parent_id → positions(id) ON DELETE SET NULL

---

#### `vacancies`
Job openings posted by companies.

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| company_id | bigint | Foreign key to companies |
| title | varchar(255) | Job title |
| description | text | Job description |
| location | varchar(255) | Job location |
| employment_type | varchar(50) | Employment type (full-time, part-time, etc.) |
| status | varchar(50) | Status (draft, published) |
| published_at | timestamp | Publication timestamp (nullable) |
| expiration_date | date | Expiration date (nullable) |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Last update timestamp |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (company_id)
- INDEX (status)
- INDEX (published_at)

**Foreign Keys:**
- company_id → companies(id) ON DELETE CASCADE

---

#### `leave_requests`
Employee leave/vacation requests.

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | Foreign key to users (requester) |
| company_id | bigint | Foreign key to companies |
| type | varchar(50) | Leave type (vacation, sick, personal, etc.) |
| start_date | date | Leave start date |
| end_date | date | Leave end date |
| reason | text | Reason for leave (nullable) |
| status | varchar(50) | Status (pending, approved, rejected) |
| approved_by | bigint | Foreign key to users (approver, nullable) |
| approved_at | timestamp | Approval timestamp (nullable) |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Last update timestamp |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (user_id)
- INDEX (company_id)
- INDEX (status)
- INDEX (start_date, end_date)

**Foreign Keys:**
- user_id → users(id) ON DELETE CASCADE
- company_id → companies(id) ON DELETE CASCADE
- approved_by → users(id) ON DELETE SET NULL

---

#### `attendances`
Daily employee check-in/check-out records.

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | Foreign key to users |
| company_id | bigint | Foreign key to companies |
| date | date | Attendance date |
| check_in | timestamp | Check-in time (nullable) |
| check_out | timestamp | Check-out time (nullable) |
| duration_minutes | integer | Total duration in minutes (nullable) |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Last update timestamp |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE (user_id, date) - One record per user per day
- INDEX (company_id)
- INDEX (date)

**Foreign Keys:**
- user_id → users(id) ON DELETE CASCADE
- company_id → companies(id) ON DELETE CASCADE

---

#### `absences`
HR-recorded absences (unplanned/manual entries).

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | Foreign key to users (absent employee) |
| company_id | bigint | Foreign key to companies |
| date | date | Absence date |
| type | varchar(50) | Absence type (sick, unpaid, emergency, etc.) |
| notes | text | Additional notes (nullable) |
| recorded_by | bigint | Foreign key to users (HR who recorded) |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Last update timestamp |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (user_id)
- INDEX (company_id)
- INDEX (date)

**Foreign Keys:**
- user_id → users(id) ON DELETE CASCADE
- company_id → companies(id) ON DELETE CASCADE
- recorded_by → users(id)

---

## API Documentation

### Base URL
```
Production: https://nexus.hackers.ge/api/v1
Development: http://localhost:8000/api/v1
```

### Authentication
All protected endpoints require Bearer token authentication via Laravel Sanctum.

**Header:**
```
Authorization: Bearer {your_access_token}
```

---

### Public Endpoints

#### 1. Get All Published Vacancies

```http
GET /api/v1/public/vacancies
```

**Description:** Retrieve all published, non-expired job vacancies.

**Query Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| location | string | No | Filter by location (partial match) |
| employment_type | string | No | Filter by employment type |
| search | string | No | Search in title, description, location |
| page | integer | No | Page number (default: 1) |

**Success Response (200 OK):**

```json
{
  "data": [
    {
      "id": 1,
      "title": "Senior Laravel Developer",
      "company": {
        "id": 1,
        "name": "IT Connect",
        "subdomain": "itconnect",
        "logo_url": "https://nexus.hackers.ge/storage/logos/itconnect.png"
      },
      "description": "We are looking for an experienced Laravel developer...",
      "location": "Tbilisi",
      "employment_type": "full-time",
      "employment_type_label": "Full Time",
      "status": "published",
      "published_at": "2026-01-10T10:00:00.000000Z",
      "expiration_date": "2026-02-10",
      "expires_in_days": 27,
      "is_active": true,
      "created_at": "2026-01-10T09:30:00.000000Z",
      "updated_at": "2026-01-10T10:00:00.000000Z"
    }
  ],
  "links": {
    "first": "http://localhost:8000/api/v1/public/vacancies?page=1",
    "last": "http://localhost:8000/api/v1/public/vacancies?page=3",
    "prev": null,
    "next": "http://localhost:8000/api/v1/public/vacancies?page=2"
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 3,
    "per_page": 15,
    "to": 15,
    "total": 42
  }
}
```

**Example Requests:**

```bash
# Get all vacancies
curl -X GET "http://localhost:8000/api/v1/public/vacancies"

# Filter by location
curl -X GET "http://localhost:8000/api/v1/public/vacancies?location=Tbilisi"

# Filter by employment type
curl -X GET "http://localhost:8000/api/v1/public/vacancies?employment_type=full-time"

# Search
curl -X GET "http://localhost:8000/api/v1/public/vacancies?search=developer"

# Combine filters
curl -X GET "http://localhost:8000/api/v1/public/vacancies?location=Remote&employment_type=contract"
```

---

#### 2. Get Single Vacancy

```http
GET /api/v1/public/vacancies/{id}
```

**Description:** Retrieve details of a specific published vacancy.

**URL Parameters:**

| Parameter | Type | Description |
|-----------|------|-------------|
| id | integer | Vacancy ID |

**Success Response (200 OK):**

```json
{
  "data": {
    "id": 1,
    "title": "Senior Laravel Developer",
    "company": {
      "id": 1,
      "name": "IT Connect",
      "subdomain": "itconnect",
      "logo_url": "https://nexus.hackers.ge/storage/logos/itconnect.png"
    },
    "description": "We are looking for an experienced Laravel developer with 5+ years of experience...",
    "location": "Tbilisi",
    "employment_type": "full-time",
    "employment_type_label": "Full Time",
    "status": "published",
    "published_at": "2026-01-10T10:00:00.000000Z",
    "expiration_date": "2026-02-10",
    "expires_in_days": 27,
    "is_active": true,
    "created_at": "2026-01-10T09:30:00.000000Z",
    "updated_at": "2026-01-10T10:00:00.000000Z"
  }
}
```

**Error Response (404 Not Found):**

```json
{
  "message": "No query results for model [App\\Models\\Vacancy] 999"
}
```

**Example Request:**

```bash
curl -X GET "http://localhost:8000/api/v1/public/vacancies/1"
```

---

### Protected Endpoints (Authentication Required)

#### 3. User Login

```http
POST /api/v1/login
```

**Description:** Authenticate user and receive access token.

**Request Body:**

```json
{
  "email": "luka@itconnect.com",
  "password": "password"
}
```

**Validation Rules:**

| Field | Rules |
|-------|-------|
| email | required, email |
| password | required |

**Success Response (200 OK):**

```json
{
  "message": "Authenticated successfully",
  "access_token": "1|laravel_sanctum_AbCdEfGhIjKlMnOpQrStUvWxYz1234567890",
  "token_type": "Bearer",
  "user": {
    "id": 3,
    "name": "Luka Jokhadze",
    "role": "employee",
    "company_id": 1
  }
}
```

**Error Response (422 Unprocessable Entity):**

```json
{
  "message": "The email field must be a valid email address. (and 1 more error)",
  "errors": {
    "email": [
      "Incorrect data."
    ]
  }
}
```

**Error Response - Inactive Account (422):**

```json
{
  "message": "The email field is invalid.",
  "errors": {
    "email": [
      "Your account is deactivated."
    ]
  }
}
```

**Example Request:**

```bash
curl -X POST "http://localhost:8000/api/v1/login" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "luka@itconnect.com",
    "password": "password"
  }'
```

---

#### 4. User Logout

```http
POST /api/v1/logout
```

**Description:** Revoke current access token.

**Headers:**
```
Authorization: Bearer {access_token}
```

**Success Response (200 OK):**

```json
{
  "message": "Session closed"
}
```

**Example Request:**

```bash
curl -X POST "http://localhost:8000/api/v1/logout" \
  -H "Authorization: Bearer 1|laravel_sanctum_AbCdEfGhIjKlMnOpQrStUvWxYz1234567890"
```

---

#### 5. Get Authenticated User Profile

```http
GET /api/v1/user
```

**Description:** Retrieve authenticated user's profile with relationships.

**Headers:**
```
Authorization: Bearer {access_token}
```

**Success Response (200 OK):**

```json
{
  "id": 3,
  "name": "Luka Jokhadze",
  "email": "luka@itconnect.com",
  "role": "employee",
  "company_id": 1,
  "manager_id": 2,
  "position_id": 2,
  "is_active": true,
  "created_at": "2026-01-14T10:30:00.000000Z",
  "updated_at": "2026-01-14T10:30:00.000000Z",
  "company": {
    "id": 1,
    "name": "IT Connect",
    "subdomain": "itconnect",
    "logo": "logos/itconnect.png"
  },
  "position": {
    "id": 2,
    "company_id": 1,
    "title": "Laravel Developer",
    "parent_id": null
  }
}
```

**Example Request:**

```bash
curl -X GET "http://localhost:8000/api/v1/user" \
  -H "Authorization: Bearer {your_token}"
```

---

#### 6. Create Vacancy

```http
POST /api/v1/companies/{company}/vacancies
```

**Description:** Create a new job vacancy for a specific company.

**Authorization:** HR, Admin, or Company Admin only.

**Headers:**
```
Authorization: Bearer {access_token}
Content-Type: application/json
```

**URL Parameters:**

| Parameter | Type | Description |
|-----------|------|-------------|
| company | integer | Company ID |

**Request Body:**

```json
{
  "title": "Backend Developer",
  "description": "Experienced backend developer needed for exciting projects.",
  "location": "Tbilisi",
  "employment_type": "full-time",
  "status": "published",
  "expiration_date": "2026-02-28"
}
```

**Validation Rules:**

| Field | Rules |
|-------|-------|
| title | required, string, max:255 |
| description | required, string |
| location | required, string, max:255 |
| employment_type | required, in:full-time,part-time,contract,temporary,internship,freelance |
| status | required, in:draft,published |
| expiration_date | nullable, date, after:today |

**Success Response (201 Created):**

```json
{
  "message": "Vacancy created successfully.",
  "data": {
    "id": 15,
    "title": "Backend Developer",
    "company": {
      "id": 1,
      "name": "IT Connect",
      "subdomain": "itconnect",
      "logo_url": null
    },
    "description": "Experienced backend developer needed for exciting projects.",
    "location": "Tbilisi",
    "employment_type": "full-time",
    "employment_type_label": "Full Time",
    "status": "published",
    "published_at": "2026-01-14T12:00:00.000000Z",
    "expiration_date": "2026-02-28",
    "expires_in_days": 45,
    "is_active": true,
    "created_at": "2026-01-14T12:00:00.000000Z",
    "updated_at": "2026-01-14T12:00:00.000000Z"
  }
}
```

**Error Response (403 Forbidden):**

```json
{
  "message": "Unauthorized. You can only create vacancies for your own company."
}
```

**Error Response (422 Unprocessable Entity):**

```json
{
  "message": "The title field is required. (and 3 more errors)",
  "errors": {
    "title": ["The title field is required."],
    "description": ["The description field is required."],
    "location": ["The location field is required."],
    "employment_type": ["The selected employment type is invalid."]
  }
}
```

**Example Request:**

```bash
curl -X POST "http://localhost:8000/api/v1/companies/1/vacancies" \
  -H "Authorization: Bearer {your_token}" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Backend Developer",
    "description": "Experienced backend developer needed.",
    "location": "Tbilisi",
    "employment_type": "full-time",
    "status": "published",
    "expiration_date": "2026-02-28"
  }'
```

---

#### 7. Update Vacancy

```http
PUT /api/v1/companies/{company}/vacancies/{vacancy}
```

**Description:** Update an existing vacancy.

**Authorization:** HR, Admin, or Company Admin (must own the vacancy).

**Headers:**
```
Authorization: Bearer {access_token}
Content-Type: application/json
```

**URL Parameters:**

| Parameter | Type | Description |
|-----------|------|-------------|
| company | integer | Company ID |
| vacancy | integer | Vacancy ID |

**Request Body:** Same as Create Vacancy

**Success Response (200 OK):**

```json
{
  "message": "Vacancy updated successfully.",
  "data": {
    "id": 15,
    "title": "Senior Backend Developer",
    "company": {...},
    "description": "Updated description...",
    ...
  }
}
```

**Error Response (404 Not Found):**

```json
{
  "message": "Vacancy does not belong to this company."
}
```

**Example Request:**

```bash
curl -X PUT "http://localhost:8000/api/v1/companies/1/vacancies/15" \
  -H "Authorization: Bearer {your_token}" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Senior Backend Developer",
    "description": "Updated description",
    "location": "Remote",
    "employment_type": "full-time",
    "status": "published"
  }'
```

---

#### 8. Delete Vacancy

```http
DELETE /api/v1/companies/{company}/vacancies/{vacancy}
```

**Description:** Delete a vacancy permanently.

**Authorization:** HR, Admin, or Company Admin (must own the vacancy).

**Headers:**
```
Authorization: Bearer {access_token}
```

**URL Parameters:**

| Parameter | Type | Description |
|-----------|------|-------------|
| company | integer | Company ID |
| vacancy | integer | Vacancy ID |

**Success Response (200 OK):**

```json
{
  "message": "Vacancy deleted successfully."
}
```

**Error Response (404 Not Found):**

```json
{
  "message": "Vacancy does not belong to this company."
}
```

**Example Request:**

```bash
curl -X DELETE "http://localhost:8000/api/v1/companies/1/vacancies/15" \
  -H "Authorization: Bearer {your_token}"
```

---

### HTTP Status Codes

| Code | Description |
|------|-------------|
| 200 | OK - Request successful |
| 201 | Created - Resource created successfully |
| 400 | Bad Request - Invalid request parameters |
| 401 | Unauthorized - Missing or invalid authentication token |
| 403 | Forbidden - Authenticated but insufficient permissions |
| 404 | Not Found - Resource does not exist |
| 422 | Unprocessable Entity - Validation errors |
| 500 | Internal Server Error - Server-side error |

---

### Error Response Format

All API errors follow this consistent format:

```json
{
  "message": "Human-readable error message",
  "errors": {
    "field_name": [
      "Specific validation error"
    ]
  }
}
```

**Example - Validation Error:**

```json
{
  "message": "The title field is required. (and 2 more errors)",
  "errors": {
    "title": ["The title field is required."],
    "location": ["The location field is required."],
    "employment_type": ["The selected employment type is invalid."]
  }
}
```

---

## Authentication & Authorization

### Authentication System

The platform uses **Laravel Sanctum** for API token authentication.

#### Authentication Flow

```mermaid
sequenceDiagram
    participant C as Client
    participant A as AuthController
    participant D as Database
    participant S as Sanctum

    C->>A: POST /api/v1/login
    C->>A: email, password

    A->>A: Validate credentials
    A->>D: Find user by email
    D-->>A: User record

    alt User active and credentials valid
        A->>S: Generate token
        S-->>A: Access token
        A-->>C: 200 OK
        A-->>C: token
        C->>C: Store token
    else Invalid credentials or inactive
        A-->>C: 401 Unauthorized
    end

    Note over C: Future requests use Authorization Bearer token
```

---

### Authorization System

Authorization is handled through **Laravel Policies**.

#### Role Hierarchy


```mermaid
flowchart TD
    A["ADMIN (Global)<br/>
    • Full access to all companies<br/>
    • Create / edit / delete companies<br/>
    • No tenant filtering"]

    B["HR (Global or Scoped)<br/>
    Global HR:<br/>
    • Access all companies if company_id is NULL<br/><br/>
    Company HR:<br/>
    • Access only assigned company<br/>
    • Manage vacancies, leaves, absences"]

    C["COMPANY ADMIN<br/>
    • Full access to own company data<br/>
    • Manage employees<br/>
    • Approve leaves<br/>
    • No access to other companies"]

    D["EMPLOYEE<br/>
    • View own data only<br/>
    • Submit leave requests<br/>
    • Check-in / Check-out attendance<br/>
    • No management access"]

    A --> B
    B --> C
    C --> D
```

#### Policy Implementation

**VacancyPolicy Example:**

```php
class VacancyPolicy
{
    /**
     * Admin gets access to everything
     */
    public function before(User $user, $ability)
    {
        if ($user->isAdmin()) {
            return true;
        }
    }

    /**
     * Who can create vacancies?
     */
    public function create(User $user): bool
    {
        return $user->isHr() || $user->isCompanyAdmin();
    }

    /**
     * Who can update this vacancy?
     */
    public function update(User $user, Vacancy $vacancy): bool
    {
        // Global access (Admin/Global HR)
        if ($user->hasGlobalAccess()) {
            return true;
        }
        
        // Company-scoped access
        return ($user->isHr() || $user->isCompanyAdmin()) 
            && $user->company_id === $vacancy->company_id;
    }
}
```

#### Policy Usage in Controllers

```php
// Automatic authorization via controller
public function __construct()
{
    $this->authorizeResource(Vacancy::class, 'vacancy');
}

// Manual authorization
public function update(Request $request, Vacancy $vacancy)
{
    $this->authorize('update', $vacancy);
    
    // Only executed if authorized
    $vacancy->update($request->validated());
}
```

#### Authorization Middleware

```php
// In routes/web.php
Route::middleware(['auth', 'manager'])->group(function () {
    Route::resource('vacancies', VacancyController::class);
});
```

**Manager Middleware:**
```php
class EnsureUserIsManager
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()->isEmployee()) {
            abort(403, 'Access denied. Management area only.');
        }
        
        return $next($request);
    }
}
```

---

## Multi-Tenancy Implementation

### Core Concept

The platform implements **Row-Level Multi-Tenancy** using a `company_id` column in all tenant-scoped tables.

### BelongsToCompany Trait

This trait provides automatic tenant isolation:

```php
trait BelongsToCompany
{
    /**
     * Apply global scope on boot
     */
    protected static function bootBelongsToCompany(): void
    {
        // 1. QUERY FILTERING
        static::addGlobalScope('company', function (Builder $builder) {
            $user = auth()->user();
            
            // Only filter if user is NOT admin/global HR
            if ($user && !$user->hasGlobalAccess() && $user->company_id) {
                $builder->where(
                    $builder->getModel()->getTable() . '.company_id', 
                    $user->company_id
                );
            }
        });

        // 2. AUTO-SET COMPANY_ID ON CREATE
        static::creating(function ($model) {
            $user = auth()->user();
            
            if ($user && $user->company_id && empty($model->company_id)) {
                $model->company_id = $user->company_id;
            }
        });
    }
}
```

### Models Using BelongsToCompany

```php
✅ Vacancy
✅ LeaveRequest
✅ Attendance
✅ Absence
✅ Position
```

**User Model:** Does NOT use the trait (because Admin/HR can have NULL company_id)

---

## Testing

### Test Structure

```
tests/
├── Feature/
│   ├── AuthenticationTest.php       # Login/logout tests
│   ├── TenantIsolationTest.php      # Multi-tenancy tests
│   ├── VacancyApiTest.php           # API endpoint tests
│   └── LeaveApprovalTest.php        # Leave workflow tests (TODO)
└── Unit/
    └── ExampleTest.php
```

### Test results:

```
  [PASS] Tests\Feature\AuthenticationTest
  ✓ user can login via api                                                                         1.30s  
  ✓ user cannot login with wrong password                                                          0.11s  
  ✓ inactive user cannot login                                                                     0.12s  
  ✓ user can logout via api                                                                        0.14s  
  ✓ authenticated user can get profile                                                             0.12s  

  [PASS]  Tests\Feature\ExampleTest
  ✓ the application returns a successful response                                                  0.11s  

  [PASS] Tests\Feature\TenantIsolationTest
  ✓ company admin only sees own vacancies                                                          0.11s  
  ✓ hr from company a cannot edit company b vacancy                                                0.05s  
  ✓ company admin cannot approve other company leave                                               0.05s  
  ✓ employee cannot cancel other employee leave                                                    0.05s  
  ✓ company admin only sees own company attendance                                                 0.14s  
  ✓ employee cannot view other company profile                                                     0.21s  
  ✓ manager can view subordinate profile                                                           0.08s  
  ✓ global admin sees all companies data                                                           0.04s  

  [PASS] Tests\Feature\VacancyApiTest
  ✓ guest can view published vacancies                                                             0.10s  
  ✓ guest cannot see draft vacancies                                                               0.06s  
  ✓ guest can view single published vacancy                                                        0.05s  
  ✓ guest can filter vacancies by location                                                         0.06s  
  ✓ guest can filter vacancies by employment type                                                  0.07s  
  ✓ hr can create vacancy for own company                                                          0.17s  
  ✓ hr cannot create vacancy for other company                                                     0.18s  
  ✓ employee cannot create vacancy                                                                 0.12s  
  ✓ global admin can create vacancy for any company                                                0.21s  
  ✓ unauthenticated user cannot create vacancy                                                     0.06s  
  ✓ vacancy requires valid data                                                                    0.11s  

  Tests:    26 passed (68 assertions)
  Duration: 4.27s
```

### Running Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/TenantIsolationTest.php

# Run with coverage
php artisan test --coverage

# Run specific test method
php artisan test --filter test_company_admin_only_sees_own_vacancies
```


---

## Seeded User Credentials

| Role | Email | Password | Company |
|------|-------|----------|---------|
| **Global Admin** | admin@nexus.com | password | None (Global) |
| **HR (Company A)** | hr@itconnect.com | password | IT Connect |
| **Admin (Company A)** | admin@itconnect.com | password | IT Connect |
| **Employee (Company A)** | luka@itconnect.com | password | IT Connect |
| **Admin (Company B)** | admin@techsolutions.com | password | Tech Solutions |
| **Employee (Company B)** | ana@techsolutions.com | password | Tech Solutions |

> NOTE: If an HR does not have a company_id and is not assigned to a company, they have full access to management.