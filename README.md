# 🖥️ SINTECH - Smart Computer Hardware Point of Sale & Inventory System

[![PHP Version](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Chart.js](https://img.shields.io/badge/Chart.js-Analytics-FF6384?style=for-the-badge&logo=chart.js&logoColor=white)](https://www.chartjs.org/)
[![Bootstrap/CSS](https://img.shields.io/badge/CSS3-Vanilla%20Teal%20Theme-1572B6?style=for-the-badge&logo=css3&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/CSS)
[![License](https://img.shields.io/badge/License-MIT-green.style=for-the-badge)](#license)

> **Sintech** adalah aplikasi Web Point of Sale (POS) & Manajemen Inventaris Toko Komputer modern berbasis PHP Native & MySQL. Didesain dengan antarmuka futuristik bertema *Deep Teal Glassmorphism*, Sintech hadir untuk memberikan efisiensi tinggi dalam transaksi kasir, pelacakan stok perangkat keras (hardware), visualisasi grafik penjualan interaktif, serta pencetakan nota digital secara instan.

---

## 📖 Narasi & Latar Belakang Proyek

Di era perkembangan teknologi komputer yang sangat pesat, manajemen toko *hardware* & toko rakitan komputer menghadapi tantangan besar: variasi komponen yang sangat banyak (Processor, GPU, RAM, Motherboard, PSU, Storage, Casing), perubahan harga yang dinamis, serta fluktuasi stok yang perlu dipantau secara real-time. 

**Sintech** lahir sebagai solusi terpadu yang menjembatani kebutuhan pemilik toko (Admin) dan petugas kasir (Kasir). Sistem ini tidak hanya mencatat transaksi penjualan, tetapi juga mengolah data mentah menjadi wawasan bisnis bernilai tinggi melalui grafik analitik penjualan harian dan per kategori komponen.

Dengan arsitektur yang cepat, ringan, dan tanpa dependensi framework yang rumit, Sintech siap diimplementasikan langsung pada lingkungan server XAMPP/Apache lokal maupun server produksi web.

---

## 🌟 Fitur Utama & Keunggulan

### 📊 1. Executive Analytics Dashboard (Admin)
- **Visual Penjualan Interaktif**: Dilengkapi dengan **Chart.js** untuk menampilkan:
  - *Bar Chart*: Total pendapatan berdasarkan kategori komponen (Processor, GPU, RAM, dll.).
  - *Line Chart*: Tren pendapatan harian dengan filter Bulan & Tahun.
- **Top 5 Product Leaderboard**: Tabel produk terlaris yang diperbarui secara otomatis sesuai volume transaksi.
- **Ringkasan Inventaris**: Katalog cepat seluruh produk beserta status ketersediaan stok.

### 🛒 2. Point of Sale (POS) Checkout Engine (Kasir)
- **Katalog Produk Berbasis Card Grid**: Tampilan kartu produk yang dilengkapi foto, harga, status stok, dan kategori.
- **Quick Filter & Search**: Pemfilteran produk berdasarkan kategori komponen komputer dalam satu klik.
- **Keranjang & Proses Transaksi Cepat**: Penambahan barang ke keranjang, penyesuaian kuantitas (*qty*), perhitungan subtotal otomatis, serta pemotongan stok otomatis (*auto stock deduction*).

### 🧾 3. Digital Invoice & Nota Print Engine
- **Struk Penjualan Standar Toko**: Menampilkan detail nomor transaksi, nama kasir, daftar item yang dibeli, kuantitas, harga satuan, dan grand total.
- **Print Ready**: Terintegrasi langsung dengan fitur cetak browser (`window.print()`) untuk pencetakan nota fisik maupun simpan sebagai PDF.

### 📦 4. Inventory Management & Quick Restock (Admin)
- **Manajemen Produk Complete CRUD**: Tambah produk baru, ubah informasi (nama, harga, kategori, gambar), dan hapus produk.
- **Quick Restock System**: Fitur pengisian ulang stok produk (*restock*) secara cepat tanpa perlu mengubah data produk lainnya.
- **Upload Gambar Komponen**: Dukungan unggah foto komponen komputer untuk memperjelas visualisasi produk bagi kasir.

### 📈 5. Laporan Keuangan & Riwayat Transaksi (Admin)
- **Audit Penjualan**: Catatan riwayat seluruh transaksi lengkap dengan timestamp tanggal & waktu.
- **Rangkuman Total Pendapatan**: Perhitungan akumulasi omset penjualan toko.

### 🔐 6. Multi-Role Authentication System
- **Role Admin**: Akses penuh ke Dashboard Analitik, Manajemen Produk, Restock, User Management, dan Laporan Keuangan.
- **Role Kasir**: Akses fokus ke Katalog Penjualan (POS), Transaksi Kasir, dan Cetak Nota Struk.

---

## 🛠️ Teknologi & Arsitektur Sistem

| Komponen | Teknologi | Keterangan |
| :--- | :--- | :--- |
| **Frontend** | HTML5, CSS3 Custom (Teal Theme), JavaScript ES6 | Interface responsif, modal interaktif, card grid |
| **Visualisasi Data** | Chart.js 3.x | Visualisasi grafik batang & garis |
| **Backend** | PHP 8.x (Procedural MySQLi) | Engine backend ringan & cepat |
| **Database** | MySQL / MariaDB | Database relasional dengan Foreign Key Constraints |
| **Server** | Apache (XAMPP / WAMP / Linux LAMP) | Web server lokal / hosting |

---

## 🗄️ Skema Database & Relasi Tabel

Sintech menggunakan database relasional bernama `sintech` yang terdiri dari 4 tabel utama:

```mermaid
erDiagram
    USER ||--o{ TRANSAKSI : "melayani"
    TRANSAKSI ||--|{ DETAIL_TRANSAKSI : "berisi"
    PRODUK ||--|{ DETAIL_TRANSAKSI : "dijual dalam"

    USER {
        int id PK
        string username
        string password
        enum role "admin, kasir"
    }

    PRODUK {
        int id PK
        string nama
        int harga
        int stok
        string gambar
        string kategori
    }

    TRANSAKSI {
        int id PK
        int user_id FK
        string nama_kasir
        datetime tanggal
        int total
    }

    DETAIL_TRANSAKSI {
        int id PK
        int transaksi_id FK
        int produk_id FK
        int qty
        int subtotal
    }
```

---

## 📂 Struktur Direktori Proyek

```text
sintech/
├── assets/
│   ├── css/
│   │   └── style.css            # Custom CSS Design System (Teal Theme & Layout)
│   └── img/                     # Foto & gambar komponen komputer (RAM, GPU, CPU, dll.)
├── config/
│   └── db.php                   # Koneksi Database MySQLi
├── pages/
│   ├── dashboard.php            # Analytics Dashboard & Katalog Kasir
│   ├── edit_produk.php          # Form Edit Data Produk
│   ├── get_penjualan_per_hari.php       # Endpoint AJAX Chart Harian (JSON)
│   ├── get_penjualan_per_kategori.php   # Endpoint AJAX Chart Kategori (JSON)
│   ├── hapus_produk.php         # Handler Hapus Produk
│   ├── laporan.php              # Laporan Penjualan & Transaksi
│   ├── login.php                # Halaman Authenticasi Login
│   ├── logout.php               # Handler Logout Session
│   ├── nota.php                 # Cetak Struk / Invoice Transaksi
│   ├── produk.php               # Kelola Produk (Admin CRUD)
│   ├── restock.php              # Pengisian Ulang Stok Produk
│   ├── riwayat.php              # History Transaksi
│   ├── sidebar.php              # Navigasi Sidebar Responsif
│   ├── tambah_produk.php        # Form Tambah Produk Baru
│   ├── transaksi.php            # POS Engine / Kasir Checkout
│   └── user.php                 # Kelola Akun Admin & Kasir
├── .gitignore                   # File Filter Git Repository
├── index.php                    # Redirector Utama ke Login Page
├── README.md                    # Dokumentasi Proyek Sintech
└── sintech.sql                  # Database Dump (Struktur & Sample Data)
```

---

## 🚀 Panduan Instalasi & Penggunaan

### 1. Prasyarat Sistem
- Web Server: **XAMPP** / **WAMP** / **LAMP** (PHP versi >= 7.4 atau PHP 8.x)
- Database: **MySQL** / **MariaDB**
- Web Browser modern (Chrome, Edge, Firefox, Brave)

### 2. Langkah Instalasi

1. **Clone / Download Repository**
   Salin folder proyek ini ke direktori web server Anda (`htdocs` pada XAMPP):
   ```bash
   cd c:/xampp/htdocs/
   git clone https://github.com/USERNAME/sintech.git
   ```

2. **Import Database**
   - Buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
   - Buat database baru dengan nama `sintech`.
   - Pilih tab **Import**, lalu pilih file `sintech.sql` yang berada di dalam folder proyek.
   - Klik **Go** / **Kirim** untuk mengimpor tabel dan sample data.

3. **Konfigurasi Database (Opsional)**
   Jika menggunakan kredensial MySQL berbeda, sesuaikan pengaturan pada file [config/db.php](file:///c:/xampp/htdocs/sintech/config/db.php):
   ```php
   $koneksi = mysqli_connect("localhost", "root", "", "sintech");
   ```

4. **Jalankan Aplikasi**
   Akses aplikasi melalui browser:
   ```text
   http://localhost/sintech
   ```

---

## 🔑 Kredensial Login Default

Untuk keperluan pengujian dan demonstrasi, Anda dapat menggunakan akun bawaan berikut:

| Role | Username | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `admin1234` | Full Akses (Dashboard Analitik, CRUD Produk, Restock, User, Laporan) |
| **Kasir** | `Sinatria` | `sina1234` | Akses POS Transaksi, Katalog Produk, Cetak Nota Struk |

---

## 👤 Pengembang Proyek

- **Nama**: Ahmad Sinatria Pamungkas
- **Project**: Sintech - Point of Sale & Inventory Management System

---

## 📄 Lisensi

Proyek ini dilindungi di bawah lisensi **MIT License**. Bebas dikembangkan dan disesuaikan untuk kebutuhan pembelajaran maupun komersial.
