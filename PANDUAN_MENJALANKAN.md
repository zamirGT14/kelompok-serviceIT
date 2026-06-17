# 🚀 Panduan Menjalankan Project (Step-by-Step)
## IT Service Management System (ITSMS) — Servisan IT

Dokumen ini menjelaskan langkah-langkah terperinci untuk menginstal, mengonfigurasi, dan menjalankan aplikasi **ITSMS Servisan IT** di lingkungan lokal (*local development environment*) Anda.

---

## 📋 Prasyarat Sistem (Prerequisites)

Sebelum memulai, pastikan perangkat Anda sudah terpasang perangkat lunak berikut:

*   **PHP** (Minimal versi `8.2` atau lebih tinggi)
*   **Composer** (Dependency manager untuk PHP)
*   **Node.js & NPM** (Untuk kompilasi dan hot-reload frontend menggunakan Vite)
*   **SQLite** atau **MySQL/MariaDB** (Secara default, project ini menggunakan SQLite demi kemudahan setup)

---

## 🛠️ Langkah-Langkah Instalasi & Setup

Ikuti tahapan di bawah ini secara berurutan untuk menjalankan project secara bertahap:

### Langkah 1: Kloning & Masuk ke Direktori Project
Buka terminal/command prompt Anda dan masuk ke direktori tempat project ini berada:
```bash
cd /Applications/XAMPP/xamppfiles/htdocs/web_lanjut
```

---

### Langkah 2: Konfigurasi Environment File (`.env`)
Salin file template konfigurasi bawaan [.env.example](file:///Applications/XAMPP/xamppfiles/htdocs/web_lanjut/.env.example) menjadi file `.env` aktif.

*   **Linux/macOS:**
    ```bash
    cp .env.example .env
    ```
*   **Windows (PowerShell):**
    ```powershell
    copy .env.example .env
    ```

> [!NOTE]
> Secara default, konfigurasi database sudah diarahkan ke **SQLite** pada baris berikut di `.env`:
> ```env
> DB_CONNECTION=sqlite
> ```
> Laravel akan otomatis membaca database SQLite yang terletak di [database/database.sqlite](file:///Applications/XAMPP/xamppfiles/htdocs/web_lanjut/database/database.sqlite).

---

### Langkah 3: Instal Dependensi PHP (Composer)
Unduh dan pasang semua library backend Laravel yang diperlukan menggunakan Composer:
```bash
composer install
```

---

### Langkah 4: Instal Dependensi Frontend (NPM)
Unduh dan pasang modul Node.js untuk aset tampilan (CSS/JavaScript/Vite):
```bash
npm install
```

---

### Langkah 5: Generate Application Key
Laravel membutuhkan kunci enkripsi unik untuk menjaga keamanan sesi pengguna dan data terenkripsi. Generate key tersebut dengan perintah:
```bash
php artisan key:generate
```

---

### Langkah 6: Jalankan Migrasi & Seeder Database
Buat seluruh struktur tabel database serta isi data awal (seperti akun administrator, kategori servis, produk, dan pengaturan default) menggunakan perintah:
```bash
php artisan migrate --seed
```

> [!IMPORTANT]
> Proses migrasi ini akan membaca file seeder utama [DatabaseSeeder.php](file:///Applications/XAMPP/xamppfiles/htdocs/web_lanjut/database/seeders/DatabaseSeeder.php) yang mendaftarkan data simulasi sistem (user admin, teknisi, customer, dll.).

---

### Langkah 7: Jalankan Server Pengembangan (Development Servers)

Aplikasi Laravel dengan Vite membutuhkan **dua server** yang berjalan bersamaan di terminal terpisah selama masa pengembangan lokal:

#### 1. Jalankan Laravel Backend Server
Buka terminal baru, pastikan berada di folder project, lalu jalankan:
```bash
php artisan serve
```
Server backend akan aktif di alamat: `http://127.0.0.1:8000`

#### 2. Jalankan Vite Frontend Assets Server
Buka terminal lainnya (terminal kedua), pastikan berada di folder project, lalu jalankan:
```bash
npm run dev
```
Server Vite akan aktif untuk memantau perubahan file CSS/JS secara real-time.

---

## 🔑 Akun Default untuk Pengujian

Gunakan akun demo berikut untuk masuk ke dashboard sistem sesuai dengan *role* masing-masing. Informasi akun lengkap tersimpan di [credentials.md](file:///Applications/XAMPP/xamppfiles/htdocs/web_lanjut/credentials.md).

| Nama Akun | Email | Password | Role / Hak Akses | Deskripsi |
| :--- | :--- | :--- | :--- | :--- |
| **Super Admin** | `superadmin@example.com` | `password` | `super_admin` | Akses penuh seluruh sistem & laporan |
| **Admin Operasional** | `admin@example.com` | `password` | `admin` | Kelola booking, teknisi, & spareparts |
| **Budi Teknisi** | `tech1@example.com` | `password` | `technician` | Menerima & meng-update tugas servis |
| **Rafly Customer** | `customer1@example.com` | `password` | `customer` | Booking servis & beli sparepart |

---

## 💡 Troubleshooting & Tips Tambahan

### 1. Error: Database "database.sqlite" does not exist
Jika sistem memunculkan error database tidak ditemukan saat migrasi, buat file kosong tersebut secara manual:
*   **Linux/macOS:**
    ```bash
    touch database/database.sqlite
    ```
*   **Windows (PowerShell):**
    ```powershell
    New-Item -Path database/database.sqlite -ItemType File
    ```
*   Kemudian jalankan ulang perintah `php artisan migrate --seed`.

### 2. Izin Folder (Permission Denied) di macOS/Linux
Jika Anda menemui error izin folder saat Laravel menulis log atau session, berikan akses penuh pada folder penyimpanan:
```bash
chmod -R 775 storage bootstrap/cache
```

### 3. Kompilasi Aset untuk Produksi
Jika Anda ingin menjalankan aplikasi tanpa server Vite (`npm run dev`) menyala terus-menerus, Anda bisa melakukan build aset static sekali saja dengan perintah:
```bash
npm run build
```
Dengan perintah ini, semua aset web sudah siap saji secara permanen.
