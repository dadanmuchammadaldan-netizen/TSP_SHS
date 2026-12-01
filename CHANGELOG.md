# Changelog

## 1.7.29 — 2026-12-02 — Urutan Tombol Setujui & Tolak di Detail Pelunasan
- **UI Detail Pelunasan (`settlement/show.blade.php`):** Menukar urutan tombol menjadi `Setujui / Selesaikan Pembayaran` di depan dan `Tolak` di belakang (rata kanan).

## 1.7.28 — 2026-12-02 — Card Terpisah Riwayat & Titik Indikator Laju Progres
- **UI Detail Pelunasan (`settlement/show.blade.php`):** Memisahkan **Riwayat & Progres Pelunasan** menjadi card tersendiri di bawah card utama dengan header netral (`#f1f5f9`), serta menambahkan titik indikator laju berwarna Gold/Oranye PT SHS (`#F59E0B`) di ujung progress bar.

## 1.7.27 — 2026-12-02 — AdminLTE 3 Timeline & Progress Bar 4 Tahap di Detail Pelunasan
- **UI Detail Pelunasan (`settlement/show.blade.php`):** Mengganti daftar riwayat polos menjadi **Progress Bar 4 Tahap** (`1. Pengajuan` → `2. Verifikasi Divisi NO` → `3. Siap Bayar` → `4. Lunas / Dibayar`) dan komponen **AdminLTE 3 Timeline (`.timeline`)** dengan ikon berwarna serta kartu `.timeline-item`.

## 1.7.26 — 2026-12-02 — Perbaikan Posisi Tombol & Bahasa Riwayat Pelunasan
- **UI Detail Pelunasan (`settlement/show.blade.php`):** Menggeser tombol `Tolak` dan `Setujui / Selesaikan Pembayaran` ke pojok kanan bawah form (`justify-content-end`), serta mengubah kode teknis pada Riwayat Pelunasan menjadi label bahasa Indonesia yang ramah dibaca (aksi, peran, dan status).

## 1.7.25 — 2026-12-02 — Penyederhanaan Detail Pelunasan Menjadi 1 Card Utama
- **UI Detail Pelunasan (`settlement/show.blade.php`):** Menggabungkan 5 card terpisah menjadi 1 card pembungkus utama dengan 1 header identitas Navy–Hijau di atas dan section abu-abu netral (`#f1f5f9` / `#f8fafc`) di dalamnya agar tampilan lebih rapi, tenang, dan tidak ramai.

## 1.7.24 — 2026-12-02 — Blok Abu-Abu Nomor Rekening di Detail Pelunasan
- **UI Detail Pelunasan (`settlement/show.blade.php`):** Mengubah tampilan nomor rekening tujuan transfer menjadi blok abu-abu (`background-color: #e2e8f0; color: #1e293b; border: 1px solid #cbd5e1;`) agar lebih menonjol saat verifikasi.

## 1.7.23 — 2026-12-02 — Perbaikan Tampilan Nomor Rekening di Detail Pelunasan
- **UI Detail Pelunasan (`settlement/show.blade.php`):** Menghapus class `small` dan tag `<code>` pada baris Rekening Tujuan Transfer Petani, lalu menggantinya dengan teks normal dan kotak nomor rekening tegas (`font-weight-bold text-dark bg-white border rounded`) agar mudah dibaca saat verifikasi transfer.

## 1.7.22 — 2026-12-02 — Layout 1 Kolom Penuh di Detail Pelunasan
- **UI Detail Pelunasan (`settlement/show.blade.php`):** Mengubah layout 2 kolom (`col-lg-7` + `col-lg-5`) menjadi 1 kolom penuh (`col-12`) agar tidak ada ruang kosong di sisi kanan dan tabel rincian lebih lega dibaca.

## 1.7.21 — 2026-12-02 — Detail Pelunasan Lengkap (Rekening Petani, Rincian BASTB/QC, & DP)
- **Model & Controller (`TspContract.php`, `SettlementController::show`):** Menambahkan relasi `deliveries()` dan `dpRequests()` pada kontrak serta eager-loading untuk rincian pelunasan.
- **UI Detail Pelunasan (`settlement/show.blade.php`):** Menampilkan rekening tujuan transfer petani, tabel rincian lot BASTB & hasil QC/rafaksi, tabel potongan DP, kartu evaluasi kinerja (jika lunas), serta empty-state riwayat.

