# Olinol - Web-Based Point of Sale (POS) & Inventory Management System

[![Laravel Version](https://img.shields.io/badge/laravel-10.x-red.svg)](https://laravel.com/)
[![PHP Version](https://img.shields.io/badge/php-%3E%3D%208.1-blue.svg)](https://www.php.net/)
[![Tailwind CSS](https://img.shields.io/badge/tailwind--css-latest-blueviolet.svg)](https://tailwindcss.com/)
[![Livewire](https://img.shields.io/badge/livewire-latest-pink.svg)](https://laravel-livewire.com/)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

**Olinol** is a web-based Point of Sale (POS) and inventory management system designed specifically for lubricant and motor oil retail shops. Built on the Laravel framework, Olinol provides an all-in-one solution for transaction processing, stock tracking, user role management, and real-time sales reporting.

This project was developed as a final project for the **Algorithm and Programming II** course by **Group I**.

---

## 🚀 Key Features

- **Interactive Point of Sale (POS)**: Fast and reactive checkout system powered by Laravel Livewire for dynamic invoice generation and calculations.
- **Role-Based Access Control (RBAC)**: Secure multi-user access (Admin, Cashier, etc.) integrated with Spatie's Laravel Permission package.
- **Stock & Inventory Auditing**: Real-time tracking of lubricant supplies, category classification, and automatic alerts for low stock levels.
- **Document Exporting**: Generate printable PDF receipts and invoices (via Laravel DomPDF) and export/import sales or stock reports to Excel format (via Laravel Excel).
- **Business Analytics Dashboard**: Comprehensive dashboard visualization featuring sales charts and trends powered by Chart.js.

---

## 🛠️ Technology Stack

### Backend
- **Laravel Framework 10.x**: Core Model-View-Controller backend.
- **Livewire**: Real-time client-server reactive components.
- **Laravel Breeze**: Authentication scaffolding (Login, Registration, Password Reset).
- **Spatie Laravel Permission**: User role and capability management.
- **Laravel DomPDF** (`barryvdh/laravel-dompdf`): Automated PDF generation.
- **Laravel Excel** (`maatwebsite/excel`): Excel export/import support.

### Frontend
- **Tailwind CSS**: Modern utility-first design library.
- **Alpine.js**: Lightweight JavaScript library for client-side reactivity.
- **Vite**: Application asset compiler.
- **Chart.js**: Interactive JavaScript charting for analytics.
- **Bootstrap Icons**: Consistent visual typography icons.

---

## 📁 Project Structure

```text
olinol/
├── app/
│   ├── Http/
│   │   └── Livewire/            # Livewire dynamic frontend/backend controllers
│   └── Models/                  # Database Eloquent models (Product, Transaction, User)
├── bootstrap/                   # Application boot configurations
├── config/                      # System settings and service credentials
├── database/
│   ├── migrations/              # Database schema tables setup scripts
│   └── seeders/                 # Database seed scripts for initial/dummy data
├── public/                      # Static assets web directory (Vite output, images, etc.)
├── resources/
│   ├── views/                   # Laravel Blade templates
│   └── css/ & js/               # Tailwind assets
├── routes/
│   └── web.php                  # Web endpoint routes configurations
├── storage/                     # Local file storage (PDF exports, logs, etc.)
├── tests/                       # Unit and feature tests
├── .env.example                 # Template for application environment settings
├── composer.json                # Composer PHP package configuration
└── package.json                 # Node.js assets compiler configuration
```

---

## ⚙️ Installation & Execution Guide

Before proceeding, ensure your environment meets the prerequisites:
- **PHP >= 8.1**
- **Composer** (PHP Package Manager)
- **Node.js & NPM**
- **Database Server** (MySQL / MariaDB)

### 1. Ingest Repository Files
Clone the repository or extract the project archives:
```bash
git clone https://github.com/ahmadramadhancp/olinol.git
cd olinol
```

### 2. Install PHP Dependencies
Run Composer to resolve and install backend dependencies:
```bash
composer install
```

### 3. Install JavaScript Dependencies
Run NPM to set up asset-building packages:
```bash
npm install
```

### 4. Configure Environment Credentials
Duplicate the environment template file:
```bash
cp .env.example .env
```
Open `.env` in a text editor and update your database credentials accordingly:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=olinol
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Application Key
Initialize Laravel's security encryption key:
```bash
php artisan key:generate
```

### 6. Database Migration & Seeding
Execute database migrations and populate databases with role defaults and initial products:
```bash
php artisan migrate --seed
```

### 7. Run Vite Development Server
Start the frontend compiler inside Terminal 1:
```bash
npm run dev
```

### 8. Start Local Server
Launch the PHP application server in Terminal 2:
```bash
php artisan serve
```
Access the dashboard panel via your browser:
```text
http://localhost:8000
```

---

## 🔑 Default Login Credentials
*(If using seeders for local sandbox databases)*

- **Email**: `admin@example.com` (or corresponding seeder email)
- **Password**: `password`

---

## 👥 Group I - Development Team

| Student Developer | Student ID |
| :--- | :--- |
| **Ahmad Ramadhan Chasatyo Putra** | 164231084 |
| **Kefas Chrisnanda** | 164231047 |
| **Cuthbert Young** | 164231052 |
| **Indrayana Widhikartiko** | 164231079 |
| **Mohammad Faizal Aprilianto** | 164231095 |

---

## 📄 License

This project is licensed under the **MIT License**. You are free to copy, modify, and distribute it for educational purposes.
