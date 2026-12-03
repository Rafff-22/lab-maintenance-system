# AGENTS.md — Sistem Pemeliharaan Perangkat Keras Lab Komputer

## 1. Wajib Dibaca Sebelum Bekerja
- Baca `@docs/PRD.md` dan `@docs/TASKS.md` di awal setiap sesi.
- Kerjakan hanya fase yang diminta pada prompt. Jangan melompat ke fase berikutnya.
- Setelah sebuah sub-task selesai, centang `[x]` pada `docs/TASKS.md`.

## 2. Tech Stack (Sudah Dikunci)
- Laravel + Livewire + MySQL (dijalankan di Laragon untuk pengembangan lokal).
- Tailwind CSS untuk styling.
- Docker **tidak** masuk MVP (masuk v2).

## 3. Bahasa
- Seluruh teks antarmuka pengguna dalam Bahasa Indonesia.
- Nama tabel, kolom, kelas, method, route, dan variabel dalam Bahasa Inggris (contoh: `tickets`, `lab_computers`, `status_ticket`).
- Komentar kode dalam Bahasa Indonesia atau Inggris, konsisten di seluruh proyek.
- Dokumentasi (`README.md`, `docs/`) dalam Bahasa Indonesia.

## 4. Role dan RBAC
- Role: Asisten Lab, Teknisi, Kepala Lab, Super Admin.
- Registrasi mandiri membuat akun dengan status `pending` tanpa role. Super Admin menetapkan role.
- Satu user boleh memiliki lebih dari satu role.
- Super Admin mengelola user dan role. Kepala Lab tidak memiliki akses ke manajemen user.
- Setiap route dan aksi wajib dicek lewat policy atau middleware. Jangan hanya menyembunyikan tombol di UI.
- Seeder membuat akun Super Admin awal dan akun demo untuk setiap role.

## 5. Aturan Bisnis Tiket (Guardrails)
- **Satu tiket aktif per PC.** Status aktif: `Open`, `In Progress`, `Waiting for Sparepart`. Laporan baru pada PC yang sudah punya tiket aktif harus ditolak dan diarahkan untuk menambah komentar pada tiket tersebut.
- Tiket baru pada PC hanya boleh dibuat jika tiket sebelumnya berstatus `Closed` atau `Cancelled`.
- Asisten Lab hanya boleh membatalkan tiket yang dibuatnya sendiri dan masih berstatus `Open`. Pembatalan mengubah status menjadi `Cancelled`.
- Tiket `Resolved` harus dikonfirmasi pelapor. Jika pelapor tidak mengonfirmasi, tiket tetap `Resolved` dan tidak otomatis `Closed`.
- Tiket `Resolved` hanya bisa disimpan jika teknisi sudah mengisi catatan tindakan dan suku cadang (boleh kosong jika memang tidak ada suku cadang, tetapi kolom wajib dijawab).
- Reopen tiket hanya boleh dalam 7 hari setelah status `Resolved` atau `Closed`.
- Status `Waiting for Sparepart` wajib disertai alasan dan perkiraan kebutuhan suku cadang.
- Tiket memiliki prioritas: `Kritis`, `Tinggi`, `Sedang`, `Rendah`. Pelapor memberi usulan prioritas, teknisi boleh mengubahnya.
- SLA diambil dari tabel `sla_policy` per prioritas. Waktu SLA berhenti saat status `Waiting for Sparepart`.
- **Locking tiket:** teknisi yang menerima tiket mengunci tiket tersebut. Lock dapat dilepas oleh teknisi (untuk dioper) atau dilepas otomatis setelah tidak aktif dalam batas waktu yang diatur di `.env`. Kepala Lab dapat memaksa melepas lock. Setiap perubahan lock dicatat di riwayat.
- Kondisi aset `Rusak Permanen` hanya bisa diset oleh Kepala Lab atau Super Admin. PC dengan kondisi ini tidak bisa dilaporkan sampai kondisinya dikembalikan.
- Setiap perubahan status tiket dicatat di tabel riwayat. Riwayat tidak boleh diubah atau dihapus.
- Tiket yang ditutup dengan resolusi `Tidak Dapat Diperbaiki` wajib mencantumkan alasan.

## 6. Standar Kualitas Kode
- Arsitektur MVC sesuai paper: Controller untuk alur, Model untuk data dan aturan, View (Blade + Livewire) untuk tampilan.
- Validasi input di Form Request atau komponen Livewire, bukan di View.
- Business logic pada Service class, bukan di Controller atau View.
- Kode modular dan rapi, cocok untuk dibaca reviewer portofolio.
- Tidak ada secret atau API key di kode. Semua konfigurasi lewat `.env`.
- Wajib ada `.env.example` dan selalu diperbarui jika ada variabel baru.
- Gunakan migrasi untuk setiap perubahan skema. Jangan mengubah database secara manual.

## 7. Kebijakan Git
- Gunakan format Conventional Commits.
- Jangan commit atau push tanpa izin dari pengguna. Sarankan pesan commit di akhir setiap fase.

## 8. Struktur Folder
Repo root berisi dokumen dan folder aplikasi Laravel di `app-lab/`.

lab-maintenance-system/
├── AGENTS.md
├── README.md
├── docs/            (PRD.md, TASKS.md, screenshots/)
├── prototype/       (HTML/CSS statis, Fase 2)
└── app-lab/         (aplikasi Laravel)
    ├── app/Models/, app/Services/, app/Policies/
    ├── app/Http/Controllers/, app/Http/Middleware/, app/Http/Requests/
    ├── app/Livewire/, app/Notifications/
    ├── database/migrations/, database/seeders/, database/factories/
    ├── resources/views/components/, resources/views/livewire/
    ├── routes/web.php
    └── tests/Feature/, tests/Unit/

- Logika tiket wajib di app/Services/, bukan di controller atau view.
- Jangan membuat folder baru di luar struktur ini tanpa izin.