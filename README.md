# Fundly – Fundraiser Platform

This document explains how to run the project locally using Docker, Laravel, and Vite (Tailwind).
It also includes de credentials to use with the production docker image.

---

### For Development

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
cp .env.example .env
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

## **56. Run the Development Environment**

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


## **6. Shutting Down the Database**

When you finish development:

```sh
docker compose down
```

This stops and removes the database container.

---

## For Evaluators and Testers

--

To test the platform simply pull and run the docker image with 

```bash
docker run -d --name lbaw2515 -p 8001:80 gitlab.up.pt:5050/lbaw/lbaw2526/lbaw2515
```

This will pull the latest image of our project. If you already had downloaded the image previously make sure to delete it.


## Credentials

The password for all users in the platform is `password`.

The platform suport email or username login. The lists of username/email pairs is as follows.

```js
{
    'admin':            'admin@fundly.local',
    'alice_c':          'alice@example.com',
    'bob_b':            'bob@example.com',
    'chef_charlie':     'charlie@example.com',
    'dr_diana':         'diana@example.com',
    'evan_art':         'evan@example.com',
    'fiona_f':          'fiona@example.com',
    'george_g':         'george@example.com',
    'hannah_h':         'hannah@example.com',
    'ian_i':            'ian@example.com',
    'julia_j':          'julia@example.com',
    'kevin_k':          'kevin@example.com',
    'liam_l':           'liam@example.com',
    'maria_m':          'maria@example.com',
    'vic_scam':         'victor@example.com',
}
```

The admin login is the first element in this list.

We also utilized the MAIL TRAP service for the use of emails.

The credentials used were the following:

Email: `fundlylbaw2515@gmail.com`
Password: `fundlyLBAW2515`

---