# Mock Covac - Installation Guide

Simple installation guide for setting up the multi-tenant application from GitHub.

## Prerequisites

- Docker & Docker Compose installed
- Git installed

## Installation Steps

### 1. Clone the Repository

```bash
git clone https://github.com/IslamAliMuhammad/tenant-package.git
cd tenant-package
```

### 2. Create Environment File

```bash
cp .env.example .env
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Start Docker Containers

```bash
docker compose -f compose.dev.yaml up -d
```

Wait ~30 seconds for all containers to start.

### 5. Run Database Migrations

```bash
docker compose -f compose.dev.yaml exec workspace php artisan migrate
```

### 6. Install Frontend Dependencies

```bash
npm install
npm run dev
```

Keep this terminal running, or run in background:
```bash
npm run dev &
```

### 7. Seed Database (Create Admin User & Permissions)

```bash
docker compose -f compose.dev.yaml exec workspace php artisan db:seed
```

This will create:
- Super admin user
- Tenant management permissions
- Required roles

## Access the Application

### Login Credentials

- **URL**: http://localhost/login
- **Email**: `admin@example.com`
- **Password**: `password`

