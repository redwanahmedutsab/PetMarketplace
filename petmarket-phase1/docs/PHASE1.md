# 🐾 Pet Marketplace — Phase 1: Foundation, Database & Authentication

## What This Phase Covers

| Area | Details |
|------|---------|
| **Backend Framework** | Laravel 11 (PHP 8.4) |
| **Authentication** | JWT via `php-open-source-saver/jwt-auth` |
| **Database** | PostgreSQL 16 with full schema |
| **Features** | Register, Login, Logout, Refresh Token, Password Reset |
| **Security** | RBAC middleware, role-gating, bcrypt passwords |
| **Structure** | Clean separation: Routes → Middleware → Controller → Service → Model |

---

## Prerequisites

Make sure you have installed:
- PHP 8.4+
- Composer 2+
- PostgreSQL 16+
- Node 20 LTS (for later frontend phases)
- Docker & Docker Compose (optional but recommended)

---

## Project Structure After Phase 1

```
pet-marketplace/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       └── Auth/
│   │   │           └── AuthController.php
│   │   ├── Middleware/
│   │   │   ├── RoleMiddleware.php
│   │   │   └── JwtMiddleware.php
│   │   └── Requests/
│   │       └── Auth/
│   │           ├── RegisterRequest.php
│   │           ├── LoginRequest.php
│   │           └── ResetPasswordRequest.php
│   ├── Models/
│   │   ├── User.php
│   │   └── PasswordResetToken.php
│   └── Services/
│       └── AuthService.php
├── database/
│   └── migrations/
│       ├── 0001_create_users_table.php
│       ├── 0002_create_password_reset_tokens_table.php
│       ├── 0003_create_categories_table.php
│       ├── 0004_create_products_table.php
│       ├── 0005_create_orders_table.php
│       ├── 0006_create_order_items_table.php
│       └── 0007_create_cart_items_table.php
├── routes/
│   └── api.php
├── config/
│   └── jwt.php (auto-generated)
└── .env.example
```

---

## Setup Instructions

### Step 1 — Create Laravel Project

```bash
composer create-project laravel/laravel pet-marketplace
cd pet-marketplace
```

### Step 2 — Install JWT Auth Package

```bash
composer require php-open-source-saver/jwt-auth
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
php artisan jwt:secret
```

### Step 3 — Configure `.env`

Copy `.env.example` to `.env` and fill in your database credentials:

```env
APP_NAME="Pet Marketplace"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=pet_marketplace
DB_USERNAME=your_pg_user
DB_PASSWORD=your_pg_password

MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_user
MAIL_PASSWORD=your_mailtrap_pass
MAIL_FROM_ADDRESS="noreply@petmarketplace.com"
MAIL_FROM_NAME="Pet Marketplace"

JWT_SECRET=  # auto-filled by jwt:secret command
JWT_TTL=60   # token lifetime in minutes
JWT_REFRESH_TTL=20160  # 14 days
```

### Step 4 — Create PostgreSQL Database

```bash
psql -U postgres
CREATE DATABASE pet_marketplace;
\q
```

### Step 5 — Copy All Phase 1 Files

Copy all files from this package into your Laravel project directory, preserving the folder structure.

### Step 6 — Run Migrations and Seeders

```bash
php artisan migrate
php artisan db:seed --class=AdminSeeder
```

This creates the admin user:
- **Email:** admin@petmarketplace.com
- **Password:** Admin@1234

### Step 7 — Start Dev Server

```bash
php artisan serve
# API available at http://localhost:8000/api
```

---

## API Endpoints — Phase 1

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| POST | `/api/auth/register` | None | Register new user |
| POST | `/api/auth/login` | None | Login, returns JWT |
| POST | `/api/auth/logout` | JWT | Logout, invalidate token |
| POST | `/api/auth/refresh` | JWT | Refresh access token |
| GET | `/api/auth/me` | JWT | Get authenticated user |
| POST | `/api/auth/forgot-password` | None | Send reset email |
| POST | `/api/auth/reset-password` | None | Reset with token |

---

## Role System

| Role | Value | Access |
|------|-------|--------|
| User | `user` | Browse, order, manage profile |
| Admin | `admin` | Full platform control |

Use `role:admin` middleware to protect admin-only routes.

---

## Database Schema Overview

All 7 tables are created in this phase to establish the full schema foundation:

- **users** — auth + profile + role
- **password_reset_tokens** — secure reset flow
- **categories** — product categories
- **products** — listings with price, stock, images
- **orders** — order header with billing info
- **order_items** — line items per order
- **cart_items** — persistent per-user cart

See migration files for full column definitions.

---

## Testing the API

Import the Postman collection or use curl:

```bash
# Register
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"John","email":"john@example.com","password":"Secret@123","password_confirmation":"Secret@123"}'

# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"john@example.com","password":"Secret@123"}'

# Get me (replace TOKEN)
curl -X GET http://localhost:8000/api/auth/me \
  -H "Authorization: Bearer TOKEN"
```

---

## What Comes Next

**Phase 2** will add:
- User Profile APIs (view, update, photo upload)
- Product browsing, search, and filtering
- Category listing
- Product detail endpoint
