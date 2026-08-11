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
cp .env.example .env
```


### 3. Build and Spin Up Containers
```
docker compose up -d --build
```


### 4. Install Backend Dependencies & Generate Keys
```
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan passport:install
```

### 5. Run Database Migrations & Seeders
```
docker compose exec app php artisan migrate --seed
```

### 6. Running Tests
```
docker compose exec app php artisan test
```