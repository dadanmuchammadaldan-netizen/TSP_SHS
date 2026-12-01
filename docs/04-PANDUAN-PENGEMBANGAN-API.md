# 04. Panduan Pengembangan & Kontrak API (`/api/tsp_v1`)

Dokumen ini menjadi panduan praktis bagi tim pengembang:
- **Lead & Analis:** Alfadrya Arif Muda
- **Back End & Analis:** Alvia Nur Prasetyo
- **Front End (Flutter):** Dadan Muhammad Aldan
- **QA Tester:** Aditya Syahrial Effendi
- **Dokumentasi:** Rizki

---

## 1. Menjalankan Environment Lokal (Docker)

Pastikan container **`sipadi-mysql`** sedang berjalan terlebih dahulu (agar koneksi *read-only* ke DB `hcm` tersedia).

```bash
# 1. Jalankan stack Docker TSP (dari root proyek E:\Local\tsp_shs)
docker compose up -d --build

# 2. Jalankan migrasi & seeder database tsp (pertama kali)
docker exec -it tsp_app php artisan migrate --seed
```

### Port & Akses Layanan
| Layanan | Container | URL / Port | Keterangan |
|---|---|---|---|
| **Web Admin & API** | `tsp_nginx` | `http://localhost:8089` | Base URL Web Admin & API `/api/tsp_v1/*` |
| **Database TSP** | `tsp_mysql` | `127.0.0.1:3308` | DB: `tsp`, User: `tsp_user`, Pass: `tsp_secret` |
| **Database HCM** | `sipadi-mysql` | `sipadi-mysql:3306` (internal) | *Read-Only* ke DB `hcm` via network `sipadi_sipadi_network` |

---

## 2. Cara Menggunakan Role Mapping Pegawai `hcm` → `tsp`

1. Buka Web Admin Panel di `http://localhost:8089/login`.
2. Login menggunakan akun pegawai `hcm` yang sudah di-seed atau sudah dimapping sebagai `superadmin` (lihat `DatabaseSeeder` untuk akun awal, atau jalankan perintah artisan mapping).
3. Masuk ke menu **Mapping Role Pegawai (HCM)**:
   - Pilih pegawai dari daftar `hcm.users` (ditampilkan nama, username/email, NPP, unit kerja dari `hcm`).
   - Pilih **Role TSP** (`admin_cabang`, `kepala_cabang`, `staff_cabang`, `qc`, `no`, `scm`, `dirkom`, `cash_committee`, `keuangan`, `superadmin`).
   - Pilih **Cabang** (wajib diisi untuk role tingkat cabang; kosongkan untuk role Kantor Pusat).
   - Klik **Simpan**.
4. Pegawai tersebut kini sudah bisa login di **Web Admin** maupun **Aplikasi Flutter** menggunakan username/email dan password akun `hcm`-nya.

---

## 3. Kontrak REST API (`/api/tsp_v1`)

Semua endpoint API mengembalikan format JSON standar:

```json
{
  "success": true,
  "message": "Pesan ringkas",
  "data": {}
}
```

### A. Login Pegawai Internal PT SHS (via DB `hcm`)
- **Endpoint:** `POST /api/tsp_v1/auth/login-internal`
- **Body (JSON):**
  ```json
  {
    "login": "username_atau_email_hcm",
    "password": "password_hcm",
    "device_name": "flutter_android_12"
  }
  ```
- **Respons Sukses (`200`):**
  ```json
  {
    "success": true,
    "message": "Login internal berhasil.",
    "data": {
      "token": "1|xxxxxxxxxxxxxxxxxxxx",
      "user_type": "internal",
      "user": {
        "id": 1,
        "hcm_user_id": 10,
        "name": "Budi Santoso",
        "username": "budi.s",
        "email": "budi@ptshs.co.id",
        "role_tsp": "admin_cabang",
        "branch": {
          "id": 1,
          "code": "SKM",
          "name": "Cabang Sukamandi"
        }
      }
    }
  }
  ```

