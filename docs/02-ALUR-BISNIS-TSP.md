# 02. Alur Bisnis & Juknis Program TSP (Trusted Supply Partner)

Dokumen ini merangkum seluruh proses bisnis **Program Trusted Supply Partner (TSP)** PT Sang Hyang Seri berdasarkan dokumen presentasi & juknis cabang, lengkap dengan diagram alur untuk acuan pengembangan aplikasi.

---

## 1. Tujuan & Kategori Mitra TSP

Program TSP bertujuan menjamin kepastian pasokan bahan baku calon benih (**GKP / CBKS**) yang memenuhi standar mutu PT SHS melalui kemitraan jangka panjang dengan petani perorangan.

### Perbandingan Reguler vs TSP & Skema Uang Muka (DP)
| Kategori | Luas Areal | Syarat Khusus | Skema Uang Muka (DP) | Waktu Pencairan DP |
|---|---|---|---|---|
| **Penangkar Reguler** | Min. 1 ha | KTP/NPWP, belum wajib histori | **Tidak ada DP** | - |
| **TSP 1 (Silver)** | 10 – 20 ha | Min. 4 MT berturut-turut, serah 100%, SPTJM | **Rp 5 juta / ha** | 1 – 7 hari sebelum panen |
| **TSP 2 (Gold)** | 20 – 30 ha | Min. 4 MT berturut-turut, serah 100%, SPTJM | **Rp 7,5 juta / ha** | 1 – 7 hari sebelum panen |
| **TSP 3 (Platinum)** | 30 – 50 ha | Min. 4 MT berturut-turut, serah 100%, SPTJM | **Rp 10 juta / ha** | 1 – 7 hari sebelum panen |
| **TSP 4 (Diamond)** | > 50 ha | Min. 4 MT berturut-turut, serah 100%, SPTJM | **Rp 20 juta / ha** atau maks. 50% (kebijakan manajemen) | 1 – 7 hari sebelum panen |

---

## 2. Alur Tahap 1 — Pengajuan, Verifikasi & Penetapan Mitra TSP (8 Langkah)

```mermaid
flowchart TD
    A["1. Pengajuan Calon Mitra TSP\n(Petani / Input Admin Cabang)\nForm TSP, KTP, NPWP, Rekening, Data Lahan, No WA"] --> B["2. Verifikasi Awal Cabang\nCek berkas, evaluasi ERP/QC, cek lahan & foto geo-tagging,\nttd Form Ceklist Kepala Cabang, SPTJM"]
    B --> C{"Dokumen & Kriteria\nMemenuhi di Cabang?"}
    C -- Tidak --> C1["Pengembalian / Pembinaan\n(Ajukan ulang setelah lengkap)"]
    C -- Ya --> D["3. Verifikasi & Usulan Divisi NO\nPeriksa dokumen cabang, evaluasi ERP/kualitas/QC,\nkirim surat permohonan ke SCM"]
    D --> E["4. Verifikasi Divisi SCM & Memo\nPeriksa dokumen & susun memo hasil evaluasi ke Dirkom"]
    E --> F["5. Disposisi Direksi (Dirkom)\nMenelaah memo & memberi disposisi ke SCM dan NO"]
    F --> G["6. Surat Penetapan SCM\nSCM menerbitkan surat penetapan TSP ke Divisi NO"]
    G --> H["7. Penetapan ke Cabang (Divisi NO)\nNO menerbitkan surat penetapan Petani TSP ke Cabang"]
    H --> I["8. Pelaksanaan di Cabang\nPenandatanganan Kontrak TSP (harga, volume, mutu, jadwal, DP)\nStatus Mitra: TSP AKTIF"]
```

### Persyaratan Legalitas & Teknis Calon Mitra
- **Legalitas:** KTP/NPWP valid, bukti penguasaan lahan (Milik Sendiri: Sertifikat/SPPT/Girik; Sewa: Surat perjanjian sewa/kwitansi), rekening bank atas nama sendiri sesuai e-KTP, **nomor WhatsApp aktif**, serta **Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)**.
- **Teknis:** Luas tanam min. 10 ha, pengalaman kerjasama dengan PT SHS min. 4 musim tanam berturut-turut, wajib menyerahkan 100% hasil panen area penangkaran, varietas & jadwal tanam-panen sesuai kesepakatan PT SHS.

---

## 3. Alur Tahap 2 — Pengawalan Tanam & Pencairan Uang Muka (DP)

Selama masa tanam, Cabang melakukan pengawalan & pengawasan lapangan (tanggal kegiatan, lokasi, kondisi tanaman, temuan, tindak lanjut, dokumentasi — mengacu pada format pencatatan **Agrofarm**).

