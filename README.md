# Laravel AJAX CRUD App with Blade Tables

This project is a Laravel-based CRUD application that uses **AJAX requests** to manage data and **custom Blade tables** for UI rendering. It includes manual pagination, search, and real-time user interaction without full page reloads.

---

## ⚙️ Tech Stack

- **Laravel** (v10+)
- **MySQL** (Relational DB)
- **AJAX** (for async data operations)
- **Blade** (templating engine)
- **Bootstrap** (for basic styling — optional)

---

## 🚀 Features

- Full CRUD (Create, Read, Update, Delete) using AJAX
- Custom Blade components for table rendering
- Manual server-side pagination and search
- Modal-based forms for add/edit operations
- RESTful route/controller structure
- Clean code separation (views, controllers, JS)

---

## 📦 Installation

1. **Clone the repo:**

```bash
git clone https://github.com/yourusername/your-new-repo.git
cd your-new-repo
```

2. **Install PHP dependencies:**

```bash
composer install
```

3. **Set up `.env`:**

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your DB credentials.

4. **Run database migrations:**

```bash
php artisan migrate
```

5. **Install JS dependencies (optional):**

```bash
npm install
npm run dev
```

6. **Start the server:**

```bash
php artisan serve
```

---

## 🔁 AJAX Functionality

AJAX is used to:
- Submit forms (Create & Update)
- Delete entries
- Fetch paginated/search results dynamically

Responses are returned as JSON and handled via jQuery or vanilla JS in the frontend.

---

## 📁 Folder Structure Highlights

| Folder | Purpose |
|--------|---------|
| `routes/web.php` | Route definitions |
| `app/Http/Controllers` | Business logic (CRUD controllers) |
| `resources/views` | Blade templates |
| `public/js` | Custom JavaScript for AJAX |
| `database/migrations` | Table schemas |

---