### B. Login Petani Mitra TSP (via DB `tsp`)
- **Endpoint:** `POST /api/tsp_v1/auth/login-petani`
- **Body (JSON):**
  ```json
  {
    "phone_wa": "081234567890",
    "password": "password_petani",
    "device_name": "flutter_android_12"
  }
  ```

### C. Profil Pengguna Login (`Bearer Token`)
- **Endpoint:** `GET /api/tsp_v1/auth/me`
- **Header:** `Authorization: Bearer <token>`

### D. Logout (`Bearer Token`)
- **Endpoint:** `POST /api/tsp_v1/auth/logout`
- **Header:** `Authorization: Bearer <token>`

### E. Daftar Cabang & Petani
- `GET /api/tsp_v1/branches` *(Daftar cabang aktif)*
- `GET /api/tsp_v1/farmers` *(Daftar petani; otomatis terfilter `branch_id` untuk user cabang)*
- `POST /api/tsp_v1/farmers` *(Admin Cabang mendaftarkan akun petani baru)*

### F. Pengajuan, Verifikasi Berjenjang & Kontrak TSP (Tahap 2A)
- `GET /api/tsp_v1/applications` *(Daftar pengajuan TSP; mendukung filter `?stage_status=...`)*
- `POST /api/tsp_v1/applications` *(Buat pengajuan calon mitra TSP baru)*
- `GET /api/tsp_v1/applications/{id}` *(Detail pengajuan, riwayat tahapan, & flag `can_act`)*
- `POST /api/tsp_v1/applications/{id}/action` *(Verifikasi berjenjang: `action` = `approve` | `revision` | `reject`, `notes`)*
- `GET /api/tsp_v1/contracts` *(Daftar kontrak TSP aktif)*

### G. Monitoring Tanam & Uang Muka / DP (Tahap 2B)
- `GET /api/tsp_v1/monitorings` *(Daftar catatan pengawalan lapangan)*
- `POST /api/tsp_v1/monitorings` *(Simpan catatan pengawalan lapangan format Agrofarm)*
- `GET /api/tsp_v1/dp-requests` *(Daftar pengajuan Uang Muka / DP)*
- `POST /api/tsp_v1/dp-requests` *(Cabang mengajukan DP sesuai kontrak)*
- `POST /api/tsp_v1/dp-requests/{id}/action` *(Persetujuan/transfer DP berjenjang: `action` = `approve` | `reject`)*

### H. Penerimaan CBKS, Uji QC & Pelunasan (Tahap 3)
- `GET /api/tsp_v1/deliveries` & `POST /api/tsp_v1/deliveries` *(Catat penerimaan CBKS, berat bruto/tara/bersih, & terbitkan BASTB)*
- `GET /api/tsp_v1/qc-inspections` & `POST /api/tsp_v1/qc-inspections` *(Input hasil uji QC: kadar air, kemurnian, daya tumbuh, berat diterima, & harga rafaksi)*
- `GET /api/tsp_v1/settlements` & `POST /api/tsp_v1/settlements` *(Hitung otomatis & ajukan pelunasan: `(CBKS Diterima × Harga Rafaksi) - Benih Sumber - DP`)*
- `POST /api/tsp_v1/settlements/{id}/action` *(Persetujuan pelunasan berjenjang & input `performance_rating` 1–5 saat pembayaran selesai)*

### I. Notifikasi Persetujuan
- `GET /api/tsp_v1/notifications` *(Ringkasan jumlah antrean persetujuan `applications`, `dp_requests`, `settlements`, dan `total` sesuai peran & cabang user)*

---

## 4. Panduan Menjalankan Flutter (`mobile/`)

- **Minimum Android:** Android 12 (`minSdk = 31`).
- **Konfigurasi Base URL API:**
  - Android Emulator: `http://10.0.2.2:8089/api/tsp_v1`
  - Device Fisik (1 jaringan Wi-Fi dengan laptop): `http://<IP_LAPTOP>:8089/api/tsp_v1`
  - Dapat diubah melalui file `mobile/lib/core/config/api_config.dart`.
