
## Identitas Kelompok
**Nomor Kelompok:** Kelompok I
**Judul Project:** Olinol - Sistem Point of Sale (POS) Berbasis Web untuk Manajemen Toko Oli

**Anggota Kelompok:**
1. [Ahmad Ramadhan Chasatyo Putra] - [164231084]
2. [Kefas Chrisnanda] - [164231047]
3. [Cuthbert Young] - [164231052]
4. [Indrayana Widhikartiko] - [164231079]
5. [Mohammad Faizal Aprilianto] - [164231095]

---

## List Library yang Digunakan

### Backend (Laravel & PHP)
- **Laravel Framework 10.x**: Framework utama aplikasi.
- **Livewire**: Untuk membuat antarmuka dinamis tanpa menulis banyak JavaScript.
- **Spatie Laravel Permission**: Manajemen role dan permission user.
- **Laravel Breeze**: Scaffolding otentikasi (Login, Register, Password Reset).
- **Laravel DomPDF** (`barryvdh/laravel-dompdf`): Untuk generate laporan dalam format PDF.
- **Laravel Excel** (`maatwebsite/excel`): Untuk export/import data Excel.

### Frontend (JavaScript & CSS)
- **Tailwind CSS**: Framework CSS utility-first untuk styling.
- **Alpine.js**: Framework JavaScript ringan untuk interaktivitas UI.
- **Vite**: Build tool untuk aset frontend.
- **Chart.js** (via CDN): Untuk visualisasi grafik pada dashboard.
- **Bootstrap Icons** (via CDN): Ikon-ikon antarmuka.

---

## Tata Cara Penggunaan Code

Ikuti langkah-langkah berikut untuk menjalankan project ini di lingkungan lokal (Localhost):

### 1. Persiapan Lingkungan
Pastikan Anda telah menginstal:
- PHP >= 8.1
- Composer
- Node.js & NPM
- Database Server (MySQL/MariaDB)

### 2. Instalasi Project
1. **Clone Repository** (jika menggunakan git) atau ekstrak file project.
   ```bash
   git clone [url-repository]
   cd olinol
   ```

2. **Install Dependensi PHP**
   ```bash
   composer install
   ```

3. **Install Dependensi JavaScript**
   ```bash
   npm install
   ```

4. **Konfigurasi Environment**
   - Duplikat file `.env.example` menjadi `.env`.
   ```bash
   cp .env.example .env
   ```
   - Buka file `.env` dan sesuaikan konfigurasi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=olinol
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

6. **Migrasi Database & Seeding**
   Jalankan perintah ini untuk membuat tabel dan mengisi data awal (dummy data):
   ```bash
   php artisan migrate --seed
   ```

### 3. Menjalankan Aplikasi
Untuk menjalankan aplikasi, Anda perlu menjalankan dua terminal:

**Terminal 1 (Vite Development Server):**
```bash
npm run dev
```

**Terminal 2 (Laravel Development Server):**
```bash
php artisan serve
```

Akses aplikasi melalui browser di: `http://localhost:8000`

### 4. Akun Login Default (Jika menggunakan Seeder)
- **Email:** admin@example.com (atau sesuai seeder)
- **Password:** password (atau sesuai seeder)

---
*Catatan: Pastikan konfigurasi database di `.env` sudah sesuai dengan settingan MySQL lokal Anda sebelum menjalankan migrasi.*
