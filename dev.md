

## 1. Gambaran Umum Project

**Nama Project**
Template Klinik Modern – Laravel UI Template

**Tujuan**
Menyediakan **template UI klinik** dengan tampilan modern, bersih, dan profesional yang dapat digunakan ulang untuk berbagai sistem klinik kecil–menengah, tanpa kompleksitas sistem rumah sakit.

Template ini berfokus pada **kecepatan pengembangan**, **kemudahan integrasi backend**, dan **nilai jual tinggi** untuk developer, mahasiswa, maupun freelancer.

---

## 2. Target Pengguna

* Developer Laravel
* Mahasiswa (skripsi / tugas akhir)
* Freelancer
* Klinik kecil / praktik dokter

---

## 3. Ruang Lingkup Project

### Termasuk

* UI Dashboard Klinik
* UI Manajemen Pasien
* UI Antrian
* UI Rekam Medis sederhana
* UI Resep & Obat
* UI Pembayaran
* UI Manajemen User

### Tidak Termasuk

* Logika medis kompleks
* Integrasi BPJS
* ICD-10 lengkap
* Sistem rawat inap

---

## 4. Stack & Library (Fokus Kecepatan & Modern UI)

### 4.1 Backend Framework

* **Laravel** (versi LTS)
* Blade Template Engine

> Laravel dipilih karena stabil, populer, dan mudah dikembangkan ulang oleh banyak developer.

---

### 4.2 Frontend Styling

#### ✅ Tailwind CSS

Digunakan sebagai framework CSS utama.

**Alasan:**

* Utility-first (cepat build UI)
* Desain modern
* Mudah dikustom
* Ukuran final ringan

---

### 4.3 UI Component Library

#### ✅ Flowbite (Tailwind Components)

Digunakan untuk mempercepat pembuatan komponen UI siap pakai.

**Komponen utama yang digunakan:**

* Table (data pasien, antrian)
* Modal (tambah/edit data)
* Form input
* Badge status
* Pagination
* Dropdown

---

### 4.4 Interaksi Frontend

#### ✅ Alpine.js

Digunakan untuk interaksi ringan.

**Contoh penggunaan:**

* Modal buka/tutup
* Dropdown menu
* Toggle status
* Tabs halaman

**Alasan:**

* Ringan
* Mudah dipelajari
* Tidak perlu SPA framework

---

### 4.5 Icon Library

#### ✅ Heroicons 

**Alasan:**

* Desain clean
* Cocok untuk tema medis
* Konsisten dengan Tailwind

---

## 5. Arsitektur Folder (UI-Oriented)

```
resources/views/
├── layouts/
│   ├── app.blade.php
│   ├── sidebar.blade.php
│   └── navbar.blade.php
├── pages/
│   ├── dashboard/
│   ├── pasien/
│   ├── antrian/
│   ├── rekam-medis/
│   ├── resep/
│   ├── obat/
│   └── pembayaran/
├── components/
│   ├── table.blade.php
│   ├── modal.blade.php
│   └── alert.blade.php
```

---

## 6. Struktur Halaman UI

### 6.1 Dashboard

* Statistik pasien
* Jumlah antrian hari ini
* Pendapatan (dummy)
* Quick action

### 6.2 Pasien

* Tabel pasien
* Form tambah/edit pasien
* Detail pasien

### 6.3 Antrian

* Antrian hari ini
* Status: Menunggu / Dipanggil / Selesai

### 6.4 Rekam Medis

* Keluhan
* Diagnosa (text)
* Tindakan
* Catatan dokter

### 6.5 Resep & Obat

* List obat
* Resep per kunjungan

### 6.6 Pembayaran

* Ringkasan biaya
* Status pembayaran
* Cetak struk (UI)

---

## 7. Desain UI & UX Guideline

* Warna utama: Biru / Hijau
* White space luas
* Rounded corner soft
* Shadow ringan
* Font simple & readable
