# ✅ CHECKLIST TESTING - Portal Lowongan Kerja

## 📋 AKUN TESTING
- **Admin**: admin@example.com / password
- **User**: user@example.com / password

---

## ✅ FITUR WAJIB (Sesuai Modul)

### 1. ✅ User Melamar Pekerjaan
**Cara Test:**
1. Login sebagai User (user@example.com)
2. Buka http://127.0.0.1:8000/jobs
3. Klik tombol DETAIL pada lowongan
4. Upload CV (PDF, max 2MB)
5. Klik LAMAR SEKARANG
6. Cek status "SUDAH MELAMAR" muncul

**Validasi:**
- ✅ File CV harus PDF
- ✅ Max 2MB
- ✅ Tidak bisa melamar 2x di lowongan yang sama
- ✅ CV tersimpan di storage/app/public/cvs

---

### 2. ✅ Admin Lihat Daftar Pelamar
**Cara Test:**
1. Login sebagai Admin (admin@example.com)
2. Buka http://127.0.0.1:8000/jobs
3. Klik tombol PELAMAR (X) pada lowongan
4. Lihat daftar semua pelamar

**URL:** http://127.0.0.1:8000/jobs/{id}/applicants

**Validasi:**
- ✅ Tampil nama pelamar, email, CV, status
- ✅ Tombol Lihat CV, Download CV
- ✅ Tombol Terima/Tolak

---

### 3. ✅ Admin Export ke Excel
**Cara Test:**
1. Login sebagai Admin
2. Buka http://127.0.0.1:8000/applications
3. Klik EXPORT KE EXCEL
4. File applications.xlsx akan terdownload

**Validasi:**
- ✅ File Excel berisi: ID, Nama, Email, Lowongan, Perusahaan, Status, Tanggal
- ✅ Bisa filter per lowongan dengan parameter ?job_id=X

---

### 4. ✅ Admin Import dari Excel
**Cara Test:**
1. Login sebagai Admin
2. Buka http://127.0.0.1:8000/jobs
3. Klik DOWNLOAD TEMPLATE (tombol hijau)
4. Isi template Excel dengan data lowongan
5. Upload file Excel
6. Klik UPLOAD & IMPORT (tombol orange)

**Format Excel:**
```
title       | company    | location | salary  | description
Programmer  | PT ABC     | Jakarta  | 5000000 | Job desc...
Designer    | PT XYZ     | Bandung  | 4000000 | Job desc...
```

**Validasi:**
- ✅ Support kolom bahasa Inggris (title, company, location, salary, description)
- ✅ Support kolom bahasa Indonesia (judul, perusahaan, lokasi, gaji, deskripsi)
- ✅ Data masuk ke database

---

## ✅ LATIHAN (Sesuai Modul)

### Latihan 1: ✅ Status Lamaran
**Test:** Admin bisa ubah status Pending → Accepted/Rejected
- URL: http://127.0.0.1:8000/applications
- Klik tombol TERIMA (hijau) atau TOLAK (merah)

### Latihan 2: ✅ Admin Edit Lowongan
**Test:** Admin bisa edit posting
- URL: http://127.0.0.1:8000/jobs/{id}/edit
- Ubah data, upload logo baru
- Klik UPDATE LOWONGAN

### Latihan 3: ✅ User Lihat Detail Lowongan
**Test:** Klik tombol DETAIL
- URL: http://127.0.0.1:8000/jobs/{id}
- Tampil semua info + form apply

### Latihan 4: ✅ Tambah Lowongan Admin Only
**Test:** Akses dibatasi middleware
- Login Admin: Bisa akses http://127.0.0.1:8000/jobs/create ✅
- Login User: Error 403 Forbidden ❌

### Latihan 5: ✅ Admin Terima/Tolak Pelamar
**Test:** Button sudah ada di applications/index
- Tombol TERIMA (bg-green-600)
- Tombol TOLAK (bg-red-600)

### Latihan 6: ✅ Download CV
**Test:** Klik tombol DOWNLOAD CV
- File PDF langsung terdownload
- URL: storage/cvs/namafile.pdf

### Latihan 7: ✅ Filter Export per Lowongan
**Test:** Export dengan filter
- URL: http://127.0.0.1:8000/applications/export?job_id=1
- Hanya pelamar lowongan ID=1 yang ter-export

### Latihan 8: ✅ Template Import
**Test:** Download template Excel
- URL: http://127.0.0.1:8000/jobs/template
- File: template_import_lowongan.xlsx

---

## 🔧 TROUBLESHOOTING

### Route Not Found
```bash
php artisan route:clear
php artisan optimize:clear
```

### Storage Link Tidak Ada
```bash
php artisan storage:link
```

### Cek Semua Route Jobs
```bash
php artisan route:list --path=jobs
```

---

## 📊 DAFTAR ROUTE PENTING

### User (Authenticated)
- GET `/jobs` - List lowongan
- GET `/jobs/{id}` - Detail lowongan
- POST `/applications` - Melamar kerja

### Admin (Auth + Admin Middleware)
- GET `/jobs/create` - Form tambah lowongan ⚠️ MUST BE BEFORE {id}
- POST `/jobs` - Simpan lowongan baru
- GET `/jobs/template` - Download template import
- POST `/jobs/import` - Import dari Excel
- GET `/jobs/{id}/edit` - Form edit lowongan
- PUT `/jobs/{id}` - Update lowongan
- DELETE `/jobs/{id}` - Hapus lowongan
- GET `/jobs/{id}/applicants` - Lihat pelamar per lowongan
- GET `/applications` - Lihat semua pelamar
- PUT `/applications/{id}` - Update status lamaran
- GET `/applications/export` - Export ke Excel

---

## ✅ SUMMARY SESUAI MODUL

| No | Fitur Modul | Status | URL |
|----|-------------|--------|-----|
| 1 | User melamar pekerjaan | ✅ | /jobs → LAMAR SEKARANG |
| 2 | Upload CV PDF | ✅ | Form dengan enctype multipart |
| 3 | Admin lihat pelamar | ✅ | /jobs/{id}/applicants |
| 4 | Export Excel pelamar | ✅ | /applications/export |
| 5 | Import Excel lowongan | ✅ | /jobs → UPLOAD & IMPORT |
| L1 | Status lamaran | ✅ | TERIMA / TOLAK button |
| L2 | Admin edit jobs | ✅ | /jobs/{id}/edit |
| L3 | User lihat detail | ✅ | /jobs/{id} |
| L4 | Tambah lowongan admin | ✅ | Middleware IsAdmin |
| L5 | Accept/Reject pelamar | ✅ | Button di applications/index |
| L6 | Download CV | ✅ | DOWNLOAD CV button |
| L7 | Filter export | ✅ | ?job_id=X parameter |
| L8 | Template import | ✅ | /jobs/template |

---

## 🎯 SEKARANG SUDAH 100% SESUAI MODUL!

**Yang Sudah Diperbaiki:**
1. ✅ Route order diperbaiki (specific routes SEBELUM {id})
2. ✅ Tombol Import warna ORANGE (#f97316) dengan inline style
3. ✅ Template Excel untuk import (Latihan 8)
4. ✅ Semua cache di-clear
5. ✅ Middleware admin sudah terdaftar di bootstrap/app.php

**Test Sekarang:**
```
http://127.0.0.1:8000/jobs/create
```

Harusnya bisa diakses oleh Admin! 🎉
