# TASKS — Sistem Pemeliharaan Perangkat Keras Lab Komputer

Centang `[x]` setiap sub-task yang selesai. Kerjakan fase sesuai urutan dan hanya fase yang diminta pada prompt.

## Phase 1: Static Prototype (HTML/CSS di folder `prototype/`)
- [x] Buat layout dasar (navigasi, footer, palet warna sesuai PRD)
- [x] Halaman Login dan Registrasi (termasuk pesan "menunggu persetujuan Super Admin")
- [x] Dasbor Asisten Lab (tiket milik sendiri, tombol lapor kerusakan)
- [x] Dasbor Teknisi (antrean tiket, kartu jumlah per status, penanda SLA)
- [x] Dasbor Kepala Lab (ringkasan tiket dan PC bermasalah)
- [x] Formulir Laporan Baru dengan dropdown lab dan PC bertingkat
- [x] Daftar Tiket dengan filter status dan prioritas
- [x] Detail Tiket (komentar, riwayat, form perbaikan, tombol terima, tombol konfirmasi)
- [x] Halaman Master Lab dan PC
- [x] Halaman Manajemen User dan penetapan role (Super Admin)
- [x] Halaman Pengaturan SLA
- [x] Navigasi antar halaman dapat diuji klik di browser dengan data dummy realistis

## Phase 2: Frontend Implementation (Laravel + Livewire + Tailwind, mock data)
- [x] Inisialisasi proyek Laravel, Livewire, dan Tailwind sesuai AGENTS.md
- [x] Buat `.env.example`
- [x] Pecah layout menjadi komponen Blade dan Livewire
- [x] Implementasi seluruh halaman dari Phase 1 menggunakan mock data terpisah
- [x] Badge status dan prioritas tampil konsisten dengan palet PRD
- [x] Tampilan responsif di layar kecil

## Phase 3: Backend & Database Implementation
- [x] Migrasi untuk seluruh tabel di PRD (`users`, `roles`, `role_user`, `labs`, `computers`, `tickets`, `ticket_comments`, `ticket_histories`, `repair_logs`, `sla_policies`)
- [x] Seeder: Super Admin awal, akun demo untuk setiap role, data lab dan PC, serta SLA default
- [x] Autentikasi dan status `pending` untuk registrasi mandiri (FR-01)
- [x] Penetapan role dan status user oleh Super Admin (FR-02)
- [ ] CRUD master lab dan PC dengan kode PC unik (FR-03)
- [x] Pembuatan laporan dengan validasi deskripsi kosong (FR-04, FR-05)
- [x] Service aturan satu tiket aktif per PC dan blokir PC `rusak_permanen` (FR-06)
- [x] Penerimaan tiket dan locking dengan auto-release, pelepasan manual, serta paksa lepas (FR-07)
- [x] Status Waiting for Sparepart dan penghentian SLA (FR-08)
- [x] Penyelesaian tiket dengan validasi `repair_logs` dan resolusi `tidak_dapat_diperbaiki` (FR-09)
- [x] Konfirmasi pelapor dan pembatalan tiket (FR-10, FR-11)
- [x] Reopen dalam 7 hari (FR-12)
- [x] Prioritas dan perhitungan SLA dari `sla_policies` (FR-13)
- [ ] Pencatatan `ticket_histories` dan `ticket_comments` yang tidak dapat diubah (FR-14)
- [ ] Notifikasi in-app (FR-16)
- [ ] Policy dan Middleware RBAC untuk setiap route dan aksi
- [ ] Unit test untuk setiap aturan bisnis tiket

## Phase 4: Integration, Testing & Portfolio Wrap-up
- [ ] Hubungkan seluruh tampilan ke komponen Livewire dan Service backend
- [ ] Hapus seluruh mock data statis
- [ ] Loading state, empty state, dan pesan error validasi dalam Bahasa Indonesia tampil jelas
- [ ] Uji skenario FR-01 sampai FR-16 secara fungsional
- [ ] Uji hak akses RBAC untuk setiap role
- [ ] Uji lock dan auto-release, serta SLA yang berhenti saat Waiting for Sparepart
- [ ] Ambil 3–5 screenshot (Login, Dasbor tiap role, Fitur utama) ke `docs/screenshots/`
- [ ] Tulis `README.md` dalam Bahasa Indonesia (ringkasan, fitur, tech stack, screenshot, panduan instalasi, tabel akun demo)
- [ ] Semua item di file ini sudah `[x]`
- [ ] Siapkan tag `v1.0.0`
