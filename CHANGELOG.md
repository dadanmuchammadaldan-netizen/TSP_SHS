# Changelog

## 1.4.0 — 2026-12-01 — Tahap 3: Penerimaan CBKS, Uji QC & Rafaksi, Pelunasan & Evaluasi
- **Database (`tsp`):** Menambahkan migrasi `harvest_deliveries`, `qc_inspections`, `settlements`, dan `settlement_logs`.
- **Backend Laravel Modular MVC (`Delivery/`, `QcInspection/`, `Settlement/`):**
  - `SettlementService`: Menghitung otomatis nilai pelunasan `(CBKS Diterima × Harga Rafaksi) - Harga Benih Sumber - Total DP`, alur persetujuan (Cabang → NO → Cash Committee → Paid), serta evaluasi kinerja mitra (rating 1–5).
  - Controller Web & API (`DeliveryController`, `DeliveryApiController`, `QcInspectionController`, `QcInspectionApiController`, `SettlementController`, `SettlementApiController`).
  - Web Admin Panel: Menu & halaman `Penerimaan CBKS` (`delivery/index.blade.php`), `Uji QC & Rafaksi` (`qc_inspection/index.blade.php`), dan `Pelunasan` (`settlement/index.blade.php`, `settlement/show.blade.php`).
  - REST API baru di `/api/tsp_v1/deliveries`, `/api/tsp_v1/qc-inspections`, dan `/api/tsp_v1/settlements*`.
- **Mobile Flutter (`mobile/`):** Menambahkan `DeliveriesScreen`, `SettlementsScreen`, dan kartu navigasi di `DashboardScreen`.
- **Dokumentasi:** Memperbarui `docs/04-PANDUAN-PENGEMBANGAN-API.md` untuk endpoint Tahap 3.

## 1.3.0 — 2026-12-01 — Tahap 2B: Monitoring Tanam & Pengajuan Uang Muka (DP)
- **Database (`tsp`):** Menambahkan migrasi `field_monitorings`, `dp_requests`, dan `dp_request_logs`.
- **Backend Laravel Modular MVC (`Monitoring/` & `DpRequest/`):**
  - `DpWorkflowService`: Validasi plafon maksimal DP kontrak & alur persetujuan berjenjang (Cabang → NO → Cash Committee → Transfer NO ke Cabang → Bayar ke Petani).
  - Controller Web & API (`MonitoringController`, `MonitoringApiController`, `DpRequestController`, `DpRequestApiController`) dengan isolasi `branch_id`.
  - Web Admin Panel: Menu & halaman `Monitoring Tanam` (`monitoring/index.blade.php`) dan `Uang Muka (DP)` (`dp_request/index.blade.php`, `dp_request/show.blade.php`).
  - REST API baru di `/api/tsp_v1/monitorings` dan `/api/tsp_v1/dp-requests*`.
- **Mobile Flutter (`mobile/`):** Menambahkan `MonitoringsScreen`, `DpRequestsScreen`, dan kartu navigasi di `DashboardScreen`.
- **Dokumentasi:** Memperbarui `docs/04-PANDUAN-PENGEMBANGAN-API.md` untuk endpoint Tahap 2B.

## 1.2.0 — 2026-12-01 — Tahap 2A: Pengajuan, Verifikasi Berjenjang (8 Tahap) & Kontrak TSP
- **Database (`tsp`):** Menambahkan migrasi `tsp_applications`, `tsp_application_logs`, dan `tsp_contracts`.
- **Backend Laravel Modular MVC (`Application/` & `Contract/`):**
  - `TspWorkflowService`: State machine 8 tahapan (Cabang → NO → SCM → Dirkom → SK SCM → SK NO → Kontrak), audit trail, dan perhitungan plafon maksimal DP sesuai kategori `tsp_1..4`.
  - Controller Web & API (`ApplicationController`, `ApplicationApiController`, `ContractController`, `ContractApiController`) dengan isolasi `branch_id`.
  - Web Admin Panel: Halaman daftar & detail pengajuan TSP (`application/index.blade.php`, `application/show.blade.php`), tombol aksi verifikasi sesuai role, form penerbitan kontrak, serta daftar kontrak (`contract/index.blade.php`).
  - REST API baru di `/api/tsp_v1/applications*` dan `/api/tsp_v1/contracts`.
- **Mobile Flutter (`mobile/`):** Menambahkan `ApplicationsScreen`, `ContractsScreen`, dan navigasi cepat dari `DashboardScreen`.
- **Dokumentasi:** Memperbarui `docs/04-PANDUAN-PENGEMBANGAN-API.md` untuk kontrak endpoint Tahap 2A.

