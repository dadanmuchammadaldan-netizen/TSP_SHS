# 03. Desain Database & ERD — Database `tsp`

Database utama aplikasi berada di container **`tsp_mysql`** dengan nama database **`tsp`**.
Database **`hcm`** di container **`sipadi-mysql`** hanya diakses secara **read-only** untuk autentikasi dan profil pegawai PT SHS.

---

## 1. Entity Relationship Diagram (ERD)

### A. Tahap 1 — Fondasi Auth, Multi-Cabang, Role Mapping & Petani (Diimplementasikan Sekarang)

```mermaid
erDiagram
    branches ||--o{ users : "menugaskan pegawai"
    branches ||--o{ farmers : "memiliki mitra"
    users ||--o{ farmers : "mendaftarkan (created_by)"
    users ||--o{ user_permissions : "memiliki hak akses"

    user_permissions {
        bigint id PK
        bigint user_id FK
        varchar module "dashboard, farmers, applications, contracts, monitorings, dp_requests, deliveries, qc_inspections, settlements, branches, users"
        boolean can_view
        boolean can_create
        boolean can_update
        boolean can_delete
        boolean can_approve
        timestamps created_at_updated_at
    }

    branches {
        bigint id PK
        varchar code UK "Kode cabang, mis: SKM, JTG, PAP"
        varchar name "Nama cabang"
        varchar region "Wilayah/Provinsi"
        varchar hcm_unit_keyword "Kata kunci pencocokan unit HCM"
        varchar address
        varchar phone
        boolean is_active
        timestamps created_at_updated_at
    }

    users {
        bigint id PK
        bigint hcm_user_id UK "Referensi ke hcm.users.id (tanpa FK lintas DB)"
        bigint branch_id FK "NULL jika Kantor Pusat"
        varchar name
        varchar username
        varchar email
        varchar npp "Dari hcm.personal_data"
        varchar hcm_unit "Dari hcm.cv_positions"
        varchar hcm_jabatan "Dari hcm.cv_positions"
        enum role_tsp "superadmin, admin_cabang, kepala_cabang, staff_cabang, no, scm, dirkom, cash_committee, qc, keuangan"
        boolean is_active
        timestamp last_synced_at
        timestamps created_at_updated_at
    }

    farmers {
        bigint id PK
        bigint branch_id FK
        bigint created_by FK "users.id Admin Cabang pendaftar"
        varchar farmer_code UK "Kode unik petani, mis: TSP-SKM-0001"
        varchar full_name
        varchar nik "16 digit e-KTP"
        varchar npwp
        varchar phone_wa UK "Nomor WhatsApp aktif (untuk login)"
        varchar password "Bcrypt hash"
        varchar bank_name
        varchar bank_account_number
        varchar bank_account_name
        text address
        decimal total_land_area_ha "Total luas lahan (ha)"
        enum supplier_category "reguler, tsp_1, tsp_2, tsp_3, tsp_4"
        enum status "active, inactive, blacklisted"
        timestamps created_at_updated_at
    }

    personal_access_tokens {
        bigint id PK
        varchar tokenable_type "User atau Farmer"
        bigint tokenable_id
        varchar name
        varchar token UK
        text abilities
        timestamp last_used_at
        timestamp expires_at
        timestamps created_at_updated_at
    }
```

### B. Roadmap Tahap 2+ — Modul Transaksi TSP (Acuan Pengembangan Berikutnya)

