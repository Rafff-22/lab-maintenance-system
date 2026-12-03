# PRD — Sistem Pemeliharaan Perangkat Keras Lab Komputer (Berbasis Web)

## 1. Overview & Tujuan Produk
Lab komputer kampus sering menghadapi kerusakan PC saat praktikum. Pelaporan saat ini dilakukan lewat kertas atau pesan pribadi (WhatsApp), sehingga laporan mudah tenggelam, status perbaikan tidak transparan, dan riwayat kerusakan per unit tidak tercatat.

Produk ini adalah aplikasi web helpdesk berbasis tiket untuk:
- Asisten Lab melaporkan kerusakan dengan cepat dan melihat statusnya.
- Teknisi menerima, mengerjakan, dan mendokumentasikan perbaikan.
- Kepala Lab memantau kondisi aset dan riwayat perbaikan.

Versi 1 (MVP) fokus pada alur inti pelaporan, penugasan, dan riwayat. Dasbor analitik, ekspor PDF, dan notifikasi eksternal ditunda ke v2.

## 2. Tech Stack & Arsitektur
- **Backend:** Laravel (PHP)
- **Frontend:** Livewire + Blade + Tailwind CSS
- **Database:** MySQL (Laragon untuk pengembangan lokal)
- **Pola:** MVC dengan Service class untuk aturan bisnis
- **Autentikasi & otorisasi:** Laravel Auth + Policy/Middleware untuk RBAC
- **Notifikasi MVP:** in-app saja
- **Di luar MVP:** Docker (v2)

## 3. Role Pengguna & Matriks Hak Akses (RBAC)

Satu user boleh memiliki lebih dari satu role. Akun baru dari registrasi mandiri berstatus `pending` tanpa role sampai Super Admin menetapkannya.

| Fitur | Asisten Lab | Teknisi | Kepala Lab | Super Admin |
|---|:-:|:-:|:-:|:-:|
| Registrasi & login | ✔ | ✔ | ✔ | ✔ |
| Membuat laporan kerusakan | ✔ | | ✔ | ✔ |
| Melihat riwayat laporan sendiri | ✔ | ✔ | ✔ | ✔ |
| Membatalkan tiket salah input (`Open`, buatan sendiri) | ✔ | | | |
| Menerima, mengunci, dan melepas tiket | | ✔ | | |
| Memperbarui status, catatan, dan suku cadang | | ✔ | | |
| Mengonfirmasi tiket `Resolved` | ✔ (pelapor) | | | |
| Kelola ruang lab dan PC (master data) | | | ✔ | ✔ |
| Set kondisi `Rusak Permanen` | | | ✔ | ✔ |
| Memaksa melepas lock tiket | | | ✔ | ✔ |
| Kelola SLA (`sla_policies`) | | | ✔ | ✔ |
| Melihat riwayat perbaikan seluruh lab | | ✔ | ✔ | ✔ |
| Kelola user dan penetapan role | | | | ✔ |

## 4. Skema Database / ERD

| Tabel | Kolom utama | Keterangan |
|---|---|---|
| `users` | id (PK), name, username (unik), email, password (hash), status (`pending`/`active`/`inactive`) | Akun pengguna |
| `roles` | id (PK), name (`asisten`, `teknisi`, `kepala_lab`, `super_admin`) | Master role |
| `role_user` | user_id (FK), role_id (FK) | Relasi banyak-ke-banyak |
| `labs` | id (PK), name, capacity | Ruang laboratorium (1 lab : banyak PC) |
| `computers` | id (PK), lab_id (FK → labs), code (unik, mis. PC-15), specification, condition (`normal`/`rusak_permanen`), status (`normal`/`rusak`) | Unit PC |
| `tickets` | id (PK), code (unik, mis. TK-001), computer_id (FK), reporter_id (FK → users), description, priority (`kritis`/`tinggi`/`sedang`/`rendah`), status (`open`/`in_progress`/`waiting_sparepart`/`resolved`/`closed`/`cancelled`), locked_by (FK → users, nullable), locked_at, reported_at, reopened_at (nullable) | Tiket laporan |
| `ticket_comments` | id (PK), ticket_id (FK), user_id (FK), body, created_at | Komentar pada tiket (termasuk laporan tambahan pada PC yang sama) |
| `ticket_histories` | id (PK), ticket_id (FK), user_id (FK), from_status, to_status, note, created_at | Riwayat perubahan status dan lock (tidak boleh diubah atau dihapus) |
| `repair_logs` | id (PK), ticket_id (FK, unik), technician_id (FK → users), action_taken, spare_parts, resolution (`diperbaiki`/`tidak_dapat_diperbaiki`, nullable), completed_at | Catatan perbaikan teknisi (satu per tiket) |
| `sla_policies` | id (PK), priority (unik), target_working_days | Target SLA per prioritas |

Relasi utama:
- `labs` 1 → banyak `computers`
- `computers` 1 → banyak `tickets` (tetapi hanya satu tiket aktif per PC)
- `tickets` 1 → banyak `ticket_comments` dan `ticket_histories`
- `tickets` 1 → 0..1 `repair_logs`
- `users` banyak ↔ banyak `roles` melalui `role_user`

## 5. Functional Requirements & Aturan Validasi

**FR-01 — Registrasi dan login**
- Registrasi mandiri membuat akun berstatus `pending` tanpa role.
- Akun `pending` tidak bisa mengakses fitur apa pun sampai Super Admin menetapkan role.
- Setelah login, pengguna diarahkan ke dasbor sesuai role.

**FR-02 — Penetapan role oleh Super Admin**
- Super Admin dapat menetapkan satu atau lebih role kepada user.
- Super Admin dapat mengubah status user menjadi `active` atau `inactive`.

