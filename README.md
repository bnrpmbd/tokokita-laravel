# TokoKita - Laravel E-Commerce

Aplikasi e-commerce sederhana untuk manajemen produk toko dengan fitur CRUD lengkap.

## Screenshots

### Tampilan Awal
![Tampilan Awal](public/screenshots/tampilan-awal.png)

### Login
![Login](public/screenshots/login.png)

### Dashboard
![Dashboard](public/screenshots/dashboard.png)

### Daftar Produk
![Products](public/screenshots/products.png)

### Tambah Produk
![Add Product](public/screenshots/add-product.png)

### Edit Produk
![Edit Product](public/screenshots/edit-product.png)

---

## Requirements
- Docker Desktop (pastikan sudah running)
- WSL2 (untuk Windows)
- Git

## Instalasi & Menjalankan Aplikasi

### 1. Clone repository
```bash
git clone https://github.com/USERNAME/tokokita.git
cd tokokita
```

### 2. Copy environment file
```bash
cp .env.example .env
```

### 3. Install PHP dependencies
```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs
```

### 4. Jalankan Docker containers
```bash
./vendor/bin/sail up -d
```
> Tunggu beberapa saat hingga semua container berjalan (terutama MySQL).

### 5. Generate application key
```bash
./vendor/bin/sail artisan key:generate
```

### 6. Jalankan migration database
```bash
./vendor/bin/sail artisan migrate
```

### 7. Buat storage link
```bash
./vendor/bin/sail artisan storage:link
```

### 8. Install NPM dependencies
```bash
./vendor/bin/sail npm install
```

### 9. Build assets (Tailwind CSS & Vite)

**Development mode (dengan hot reload):**
```bash
./vendor/bin/sail npm run dev
```

**Production build:**
```bash
./vendor/bin/sail npm run build
```

### 10. Akses aplikasi
Buka browser dan akses:
- **Web App:** http://localhost
- **phpMyAdmin:** http://localhost:8080

---

## Perintah Berguna

| Perintah | Keterangan |
|----------|------------|
| `./vendor/bin/sail up -d` | Jalankan containers di background |
| `./vendor/bin/sail down` | Stop semua containers |
| `./vendor/bin/sail logs` | Lihat logs |
| `./vendor/bin/sail artisan migrate:fresh` | Reset & migrate ulang database |
| `./vendor/bin/sail artisan tinker` | Buka Laravel REPL |
| `./vendor/bin/sail npm run dev` | Jalankan Vite dev server |
| `./vendor/bin/sail npm run build` | Build assets untuk production |

---

## Troubleshooting

### Port sudah digunakan
Jika port 80 atau 3306 sudah digunakan, ubah di file `.env`:
```env
APP_PORT=8000
FORWARD_DB_PORT=3307
```

### Permission denied pada sail
```bash
chmod +x ./vendor/bin/sail
```

### Windows: "Select an app to open 'sail'"
Pastikan menjalankan perintah dari **terminal WSL (bash)**, bukan PowerShell Windows.

---

## Tech Stack
- Laravel 11
- MySQL 8.4
- Tailwind CSS
- Alpine.js
- Vite
- Docker (Laravel Sail)

## Fitur
- ✅ Autentikasi (Login/Register)
- ✅ CRUD Produk
- ✅ Upload gambar produk
- ✅ Format harga Rupiah
- ✅ Responsive design