## 1.7.20 — 2026-12-02 — Garis Pembatas Antar Grup Menu Sidebar
- **UI Sidebar (`layouts/admin.blade.php`):** Menambahkan garis pembatas horizontal (`border-top`) di atas setiap `.nav-header` (selain `UTAMA`) agar pemisahan antar grup menu lebih tegas.

## 1.7.19 — 2026-12-02 — Pengelompokan Menu Sidebar Sesuai Alur Bisnis TSP (Tahap 1–3)
- **Sidebar (`layouts/admin.blade.php`):** Memecah grup `OPERASIONAL TSP` menjadi 3 grup berurutan sesuai alur bisnis: **1. KEMITRAAN & PENGAJUAN**, **2. PENGAWALAN & UANG MUKA**, dan **3. PANEN, QC & PELUNASAN** (otomatis tersembunyi jika user tidak memiliki akses ke item di dalamnya).

## 1.7.18 — 2026-12-02 — Menu Dropdown Uang Muka (DP) & Pelunasan di Sidebar
- **Sidebar & Header (`layouts/admin.blade.php`, `dp_request/index.blade.php`, `settlement/index.blade.php`):** Mengubah menu **Uang Muka (DP)** dan **Pelunasan** menjadi dropdown Treeview AdminLTE 3 (*Menunggu Persetujuan* + badge & *Daftar*), serta menghapus tab ganda di header card.

## 1.7.17 — 2026-12-02 — Perbesar & Center Logo Sidebar
- **UI Sidebar (`layouts/admin.blade.php`):** Memperbesar ukuran `tsp_sidebar.png` (`max-height: 68px`, `width: 92%`) dan memastikan posisi gambar tepat di tengah (`display: flex !important`, `margin: 0 auto`).

## 1.7.16 — 2026-12-02 — Perbesar Logo Sidebar & Latar Putih Kontras
- **UI Sidebar (`layouts/admin.blade.php`):** Mengubah background `.brand-link` menjadi putih (`#ffffff`) dengan garis bawah emas agar warna biru-hijau pada `tsp_sidebar.png` tampil kontras, dan memperbesar ukuran logo (`max-height: 54px`, `width: 100%`).

## 1.7.15 — 2026-12-02 — Logo Gambar Sidebar (`tsp_sidebar.png`) Tanpa Teks
- **UI Sidebar (`layouts/admin.blade.php`):** Mengganti logo + teks `TSP PT SHS` di bagian atas sidebar dengan gambar tunggal `images/logo/tsp_sidebar.png`.

## 1.7.14 — 2026-12-02 — Hapus Jam pada Tanggal Riwayat Cetak Formulir
- **UI Cetak (`application/print.blade.php`):** Mengubah format tanggal di bagian *C. Riwayat Verifikasi & Disposisi* dari `d/m/Y H:i` menjadi `d/m/Y` (tanpa jam).

## 1.7.13 — 2026-12-02 — Font Segoe UI Khusus Halaman Cetak Formulir
- **UI Cetak (`application/print.blade.php`):** Menggunakan font `Segoe UI` untuk dokumen cetak A4 agar lebih formal, sementara tampilan Web Admin & Login tetap menggunakan **Poppins**.

## 1.7.12 — 2026-12-02 — Pemasangan Font Poppins Lokal (Tanpa CDN)
- **Aset Font (`public/vendor/fonts/poppins/`):** Mengunduh font **Poppins** (400, 500, 600, 700 `.woff2`) secara lokal beserta `poppins.css`, dan menerapkannya ke `layouts/admin.blade.php`, `login/index.blade.php`, dan `application/print.blade.php`.

## 1.7.11 — 2026-12-02 — Hapus Nomor Urut Tahap & Ubah Judul Kolom Menjadi Status
- **Model & View (`TspApplication.php`, `application/index.blade.php`):** Menghilangkan prefix angka (`2.`–`8.`) pada label `STAGES` dan mengubah judul kolom `Tahap Saat Ini` menjadi `Status`.

## 1.7.10 — 2026-12-02 — Hapus Tab Ganda di Header Tabel Pengajuan TSP
- **UI (`application/index.blade.php`):** Menghapus tombol tab ganda *Menunggu Persetujuan Saya / Status Pengajuan* di header card karena navigasi sudah tersedia rapi di submenu sidebar, diganti dengan judul card dinamis.

