# ProjectHub — Full-Stack Developer Demo

A modern, containerized full-stack web application featuring a **Laravel 11 API** backend (secured with Laravel Passport) and a decoupled **Vue 3 + Tailwind CSS** frontend.

---

## 🚀 Tech Stack

* **Backend:** PHP 8.3, Laravel, MySQL, Laravel Passport, PHPUnit
* **Frontend:** Vue 3 (Composition API), Vite, Tailwind CSS, Vue Router, Axios, Heroicons
* **Infrastructure:** Docker & Docker Compose, Nginx

---

## 📋 Prerequisites

Ensure you have the following installed on your local machine:
* [Docker Desktop](https://www.docker.com/products/docker-desktop/) (with Docker Compose)
* Git

---

## 🛠️ Getting Started (Local Installation via Docker)

Follow these steps to spin up the entire application locally:

### 1. Clone the Repository
```bash
git clone [https://github.com/MrBars24/ProjectHub.git](https://github.com/MrBars24/ProjectHub.git)
cd ProjectHub
```


### 2. Environment Configuration

# For Laravel Backend
```
cd backend
cp .env.example .env
```
Uncomment this code inside .env file
```
DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
```


### 3. Build and Spin Up Containers
```
docker compose up -d --build
```


### 4. Install Backend Dependencies & Generate Keys
```
docker compose exec app composer install
docker compose exec app php artisan key:generate
```

### 5. Run Database Migrations & Seeders
```
docker compose exec app php artisan migrate --seed
```

### 6. Run passport install
```
docker compose exec app php artisan passport:install
```

Note: If passport:install still tries to publish migrations, you can bypass file generation entirely by running components individually:
```
docker compose exec app php artisan passport:keys
```

### 7. Running Tests
```
docker compose exec app php artisan test
```

## Features Implemented

* **Secure Authentication & Token Management:** Integrated Laravel Passport for secure API authentication. Axios interceptors automatically attach Bearer tokens to requests and cleanly redirect users to the login screen on session expiration ($401$ Unauthorized).
* **Robust Project Management Dashboard:**
  * **CRUD Operations:** Create, view, update, and delete projects seamlessly through a responsive, modern modal-based UI.
  * **Advanced Filtering & Search:** Real-time search functionality hooked into the backend database, optimized with a debounce mechanism to limit unnecessary API requests.
  * **Pagination Support:** Built-in server-side pagination that scales efficiently for large project catalogs.
* **Modern Component Architecture:** Built using decoupled Vue 3 Composition API paired with Tailwind CSS, Heroicons, and Vue Router.
* **Automated Testing Suite:** Feature tests implemented using PHPUnit inside Docker to validate API behavior.

---
## 💡 Assumptions Made

* **Decoupled Architecture:** It is assumed that the frontend (`/frontend`) and backend (Laravel) run in separate development environments or are served via independent ports/containers during local development, utilizing CORS configuration where necessary.
* **Token Storage:** The access token obtained via Laravel Passport is stored securely within the browser's `localStorage` for session persistence across refreshes.
* **Delegate-Module-Service Pattern:**  Implemented this pattern so that it will be production ready and the code will be easy to maintain and be readable to other developers or manager.
---



# Project Structure

```text
backend/
├── app/                  # Laravel Backend Source Code (Models, Controllers, Http)
│   ├── Http/
│   │   └── Controllers/  # ProjectController.php
│   └── Models/           # Project.php, User.php
├── bootstrap/            # Framework bootstrapping & app cache
├── config/               # Application configuration files (database, passport, etc.)
├── database/             # Database layer
│   ├── factories/        # ProjectFactory.php, UserFactory.php
│   ├── migrations/       # Migration files (projects schema with priority & dates)
│   └── seeders/          # Database seeders
├── public/               # Publicly accessible web assets (index.php)
├── routes/               # Routing definitions
│   ├── api.php           # Protected API endpoints (Passport authentication)
│   └── web.php           # Web routes
├── tests/                # Automated testing suite
│   └── Feature/          # ProjectApiTest.php (Feature and API tests)
├── Dockerfile            # Container build instructions
├── .env.example          # Template for backend environment variables
docker-compose.yml    # Docker services orchestration
README.md             # Project documentation
frontend/             # Decoupled Vue 3 Single Page Application
├── src/
│   ├── api/          # Axios configuration and client interceptors
│   ├── components/   # Modular UI elements and UI components
│   ├── router/       # Vue Router configuration
│   ├── views/        # Page views (ProjectsView.vue, LoginView.vue, etc.)
│   ├── App.vue       # Root Vue component
│   └── main.js       # Vue application entry point
├── package.json      # Frontend dependencies (Tailwind, Vite, Vue)
└── vite.config.js    # Vite bundler configuration