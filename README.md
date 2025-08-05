# Laravel CRUD App with Yajra DataTables & Repository Pattern

This is a simple Laravel-based CRUD (Create, Read, Update, Delete) application built for practice and organization. It uses **Yajra DataTables** for dynamic table rendering, searching, and pagination. The project follows the **Repository Pattern** for cleaner, maintainable code structure and separation of concerns.

---

## ⚙️ Tech Stack

- **Laravel** (v10+)
- **MySQL** (Relational Database)
- **Yajra DataTables** (for enhanced table UI/UX)
- **Repository Pattern** (for business logic abstraction)
- **Blade** templating engine
- **Vite** for frontend asset bundling (optional)

---

## 🚀 Features

- CRUD operations for resource management
- Server-side searching, sorting, and pagination via DataTables
- Repository Pattern implementation for cleaner architecture
- RESTful resource controllers and route model binding
- Environment-based configuration using `.env`

---

## 📦 Installation

1. **Clone the repository:**

```bash
git clone https://github.com/yourusername/your-repo-name.git
cd your-repo-name
```

2. **Install PHP dependencies:**

```bash
composer install
```

3. **Copy and configure `.env` file:**

```bash
cp .env.example .env
php artisan key:generate
```

Update the `.env` file with your database credentials:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_pass
```

4. **Run migrations:**

```bash
php artisan migrate
```

5. **Install Node.js dependencies (for Vite/frontend):**

```bash
npm install
npm run dev
```

6. **Start the Laravel development server:**

```bash
php artisan serve
```

---

## 🔎 DataTables

This project uses [Yajra Laravel DataTables](https://yajrabox.com/docs/laravel-datatables/master/installation) for server-side rendering. It handles:

- Column sorting
- Live searching
- Pagination
- JSON-based Ajax loading

---

## 🧱 Repository Pattern

The application uses the **Repository Pattern** to separate data access logic from controllers and business logic. It helps make the codebase more modular and testable.

Typical structure:

```
App/
├── Repositories/
│   ├── Interfaces/
│   │   └── ResourceRepositoryInterface.php
│   └── ResourceRepository.php
├── Http/
│   └── Controllers/
│       └── ResourceController.php
```

---

## 📂 Folder Structure Overview

| Folder | Purpose |
|--------|---------|
| `app/Http/Controllers` | Application controllers |
| `app/Repositories` | Repository interfaces and implementations |
| `resources/views` | Blade templates |
| `routes/web.php` | Web routes |
| `database/migrations` | DB schema definition |
| `public/` | Public assets and entry point |
| `config/` | Application configuration |

---

## 🧪 Testing

To run tests (if applicable):

```bash
php artisan test
```

---

## 📚 Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Yajra DataTables Docs](https://yajrabox.com/docs/laravel-datatables)
- [Repository Pattern in Laravel](https://medium.com/techcompose/using-repository-pattern-in-laravel-5dc79a687303)

---