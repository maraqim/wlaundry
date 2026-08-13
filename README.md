# WLaundry - Sistem Informasi Pencatatan Laundry
> Dibuat berdasarkan jurnal APSI Kelompok 3 - UPN "Veteran" Jakarta

---

## Teknologi yang Digunakan
- **Backend**  : PHP 8.1 + CodeIgniter 4
- **Frontend** : Bootstrap 5 + Bootstrap Icons
- **Database** : MySQL 8.0
- **Server**   : XAMPP (lokal)

---

## Cara Instalasi (Step by Step)

### 1. Install XAMPP
- Download di: https://www.apachefriends.org/
- Install, lalu jalankan **Apache** dan **MySQL** dari XAMPP Control Panel

### 2. Install Composer
- Download di: https://getcomposer.org/download/
- Install Composer untuk Windows

### 3. Buat Project CodeIgniter 4
Buka terminal / CMD, ketik:
```bash
composer create-project codeigniter4/appstarter wlaundry
cd wlaundry
```

### 4. Salin file dari project ini
Copy semua file dari folder ini ke dalam project CI4 kamu:
- `app/Config/Database.php` → ke `app/Config/`
- `app/Config/Routes.php` → ke `app/Config/`
- `app/Controllers/` → semua file ke `app/Controllers/`
- `app/Models/` → semua file ke `app/Models/`
- `app/Views/` → semua folder ke `app/Views/`

### 5. Buat database
- Buka browser, akses: `http://localhost/phpmyadmin`
- Klik **New** → buat database bernama `wlaundry`
- Klik database `wlaundry` → tab **SQL**
- Copy-paste isi file `database/wlaundry.sql` → klik **Go**

### 6. Konfigurasi .env
Di root project CI4, rename file `env` menjadi `.env`, lalu edit:
```
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
```

### 7. Jalankan project
```bash
php spark serve
```
Akses di browser: `http://localhost:8080`

---

## Akun Default Login

| Role    | Username | Password |
|---------|----------|----------|
| Admin   | admin    | admin123 |
| Pemilik | pemilik  | admin123 |

---

## Fitur Sistem

| Fitur                | Admin | Pemilik |
|---------------------|-------|---------|
| Login / Logout       | ✅    | ✅      |
| Dashboard statistik  | ✅    | ✅      |
| Kelola pelanggan     | ✅    | -       |
| Input barang masuk   | ✅    | -       |
| Update status laundry| ✅    | -       |
| Konfirmasi pengambilan| ✅   | -       |
| Cetak nota transaksi | ✅    | -       |
| Lihat laporan        | ✅    | ✅      |

---

## Struktur Folder
```
wlaundry/
├── database/
│   └── wlaundry.sql          ← Import ini ke phpMyAdmin
├── app/
│   ├── Config/
│   │   ├── Database.php      ← Konfigurasi koneksi DB
│   │   └── Routes.php        ← Semua routing URL
│   ├── Controllers/
│   │   ├── AuthController.php      ← Login/logout
│   │   ├── DashboardController.php ← Dashboard
│   │   ├── PelangganController.php ← CRUD pelanggan
│   │   └── TransaksiController.php ← Barang masuk/keluar
│   ├── Models/
│   │   ├── AdminModel.php
│   │   ├── PelangganModel.php
│   │   └── TransaksiModel.php
│   └── Views/
│       ├── layouts/main.php    ← Template utama (sidebar)
│       ├── auth/login.php
│       ├── dashboard/index.php
│       ├── pelanggan/
│       └── transaksi/
└── README.md
```

---

## Catatan untuk Tugas
- Password disimpan menggunakan `password_hash()` PHP (bcrypt) — aman
- CSRF protection sudah aktif di semua form
- Kode transaksi di-generate otomatis format: `TRX-YYYYXXXX`
- Hitung total harga otomatis via JavaScript tanpa reload halaman
