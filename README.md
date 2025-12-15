# 🚀 Multi-Company Login & Dashboard System

### React (Vite) + Laravel (Sanctum) + PostgreSQL + Docker

---

## 📘 Overview

A full-stack **multi-company login system** with separate dashboards, role-based access control (RBAC), and dynamic color theming.
Each company’s users log in through a unified portal — the UI theme and accessible modules change based on their assigned company and role.

---

## 🧩 Features

| Category                       | Description                                                                   |
| ------------------------------ | ----------------------------------------------------------------------------- |
| 🧱 **Authentication**          | Laravel Sanctum token-based login/logout with persistent session.             |
| 🧍‍♂️ **RBAC**                 | Admins see all modules; users see only submodules granted in the pivot table. |
| 🎨 **Dynamic Theming**         | Frontend colors auto-adapt to the logged-in company’s brand palette.          |
| 📦 **Modular Architecture**    | Company → Module → Submodule hierarchy.                                       |
| 🧠 **Persistent Auth Context** | Auth state & theme saved via React Context + localStorage.                    |
| 🧭 **UI Components**           | Header (with logout & company name) + collapsible searchable sidebar.         |
| 🐳 **Dockerized Stack**        | PostgreSQL + Laravel + React served via Nginx on one bridge network.          |

---

## 🏗️ Tech Stack

| Layer                | Technology                                             |
| -------------------- | ------------------------------------------------------ |
| **Frontend**         | React (Vite), Axios, React-Router-DOM, Bootstrap Icons |
| **Backend**          | Laravel 10 + PHP 8.2 FPM, Sanctum                      |
| **Database**         | PostgreSQL 15 Alpine                                   |
| **Containerization** | Docker + Docker Compose                                |
| **Web Servers**      | Nginx (frontend & backend)                             |

---

## 🧱 Project Structure

```
project-root/
│
├── backend/              # Laravel API
│   ├── app/Models/
│   ├── app/Http/Controllers/
│   ├── database/migrations/
│   ├── database/seeders/
│   ├── Dockerfile
│   └── docker/nginx.conf
│
├── frontend/             # React (Vite) app
│   ├── src/
│   ├── Dockerfile
│   └── docker/nginx.conf
│
└── docker-compose.yml
```

---

## ⚙️ Environment Variables

### **Backend (.env)**

```env
APP_ENV=local
APP_DEBUG=true
APP_KEY=base64:SomeKeyGeneratedByArtisan

DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=company_portal
DB_USERNAME=postgres
DB_PASSWORD=samplepass

SANCTUM_STATEFUL_DOMAINS=localhost:3000
SESSION_DOMAIN=localhost
```

### **Frontend (.env)**

```env
VITE_API_BASE_URL=http://localhost:8000/api
```

---

## 🧩 Database Schema (Simplified)

```
companies
  ├─ id
  ├─ name
  ├─ code
  ├─ primary_color
  ├─ accent_color

users
  ├─ id
  ├─ username
  ├─ full_name
  ├─ password
  ├─ company_id → companies.id
  ├─ role  ("admin" | "user")

modules
  ├─ id
  ├─ name

submodules
  ├─ id
  ├─ module_id → modules.id
  ├─ name

user_submodule
  ├─ user_id → users.id
  ├─ submodule_id → submodules.id
  ├─ granted_at
```

---

## 🧠 Roles & Permissions

| Role      | Access                                                          |
| --------- | --------------------------------------------------------------- |
| **Admin** | Full access to all modules and submodules for their company.    |
| **User**  | Access only to specific submodules defined in `user_submodule`. |

---

## 🎨 Company-Based Theming

* Each company defines a `primary_color` and `accent_color` in the database.
* On login, React updates CSS variables `--primary` and `--accent`.
* All UI elements (header, buttons, highlights) adapt instantly.
* Theme persists after page reload via `AuthContext`.

---

## 🧠 Key React Components

| Component             | Description                                                      |
| --------------------- | ---------------------------------------------------------------- |
| **AuthContext.jsx**   | Stores token, user, company, and applies theme globally.         |
| **LoginPage.jsx**     | Login form with company dropdown and password visibility toggle. |
| **Header.jsx**        | Displays company name, user, and logout button.                  |
| **Sidebar.jsx**       | Collapsible & searchable module → submodule list (follows RBAC). |
| **DashboardPage.jsx** | Core layout with header, sidebar, and content area.              |

---

## 🐳 Docker Configuration

### **docker-compose.yml**

