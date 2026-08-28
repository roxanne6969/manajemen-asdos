# Manajemen Asdos

Platform Rekrutmen & Manajemen Tugas Asisten Dosen (Asdos) untuk kampus.

## Tech Stack

- **Backend**: Laravel 13 (PHP 8.3)
- **Frontend**: Blade templates + Tailwind CSS v4
- **Database**: MySQL
- **Build Tool**: Vite

## Prerequisites

- PHP 8.3+
- Composer
- Node.js 18+ & npm
- MySQL (via Laragon atau standalone)

## Setup

### 1. Clone & Install Dependencies

```bash
composer install
npm install
```

### 2. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` sesuai konfigurasi MySQL lokal Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=manajemen_asdos
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Buat Database MySQL

Buat database `manajemen_asdos` di MySQL:

```sql
CREATE DATABASE manajemen_asdos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Atau jalankan file `database/schema.sql` secara manual jika diperlukan.

### 4. Jalankan Migration & Seed

```bash
php artisan migrate --seed
```

Ini akan membuat tabel `users` dan seed data awal:

| Akun | Email | Password | Role |
|------|-------|----------|------|
| Administrator | admin@asdos.ac.id | password123 | Admin |
| Dr. Budi Santoso | budi.santoso@asdos.ac.id | password | Dosen |
| Prof. Siti Rahayu | siti.rahayu@asdos.ac.id | password | Dosen |
| Andi Pratama | andi.pratama@student.ac.id | password | Mahasiswa |
| Dewi Lestari | dewi.lestari@student.ac.id | password | Mahasiswa |

### 5. Jalankan Dev Server

```bash
composer run dev
```

Ini akan menjalankan Laravel server, queue worker, dan Vite secara bersamaan.

Atau jalankan terpisah:

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server
npm run dev
```

Buka http://localhost:8000 di browser.

## Halaman yang Tersedia

| Route | Deskripsi | Akses |
|-------|-----------|-------|
| `/` | Landing page | Publik |
| `/login` | Halaman login | Guest only |
| `/register` | Halaman registrasi | Guest only |
| `/admin/home` | Dashboard Admin | Admin only |
| `/dosen/home` | Dashboard Dosen | Dosen only |
| `/mahasiswa/home` | Dashboard Mahasiswa | Mahasiswa only |

## Struktur Folder Utama

```
manajemen-asdos/
├── app/
│   ├── Enums/
│   │   └── UserRole.php              # Enum: Admin, Mahasiswa, Dosen
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   └── AuthController.php # Login, register, logout
│   │   │   └── HomeController.php     # Dashboard per role
│   │   └── Middleware/
│   │       └── EnsureUserHasRole.php  # Role-based access
│   └── Models/
│       └── User.php                   # User model + role helpers
├── database/
│   ├── factories/
│   │   └── UserFactory.php            # Factory + role states
│   ├── migrations/
│   │   └── ...create_users_table.php  # Users + role/nim_nip
│   ├── seeders/
│   │   └── DatabaseSeeder.php         # Admin + sample data
│   └── schema.sql                     # Standalone SQL reference
├── resources/views/
│   ├── components/
│   │   ├── button.blade.php           # Reusable button
│   │   ├── input.blade.php            # Reusable input
│   │   └── sidebar.blade.php          # Sidebar navigation
│   ├── layouts/
│   │   ├── app.blade.php              # Base layout
│   │   └── dashboard.blade.php        # Dashboard layout (sidebar + content)
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── dashboard/
│   │   ├── admin.blade.php
│   │   ├── dosen.blade.php
│   │   └── mahasiswa.blade.php
│   └── landing.blade.php
├── routes/
│   └── web.php                        # All routes
└── tests/
    └── Feature/
        └── AuthTest.php               # Authentication tests
```

## Testing

```bash
php artisan test --compact
```

## Code Formatting

```bash
vendor/bin/pint --dirty --format agent
```