## 1.7.9 — 2026-12-02 — Penyesuaian Istilah Menu: Status Pengajuan
- **UI (`layouts/admin.blade.php`, `application/index.blade.php`):** Mengubah label menu & tab **Semua Pengajuan** menjadi **Status Pengajuan** agar lebih sesuai dengan fungsi pemantauan tahapan pengajuan TSP.

## 1.7.8 — 2026-12-02 — Menu Dropdown Master Data di Sidebar
- **Sidebar (`layouts/admin.blade.php`):** Mengelompokkan **Master Cabang** dan **Mapping Role HCM** ke dalam dropdown **Master Data** di bawah header `ADMINISTRASI` agar sidebar lebih ringkas.

## 1.7.7 — 2026-12-02 — Menu Dropdown Pengaturan Sistem → Notifikasi & Suara
- **Sidebar (`layouts/admin.blade.php`):** Mengubah menu **Pengaturan Sistem** menjadi dropdown Treeview AdminLTE 3 dengan submenu **Notifikasi & Suara** (`/settings`).

## 1.7.6 — 2026-12-02 — Cetak Formulir Pengajuan TSP Resmi (A4 + Kop Danantara & PT SHS)
- **Controller & Route (`ApplicationController::print`, `GET /applications/{application}/print`):** Menambahkan endpoint cetak formulir pengajuan dengan proteksi `tsp.perm:applications,view` dan isolasi `branch_id`.
- **View Cetak (`application/print.blade.php`, `application/show.blade.php`):** Halaman cetak A4 dengan kop resmi (`logo_danantara.png` kiri, `logo_shs_official.png` kanan), rincian data petani & teknis, riwayat verifikasi, serta 3 kolom tanda tangan, lengkap dengan tombol **Cetak Formulir Pengajuan** di halaman detail.

## 1.7.5 — 2026-12-02 — Kartu Kriteria TSP Bergaya ID Card + Highlight Otomatis
- **UI Form Pengajuan (`application/create.blade.php`):** Mengubah 4 box kriteria TSP 1–4 menjadi tampilan bergaya *ID Card / Membership Tier* (Silver, Gold, Platinum, Diamond) yang otomatis ter-*highlight* dengan garis emas sesuai angka luas tanam yang diketik.

## 1.7.4 — 2026-12-02 — Posisi Bawah & Styling 4 Info-Box Kriteria TSP
- **UI Form Pengajuan (`application/create.blade.php`):** Memindahkan panduan kriteria TSP 1–4 ke bagian bawah dalam card form dengan tampilan 4 `info-box` rapi, serta menempatkan badge *live preview* kategori di header card.

## 1.7.3 — 2026-12-02 — Callout Kriteria TSP & Live Preview Kategori di Form Pengajuan
- **UI Form Pengajuan (`application/create.blade.php`):** Menambahkan kotak informasi kriteria TSP 1–4 (luas, plafon DP/ha, syarat minimal 4 MT & serah 100%) beserta badge *live preview* kategori otomatis di bagian atas dalam card form.

## 1.7.2 — 2026-12-02 — Background Judul Card Nuansa PT SHS
- **UI Global (`layouts/admin.blade.php`):** Menambahkan styling global `.content .card > .card-header` dengan gradasi biru navy–hijau agraris PT SHS (`#062750 → #0A3D7A → #2E8B57`), garis aksen emas, serta teks putih & ikon emas agar konsisten di seluruh halaman.

## 1.7.1 — 2026-12-02 — Menu Dropdown Pengajuan TSP, Form Khusus, & Filter Menunggu Persetujuan
- **Sidebar Treeview (`layouts/admin.blade.php`):** Mengubah menu **Pengajuan TSP** menjadi dropdown dengan 3 submenu: **Buat Pengajuan Baru** (`/applications/create`), **Menunggu Persetujuan** (`/applications?pending=1` + badge count), dan **Semua Pengajuan** (`/applications`), serta mengarahkan link dropdown lonceng navbar langsung ke `?pending=1`.
- **Form Khusus (`application/create.blade.php`, `ApplicationController::create`):** Memindahkan formulir pengajuan calon mitra TSP dari modal ke halaman form khusus yang lebih lega.
- **Tab Filter Antrean (`ApplicationController`, `DpRequestController`, `SettlementController`, `ApprovalNotificationService`):** Menambahkan filter cepat **Menunggu Persetujuan Saya | Semua** (`?pending=1`) pada Pengajuan TSP, Uang Muka (DP), dan Pelunasan.

