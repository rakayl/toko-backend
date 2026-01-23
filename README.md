# 📦 Toko Backend (Laravel)

Backend REST API untuk aplikasi toko berbasis **Laravel**.  
Project ini menyediakan API untuk autentikasi, manajemen produk, kategori, dan transaksi.

README ini dibuat agar **mudah dipahami, cepat di-setup, dan siap digunakan untuk development maupun testing**.

---

## 🚀 Fitur

- 🔐 Autentikasi API
- 👤 Manajemen User
- 📦 CRUD Produk
- 🗂️ CRUD Kategori
- 🛒 Transaksi / Penjualan
- 🧪 PHPUnit & API Testing
- 🔑 Role & Permission (Spatie)

---

## 🧠 Teknologi

- PHP 8.x
- Laravel
- MySQL
- Spatie Permission
- PHPUnit

---

## 🛠️ Instalasi & Setup

### 1️⃣ Clone Repository
```bash
git clone https://github.com/rakayl/toko-backend.git
cd toko-backend
composer install


cp .env.example .env

APP_NAME=Laravel
APP_ENV=local
APP_KEY=base64:tsq+F8TPjZNcpJ/n5LacFL33PSv2nn4e1+ttsQ9OGE0=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3305
DB_DATABASE=toko
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database
SESSION_DRIVER=database
CACHE_STORE=database


##php artisan key:generate

##php artisan migrate

##php artisan serve


