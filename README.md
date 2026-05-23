# LucidBose Dashboard: Premium Project & Task Management Suite

LucidBose Dashboard is a production-grade, highly aesthetic, and responsive full-stack CRUD web application designed to demonstrate modern PHP development practices using the **Laravel** framework. It implements a clean Model-View-Controller (MVC) architecture, robust database migrations, Eloquent ORM relationships, secure routing, strict request validation, and a custom, custom-designed dark theme UI.

The interface is completely hand-crafted with pure vanilla CSS and JS—featuring elegant glassmorphism aesthetics, responsive layouts, progress indicators, priority badges, and an interactive **visual Kanban board** supporting both instant inline transitions and **native HTML5 drag-and-drop** task cards synced asynchronously via REST API calls.

---

## 🌟 Key Application Features

- **High-Level Overview Dashboard**: Real-time statistical metrics displaying active project counts, total tasks, and completed tasks. It features calculated workspace distribution progress bars and an upcoming deadlines timeline.
- **Visual Kanban Board**: A dedicated board for each project with four standard columns: *To Do*, *In Progress*, *Review*, and *Completed*. Cards are styled with custom priority indicators (High, Medium, Low) and due-date displays.
- **Dynamic Task Transitions**: Supports moving task cards across columns via:
  1. **Native HTML5 Drag and Drop**: Tasks are physically dragged and dropped into new columns, sending an asynchronous JSON fetch `PUT` request with active CSRF verification to sync with the database and instantly reload the page to refresh statistics.
  2. **Inline Slide Controls**: Interactive arrows allow quick movement of tasks on mobile and non-pointer devices.
- **Robust Eloquent Relationships**: Employs a one-to-many relationship where each `Project` has many `Tasks`. It uses a custom **calculated accessor attribute** (`completion_percentage`) to dynamically calculate and render progress metrics on the fly:
  ```php
  public function getCompletionPercentageAttribute()
  {
      $total = $this->tasks()->count();
      if ($total === 0) return 0;
      return round(($this->tasks()->where('status', 'Completed')->count() / $total) * 100);
  }
  ```
- **Form Modals & Complete CRUD**: Supports adding, editing, and deleting projects, as well as adding and deleting tasks via custom-styled popups without leaving the page context.
- **Secure Input Validation**: Enforces server-side constraints (e.g., checking project existence, verifying status/priority scopes, enforcing titles, validating dates) and displays error displays or success toasts using Blade flash sessions.

---

## 🛠️ Technological Stack

- **Framework**: Laravel 11 (PHP 8.3+)
- **Architecture**: MVC (Model-View-Controller)
- **Database**: SQLite (Zero-config, fast, and completely portable)
- **ORM**: Eloquent ORM with full route-model binding
- **Frontend Views**: Laravel Blade templating engine
- **Styling**: Vanilla CSS (Fluid HSL custom styling system, custom typography via Google Fonts Inter & Outfit, glassmorphic layout templates, micro-animations)
- **Scripting**: Vanilla JavaScript (Native HTML5 drag-and-drop, asynchronous JSON fetch handlers)

---

## 🚀 Getting Started

Follow these steps to deploy and run the project locally on your development machine:

### 1. Prerequisites
Ensure you have the following installed:
- **PHP 8.2+** (with `pdo_sqlite` and `sqlite3` extensions enabled)
- **Composer** (PHP dependency manager)

### 2. Installation
Clone the repository and enter the directory:
```bash
git clone https://github.com/your-username/lucidbose-dashboard.git
cd lucidbose-dashboard
```

Install Composer dependencies:
```bash
composer install
```

### 3. Environment Configuration
Copy the template environment file:
```bash
cp .env.example .env
```

Generate the secure application key:
```bash
php artisan key:generate
```

### 4. Database Setup & Seeding
Create an empty SQLite database file:
```bash
# On Linux/macOS:
touch database/database.sqlite

# On Windows (PowerShell):
New-Item -ItemType File -Path database/database.sqlite
```

Run database migrations to generate tables, and seed the database with premium demo data:
```bash
php artisan migrate:fresh --seed
```

### 5. Launch the Server
Start Laravel's built-in development server:
```bash
php artisan serve
```

Once running, navigate your web browser to:
**`http://127.0.0.1:8000`**

Log in using the seeded test user account or explore the preconfigured workspace layout:
- **Demo Username**: `demo@lucidbose.com`
- **Demo Password**: `password`
