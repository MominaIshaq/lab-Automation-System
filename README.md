# Lab Automation System

Full-stack web application for managing electrical product laboratory testing.

## Technology Stack

- **Backend:** PHP 8+
- **Database:** MySQL
- **Server:** Apache (XAMPP)
- **Frontend:** HTML, CSS, JavaScript, Bootstrap 5

## Quick Start (XAMPP)

1. Copy project to `C:\xampp\htdocs\E-project`
2. Start **Apache** and **MySQL** in XAMPP Control Panel
3. Open phpMyAdmin: http://localhost/phpmyadmin
4. Import `database/lab_automation.sql`
5. Open browser: http://localhost/E-project/

## Demo Login Accounts

| Username     | Password     | Role              |
|-------------|--------------|-------------------|
| admin       | admin123     | Administrator     |
| engineer1   | engineer123  | Testing Engineer  |
| supervisor1 | super123     | Supervisor        |

## Project Structure

```
E-project/
├── config/           # App & database configuration
├── includes/         # Auth, helpers, header/footer
├── modules/          # Feature modules (MVC-style)
│   ├── products/
│   ├── testing/
│   ├── testing_types/
│   ├── engineers/
│   ├── search/
│   ├── reports/
│   └── users/
├── assets/           # CSS & JavaScript
├── database/         # SQL schema & sample data
└── docs/             # Complete project documentation
```

## Features

- Product management (10-digit Product ID validation)
- Auto-generated 12-digit Test IDs
- Testing types, departments, engineers
- Detailed test remarks
- Product status tracking with history
- Advanced search with filters & pagination
- Dashboard with charts
- Reports (Excel CSV + PDF via print)
- Role-based access (Admin, Engineer, Supervisor)
- Security: sessions, password hashing, PDO, XSS protection

## Documentation

See `docs/` folder for complete project documentation including ER diagram, algorithms, user manual, and test cases.