## 1.7.0 — 2026-12-02 — Notifikasi Persetujuan (Sidebar Badge, Bell Navbar, Suara) & Menu Pengaturan Superadmin
- **Database & Konfigurasi (`app_settings`, `AppSetting.php`):** Menambahkan tabel `app_settings` untuk menyimpan pengaturan aplikasi & notifikasi (`app_title`, `notification_sound_enabled`, `notification_sound_type`, `notification_poll_seconds`).
- **Notifikasi Persetujuan (`ApprovalNotificationService.php`, `NotificationController.php`, `NotificationApiController.php`):**
  - Menghitung otomatis jumlah antrean persetujuan (`applications`, `dp_requests`, `settlements`, `total`) sesuai `role_tsp`, isolasi `branch_id`, dan hak akses user.
  - Menampilkan badge angka di sidebar, ikon lonceng (*bell*) + dropdown di navbar, polling otomatis, serta **suara notifikasi lokal via Web Audio API** (`chime` / `bell` / `soft_ping`) tanpa file eksternal.
  - Menambahkan endpoint `GET /api/tsp_v1/notifications` untuk Flutter.
- **Menu Pengaturan Sistem (`SettingController.php`, `setting/index.blade.php`):** Halaman khusus `superadmin` di `/settings` dilengkapi tombol **Tes Suara Notifikasi**.

## 1.6.5 — 2026-12-02 — Pemasangan Logo & Ikon Aplikasi (`app-icons.zip`)
- **Web Admin Laravel (`backend/public/images/icons/`):** Mengekstrak ikon web dari `app-icons.zip` dan memasang favicon serta logo brand di sidebar `admin.blade.php` dan header `login/index.blade.php`.
- **Mobile Flutter (`mobile/`):** Menyalin seluruh `mipmap-*` (`ic_launcher.png`, `ic_launcher_round.png`) ke `mobile/android/app/src/main/res/`, mendaftarkan `assets/images/logo.png` di `pubspec.yaml`, dan menampilkannya di `login_screen.dart`.

## 1.6.4 — 2026-12-02 — Foto Profil Dinamis dari HCM via `.env` dengan Fallback Inisial
- **Database & Sync (`2026_12_02_020000_add_photo_to_users_table.php`, `HcmAuthService.php`):** Menambahkan kolom `photo` di `tsp.users` dan menyinkronkannya otomatis dari `hcm.personal_data.photo`.
- **Konfigurasi Dinamis (`config/services.php`, `.env`, `User::photoUrl()`):** Menambahkan `HCM_PHOTO_BASE_URL=` agar di server production cukup mengisi URL storage `sipadi` di `.env` tanpa mengubah kode.
- **Auto-Fallback (`layouts/admin.blade.php`):** Jika `HCM_PHOTO_BASE_URL` kosong atau gambar gagal dimuat (`onerror`), otomatis menampilkan avatar inisial tanpa error/broken image.

## 1.6.3 — 2026-12-02 — Navbar User Menu Dropdown Khas AdminLTE 3
- **UI Navbar (`layouts/admin.blade.php`):** Menambahkan tombol Fullscreen dan komponen `user-menu` dropdown khas AdminLTE 3 dengan avatar inisial lokal (tanpa URL luar), kartu profil gradasi biru-hijau PT SHS (Nama, Role TSP, Cabang, NPP), serta tombol Keluar di dalam dropdown.

## 1.6.2 — 2026-12-02 — Tampilkan 5 Data Awal di Select2 AJAX Pegawai HCM
- **Perbaikan UX (`UserRoleController::searchHcm`, `user/index.blade.php`):** Mengubah `minimumInputLength` dari `2` menjadi `0` dan mengembalikan 5 pegawai pertama saat kata kunci kosong agar dropdown tidak terlihat kosong saat pertama dibuka, sambil tetap menjaga HTML *Page Source* bebas dari dump data pegawai.

## 1.6.1 — 2026-12-02 — Aset Lokal Tanpa CDN & Tutup Kebocoran Page Source
- **Hapus Semua CDN (`public/vendor/`, `layouts/admin.blade.php`, `login/index.blade.php`):**
  - Mengunduh seluruh aset lokal AdminLTE 3.2, Bootstrap 4.6, jQuery 3.7, FontAwesome 5.15 (+ webfonts), Select2 4.0.13 (+ bootstrap4 theme), dan DataTables 1.13.8 ke `backend/public/vendor/`.
  - Menghapus `fonts.googleapis.com` dan mengganti seluruh link CDN menjadi `asset('vendor/...')`.