**FR-03 — Master data lab dan PC**
- Kepala Lab dan Super Admin dapat menambah, mengubah, dan menonaktifkan lab dan PC.
- Kode PC harus unik.

**FR-04 — Pembuatan laporan kerusakan**
- Asisten Lab memilih lab, lalu PC (dropdown bertingkat), lalu mengisi deskripsi kendala dan usulan prioritas.
- Deskripsi wajib diisi.

**FR-05 — Validasi laporan kosong**
- Jika deskripsi kosong, sistem menolak penyimpanan dan menampilkan pesan "Form tidak boleh ada yang kosong!".

**FR-06 — Satu tiket aktif per PC**
- Tiket dengan status `open`, `in_progress`, atau `waiting_sparepart` dianggap aktif.
- Jika PC sudah memiliki tiket aktif, laporan baru ditolak dengan pesan "Aset ini sudah dalam antrean Teknisi". Sistem menawarkan untuk menambah komentar pada tiket yang ada.
- Tiket baru hanya dapat dibuat jika tiket sebelumnya berstatus `closed` atau `cancelled`.
- Jika PC berkondisi `rusak_permanen`, laporan baru ditolak.

**FR-07 — Penerimaan dan locking tiket**
- Teknisi menerima tiket `open` dan mengunci tiket tersebut. Status berubah menjadi `in_progress`.
- Tiket yang sedang dikunci hanya dapat diubah oleh pemegang lock.
- Lock dilepas oleh teknisi pemegangnya (untuk dioper), atau dilepas otomatis jika tidak ada aktivitas melebihi batas waktu yang diatur di `.env`, atau dipaksa lepas oleh Kepala Lab atau Super Admin.
- Setiap perubahan lock dicatat di `ticket_histories`.

**FR-08 — Status Waiting for Sparepart**
- Teknisi dapat mengubah status ke `waiting_sparepart` dengan mengisi alasan dan perkiraan suku cadang.
- Status ini tetap menjaga PC berstatus `rusak` sehingga FR-06 tetap berlaku.
- Waktu SLA berhenti selama status ini dan berlanjut ketika status kembali `in_progress`.

**FR-09 — Penyelesaian tiket**
- Teknisi hanya dapat menyimpan status `resolved` jika `repair_logs` sudah berisi catatan tindakan dan kolom suku cadang sudah diisi (boleh dikosongkan secara eksplisit dengan keterangan "tidak ada").
- Jika tiket ditutup dengan resolusi `tidak_dapat_diperbaiki`, alasan wajib diisi dan kondisi PC dapat diubah oleh Kepala Lab menjadi `rusak_permanen`.
- Saat `resolved`, PC kembali berstatus `normal` (kecuali kondisinya `rusak_permanen`).

**FR-10 — Konfirmasi pelapor**
- Pelapor mengonfirmasi tiket `resolved` untuk mengubahnya menjadi `closed`.
- Jika tidak ada konfirmasi, tiket tetap `resolved` dan tidak otomatis `closed`.

**FR-11 — Pembatalan tiket**
- Asisten Lab dapat membatalkan tiket miliknya selama status masih `open`. Status menjadi `cancelled`.

**FR-12 — Reopen**
- Pelapor atau Kepala Lab dapat membuka kembali tiket `resolved` atau `closed` dalam 7 hari sejak perubahan status terakhir.
- Setelah 7 hari, reopen ditolak dan pelapor diarahkan membuat tiket baru.

**FR-13 — Prioritas dan SLA**
- Prioritas awal diisi pelapor sebagai usulan. Teknisi dapat mengubahnya saat menerima tiket.
- Target SLA diambil dari `sla_policies` sesuai prioritas.
- Dasbor menampilkan tiket yang melewati target SLA.

**FR-14 — Riwayat perbaikan**
- Setiap perubahan status, lock, dan komentar tercatat di `ticket_histories` dan `ticket_comments`.
- Riwayat per PC dapat dilihat oleh Teknisi dan Kepala Lab.
- Riwayat tidak dapat diubah atau dihapus.

**FR-15 — Daftar dan dasbor sederhana (MVP)**
- Setiap role melihat daftar tiket yang relevan: Asisten melihat tiket miliknya, Teknisi melihat antrean dan tiket yang dikunci olehnya, Kepala Lab melihat seluruh tiket.
- Dasbor MVP hanya menampilkan jumlah tiket per status. Dasbor analitik lanjutan masuk v2.

**FR-16 — Notifikasi in-app**
- Pengguna menerima notifikasi di dalam aplikasi saat tiket baru masuk antrean, tiket dikomentari, atau status tiket berubah.

**Aturan keamanan (berlaku untuk semua FR)**
- Setiap aksi wajib dicek lewat Policy atau Middleware, tidak cukup hanya menyembunyikan tombol.
- Password disimpan dalam bentuk hash.

## 6. Panduan Desain UI/UX
- **Palet warna:** biru tua `#1E3A8A` (navigasi dan tombol utama), abu-abu terang `#F3F4F6` (latar), merah `#DC2626` (kendala aktif atau kritis), oranye `#EA580C` (In Progress atau Waiting for Sparepart), hijau `#16A34A` (Resolved dan Closed).
- **Gaya komponen:** kartu dengan sudut membulat, tabel sederhana, badge status berwarna, tombol utama biru tua.
- **Responsif:** tampilan harus nyaman di layar kecil (mobile-responsive).
- **Halaman inti:** Login, Registrasi, Dasbor per role, Daftar Tiket, Formulir Laporan Baru, Detail Tiket (dengan komentar, riwayat, dan form perbaikan), Master Lab dan PC, Manajemen User (Super Admin), Pengaturan SLA.
- **Bahasa:** seluruh teks antarmuka dalam Bahasa Indonesia.