# Laravel Filament Admin

## Kebutuhan

- PHP dan Composer (versi PHP sesuai `composer.json`)
- Node.js dan npm
- Database (SQLite, MySQL, atau PostgreSQL)

## Setup

```bash
git clone https://github.com/riki-david/filament-admin-starter.git my-project
cd my-project

composer install
npm ci && npm run build

cp .env.example .env
php artisan key:generate
```

Atur `APP_NAME`, `APP_URL`, dan `DB_*` di `.env`. Jika memakai SQLite, buat file database-nya:

```bash
touch database/database.sqlite
```

Lalu jalankan:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan livewire:publish --assets
php artisan vendor:publish --tag=filament-avatar-picker-assets --force
php artisan serve
```

Buka `http://localhost:8000/admin`.

## Default Login

| Email                  | Password   |
| ---------------------- | ---------- |
| `superadmin@email.com` | `password` |

> ⚠️ Hanya untuk development. Ganti password sebelum dipakai di production.