```mermaid
flowchart TD
    M1["Monitoring Pertumbuhan Tanaman\n& Jadwal Panen (Log Lapangan / Agrofarm)"] --> M2{"Tanaman\nSiap Panen?"}
    M2 -- Tidak --> M1B["Evaluasi ulang & tindak lanjut"] --> M1
    M2 -- Ya --> M3["Verifikasi Lapangan\nKondisi tanaman, luas lahan, estimasi CBKS,\nHasil PL 3 BPSB, Survey Harga / BA Negosiasi, Voorkalkulasi"]
    M3 --> M4{"Layak Diberikan\nUang Muka (DP)?"}
    M4 -- Tidak --> M1B
    M4 -- Ya --> D1["1. Petani ajukan Surat Permohonan DP + Kontrak TSP ke Cabang"]
    D1 --> D2["2. Cabang verifikasi kelengkapan & ajukan ke Divisi NO"]
    D2 --> D3["3. Divisi NO verifikasi & ajukan ke Cash Committee"]
    D3 --> D4["4. Cash Committee terbitkan Surat Persetujuan DP"]
    D4 --> D5["5. Divisi NO transfer dana DP ke rekening Cabang"]
    D5 --> D6["6. Cabang transfer DP ke rekening Petani (1-7 hari sblm panen)\n& arsip bukti transfer + konfirmasi terima"]
```

---

## 4. Alur Tahap 3 — Panen, Penerimaan CBKS, QC & Pelunasan

```mermaid
flowchart TD
    P1["1. Panen & Pengiriman CBKS oleh Petani ke Gudang PT SHS"] --> P2["2. Penimbangan Bruto, Tara & Berat Bersih"]
    P2 --> P3["3. Pemeriksaan Kualitas oleh Tim QC\n(Kadar air, kemurnian, daya tumbuh, rafaksi)"]
    P3 --> P4{"Kualitas & Kuantitas\nSesuai Spesifikasi?"}
    P4 -- Tidak --> P4A["Berita Acara Ketidaksesuaian\n& Penanganan Lot"] --> P4B{"Ada CBKS yang\nDapat Diterima?"}
    P4B -- Tidak --> P4C["Penyelesaian Klaim & Penagihan\nKewajiban DP + Benih Sumber"]
    P4 -- Ya --> P5["4. Penetapan Jumlah CBKS Diterima\n(sesuai Harga Rafaksi) & BASTB"]
    P4B -- Ya --> P5
    P5 --> P6["5. Rekonsiliasi Nilai:\nPelunasan = (CBKS Diterima x Harga Rafaksi) - Harga Benih Sumber - Nilai DP"]
    P6 --> P7["6. Verifikasi 8 Lampiran oleh Cabang & Pengajuan ke Divisi NO\n(Kontrak, Permohonan, BAP, BASTB, Hasil QC/Rafaksi, Faktur, Rekonsiliasi)"]
    P7 --> P8["7. Verifikasi Divisi NO & Persetujuan Cash Committee"]
    P8 --> P9["8. Transfer Divisi NO -> Cabang -> Petani (One Day Payment)\n+ Evaluasi Kinerja Mitra TSP"]
```

### Rumus Perhitungan Pelunasan
$$\text{Nilai Pelunasan} = (\text{Jumlah CBKS Diterima (kg)} \times \text{Harga Rafaksi (Rp/kg)}) - \text{Harga Benih Sumber (jika ada)} - \text{Nilai DP yang Diterima}$$

---

## 5. Matriks Risiko & Pengendalian dalam Sistem

Aplikasi TSP harus mendukung pencatatan pengendalian risiko berikut:
1. **Gagal serah / pengalihan hasil ke pihak lain:** Pengawalan sejak tanam hingga masuk gudang (log lapangan + foto *geo-tagging*).
2. **Gagal panen:** Monitoring harian pasca pemeriksaan lapangan ke-3 dan penagihan rutin terhadap DP yang sudah dibayarkan jika terjadi *force majeure*.
3. **Uang muka tidak kembali / penyalahgunaan:** Fitur rekonsiliasi saldo DP, penagihan, dan status **`BLACKLIST`** bagi mitra bermasalah.
4. **Dokumen palsu / tidak sesuai:** Verifikasi berlapis (Cabang → NO → SCM → Keuangan) dan arsip bukti digital.
5. **Pasokan ganda / estimasi terlalu tinggi:** Validasi luas lahan *geo-tagging*, estimasi panen PL 3 BPSB, dan pelaporan terintegrasi.
6. **Mutu tidak sesuai calon benih:** Pencatatan hasil uji QC, perhitungan harga rafaksi otomatis, dan pemotongan nilai pelunasan.