```mermaid
erDiagram
    branches ||--o{ tsp_applications : "mengelola"
    farmers ||--o{ tsp_applications : "mengajukan"
    tsp_applications ||--o{ tsp_contracts : "menghasilkan"
    tsp_contracts ||--o{ field_monitorings : "dikawal"
    tsp_contracts ||--o{ dp_requests : "mengajukan DP"
    tsp_contracts ||--o{ harvest_deliveries : "pengiriman CBKS"
    harvest_deliveries ||--|| qc_inspections : "diuji QC"
    tsp_contracts ||--o{ settlements : "pelunasan"

    tsp_applications {
        bigint id PK
        bigint branch_id FK
        bigint farmer_id FK
        varchar application_no UK
        decimal proposed_area_ha
        enum proposed_tier "tsp_1, tsp_2, tsp_3, tsp_4"
        varchar variety
        date planned_plant_date
        date planned_harvest_date
        enum stage_status "draft, cabang_review, no_review, scm_review, dirkom_disposition, scm_decree, no_branch_decree, approved, rejected"
        timestamps created_at_updated_at
    }

    tsp_contracts {
        bigint id PK
        bigint application_id FK
        bigint branch_id FK
        bigint farmer_id FK
        varchar contract_no UK
        decimal contracted_area_ha
        decimal agreed_price_per_kg
        decimal max_dp_amount
        decimal seed_debt_amount
        enum status "active, completed, defaulted"
        timestamps created_at_updated_at
    }

    field_monitorings {
        bigint id PK
        bigint contract_id FK
        bigint inspector_user_id FK
        date activity_date
        varchar crop_condition
        decimal estimated_yield_ton
        decimal latitude
        decimal longitude
        varchar photo_path
        text findings_and_followup
        timestamps created_at_updated_at
    }

    dp_requests {
        bigint id PK
        bigint contract_id FK
        decimal requested_amount
        decimal approved_amount
        enum approval_status "pending_no, pending_cash_committee, approved, transferred_to_branch, paid_to_farmer, rejected"
        date disbursed_at
        timestamps created_at_updated_at
    }

    harvest_deliveries {
        bigint id PK
        bigint contract_id FK
        varchar bastb_no UK
        decimal gross_weight_kg
        decimal tare_weight_kg
        decimal net_weight_kg
        timestamps created_at_updated_at
    }

    qc_inspections {
        bigint id PK
        bigint delivery_id FK
        decimal moisture_pct
        decimal purity_pct
        decimal germination_pct
        decimal rafaksi_price_per_kg
        decimal accepted_weight_kg
        enum qc_result "passed, rafaksi, rejected"
        timestamps created_at_updated_at
    }

    settlements {
        bigint id PK
        bigint contract_id FK
        decimal gross_cbks_value
        decimal seed_debt_deduction
        decimal dp_deduction
        decimal net_settlement_amount
        enum status "pending_no, pending_cash_committee, paid"
        timestamps created_at_updated_at
    }
```

---

## 2. Daftar Role TSP (`users.role_tsp`)

| Kode Role | Lingkup | Peran dalam Proses Bisnis TSP |
|---|---|---|
| `superadmin` | Pusat | Mengelola master cabang, mapping role pegawai `hcm`, dan konfigurasi sistem |
| `admin_cabang` | Cabang (`branch_id`) | Mendaftarkan akun petani cabang, input/verifikasi berkas pengajuan TSP & DP |
| `kepala_cabang` | Cabang (`branch_id`) | Menandatangani Form Ceklist Cabang & persetujuan tingkat cabang |
| `staff_cabang` | Cabang (`branch_id`) | Pengawalan lapangan, monitoring tanaman, input foto *geo-tagging* |
| `qc` | Cabang (`branch_id`) | Penimbangan bruto/tara/bersih, uji kualitas benih & penetapan rafaksi |
| `no` | Pusat (Divisi NO) | Verifikasi usulan cabang, menerbitkan SK ke cabang, verifikasi DP & pelunasan |
| `scm` | Pusat (Divisi SCM) | Verifikasi usulan NO, menyusun memo ke Dirkom, menerbitkan SK Penetapan TSP |
| `dirkom` | Pusat (Direksi) | Memberikan disposisi penetapan mitra TSP |
| `cash_committee` | Pusat | Memberikan persetujuan pencairan Uang Muka (DP) & Pelunasan |
| `keuangan` | Pusat / Cabang | Verifikasi dokumen pembayaran, transfer dana, dan rekonsiliasi |
