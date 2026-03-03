# 🛒 Toko Online - Mini E-Commerce

Aplikasi mini e-commerce menggunakan **Laravel 12**, **Tailwind CSS**, dan **Livewire v4**.  
Checkout dilakukan via redirect ke **WhatsApp** (tanpa payment gateway).

---

## ✨ Fitur

### Storefront (Publik)

- **Hero Carousel** — Slideshow promo dengan Alpine.js
- **Produk Terlaris** — Produk dengan penjualan tertinggi
- **Katalog Produk** — Pencarian real-time, filter kategori, sorting (Livewire)
- **Detail Produk** — Galeri gambar, deskripsi, harga diskon, produk terkait
- **Keranjang Belanja** — Session-based cart (tambah, ubah jumlah, hapus)
- **Checkout via WhatsApp** — Form data penerima → redirect ke WhatsApp dengan pesan otomatis

### Admin Dashboard

- **Dashboard** — Statistik (total produk, kategori, carousel, stok habis)
- **CRUD Produk** — Upload gambar utama + galeri, harga, diskon, stok, best seller
- **CRUD Kategori** — Nama + slug otomatis
- **CRUD Carousel** — Hero banner management

---

## 🛠️ Tech Stack

| Layer          | Teknologi                |
| -------------- | ------------------------ |
| Backend        | Laravel 12.x             |
| Frontend       | Tailwind CSS + Alpine.js |
| Interaktivitas | Livewire v4              |
| Auth           | Laravel Breeze (Blade)   |
| Database       | MySQL                    |
| Build Tool     | Vite                     |

---

## 🚀 Instalasi

### Prasyarat

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL

### Langkah-langkah

```bash
# 1. Clone / masuk ke folder project
cd e-commerce

# 2. Install PHP dependencies
composer install

# 3. Install JS dependencies
npm install

# 4. Copy environment file
cp .env.example .env

# 5. Generate app key
php artisan key:generate

# 6. Konfigurasi database di .env
# DB_CONNECTION=mysql
# DB_DATABASE=e_commerce
# DB_USERNAME=root
# DB_PASSWORD=

# 7. Konfigurasi WhatsApp (opsional)
# SHOP_WHATSAPP_NUMBER=6281234567890
# SHOP_NAME="Toko Online"

# 8. Buat database MySQL
mysql -u root -e "CREATE DATABASE IF NOT EXISTS e_commerce"

# 9. Jalankan migrasi & seeder
php artisan migrate
php artisan db:seed

# 10. Buat symlink storage
php artisan storage:link

# 11. Build assets
npm run build

# 12. Jalankan server
php artisan serve
```

---

## 🔑 Akun Admin

| Field    | Value             |
| -------- | ----------------- |
| Email    | `admin@admin.com` |
| Password | `password`        |
| URL      | `/admin`          |

---

## 📁 Struktur Utama

```
app/
├── Helpers/
│   └── WhatsAppHelper.php        # Generate WhatsApp checkout URL
├── Http/
│   ├── Controllers/
│   │   ├── Admin/                 # Dashboard, Product, Category, Carousel
│   │   └── StorefrontController   # Home & product detail
│   ├── Middleware/
│   │   └── AdminMiddleware.php    # Proteksi halaman admin
│   └── Requests/                  # Form validation
├── Livewire/
│   ├── ProductCatalog.php         # Search, filter, sort, pagination
│   ├── CartManager.php            # Kelola keranjang
│   ├── CartIcon.php               # Badge counter di navbar
│   ├── AddToCart.php              # Tombol tambah keranjang
│   └── Checkout.php               # Form checkout → WhatsApp
└── Models/                        # User, Category, Product, ProductImage, Carousel

resources/views/
├── components/
│   ├── storefront-layout.blade.php
│   ├── admin-layout.blade.php
│   ├── product-card.blade.php
│   └── stat-card.blade.php
├── storefront/                    # home, product, cart, checkout
├── admin/                         # dashboard, products/, categories/, carousels/
└── livewire/                      # Livewire component views
```

---

## 🔧 Perintah Development

```bash
# Development dengan hot reload
npm run dev

# Production build
npm run build

# Fresh migrate + seed
php artisan migrate:fresh --seed

# Clear cache
php artisan optimize:clear
```

---

## 📄 Lisensi

MIT
