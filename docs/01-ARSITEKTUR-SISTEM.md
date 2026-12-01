# 01. Arsitektur Sistem — Aplikasi TSP (Trusted Supply Partner) PT SHS

Dokumen ini menjelaskan arsitektur teknis aplikasi **TSP (Trusted Supply Partner)** PT Sang Hyang Seri (Persero) yang terdiri dari **Backend Laravel (REST API + Web Admin Panel)** dan **Frontend Mobile Flutter (Android min. Android 12 / API 31)**.

---

## 1. Gambaran Umum Arsitektur (Docker & Dual Database)

Aplikasi TSP dijalankan dalam **stack Docker terpisah** (`tsp_app`, `tsp_nginx`, `tsp_mysql`) agar terisolasi penuh dari aplikasi lain (`sipadi` dan `agroshop`), namun tetap dapat membaca data pegawai internal PT SHS secara **read-only** dari database `hcm` di container `sipadi-mysql`.

```mermaid
flowchart LR
    subgraph Client["Pengguna Aplikasi"]
        M["Mobile App (Flutter)\nAndroid >= 12"]
        W["Web Browser\nAdmin Panel PT SHS"]
    end

    subgraph TSP_Stack["Docker Stack TSP (Terpisah)"]
        N["tsp_nginx\nPort 8089"]
        A["tsp_app (Laravel 11/12)\nModular MVC + Sanctum"]
        DB_TSP[("tsp_mysql\nPort 3308\nDB: tsp (Read/Write)")]
    end

    subgraph Sipadi_Stack["Docker Stack Sipadi (Eksisting - Tidak Diubah)"]
        DB_HCM[("sipadi-mysql\nPort 3306\nDB: hcm (STRICT READ-ONLY)")]
    end

    M -->|"REST API\n/api/tsp_v1/*"| N
    W -->|"HTTP Web\nAdmin Blade"| N
    N --> A
    A -->|"Koneksi: mysql\nTransaksi, Cabang, Petani, Token"| DB_TSP
    A -.->|"Koneksi: hcm (SELECT only)\nvia sipadi_sipadi_network"| DB_HCM
```

### Prinsip Keamanan Dual Database
1. **Database `tsp` (`tsp_mysql`, koneksi default `mysql`):**
   - Menyimpan seluruh data operasional TSP: `branches`, `users` (*shadow user* + role mapping), `farmers`, `personal_access_tokens` (Sanctum), serta tabel transaksi TSP pada tahap berikutnya.
2. **Database `hcm` (`sipadi-mysql`, koneksi sekunder `hcm`):**
   - **STRICT READ-ONLY.** Aplikasi TSP hanya melakukan `SELECT` pada tabel:
     - `hcm.users` (`id`, `name`, `username`, `email`, `password` bcrypt `$2y$`, `role`, `level_jabatan`, `is_active`)
     - `hcm.personal_data` (`user_id`, `nama_lengkap`, `npp`, `no_hp`, `email_perusahaan`)
     - `hcm.cv_positions` (`user_id`, `unit`, `direktorat`, `divisi`, `sub_divisi`, `nama_jabatan`)
   - Tidak ada migrasi, tidak ada penambahan kolom, dan tidak ada `INSERT/UPDATE/DELETE` ke database `hcm` maupun `sipadi`.

---

## 2. Mekanisme Autentikasi 2 Jalur & Role Mapping

Aplikasi TSP melayani dua jenis pengguna dalam satu sistem API (`/api/tsp_v1/auth/...`):

```mermaid
sequenceDiagram
    actor U as Pegawai / Petani
    participant F as Flutter / Web Admin
    participant L as Laravel API (HcmAuthService)
    participant HCM as DB hcm (sipadi-mysql)
    participant TSP as DB tsp (tsp_mysql)

    alt Jalur 1: Login Pegawai Internal PT SHS
        U->>F: Input username/email + password
        F->>L: POST /api/tsp_v1/auth/login-internal
        L->>HCM: SELECT user WHERE (username/email) AND is_active=1
        HCM-->>L: Data user + hash bcrypt ($2y$)
        L->>L: Hash::check(password, hcm_user.password)
        L->>TSP: Sync shadow user di tabel `users` (hcm_user_id)
        L->>TSP: Cek role_tsp & branch_id + buat Sanctum Token
        L-->>F: 200 OK + Bearer Token + Profil + Role + Cabang
    else Jalur 2: Login Petani Mitra TSP
        U->>F: Input No. WA / Kode Petani + password
        F->>L: POST /api/tsp_v1/auth/login-petani
        L->>TSP: SELECT farmer WHERE phone/farmer_code AND is_active=1
        L->>L: Hash::check(password, farmer.password)
        L->>TSP: Buat Sanctum Token untuk model Farmer
        L-->>F: 200 OK + Bearer Token + Profil Petani + Cabang
    end
```

