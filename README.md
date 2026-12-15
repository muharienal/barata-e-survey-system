<div align="center">

<img src="public/images/barata.png" alt="Barata Indonesia" width="280">

# Barata Employee E-Survey System

An internal web platform for **PT Barata Indonesia (Persero)** that helps HR distribute employee surveys at scale through **WhatsApp Blast** and **Email Blast**.

![Laravel](https://img.shields.io/badge/Laravel-8-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.3%2B%20%7C%208.0-777BB4?logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?logo=postgresql&logoColor=white)
![Node.js](https://img.shields.io/badge/Node.js-339933?logo=nodedotjs&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Hope_UI-Bootstrap_5-7952B3?logo=bootstrap&logoColor=white)
![Status](https://img.shields.io/badge/status-completed%20(2021)-success)

</div>

---

## Overview

Sending survey invitations to hundreds of employees one by one was slow and error-prone. This system centralises the process: an admin uploads a contact list from Excel, picks a message template, and sends it to **up to 1,000 recipients in a single run** via WhatsApp or email.

The project was delivered in **2 months** by a team of 2 using **Scrum**. I worked as **Product Owner, Scrum Master, and Developer**.

## Screenshots

| Login | Dashboard |
| :---: | :---: |
| ![Login page](docs/screenshots/login.jpg) | ![Admin dashboard](docs/screenshots/dashboard.jpg) |

## Features

- **Authentication & roles**: login with Laravel Jetstream/Fortify; *Super Admin* and *Admin* roles enforced by middleware and gates.
- **User management**: Super Admin can create, edit, and delete admin accounts.
- **WhatsApp Blast**: send bulk WhatsApp messages to contacts imported from an Excel file (`.xlsx` / `.xls`).
- **Email Blast**: send bulk survey emails to an imported recipient list.
- **Message templates**: CRUD for reusable messages, with one-click copy into a blast.
- **Survey shortcut**: quick access to the Google Forms survey from the dashboard.
- **Built-in guides**: step-by-step help modals on each blast page.

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP, Laravel 8, Jetstream, Fortify, Sanctum, Livewire |
| Frontend | Blade, Hope UI (Bootstrap 5), Tailwind CSS, Alpine.js |
| Database | PostgreSQL |
| Messaging services | Node.js (separate WhatsApp & Email blast services) |
| Tooling | Composer, npm, Laravel Mix |

## Architecture

```text
┌────────────────────────────┐        ┌──────────────────────────────┐
│ Laravel app (this repo)    │        │ Node.js services             │
│ • Auth & roles             │ iframe │ • WhatsApp Blast (QR login)  │
│ • User management          │ ─────► │ • Email Blast                │
│ • Message templates        │        │   (Excel contact import)     │
└──────────────┬─────────────┘        └──────────────────────────────┘
               │
         ┌─────▼──────┐
         │ PostgreSQL │
         └────────────┘
```

> [!NOTE]
> The WhatsApp and Email blast services were deployed separately and embedded into the dashboard. Those deployments are no longer online, so the blast pages will not load the messaging UI. Everything else in this repository runs on its own.

## Getting Started

### Prerequisites

- PHP 7.3 – 8.0 (the locked Laravel 8.22 dependencies do not run on PHP 8.1+)
- Composer
- Node.js & npm
- PostgreSQL

### Installation

```bash
git clone https://github.com/muharienal/barata-e-survey-system.git
cd barata-e-survey-system

composer install
npm install && npm run dev

cp .env.example .env
php artisan key:generate
```

Set your database credentials in `.env`, then run the migrations and seed the roles:

```bash
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000`.

> [!TIP]
> `routes/web.php` forces HTTPS URLs (`URL::forceScheme('https')`) for production. Comment out that line when running locally over plain HTTP.

### Creating the first Super Admin

The seeder creates the roles (`1 = Super Admin`, `2 = Admin`) but no users. Create one with Tinker:

```bash
php artisan tinker
```

```php
App\Models\User::create([
    'name' => 'Super Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('change-me'),
    'role_id' => 1,
]);
```

## Project Structure

```text
app/
├── Http/Controllers/
│   ├── SuperAdmin/UserController.php   # admin account management
│   └── TemplateController.php          # message template CRUD
├── Http/Middleware/CheckRole.php       # role-based access
└── Models/                             # User, Role, Template
database/
├── migrations/
└── seeders/RoleSeeder.php
resources/views/
├── auth/        # login
├── blast/       # WhatsApp & Email blast pages
├── superAdmin/  # user management
└── template/    # message templates
docs/            # SRS, UAT, User Manual, screenshots
```

## Documentation

Project documents produced during development (in Indonesian):

| Document | Description |
| --- | --- |
| [Software Requirements Specification](docs/SRS.pdf) | Functional and non-functional requirements |
| [User Acceptance Testing](docs/UAT.pdf) | UAT scenarios and results |
| [User Manual](docs/User-Manual.pdf) | Petunjuk penggunaan (user guide) |

## My Role & Impact

- Led a 2-person **Scrum** team as Product Owner and Scrum Master, delivering within a 2-month deadline.
- Built the **WhatsApp Blast** and **Email Blast** flows, enabling up to **1,000 deliveries per run**.
- Designed the data model and managed the **PostgreSQL** database.

## Team

- **Muhammad Arienal Haq**: Product Owner, Scrum Master, Developer ([@muharienal](https://github.com/muharienal))
- **Agung Chumaidi**: Developer

---

<sub>Built for PT Barata Indonesia (Persero) as a final project in 2021. Shared as a portfolio piece; company logos and branding belong to their respective owner.</sub>
