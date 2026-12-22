# LabCare — Sistem Pemeliharaan Perangkat Keras Lab Komputer

Aplikasi web helpdesk berbasis tiket untuk mengelola pelaporan kerusakan, pengerjaan perbaikan, dan riwayat pemeliharaan PC lab komputer kampus. Pelaporan yang sebelumnya tersebar lewat kertas atau pesan pribadi kini tercatat rapi dalam satu alur: lapor → terima & kunci → kerjakan → konfirmasi.

## Ringkasan

- **Asisten Lab** melaporkan kerusakan PC, memantau status tiket miliknya, menambah komentar, dan mengonfirmasi perbaikan.
- **Teknisi** menerima tiket dari antrean, mengunci pengerjaan, memperbarui status/catatan/suku cadang, dan menyelesaikan perbaikan.
- **Kepala Lab** memantau seluruh tiket dan kondisi aset, mengelola master lab/PC, serta mengatur kebijakan SLA.
- **Super Admin** mengelola pengguna, penetapan role, dan seluruh fitur administrasi.

Versi 1 (MVP) fokus pada alur inti pelaporan, penugasan, locking, SLA, riwayat, dan notifikasi in-app. Dasbor analitik lanjutan, ekspor PDF, dan Docker direncanakan untuk v2.

## Fitur Utama (FR-01 – FR-16)

| Kode | Fitur |
|---|---|
| FR-01 | Registrasi mandiri (status `pending` tanpa role) dan login dengan pengalihan dasbor sesuai role |
| FR-02 | Penetapan satu atau lebih role dan status pengguna oleh Super Admin |
| FR-03 | Master data lab dan PC (tambah, ubah, nonaktifkan) dengan kode PC unik |
| FR-04 | Pembuatan laporan kerusakan dengan pilihan lab → PC bertingkat, deskripsi, dan usulan prioritas |
| FR-05 | Validasi laporan kosong dengan pesan "Form tidak boleh ada yang kosong!" |
| FR-06 | Satu tiket aktif per PC; laporan ganda ditolak dan diarahkan menambah komentar; PC `rusak_permanen` diblokir |
| FR-07 | Penerimaan tiket dan locking; pelepasan manual, auto-release setelah tidak aktif, dan paksa lepas oleh Kepala Lab/Super Admin |
| FR-08 | Status `Waiting for Sparepart` dengan alasan dan perkiraan suku cadang; waktu SLA berhenti |
| FR-09 | Penyelesaian tiket dengan validasi `repair_logs` dan alasan wajib untuk resolusi `tidak_dapat_diperbaiki` |
| FR-10 | Konfirmasi pelapor untuk mengubah `Resolved` menjadi `Closed` (tidak otomatis) |
| FR-11 | Pembatalan tiket `Open` milik Asisten Lab sendiri |
| FR-12 | Reopen tiket `Resolved`/`Closed` dalam 7 hari |
| FR-13 | Prioritas tiket dan perhitungan SLA dari `sla_policies` |
| FR-14 | Pencatatan `ticket_histories` dan `ticket_comments` yang tidak dapat diubah/dihapus |
| FR-15 | Daftar tiket dan dasbor sederhana per role |
| FR-16 | Notifikasi in-app saat tiket baru, komentar baru, dan perubahan status |

Hak akses ditegakkan di server melalui Policy dan Middleware route (`role:...`), bukan hanya dengan menyembunyikan tombol di antarmuka.

## Tech Stack

- **Backend:** Laravel 13 (PHP 8.3)
- **Frontend:** Livewire 3 + Blade + Tailwind CSS + Vite
- **Database:** MySQL (Laragon untuk pengembangan lokal), SQLite in-memory untuk pengujian
- **Arsitektur:** MVC dengan Service class untuk aturan bisnis (`app/Services`)
- **Autentikasi & otorisasi:** Laravel Auth + Policy + Middleware role
- **Notifikasi:** in-app (database notifications)
- **Pengujian:** PHPUnit + Livewire testing

## Screenshot

| Login | Dasbor Asisten Lab |
|---|---|
| ![Login](docs/screenshots/01-login.png) | ![Dasbor Asisten Lab](docs/screenshots/02-dashboard-asisten.png) |

| Dasbor Teknisi | Dasbor Kepala Lab |
|---|---|
| ![Dasbor Teknisi](docs/screenshots/03-dashboard-teknisi.png) | ![Dasbor Kepala Lab](docs/screenshots/04-dashboard-kepala-lab.png) |

![Master Lab & PC](docs/screenshots/05-master-data.png)

## Panduan Instalasi (Lokal dengan Laragon)

Prasyarat: PHP 8.3+, Composer, Node.js & npm, MySQL (Laragon).