## 1.1.2 — 2026-12-01 — Lengkapi CRUD Penuh (Edit & Hapus) untuk Cabang, Mapping Role, dan Petani
- **Master Cabang (`BranchController` & `branch/index.blade.php`):**
  - Menambahkan route & aksi `DELETE /branches/{branch}` (dengan pengaman tidak bisa hapus jika masih ada pegawai/petani) serta modal **Edit** dan tombol **Hapus** di tabel.
- **Mapping Role HCM (`UserRoleController` & `user/index.blade.php`):**
  - Menambahkan route & aksi `PUT /users/{user}` dan `DELETE /users/{user}` (hanya menghapus *shadow user* di DB `tsp`, DB `hcm` tetap aman; disertai pengaman tidak bisa hapus/nonaktifkan akun sendiri yang sedang login) serta modal **Edit** dan tombol **Hapus** di tabel.
- **Petani Mitra TSP (`FarmerController` & `farmer/index.blade.php`):**
  - Menambahkan route & aksi `PUT /farmers/{farmer}` (termasuk edit kategori, status `active`/`inactive`/`blacklisted`, dan reset password opsional) dan `DELETE /farmers/{farmer}` dengan isolasi `branch_id`, serta modal **Edit** dan tombol **Hapus** di tabel.

## 1.1.1 — 2026-12-01 — Optimasi Performa Docker & PHP OPcache
- **Masalah:** Akses halaman web (`GET /login`) lambat (`19.864 ms`) karena `backend/vendor/` dibaca melalui *bind mount* Windows ↔ Docker Linux dan OPcache belum di-tuning.
- **Perbaikan:**
  - Menambahkan named volume Linux `tsp_vendor:/var/www/html/vendor` di `docker-compose.yml` untuk container `tsp_app` dan `tsp_nginx`.
  - Menambahkan konfigurasi `docker/php/opcache.ini` (`opcache.enable=1`, `memory_consumption=256`, `max_accelerated_files=20000`, `revalidate_freq=2`) dan menyalinnya di `docker/php/Dockerfile`.
  - Menjalankan ulang `composer install --optimize-autoloader` ke dalam volume `tsp_vendor`.
- **Hasil Validasi:** Waktu respon `GET /login` turun dari `19.864 ms` menjadi `2.129 ms` (cold) dan `560 ms` (warm OPcache).

## 1.1.0 — 2026-12-01 — Fondasi Tahap 1 Aplikasi TSP PT Sang Hyang Seri
- **Infrastruktur Docker:** Stack terpisah (`tsp_app`, `tsp_nginx` port `8089`, `tsp_mysql` port `3308` DB `tsp`) terhubung ke `sipadi_sipadi_network` (*read-only* ke DB `hcm` di `sipadi-mysql`).
- **Backend Laravel Modular MVC (`backend/`):**
  - Konfigurasi Dual DB (`mysql` → `tsp`, `hcm` → *strict read-only*).
  - Migrasi & Seeder awal (`branches`, `users`, `farmers`, `personal_access_tokens`).
  - Modul `Auth`, `Dashboard`, `Branch`, `User`, `Farmer` + endpoint REST API prefix `/api/tsp_v1/`.
  - Web Admin Panel bernuansa PT Sang Hyang Seri (biru navy, hijau agraris, emas).
- **Mobile Flutter (`mobile/`):** Scaffold Android min. SDK 31 (Android 12), tema PT SHS, API client `/api/tsp_v1/`, halaman Login & Dashboard.
- **Dokumentasi (`docs/`):** `01-ARSITEKTUR-SISTEM.md`, `02-ALUR-BISNIS-TSP.md`, `03-DESAIN-DATABASE-ERD.md`, `04-PANDUAN-PENGEMBANGAN-API.md` lengkap dengan diagram Mermaid.

## 1.0.0 — Initial toolkit draft
- Universal master instruction
- Discussion-first and explicit approval gate
- Token-efficient focused project analysis
- Modular coordinator, analyst, developer, debugger, reviewer, tester agents
- Skills for discussion, project analysis, planning, implementation, debugging, validation, and checkpoints

## 1.0.1 — Gentelella Slim Skill
- Added `gentelella-slim` skill for version-aware official docs/source audit and component selection.
- Added local-only asset/dependency rules, demo exclusion list, integration proposal format, approval gate, and focused validation guidance.

## 1.0.2 — Laravel-only Gentelella scope
- Explicitly restricted `gentelella-slim` to Laravel Web/Blade interfaces, including Admin, Super Admin, and Seller panels.
- Explicitly excluded Flutter Android/iOS UI and Flutter widgets from Gentelella usage.
- Updated README scope notes.