- **Tutup Kebocoran Data Pegawai HCM (`UserRoleController::searchHcm`, `user/index.blade.php`):**
  - Menghapus dump 373 `<option>` pegawai HCM dari HTML *Page Source*; diganti dengan **Select2 AJAX** (`GET /users/search-hcm?q=...`, `minimumInputLength: 2`, maks. 15 hasil, dilindungi `auth` + `tsp.perm:users,create`).
- **Tutup Kebocoran NIK/NPWP Petani (`FarmerController::showJson`, `farmer/index.blade.php`):**
  - Mengganti loop modal Edit per baris menjadi 1 modal Edit dinamis yang mengambil detail petani via AJAX (`GET /farmers/{farmer}/json`) saat tombol Edit diklik, sehingga NIK & NPWP tidak tercetak di HTML awal.

## 1.6.0 — 2026-12-02 — Keamanan Whitelist Login HCM & Matriks Hak Akses (Checkbox RBAC)
- **Keamanan Login (`HcmAuthService.php`):** Menutup celah *auto-register* seluruh pegawai HCM; sekarang hanya pegawai yang sudah didaftarkan di tabel `tsp.users` (`is_active = true`) yang diizinkan login ke Web Admin maupun API Flutter.
- **Matriks Hak Akses (`user_permissions`):**
  - Migrasi `2026_12_02_010000_create_user_permissions_table.php`, model `UserPermission.php`, dan `PermissionService.php` (11 modul + template default per `role_tsp`).
  - Middleware `CheckTspPermission` (`tsp.perm`) diterapkan di seluruh route `routes/web.php` dan visibilitas menu sidebar di `layouts/admin.blade.php`.
  - Halaman Matriks Checkbox `user/permissions.blade.php` (Centang Semua, Kosongkan Semua, Reset ke Default Role, Simpan) + tombol ikon kunci di `user/index.blade.php`.
  - API `login-internal` & `me` menyertakan objek `permissions` milik user.
- **Dokumentasi:** Memperbarui `docs/01-ARSITEKTUR-SISTEM.md` dan `docs/03-DESAIN-DATABASE-ERD.md`.

## 1.5.1 — 2026-12-02 — Perbaikan Bug Modal Edit di Dalam Tabel (AdminLTE 3)
- **Masalah:** Modal Edit (`#editBranch`, `#editUser`, `#editFarmer`) berada di dalam tag `<tbody>`, sehingga terpotong/tertutup *backdrop* dan tampil transparan saat dibuka.
- **Perbaikan:** Memindahkan seluruh blok `@foreach` modal Edit keluar dari `<table>` & `.card` di `branch/index.blade.php`, `user/index.blade.php`, dan `farmer/index.blade.php` dengan `bg-white`.

## 1.5.0 — 2026-12-02 — Redesign Admin Panel ke AdminLTE 3.2 (Nuansa PT SHS + Select2 + DataTables)
- **Layout & Tema (`layouts/admin.blade.php`, `login/index.blade.php`, `dashboard/index.blade.php`):**
  - Migrasi dari Bootstrap 5 polos ke **AdminLTE 3.2** dengan sidebar **biru navy gradasi hijau agraris ke bawah** (`#062750 → #0A3D7A → #2E8B57`) dan aksen emas PT SHS (`#F59E0B`).
  - Memasang **Select2** (`select2-bootstrap4-theme`) untuk dropdown *searchable* pada pilihan Pegawai HCM, Petani, dan Kontrak.
  - Memasang **DataTables** (`1.13.8`) di seluruh tabel modul agar mendukung pencarian cepat, sorting, dan pagination.
- **Layout Full-Width + Modal Pop-up:** Mengubah semua halaman modul (`branch`, `user`, `farmer`, `application`, `contract`, `monitoring`, `dp_request`, `delivery`, `qc_inspection`, `settlement`) menjadi tabel lebar penuh dengan tombol tambah via Modal agar tidak sempit.
- **Mapping Role HCM (`UserRoleController.php`):** Menghapus `limit(200)` agar seluruh pegawai aktif DB `hcm` dapat dicari langsung di Select2.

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
