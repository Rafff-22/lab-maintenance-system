# LabCare — Sistem Pemeliharaan Perangkat Keras Lab Komputer

![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-3.x-4E56A6)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?logo=tailwindcss&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![Tests](https://img.shields.io/badge/tests-100%20passed-16A34A)

Aplikasi web helpdesk berbasis tiket untuk mengelola pelaporan kerusakan, pengerjaan perbaikan, dan riwayat pemeliharaan PC di lab komputer kampus. Alur utamanya: **lapor → terima & kunci → kerjakan → konfirmasi**.

![Dasbor Teknisi](docs/screenshots/03-dashboard-teknisi.png)

## Daftar Isi

- [Masalah & Solusi](#masalah--solusi)
- [Fitur Utama](#fitur-utama)
- [Tech Stack & Arsitektur](#tech-stack--arsitektur)
- [Screenshot](#screenshot)
- [Panduan Instalasi Lokal](#panduan-instalasi-lokal)
- [Akun Demo](#akun-demo)
- [Pengujian](#pengujian)
- [Lisensi](#lisensi)

---

## Masalah & Solusi

### Masalah

Pelaporan kerusakan PC di lab komputer kampus masih dilakukan lewat kertas atau pesan pribadi (WhatsApp). Akibatnya:

- Laporan mudah tenggelam di antara chat lain dan tidak ada antrean yang jelas.
- Pelapor tidak tahu status perbaikan unitnya.
- Teknisi bisa mengerjakan unit yang sama secara bersamaan karena tidak ada mekanisme penguncian.
- Riwayat kerusakan dan perbaikan per unit tidak tercatat, sehingga sulit dievaluasi.
- Target waktu perbaikan (SLA) tidak terukur dan tidak ada pengingat.

### Solusi

**LabCare** memusatkan seluruh alur pemeliharaan dalam satu aplikasi web berbasis tiket:

| Sebelumnya | Dengan LabCare |
|---|---|
| Lapor lewat kertas / chat pribadi | Formulir laporan terstruktur (lab → PC → deskripsi → usulan prioritas) |
| Laporan mudah hilang | Antrean tiket per status dengan filter lab, prioritas, dan pencarian |
| Dua teknisi mengerjakan unit yang sama | Locking tiket + auto-release setelah tidak aktif |
| Status perbaikan tidak jelas | Riwayat status, komentar, dan notifikasi in-app yang transparan |
| Riwayat kerusakan tidak tercatat | Riwayat permanen per PC yang tidak dapat diubah atau dihapus |
| SLA tidak terukur | Target SLA per prioritas, berhenti otomatis saat menunggu suku cadang |

Peran pengguna:

- **Asisten Lab** — melaporkan kerusakan, memantau tiket miliknya, menambah komentar, mengonfirmasi perbaikan.
- **Teknisi** — menerima tiket dari antrean, mengunci pengerjaan, memperbarui status/catatan/suku cadang, menyelesaikan perbaikan.
- **Kepala Lab** — memantau seluruh tiket dan kondisi aset, mengelola master lab/PC, serta mengatur kebijakan SLA.
- **Super Admin** — mengelola pengguna, penetapan role, dan seluruh fitur administrasi.

> Versi 1 (MVP) fokus pada alur inti pelaporan, penugasan, locking, SLA, riwayat, dan notifikasi in-app. Dasbor analitik lanjutan, ekspor PDF, dan Docker direncanakan untuk v2.

---

## Fitur Utama

### Fitur per Peran

| Peran | Kemampuan utama |
|---|---|
| **Asisten Lab** | Lapor kerusakan (dropdown lab → PC bertingkat), melihat tiket sendiri, menambah komentar, membatalkan tiket `Open` miliknya, mengonfirmasi tiket `Resolved`, reopen dalam 7 hari |
| **Teknisi** | Antrean tiket, terima & kunci tiket, ubah prioritas, perbarui status, catat tindakan & suku cadang, ajukan `Waiting for Sparepart`, selesaikan perbaikan, lepas lock |
| **Kepala Lab** | Dasbor ringkasan & PC bermasalah, seluruh daftar tiket, riwayat tiket & komentar, master lab & PC, set kondisi `Rusak Permanen`, paksa lepas lock, kelola SLA |
| **Super Admin** | Semua akses Kepala Lab + manajemen pengguna, penetapan satu atau lebih role, aktivasi/nonaktifkan akun, persetujuan akun `pending` |

### Aturan Bisnis yang Dijaga Sistem (Guardrails)

- **Satu tiket aktif per PC.** Status aktif: `open`, `in_progress`, `waiting_sparepart`. Laporan baru pada PC yang sudah punya tiket aktif ditolak dan diarahkan untuk menambah komentar pada tiket tersebut.
- **Validasi laporan kosong.** Deskripsi wajib diisi; sistem menampilkan pesan "Form tidak boleh ada yang kosong!".
- **PC rusak permanen diblokir.** PC berkondisi `rusak_permanen` tidak dapat dilaporkan sampai kondisinya dikembalikan oleh Kepala Lab/Super Admin.
- **Locking tiket.** Tiket yang diterima teknisi terkunci untuk teknisi tersebut. Lock dapat dilepas manual oleh pemegangnya, otomatis setelah tidak aktif melewati batas `TICKET_LOCK_TIMEOUT_MINUTES`, atau dipaksa lepas oleh Kepala Lab/Super Admin. Setiap perubahan lock dicatat di `ticket_histories`.
- **SLA berhenti saat `waiting_sparepart`.** Waktu jeda diakumulasikan ke `sla_paused_seconds` dan batas SLA diperpanjang saat pengerjaan dilanjutkan.
- **Penyelesaian tiket.** Status `resolved` hanya bisa disimpan jika `repair_logs` sudah berisi catatan tindakan dan kolom suku cadang sudah diisi (boleh "tidak ada"). Resolusi `tidak_dapat_diperbaiki` wajib mencantumkan alasan.
- **Konfirmasi pelapor.** Tiket `resolved` tidak otomatis `closed`; menunggu konfirmasi pelapor.
- **Reopen maksimal 7 hari** setelah perubahan status terakhir.
- **Riwayat permanen.** `ticket_histories` tidak dapat diubah atau dihapus.
- **RBAC di server.** Setiap route dan aksi dicek lewat Policy dan Middleware `role:...`, bukan hanya dengan menyembunyikan tombol di UI.

### Pemetaan Kebutuhan Fungsional (FR-01 – FR-16)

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

---

## Tech Stack & Arsitektur

### Tech Stack

| Lapisan | Teknologi |
|---|---|
| Bahasa | PHP 8.3 |
| Backend | Laravel 13.45 |
| Frontend | Livewire 3.8 + Blade + Alpine.js (bundled Livewire) |
| Styling | Tailwind CSS 3.4 + `@tailwindcss/forms` |
| Build tool | Vite 8 + `laravel-vite-plugin` 3.2 |
| Database | MySQL 8 (Laragon untuk pengembangan lokal), SQLite in-memory untuk pengujian |
| Autentikasi | Laravel Auth (session) |
| Otorisasi | Policy + Middleware role (RBAC) |
| Notifikasi | In-app (database notifications) |
| Pengujian | PHPUnit 12.5 + Livewire testing |

### Arsitektur

Pola **MVC** dengan **Service class** sebagai satu-satunya tempat aturan bisnis tiket. Komponen Livewire hanya menangani state, validasi form, dan render; controller tidak memuat logika bisnis.

```text
Browser (Blade + Livewire + Alpine.js)
        │
        ▼
routes/web.php  ──►  Middleware: auth, active, role:...
        │
        ▼
Livewire Component (app/Livewire/**)
  • state UI, validasi form, otorisasi aksi via Gate
        │
        ▼
Service Layer (app/Services/**)
  • TicketService        aturan tiket (lapor, terima, status, selesai, reopen)
  • LockService          locking, pelepasan, auto-release
  • SlaService           target & perhitungan SLA, pause/resume
  • MasterDataService    lab, PC, kondisi aset
  • UserService          penetapan role & status user
  • DashboardService     agregasi data dasbor per role
  • TicketNotifier       notifikasi in-app
        │
        ▼
Eloquent Model (app/Models/**)  ──►  MySQL
```

Komponen pendukung:

- **Policy** (`app/Policies/**`) — aturan akses per aksi tiket, master data, dan manajemen user.
- **Middleware** (`app/Http/Middleware/**`) — `active` (menolak akun `pending`/`inactive`) dan `role:...` (pembatasan route per role).
- **Notifications** (`app/Notifications/**`) — notifikasi database untuk tiket baru, komentar, dan perubahan status.
- **Command terjadwal** (`php artisan tickets:release-expired-locks`) — dijadwalkan setiap menit di `routes/console.php` untuk auto-release lock.

### Model Data

```text
users ──< role_user >── roles
labs 1──< computers 1──< tickets
                          ├──< ticket_comments
                          ├──< ticket_histories   (append-only)
                          └──0..1 repair_logs

sla_policies (per priority: target_working_days, warning_percent)
notifications (database notifications)
```

Tabel utama: `users`, `roles`, `role_user`, `labs`, `computers`, `tickets`, `ticket_comments`, `ticket_histories`, `repair_logs`, `sla_policies`.

### Struktur Folder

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

---

## Screenshot

| Login | Dasbor Asisten Lab |
|---|---|
| ![Login](docs/screenshots/01-login.png) | ![Dasbor Asisten Lab](docs/screenshots/02-dashboard-asisten.png) |

| Dasbor Teknisi | Dasbor Kepala Lab |
|---|---|
| ![Dasbor Teknisi](docs/screenshots/03-dashboard-teknisi.png) | ![Dasbor Kepala Lab](docs/screenshots/04-dashboard-kepala-lab.png) |

| Master Lab & PC |
|---|
| ![Master Lab & PC](docs/screenshots/05-master-data.png) |

---

## Panduan Instalasi Lokal

Panduan ini menggunakan **Laragon** di Windows (MySQL lokal), tetapi langkah yang sama berlaku untuk macOS/Linux dengan penyesuaian perintah salin file.

### Prasyarat

| Kebutuhan | Versi |
|---|---|
| PHP | 8.3 atau lebih baru (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`) |
| Composer | 2.x |
| Node.js & npm | Node 22.13+ (disarankan, untuk `php artisan dev`); minimal sesuai Vite 8 |
| MySQL | 8.x (bawaan Laragon) |
| Git | versi terbaru |

### Langkah demi Langkah

**1. Clone repositori**

```bash
git clone https://github.com/<username>/lab-maintenance-system.git
cd lab-maintenance-system/app-lab
```

**2. Salin konfigurasi lingkungan**

```bash
# Windows (Command Prompt / PowerShell)
copy .env.example .env

# macOS / Linux
cp .env.example .env
```

Sesuaikan bagian database di `.env` (default Laragon: user `root` tanpa password):

```ini
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lab_maintenance
DB_USERNAME=root
DB_PASSWORD=

# Batas waktu tidak aktif sebelum lock tiket dilepas otomatis (menit)
TICKET_LOCK_TIMEOUT_MINUTES=30
```

**3. Pasang dependensi PHP dan JavaScript**

```bash
composer install
npm install
```

**4. Buat application key**

```bash
php artisan key:generate
```

**5. Siapkan database MySQL**

Buat database kosong bernama `lab_maintenance` melalui Laragon (menu **Database** / HeidiSQL), atau lewat CLI:

```bash
mysql -u root -e "CREATE DATABASE lab_maintenance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

**6. Jalankan migrasi dan seeder**

```bash
php artisan migrate --seed
```

Perintah ini membuat seluruh tabel dan mengisi data awal:

- 4 role (`asisten`, `teknisi`, `kepala_lab`, `super_admin`)
- Akun Super Admin awal dan akun demo tiap role (lihat [Akun Demo](#akun-demo))
- 4 ruang lab dan 30 unit PC (`PC-01` – `PC-30`), termasuk contoh PC rusak dan rusak permanen
- 4 kebijakan SLA default (Kritis 1 hari, Tinggi 2 hari, Sedang 3 hari, Rendah 5 hari — hari kerja)

Jika ingin menjalankan seeder ulang tanpa mengulang migrasi:

```bash
php artisan db:seed
```

**7. Bangun aset frontend**

```bash
npm run build
```

Untuk pengembangan dengan hot reload, gunakan `npm run dev` di terminal terpisah.

**8. Jalankan aplikasi**

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Buka `http://localhost:8000`.

Alternatif satu perintah (Laravel 13, butuh Node 22.13+): `php artisan dev` atau `composer run dev` menjalankan server PHP, Vite, queue worker, dan log tailing sekaligus.

**9. (Opsional) Jalankan scheduler untuk auto-release lock**

Command `tickets:release-expired-locks` sudah dijadwalkan setiap menit di `routes/console.php`. Agar berjalan saat pengembangan, jalankan scheduler di terminal terpisah:

```bash
php artisan schedule:work
```

Atau jalankan manual kapan saja:

```bash
php artisan tickets:release-expired-locks
```

Lock dianggap kedaluwarsa bila tidak ada aktivitas tiket (perubahan status, riwayat, atau komentar) melewati `TICKET_LOCK_TIMEOUT_MINUTES`.

---

## Akun Demo

Seluruh akun demo hasil seeder memakai kata sandi **`password`**.

| Role | Nama | Username | Email | Status |
|---|---|---|---|---|
| Super Admin | Siti Nurhaliza | `siti.nurhaliza` | `siti@lab.ac.id` | `active` |
| Asisten Lab | Rani Puspitasari | `rani.puspita` | `rani@lab.ac.id` | `active` |
| Teknisi | Budi Santoso | `budi.santoso` | `budi@lab.ac.id` | `active` |
| Kepala Lab | Dr. Ahmad Fauzi | `ahmad.fauzi` | `ahmad@lab.ac.id` | `active` |
| Tanpa role (contoh pending) | Yoga Pratama | `yoga.pratama` | `yoga@lab.ac.id` | `pending` |
| Tanpa role (contoh pending) | Lestari Wulandari | `lestari.wulandari` | `lestari@lab.ac.id` | `pending` |
| Teknisi (nonaktif) | Hendra Gunawan | `hendra.gunawan` | `hendra@lab.ac.id` | `inactive` |

Catatan:

- Akun `pending` belum memiliki role dan tidak bisa mengakses fitur sampai Super Admin menetapkan role dan mengaktifkannya.
- Login menggunakan **email** atau **username** beserta kata sandi.
- Akun `pending` dan `inactive` ditolak saat login dengan pesan yang menjelaskan statusnya.

---

## Pengujian

```bash
cd app-lab
php artisan test
```

Cakupan pengujian (100 tes, 250 assertion):

- Aturan bisnis tiket: laporan, satu tiket aktif per PC, PC rusak permanen, pembatalan, penyelesaian, konfirmasi, reopen 7 hari, riwayat permanen.
- Locking: terima & kunci, pelepasan manual, auto-release, paksa lepas.
- SLA: target per prioritas, pause/resume saat `waiting_sparepart`, deteksi overdue.
- Master data lab & PC, penetapan role dan status user, registrasi & login.
- RBAC route per role, scope daftar tiket, dan notifikasi in-app.

---

## Lisensi

Proyek portofolio akademik. Spesifikasi lengkap tersedia di [`docs/PRD.md`](docs/PRD.md) dan daftar pekerjaan di [`docs/TASKS.md`](docs/TASKS.md).