### Cara Kerja Role Mapping & Hak Akses (`hcm` → `tsp`)
Di `hcm.users`, kolom `role` hanya berisi nilai umum (`user`, `admin`, `superadmin`, `superuser`). Untuk keamanan dan fleksibilitas proses bisnis TSP:
1. **Whitelist Login Internal (Keamanan):** Tidak semua pegawai di DB `hcm` otomatis boleh masuk ke aplikasi TSP. Hanya pegawai yang **sudah didaftarkan/di-mapping di `tsp.users`** dengan `is_active = true` yang diizinkan login. Jika belum didaftarkan oleh Superadmin, login akan ditolak.
2. **Pengikatan Akun (`user_id` / `hcm_user_id`):** Hak akses dan cabang **diikat pada `users.id` (`hcm_user_id`)** — bukan pada NIK/NPP karena tidak semua akun di HCM memiliki NPP terisi.
3. **Langkah Konfigurasi oleh Superadmin:**
   - Buka menu **Mapping Role HCM** (`/users`), cari pegawai dari daftar `hcm.users` (via Select2), lalu tetapkan **`role_tsp`** dan **`branch_id`**.
   - Sistem otomatis mengisi template hak akses default sesuai role di tabel `user_permissions`.
   - Superadmin dapat klik ikon kunci (**Atur Hak Akses**) pada tiap pegawai untuk mencentang/melepas izin spesifik per modul (`view`, `create`, `update`, `delete`, `approve`).
4. **Penegakan Otomatis:** Menu sidebar, tombol aksi, route Web (`tsp.perm`), serta respons API `/api/tsp_v1/auth/login-internal` dan `/me` otomatis mengikuti matriks `user_permissions` milik pegawai tersebut.

---

## 3. Desain Multi-Cabang (Isolasi Data per Cabang)

PT Sang Hyang Seri memiliki banyak cabang (contoh: **Cabang Sukamandi**, **Cabang Jawa Tengah**, **Cabang Papua**, dan cabang lainnya).
- Semua master cabang disimpan di tabel `branches` (`code`, `name`, `region`, `hcm_unit_keyword`, `is_active`).
- Setiap entitas operasional (`farmers`, pengajuan TSP, kontrak, DP, hasil QC, pelunasan) wajib memiliki kolom `branch_id`.
- **Aturan Akses:**
  - **Role Cabang** (`admin_cabang`, `kepala_cabang`, `staff_cabang`, `qc`): hanya dapat melihat, mendaftarkan petani, dan memproses transaksi pada `branch_id` miliknya sendiri.
  - **Role Pusat** (`superadmin`, `no`, `scm`, `dirkom`, `cash_committee`, `keuangan`): dapat mengakses data lintas cabang dan melakukan filter berdasarkan cabang tertentu.

---

## 4. Struktur Backend Laravel Modular MVC

Backend disusun dengan pola **MVC per Modul** (diatur juga di `.agents/rules/laravel-modular-mvc.md`) agar setiap anggota tim mudah mencari file dan melakukan *debugging*:

```text
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/        # WebAuthController, ApiAuthController
│   │   │   ├── Dashboard/   # DashboardController
│   │   │   ├── Branch/      # BranchController, BranchApiController
│   │   │   ├── User/        # UserRoleController
│   │   │   └── Farmer/      # FarmerController, FarmerApiController
│   │   ├── Middleware/      # CheckTspRole, EnsureActiveUser
│   │   └── Requests/        # Validasi per modul (Auth/, Branch/, User/, Farmer/)
│   ├── Models/
│   │   ├── Hcm/             # HcmUser, HcmPersonalData, HcmPosition (read-only)
│   │   ├── User/            # User (shadow user TSP)
│   │   ├── Branch/          # Branch
│   │   └── Farmer/          # Farmer
│   └── Services/
│       └── Auth/            # HcmAuthService
└── resources/views/
    ├── layouts/             # admin.blade.php, auth.blade.php (Tema PT SHS)
    ├── login/               # index.blade.php
    ├── dashboard/           # index.blade.php
    ├── branch/              # index.blade.php, form.blade.php
    ├── user/                # index.blade.php, form.blade.php
    └── farmer/              # index.blade.php, form.blade.php
```
