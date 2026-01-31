# JobHunter - Application Tracking System

**Nama**: [Ai Hilma Khoiriyah]  
**NIM**: [2307022]

---

## 🛠️ Teknologi yang Digunakan

Proyek ini dibangun menggunakan stack teknologi modern untuk performa dan pengalaman pengguna yang premium:

- **Framework Backend**: Laravel 12 (PHP)
- **Frontend Styling**: Tailwind CSS (Utility-first)
- **Interactivity**: Alpine.js (Lightweight JavaScript)
- **Templating**: Laravel Blade
- **Database**: MySQL
- **External APIs Integration**:
  - **Remotive API**: Sumber lowongan kerja remote global.
  - **Jobicy API**: Sumber tambahan untuk variasi lowongan.

---

## 🚀 Cara Instalasi & Menjalankan Aplikasi

Ikuti langkah-langkah berikut untuk menjalankan proyek di komputer lokal Anda:

### 1. Persiapan Awal
Pastikan Anda sudah menginstall:
- PHP >= 8.2
- Composer
- Node.js & NPM
- Database MySQL

### 2. Instalasi
Buka terminal di folder proyek:

```bash
# Install PHP Dependencies
composer install

# Install & Build Frontend Assets
npm install && npm run build
```

### 3. Konfigurasi Environment
Salin file konfigurasi dan generate key aplikasi:

```bash
cp .env.example .env
php artisan key:generate
```

Update file `.env` sesuaikan dengan database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jobhunter_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Setup Database
Jalankan migrasi untuk membuat tabel:

```bash
php artisan migrate
```

### 5. Menjalankan Aplikasi
Jalankan server lokal Laravel:

```bash
php artisan serve
```

Akses aplikasi di browser melalui: **http://127.0.0.1:8000**

---

## 📸 Tangkapan Layar (Screenshots)

### 1. Halaman Pencarian & Dashboard (Multi-Source)
Menampilkan lowongan dari berbagai sumber dengan badge identitas.
![Dashboard](screenshot/Dasboard.png)
### 2. Fitur Keamanan (Smart Password Toggle)
![Keamanan](screenshot/Keamanan.png)

### 3. Navigasi Responsif
![Navigasi Responsif](screenshot/navigasi_responsif.png)

