# ProjectFlow

ProjectFlow is a modern, production-quality SaaS web application for project management, built using native PHP 8.3 and Vanilla JavaScript. It serves as a simplified, high-performance alternative to tools like Jira, Trello, and Asana.

## Features

- **Workspaces & Projects**: Organize work into workspaces, each with multiple projects.
- **Interactive Kanban Board**: Full HTML5 drag-and-drop support for managing task states, built entirely with Vanilla JS (no heavy frameworks).
- **Advanced Task Management**: Track tasks with priorities, due dates, milestones, labels, and estimated vs. actual hours.
- **Role-Based Access Control (RBAC)**: Fine-grained permissions featuring Super Admin, Workspace Owner/Admin/Member, and Project Owner/Manager/Member/Viewer roles.
- **Real-Time Dashboards**: Beautiful, interactive charts powered by Chart.js showing team workload, completion trends, and project health.
- **Collaboration**: Leave rich comments on tasks, upload file attachments, and track all actions via comprehensive activity logs.
- **Security First**: Prepared statements for all queries, built-in CSRF token protection on all mutable actions, secure password hashing, and HTML escaping (`e()` helper) across all views.
- **Custom Premium UI**: A bespoke, responsive dark-mode interface built with CSS variables featuring glassmorphism and modern aesthetics.

## Technology Stack

### Backend
- PHP 8.3+
- MySQL 8.0+
- Custom PSR-4 compliant MVC Architecture
- PHP Data Objects (PDO) for secure database interactions

### Frontend
- HTML5 & CSS3 (Custom Design System, variables, responsive flex/grid layouts)
- Vanilla JavaScript (ES6 Modules, Fetch API, HTML5 Drag & Drop)
- Chart.js (Data Visualization)
- Bootstrap Icons

## Directory Structure

```text
projectflow/
├── app/
│   ├── controllers/      # Route handlers and business logic
│   ├── helpers/          # Global helper functions (e(), csrf(), formatDate())
│   ├── models/           # Database interaction and data shaping
│   └── views/            # HTML presentation layer (layouts, partials, pages)
├── core/
│   ├── Database.php      # Singleton PDO wrapper
│   ├── Model.php         # Base model class for query abstraction
│   ├── Controller.php    # Base controller with view rendering
│   └── Router.php        # Fast, custom URI router with middleware support
├── database/
│   ├── migrations.sql    # Schema definitions for all tables
│   └── seeds.sql         # Dummy data and default accounts
├── public/
│   ├── assets/           # CSS, JS, and Images
│   └── index.php         # Application entry point
├── storage/
│   ├── logs/             # Error and application logs
│   └── uploads/          # User-uploaded attachments and avatars
└── .env.example          # Environment configuration template
```

## Setup Instructions

### Prerequisites
- PHP >= 8.3
- MySQL >= 8.0
- Web server (Apache/Nginx) OR the built-in PHP development server.

### Installation

1. **Clone the repository** (if applicable) and navigate to the project directory:
   ```bash
   cd projectflow
   ```

2. **Configure Environment**:
   Copy `.env.example` to `.env` (or create one) and configure your database credentials.
   ```ini
   APP_NAME="ProjectFlow"
   APP_URL="http://localhost:8000"
   APP_ENV="development"
   APP_DEBUG=true

   DB_HOST="127.0.0.1"
   DB_PORT="3306"
   DB_NAME="projectflow"
   DB_USER="root"
   DB_PASS="yourpassword"
   ```

3. **Set up the Database**:
   Create a database named `projectflow` in your MySQL server. Import the schema and seed data:
   ```bash
   mysql -u root -p projectflow < database/migrations.sql
   mysql -u root -p projectflow < database/seeds.sql
   ```

4. **Ensure Storage Permissions**:
   Make sure the `storage` directory is writable by your web server:
   ```bash
   chmod -R 777 storage/
   ```

5. **Run the Application**:
   You can serve the application using PHP's built-in development server:
   ```bash
   php -S localhost:8000 -t public
   ```
   *Alternatively, configure a Virtual Host in Apache or Nginx pointing the document root to the `public/` directory.*

## Demo Accounts

The `seeds.sql` script creates several accounts for testing the RBAC system. The password for all demo accounts is **`Demo@1234`**.

- **Super Admin**: `admin@example.com` (Has global access and can view the Admin panel)
- **Workspace Owner**: `owner@example.com`
- **Project Manager**: `manager@example.com`
- **Team Member**: `member@example.com`

## License

This project is licensed under the MIT License.
