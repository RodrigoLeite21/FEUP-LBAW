# **Fundly – Developer Setup Guide**

This document explains how to run the project locally using Docker, Laravel, and Vite (Tailwind).

---

## **Prerequisites**

Make sure you have installed:

- Docker & Docker Compose  
- PHP 8+  
- Composer  
- Node.js + npm  

---

## **1. Environment Variables**

Before running the project, copy the example environment file:

```sh
cp .env.testing .env
```

---

## **2. Start the Database (Docker)**

Start the PostgreSQL container:

```sh
docker compose up -d
```

This will launch the database in the background.

---

## **3. Install Dependencies**

### PHP dependencies:
```sh
composer install
```

### JavaScript dependencies:
```sh
npm install
```

---

## **4. Initialize the Database**

If this is your first time running the project:

```sh
php artisan db:seed
```

This will populate the database with initial data.

---

## **5. Run the Development Environment**

You need **two terminals** open:

### **Terminal 1 — Laravel server**
```sh
php artisan serve
```

### **Terminal 2 — Vite (Tailwind live reload)**
```sh
npm run dev
```

This enables live reloading for Tailwind CSS and front-end assets.

---

## **6. Building Assets for Production**

Before pushing or deploying:

```sh
npm run build
```

This generates the optimized CSS/JS files.

---

## **7. Shutting Down the Database**

When you finish development:

```sh
docker compose down
```

This stops and removes the database container.

---