```bash
# 1. Masuk ke folder aplikasi
cd app-lab

# 2. Salin konfigurasi lingkungan
copy .env.example .env        # Windows
# cp .env.example .env        # macOS/Linux

# 3. Pasang dependensi
composer install
npm install

# 4. Buat application key
php artisan key:generate

# 5. Siapkan database MySQL bernama lab_maintenance di Laragon,
#    sesuaikan DB_DATABASE/DB_USERNAME/DB_PASSWORD pada .env,
#    lalu jalankan migrasi dan seeder
php artisan migrate --seed

# 6. Bangun aset frontend
npm run build

# 7. Jalankan server
php artisan serve --host=127.0.0.1 --port=8000
```

Buka `http://localhost:8000`.

### Penjadwalan Auto-Release Lock

Lock tiket yang melewati batas tidak aktif dilepas otomatis oleh perintah:

```bash
php artisan tickets:release-expired-locks
```

Perintah ini sudah dijadwalkan setiap menit di `routes/console.php`. Saat pengembangan, jalankan scheduler Laravel:

```bash
php artisan schedule:work
```

Batas waktu tidak aktif diatur melalui variabel `TICKET_LOCK_TIMEOUT_MINUTES` di `.env` (default 30 menit). Lock dianggap kedaluwarsa bila tidak ada aktivitas tiket (perubahan status, riwayat, atau komentar) melewati batas tersebut.

## Akun Demo

Seluruh akun demo memakai kata sandi `password`.

| Role | Nama | Email | Status |
|---|---|---|---|
| Super Admin | Siti Nurhaliza | `siti@lab.ac.id` | active |
| Asisten Lab | Rani Puspitasari | `rani@lab.ac.id` | active |
| Teknisi | Budi Santoso | `budi@lab.ac.id` | active |
| Kepala Lab | Dr. Ahmad Fauzi | `ahmad@lab.ac.id` | active |
| Tanpa role (contoh pending) | Yoga Pratama | `yoga@lab.ac.id` | pending |
| Tanpa role (contoh pending) | Lestari Wulandari | `lestari@lab.ac.id` | pending |
| Teknisi (nonaktif) | Hendra Gunawan | `hendra@lab.ac.id` | inactive |

## Aturan Bisnis Penting

- **Satu tiket aktif per PC.** Status aktif: `open`, `in_progress`, `waiting_sparepart`. Tiket baru hanya boleh dibuat bila tiket sebelumnya `closed` atau `cancelled`.
- **Locking tiket.** Tiket yang diterima teknisi terkunci untuk teknisi tersebut. Lock dapat dilepas manual oleh pemegangnya, otomatis oleh sistem setelah tidak ada aktivitas, atau dipaksa lepas oleh Kepala Lab/Super Admin. Semua perubahan lock dicatat di `ticket_histories`.
- **SLA berhenti saat `waiting_sparepart`.** Waktu jeda diakumulasikan ke `sla_paused_seconds` dan batas SLA diperpanjang saat pengerjaan dilanjutkan.
- **Konfirmasi pelapor.** Tiket `resolved` tidak otomatis `closed`; menunggu konfirmasi pelapor.
- **Reopen maksimal 7 hari** setelah perubahan status terakhir.
- **Riwayat permanen.** `ticket_histories` tidak dapat diubah atau dihapus.
- **Rusak permanen** hanya dapat diset Kepala Lab atau Super Admin; PC dengan kondisi ini tidak dapat dilaporkan.

## Menjalankan Pengujian

```bash
cd app-lab
php artisan test
```

Pengujian mencakup aturan bisnis tiket, locking dan auto-release, SLA, pembatalan/konfirmasi/reopen, master data, RBAC route per role, scope daftar tiket, dan notifikasi in-app.

## Struktur Folder

```text
lab-maintenance-system/
├── AGENTS.md
├── README.md
├── docs/                  (PRD.md, TASKS.md, screenshots/)
├── prototype/             (HTML/CSS statis tahap awal)
└── app-lab/               (aplikasi Laravel)
    ├── app/
    │   ├── Http/          (Controllers, Middleware, Requests)
    │   ├── Livewire/      (komponen Livewire per halaman)
    │   ├── Models/
    │   ├── Notifications/
    │   ├── Policies/
    │   ├── Services/      (aturan bisnis tiket, lock, SLA, master data)
    │   └── Support/
    ├── database/          (migrations, seeders, factories)
    ├── resources/views/   (Blade, komponen UI, layout)
    ├── routes/web.php
    └── tests/             (Feature, Unit)
```

## Lisensi

Proyek portofolio akademik. Lihat `docs/PRD.md` untuk spesifikasi lengkap.
