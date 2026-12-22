# LabCare — Aplikasi Laravel

Folder ini berisi aplikasi Laravel untuk **Sistem Pemeliharaan Perangkat Keras Lab Komputer**. Dokumentasi lengkap (ringkasan fitur, tech stack, screenshot, panduan instalasi, dan tabel akun demo) tersedia di [`../README.md`](../README.md).

## Perintah Cepat

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Jalankan pengujian:

```bash
php artisan test
```

Jalankan pelepasan lock otomatis (atau `php artisan schedule:work`):

```bash
php artisan tickets:release-expired-locks
```

Batas waktu lock diatur lewat `TICKET_LOCK_TIMEOUT_MINUTES` pada `.env`.
