# TokoKita - Laravel E-Commerce

## Requirements
- Docker Desktop
- WSL2 (untuk Windows)

## Instalasi

1. Clone repository
```bash
git clone https://github.com/USERNAME/tokokita.git
cd tokokita
```

2. Copy environment file
```bash
cp .env.example .env
```

3. Install dependencies
```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs
```

4. Jalankan Docker containers
```bash
./vendor/bin/sail up -d
```

5. Generate app key
```bash
./vendor/bin/sail artisan key:generate
```

6. Jalankan migration
```bash
./vendor/bin/sail artisan migrate
```

7. Buat storage link
```bash
./vendor/bin/sail artisan storage:link
```

8. Akses aplikasi
- Web: http://localhost
- phpMyAdmin: http://localhost:8080

## Tech Stack
- Laravel 11
- MySQL 8.4
- Tailwind CSS
- Alpine.js
- Docker (Laravel Sail)