```yaml
services:
  db:
    image: postgres:15-alpine
    environment:
      POSTGRES_USER: postgres
      POSTGRES_PASSWORD: samplepass
      POSTGRES_DB: company_portal
    volumes:
      - db_data:/var/lib/postgresql/data
    ports: ["5432:5432"]
    networks: [tua_network]

  backend:
    build: ./backend
    environment:
      DB_CONNECTION: pgsql
      DB_HOST: db
      DB_PORT: 5432
      DB_DATABASE: company_portal
      DB_USERNAME: postgres
      DB_PASSWORD: samplepass
      SANCTUM_STATEFUL_DOMAINS: localhost:3000
      SESSION_DOMAIN: localhost
    volumes:
      - ./backend:/var/www/html
    ports: ["8000:8000"]
    depends_on: [db]
    networks: [tua_network]

  frontend:
    build: ./frontend
    volumes:
      - ./frontend:/app
    ports: ["3000:3000"]
    depends_on: [backend]
    networks: [tua_network]

volumes:
  db_data:

networks:
  tua_network:
    driver: bridge
```

---

### 🧱 **Backend Dockerfile**

```dockerfile
FROM php:8.2-fpm-alpine
RUN apk add --no-cache nginx bash postgresql-dev libpq-dev zip unzip git curl
RUN docker-php-ext-install pdo pdo_pgsql
WORKDIR /var/www/html
COPY . .
COPY ./docker/nginx.conf /etc/nginx/conf.d/default.conf
EXPOSE 8000
CMD ["sh","-c","php-fpm -D && nginx -g 'daemon off;'"]
```

### 🧱 **Frontend Dockerfile**

```dockerfile
FROM node:20-alpine AS build
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build

FROM nginx:alpine
COPY --from=build /app/dist /usr/share/nginx/html
COPY ./docker/nginx.conf /etc/nginx/conf.d/default.conf
EXPOSE 3000
CMD ["nginx","-g","daemon off;"]
```

---

## 🚀 Deployment & Usage

### 1️⃣ Build & Start

```bash
docker compose up --build -d
```

### 2️⃣ Run Migrations & Seed

```bash
docker exec -it company_portal_app_backend php artisan migrate:fresh --seed
```

### 3️⃣ Access

| Service         | URL                                                    |
| --------------- | ------------------------------------------------------ |
| React Frontend  | [http://localhost:3000](http://localhost:3000)         |
| Laravel Backend | [http://localhost:8000/api](http://localhost:8000/api) |
| PostgreSQL      | localhost:5432                                         |

---

## 🔐 Authentication Flow

1. User selects company, enters username + password.
2. Laravel verifies credentials and company code.
3. Sanctum issues token → React stores token, user, company in localStorage.
4. React applies company theme and redirects to dashboard.
5. API requests include `Authorization: Bearer <token>`.
6. Logout → token revoked → user redirected to login.

---

## ⚙️ Common Commands

| Action              | Command                                                        |
| ------------------- | -------------------------------------------------------------- |
| Build & start       | `docker compose up --build -d`                                 |
| Stop containers     | `docker compose down`                                          |
| View logs           | `docker compose logs -f backend`                                             |
| Run migrations      | `docker exec -it company_portal_app_backend php artisan migrate --seed`       |
| Reset DB            | `docker exec -it company_portal_app_backend php artisan migrate:fresh --seed` |
| Clear Laravel cache | `docker exec -it company_portal_app_backend php artisan optimize:clear`       |

---

## 🧠 Testing Scenarios

| User  | Company  | Role  | Expected View                              |
| ----- | -------  | ----- | ------------------------------------------ |
| Alice | Alpha    | admin | All modules + submodules                   |
| Dave  | Alpha    | user  | Inventory + Reports only                   |
| Bob   | Beta     | admin | All modules                                |
| Emma  | Beta     | user  | Inventory (View Products) + Monthly Report |
| Carol | Wayne    | admin | All modules                                |
| Frank | Wayne    | user  | Add/View Products + Performance Report     |

---

## 🧩 Theming Example

| Company  | Primary Color   | Accent Color |
| -------  | -------------   | ------------ |
| Alpha    | `#1a518dff`     | `#d4af37`    |
| Beta     | `#003d2e`       | `#a8c686`    |
| Wayne    | `#000000`       | `#bdb8b8ff`  |

---

## 🧠 Future Enhancements

* ✅ Smooth color-transition animation when switching themes
* ✅ Admin dashboard for user + permission management
* ✅ Audit logs and company-specific analytics
* ✅ Multi-tenant database segregation (per company)

---

### 🏁 Final Result

> A containerized, role-secured, multi-company login system with dynamic theming, developed using **Laravel + React + PostgreSQL**, ready for deployment or further enterprise expansion.

---
