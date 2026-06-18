# SOFTWARE DESIGN DOCUMENT (SDD)
## Sistem Informasi Jasa IT & Penjualan Sparepart
### Versi 1.0 — Dokumen Analisis & Perancangan Sistem

---

**Nama Proyek:** IT Service Management System (ITSMS)
**Versi Dokumen:** 1.0.0
**Tanggal:** Juni 2026
**Status:** Draf Final
**Kategori:** Software House — Professional Grade

---

## DAFTAR ISI

1. Analisis Bisnis
2. Requirement Analysis
3. User Role Design
4. Use Case Diagram
5. User Flow
6. Modul Sistem
7. Database Design
8. Entity Relationship Diagram (ERD)
9. Dashboard Design
10. UI/UX Design
11. System Architecture
12. Security Design
13. Scalability Plan
14. Future Roadmap

---
---

# BAB 1 — ANALISIS BISNIS

## 1.1 Latar Belakang

Bisnis jasa IT di Indonesia mengalami pertumbuhan pesat seiring meningkatnya ketergantungan masyarakat dan pelaku usaha terhadap perangkat teknologi. Namun mayoritas bisnis service komputer dan laptop masih beroperasi secara manual: pencatatan di buku, komunikasi via WhatsApp, tanpa sistem tracking, tanpa laporan terstruktur, dan tanpa portal pelanggan.

Kondisi ini menyebabkan inefisiensi operasional, kehilangan pelanggan potensial, serta sulitnya pertumbuhan bisnis ke skala yang lebih besar.

---

## 1.2 Permasalahan Bisnis yang Diselesaikan

### Masalah Saat Ini (Pain Points)

| No | Area | Masalah | Dampak |
|----|------|---------|--------|
| 1 | Booking | Pelanggan booking via WA, sering tidak tercatat | Hilangnya order, konflik jadwal |
| 2 | Tracking | Pelanggan tidak tahu status servicenya | Terlalu banyak pertanyaan WA masuk |
| 3 | Teknisi | Penugasan teknisi manual dan tidak terstruktur | Beban teknisi tidak merata |
| 4 | Pembayaran | Tidak ada pencatatan rapi, sering ada selisih | Kerugian finansial, tidak profesional |
| 5 | Inventori | Stok sparepart tidak terpantau real-time | Over/understock, kehilangan penjualan |
| 6 | Laporan | Laporan dibuat manual di Excel setiap bulan | Kesalahan data, memakan waktu |
| 7 | Konsultasi | Tidak ada portal konsultasi resmi | Pelanggan mencari kompetitor |
| 8 | Remote Support | Tidak terorganisir, tidak ada SLA | Kualitas layanan tidak konsisten |
| 9 | Reputasi | Tidak ada sistem review/rating | Sulit membangun kepercayaan online |
| 10 | Skala | Tidak bisa handle 50+ order/hari tanpa chaos | Bisnis stagnan, tidak bisa tumbuh |

### Solusi yang Ditawarkan Sistem

Sistem ITSMS akan menjadi platform terpusat yang mengintegrasikan seluruh alur operasional bisnis jasa IT: dari booking pelanggan, penugasan teknisi, tracking service, penjualan sparepart, hingga laporan manajemen — dalam satu antarmuka berbasis web yang accessible dari mana saja.

---

## 1.3 Target Pengguna

### Pengguna Utama

**Pelanggan (Customer)**
- Individu pemilik laptop/PC/printer yang rusak
- Pelaku usaha (UMKM) yang membutuhkan maintenance rutin
- Pekerja remote yang bergantung pada perangkat laptop
- Demografis: usia 18–55 tahun, tech-savvy menengah
- Kebiasaan: menggunakan smartphone dan browser
- Ekspektasi: layanan cepat, transparan, dan profesional

**Teknisi**
- Staf teknis internal perusahaan
- Berpengalaman di bidang hardware/software komputer
- Membutuhkan alat kerja yang efisien di lapangan
- Menggunakan smartphone atau laptop saat kerja

**Admin / Manajemen**
- Pemilik bisnis atau supervisor operasional
- Membutuhkan visibilitas penuh atas bisnis
- Menggunakan dashboard untuk pengambilan keputusan

---

## 1.4 Kebutuhan Pelanggan

- Dapat memesan layanan kapan saja tanpa perlu menelepon
- Menerima konfirmasi booking secara instan
- Memantau status service perangkat secara real-time
- Mendapatkan estimasi biaya sebelum service dimulai
- Memilih jadwal kunjungan teknisi sesuai ketersediaan
- Berkonsultasi online sebelum memutuskan service
- Membeli sparepart langsung dari platform
- Mendapatkan notifikasi di setiap perubahan status
- Mengakses riwayat service perangkat kapan saja
- Memberikan ulasan dan rating setelah service selesai

---

## 1.5 Kebutuhan Admin

- Dashboard ringkasan bisnis (revenue, order aktif, teknisi aktif)
- Manajemen semua data master: layanan, kategori, harga
- Penugasan dan monitoring teknisi secara real-time
- Pengelolaan inventori sparepart dan produk
- Persetujuan pembayaran dan refund
- Laporan finansial (harian, mingguan, bulanan, tahunan)
- Manajemen akun pelanggan dan teknisi
- Konfigurasi sistem (notifikasi, template pesan)
- Audit log seluruh aktivitas sistem

---

## 1.6 Kebutuhan Teknisi

- Melihat daftar penugasan pekerjaan hari ini dan mendatang
- Menerima notifikasi penugasan baru secara real-time
- Update status pekerjaan langsung dari lapangan
- Input diagnosa dan solusi yang ditemukan
- Input biaya aktual service setelah dikerjakan
- Menjawab pertanyaan konsultasi dari pelanggan
- Melihat riwayat pekerjaan yang pernah dikerjakan
- Akses jadwal dan slot waktu yang tersedia

---

## 1.7 Proses Bisnis Saat Ini (As-Is)

```
BOOKING SERVICE:
Pelanggan → WA/Telepon Admin → Admin catat manual → Admin assign teknisi via chat → 
Teknisi datang → Kerjakan service → Admin input biaya manual → 
Pelanggan bayar cash/transfer → Admin catat di buku/Excel

KONSULTASI:
Pelanggan → WA Admin → Admin tanya teknisi → Teknisi balas → Admin forward ke pelanggan

PEMBELIAN SPAREPART:
Pelanggan → WA Admin → Cek stok manual → Konfirmasi harga → Transfer → Kirim barang

LAPORAN:
Admin rekap buku/WA setiap akhir bulan → Input ke Excel → Buat laporan manual
```

### Masalah Kritis dalam Proses As-Is:
- Single point of failure: semua bergantung pada admin yang online
- Tidak ada SLA atau target waktu yang jelas
- Data tersebar: WA, buku, Excel tidak terintegrasi
- Tidak ada backup data digital yang terpusat
- Tidak ada mekanisme eskalasi jika ada masalah

---

## 1.8 Proses Bisnis Setelah Sistem Diterapkan (To-Be)

```
BOOKING SERVICE (Automated):
Pelanggan → Login Portal → Pilih Layanan → Pilih Jadwal → Submit Booking →
Sistem kirim notifikasi ke Admin & Pelanggan → Admin assign/auto-assign Teknisi →
Sistem notifikasi Teknisi → Teknisi update status → Sistem notifikasi Pelanggan → 
Teknisi input diagnosa & biaya → Invoice otomatis → Pelanggan bayar (online/cash) → 
Sistem update status → Pelanggan beri rating → Sistem generate laporan otomatis

KONSULTASI (Streamlined):
Pelanggan → Portal Konsultasi → Submit pertanyaan + foto → 
Sistem routing ke Teknisi tersedia → Teknisi jawab di portal → 
Pelanggan notifikasi → Riwayat tersimpan

PEMBELIAN SPAREPART (E-Commerce):
Pelanggan → Katalog Produk → Tambah ke Keranjang → Checkout → 
Pilih Pengiriman/Ambil Sendiri → Pembayaran Online → Konfirmasi Otomatis

LAPORAN (Real-time):
Admin → Dashboard → Lihat laporan real-time kapan saja
```

---
---

# BAB 2 — REQUIREMENT ANALYSIS

## 2.1 Functional Requirements

### FR-AUTH: Autentikasi & Otorisasi
| Kode | Kebutuhan |
|------|-----------|
| FR-AUTH-01 | Sistem menyediakan registrasi pelanggan dengan email/nomor HP |
| FR-AUTH-02 | Sistem mendukung login menggunakan email + password |
| FR-AUTH-03 | Sistem mendukung login dengan Google OAuth2 (opsional v2) |
| FR-AUTH-04 | Sistem menyediakan fitur lupa password melalui email |
| FR-AUTH-05 | Sistem memberlakukan verifikasi email setelah registrasi |
| FR-AUTH-06 | Sistem mendukung multi-role: Admin, Teknisi, Customer |
| FR-AUTH-07 | Sistem mencatat semua aktivitas login (audit log) |
| FR-AUTH-08 | Sistem mendukung logout dari semua device |

### FR-BOOKING: Pemesanan Service
| Kode | Kebutuhan |
|------|-----------|
| FR-BOOK-01 | Pelanggan dapat melihat daftar kategori layanan beserta harga estimasi |
| FR-BOOK-02 | Pelanggan dapat melakukan booking dengan memilih layanan, tanggal, dan lokasi |
| FR-BOOK-03 | Sistem menampilkan slot waktu yang tersedia untuk kunjungan teknisi |
| FR-BOOK-04 | Pelanggan dapat memilih lokasi: antar ke toko atau teknisi datang ke lokasi |
| FR-BOOK-05 | Pelanggan dapat melampirkan foto/deskripsi kerusakan |
| FR-BOOK-06 | Sistem menghasilkan nomor order unik untuk setiap booking |
| FR-BOOK-07 | Admin dapat membuat booking manual (untuk order via telepon) |
| FR-BOOK-08 | Pelanggan dapat membatalkan booking sebelum teknisi ditugaskan |
| FR-BOOK-09 | Sistem mengirim notifikasi konfirmasi booking ke pelanggan |

### FR-TRACKING: Pelacakan Status Service
| Kode | Kebutuhan |
|------|-----------|
| FR-TRACK-01 | Pelanggan dapat melihat status service secara real-time |
| FR-TRACK-02 | Status service: Pending → Confirmed → Assigned → In Progress → Completed → Closed |
| FR-TRACK-03 | Teknisi dapat mengupdate status dari aplikasi |
| FR-TRACK-04 | Setiap perubahan status dikirimkan sebagai notifikasi ke pelanggan |
| FR-TRACK-05 | Teknisi dapat input diagnosa, solusi, dan foto hasil pekerjaan |
| FR-TRACK-06 | Pelanggan dapat melihat log riwayat perubahan status |

### FR-KONSULTASI: Layanan Konsultasi
| Kode | Kebutuhan |
|------|-----------|
| FR-CONS-01 | Pelanggan dapat mengajukan konsultasi masalah perangkat |
| FR-CONS-02 | Pelanggan dapat melampirkan foto/dokumen pendukung |
| FR-CONS-03 | Konsultasi di-routing ke teknisi yang tersedia |
| FR-CONS-04 | Teknisi dapat menjawab dan berdialog dengan pelanggan |
| FR-CONS-05 | Konsultasi dapat dikonversi menjadi booking service |
| FR-CONS-06 | Riwayat konsultasi tersimpan dan bisa diakses kembali |

### FR-REMOTE: Remote Support
| Kode | Kebutuhan |
|------|-----------|
| FR-REM-01 | Admin dapat membuat sesi remote support |
| FR-REM-02 | Sistem generate kode sesi unik untuk setiap sesi |
| FR-REM-03 | Teknisi dapat input catatan/resolusi dari sesi remote |
| FR-REM-04 | Durasi sesi dicatat untuk keperluan billing |
| FR-REM-05 | Sesi remote dapat diintegrasikan dengan layanan AnyDesk/TeamViewer (webhook) |

### FR-PRODUK: Manajemen Produk & Sparepart
| Kode | Kebutuhan |
|------|-----------|
| FR-PROD-01 | Admin dapat mengelola katalog produk (tambah, edit, hapus) |
| FR-PROD-02 | Produk memiliki kategori, gambar, harga, dan stok |
| FR-PROD-03 | Sistem menampilkan stok real-time kepada pelanggan |
| FR-PROD-04 | Pelanggan dapat mencari dan memfilter produk |
| FR-PROD-05 | Admin dapat melakukan manajemen stok (restock, adjustment) |
| FR-PROD-06 | Sistem memberikan alert ketika stok di bawah batas minimum |

### FR-ORDER: Manajemen Pemesanan Sparepart
| Kode | Kebutuhan |
|------|-----------|
| FR-ORD-01 | Pelanggan dapat menambah produk ke keranjang belanja |
| FR-ORD-02 | Pelanggan dapat melakukan checkout dan pemesanan |
| FR-ORD-03 | Sistem menghasilkan invoice otomatis untuk setiap order |
| FR-ORD-04 | Admin dapat memproses, mengkonfirmasi, dan menutup order |
| FR-ORD-05 | Pelanggan dapat memilih metode pengiriman atau ambil di toko |
| FR-ORD-06 | Sistem memperbarui stok secara otomatis setelah order dikonfirmasi |

### FR-PAYMENT: Manajemen Pembayaran
| Kode | Kebutuhan |
|------|-----------|
| FR-PAY-01 | Sistem mendukung pembayaran: Transfer Bank, QRIS, Cash di Toko |
| FR-PAY-02 | Pelanggan dapat upload bukti pembayaran untuk verifikasi |
| FR-PAY-03 | Admin dapat mengkonfirmasi atau menolak bukti pembayaran |
| FR-PAY-04 | Sistem dapat mengintegrasikan payment gateway (Midtrans/Xendit) di v2 |
| FR-PAY-05 | Sistem menghasilkan receipt digital setelah pembayaran dikonfirmasi |
| FR-PAY-06 | Sistem mencatat semua transaksi dengan status yang jelas |

### FR-TEKNISI: Manajemen Teknisi
| Kode | Kebutuhan |
|------|-----------|
| FR-TECH-01 | Admin dapat mengelola data teknisi (tambah, edit, nonaktifkan) |
| FR-TECH-02 | Admin dapat melihat availability teknisi secara real-time |
| FR-TECH-03 | Admin dapat mengatur jadwal dan slot waktu tiap teknisi |
| FR-TECH-04 | Sistem menampilkan beban kerja teknisi (workload) |
| FR-TECH-05 | Teknisi dapat mengatur status ketersediaan (Available/Busy/Off) |
| FR-TECH-06 | Sistem merekap performa teknisi: jumlah job, rating rata-rata, waktu penyelesaian |

### FR-NOTIFIKASI: Sistem Notifikasi
| Kode | Kebutuhan |
|------|-----------|
| FR-NOTIF-01 | Sistem mengirim notifikasi in-app untuk semua event penting |
| FR-NOTIF-02 | Sistem mengirim notifikasi email untuk: booking baru, perubahan status, invoice |
| FR-NOTIF-03 | Sistem mengirim notifikasi WhatsApp (via WA API/Fonnte) untuk booking & status |
| FR-NOTIF-04 | Admin dapat mengatur template notifikasi |
| FR-NOTIF-05 | Pengguna dapat mengatur preferensi notifikasi masing-masing |

### FR-LAPORAN: Laporan & Analitik
| Kode | Kebutuhan |
|------|-----------|
| FR-REP-01 | Admin dapat melihat laporan pendapatan (harian, mingguan, bulanan, tahunan) |
| FR-REP-02 | Admin dapat melihat laporan layanan: jumlah booking, kategori terpopuler |
| FR-REP-03 | Admin dapat melihat laporan teknisi: performa, jumlah job, rating |
| FR-REP-04 | Admin dapat melihat laporan produk: penjualan terbanyak, stok menipis |
| FR-REP-05 | Admin dapat mengekspor laporan dalam format PDF dan Excel |
| FR-REP-06 | Dashboard menampilkan grafik interaktif dan KPI real-time |

---

## 2.2 Non-Functional Requirements

### NFR-SEC: Security
| Kode | Kebutuhan |
|------|-----------|
| NFR-SEC-01 | Semua data sensitif dienkripsi menggunakan AES-256 di database |
| NFR-SEC-02 | Password di-hash menggunakan bcrypt (cost factor ≥ 12) |
| NFR-SEC-03 | Semua komunikasi menggunakan HTTPS/TLS 1.3 |
| NFR-SEC-04 | Sistem menerapkan CSRF token pada semua form |
| NFR-SEC-05 | Rate limiting: maksimal 5 gagal login per menit per IP |
| NFR-SEC-06 | File upload dibatasi tipe dan ukurannya, di-scan untuk malware |
| NFR-SEC-07 | SQL injection dicegah melalui prepared statements / Eloquent ORM |
| NFR-SEC-08 | XSS dicegah melalui output escaping dan Content Security Policy |
| NFR-SEC-09 | Session token di-rotate setelah login |
| NFR-SEC-10 | Audit log mencatat semua aksi kritis (write operations) |

### NFR-SCALE: Scalability
| Kode | Kebutuhan |
|------|-----------|
| NFR-SCALE-01 | Sistem dirancang stateless untuk mendukung horizontal scaling |
| NFR-SCALE-02 | Database mendukung read replica untuk distribusi beban baca |
| NFR-SCALE-03 | Caching layer (Redis) diimplementasikan untuk data yang sering diakses |
| NFR-SCALE-04 | File storage menggunakan object storage (AWS S3 / MinIO / Cloudflare R2) |
| NFR-SCALE-05 | Queue-based processing untuk task berat (email, notifikasi, laporan) |

### NFR-REL: Reliability
| Kode | Kebutuhan |
|------|-----------|
| NFR-REL-01 | Target uptime 99.5% (downtime maksimal 3.65 jam/tahun) |
| NFR-REL-02 | Sistem memiliki mekanisme database backup harian otomatis |
| NFR-REL-03 | Sistem memiliki error handling dan logging terpusat |
| NFR-REL-04 | Sistem mengirim alert ke admin jika terjadi error kritis |
| NFR-REL-05 | Data tidak hilang saat terjadi kegagalan partial (transactional integrity) |

### NFR-PERF: Performance
| Kode | Kebutuhan |
|------|-----------|
| NFR-PERF-01 | Halaman utama load dalam < 2 detik pada koneksi 4G |
| NFR-PERF-02 | API response time < 500ms untuk 95th percentile |
| NFR-PERF-03 | Sistem dapat menangani 100 concurrent users tanpa degradasi signifikan |
| NFR-PERF-04 | Query database dioptimalkan dengan indexing yang tepat |
| NFR-PERF-05 | Aset statis (CSS, JS, gambar) di-compress dan di-cache di CDN |

### NFR-AVAIL: Availability
| Kode | Kebutuhan |
|------|-----------|
| NFR-AVAIL-01 | Sistem tersedia 24/7 termasuk hari libur |
| NFR-AVAIL-02 | Maintenance window dilakukan di luar jam sibuk (02.00–04.00 WIB) |
| NFR-AVAIL-03 | Sistem menyediakan halaman maintenance yang informatif saat downtime |

### NFR-MAINT: Maintainability
| Kode | Kebutuhan |
|------|-----------|
| NFR-MAINT-01 | Kode mengikuti PSR-12 coding standard (PHP) |
| NFR-MAINT-02 | Arsitektur menggunakan Service-Repository pattern untuk pemisahan concern |
| NFR-MAINT-03 | Seluruh modul memiliki unit test coverage minimal 70% |
| NFR-MAINT-04 | Database menggunakan migrasi dan seeder (tidak manual edit) |
| NFR-MAINT-05 | Konfigurasi dikelola melalui environment variables (.env) |
| NFR-MAINT-06 | Dokumentasi API tersedia (OpenAPI/Swagger) |

### NFR-UX: Usability
| Kode | Kebutuhan |
|------|-----------|
| NFR-UX-01 | Antarmuka responsif: mobile-first, mendukung layar 320px–1920px |
| NFR-UX-02 | Pengguna dapat menyelesaikan booking dalam maksimal 5 langkah |
| NFR-UX-03 | Semua error message bersifat deskriptif dan memberi panduan pemecahan |
| NFR-UX-04 | Sistem mendukung Bahasa Indonesia sebagai bahasa utama |
| NFR-UX-05 | Elemen interaktif memiliki loading state yang jelas |
| NFR-UX-06 | Navigasi konsisten di semua halaman (sidebar/topbar tidak berubah) |

---
---

# BAB 3 — USER ROLE DESIGN

## 3.1 Definisi Role

### ROLE-01: SUPER ADMIN
Pemilik bisnis atau IT Administrator sistem. Memiliki akses penuh ke seluruh sistem termasuk konfigurasi teknis.

### ROLE-02: ADMIN OPERASIONAL
Staf admin yang mengelola operasional harian: menerima booking, assign teknisi, proses pembayaran, dan laporan.

### ROLE-03: TEKNISI
Staf teknis yang mengerjakan service. Akses terbatas pada pekerjaan yang ditugaskan dan manajemen jadwal pribadi.

### ROLE-04: CUSTOMER
Pelanggan yang menggunakan layanan. Dapat booking service, konsultasi, beli sparepart, dan tracking order.

---

## 3.2 Hak Akses Per Role

### SUPER ADMIN
- Semua hak Admin Operasional
- Manajemen akun admin dan pengaturan role
- Konfigurasi sistem (notifikasi template, payment setting, tax)
- Akses ke audit log lengkap
- Manajemen integrasi (API keys, webhooks)
- Fitur backup dan restore data
- Pengaturan SLA dan threshold bisnis

### ADMIN OPERASIONAL
- Dashboard dengan KPI bisnis lengkap
- CRUD seluruh layanan dan kategori
- Manajemen booking: terima, assign, ubah status, batalkan
- CRUD teknisi dan jadwal teknisi
- CRUD produk, kategori produk, manajemen stok
- Proses order sparepart
- Verifikasi pembayaran
- Manage konsultasi dan remote support
- CRUD data pelanggan
- Ekspor laporan (PDF/Excel)
- Kirim notifikasi manual ke pelanggan

### TEKNISI
- Dashboard personal: daftar tugas hari ini dan mendatang
- Lihat detail booking yang ditugaskan kepadanya
- Update status pekerjaan (In Progress, Completed)
- Input diagnosa, solusi, dan biaya aktual
- Upload foto hasil pekerjaan
- Lihat dan jawab konsultasi yang di-assign
- Atur availability harian
- Lihat riwayat pekerjaan pribadi
- Lihat jadwal pribadi

### CUSTOMER
- Registrasi dan kelola profil akun
- Lihat semua layanan dan harga
- Buat booking service
- Tracking status booking real-time
- Ajukan dan lihat konsultasi
- Beli sparepart (browsing, cart, checkout)
- Lihat riwayat order dan invoice
- Upload bukti pembayaran
- Beri rating dan ulasan
- Lihat notifikasi personal

---

## 3.3 Matriks Permission

```
LEGEND: ✅ = Full Access | 📖 = Read Only | ✏️ = Own Data Only | ❌ = No Access

MODUL                         | SUPER ADMIN | ADMIN | TEKNISI | CUSTOMER
------------------------------|-------------|-------|---------|----------
Dashboard (Bisnis)            |      ✅     |  ✅   |   ❌    |    ❌
Dashboard (Teknisi)           |      ✅     |  ✅   |   ✏️    |    ❌
Dashboard (Customer)          |      ✅     |  ✅   |   ❌    |    ✏️
Manajemen Admin/Role          |      ✅     |  ❌   |   ❌    |    ❌
Manajemen Pelanggan           |      ✅     |  ✅   |   ❌    |    ✏️
Manajemen Teknisi             |      ✅     |  ✅   |   ✏️    |    ❌
Layanan & Kategori            |      ✅     |  ✅   |   📖    |    📖
Booking — Buat                |      ✅     |  ✅   |   ❌    |    ✅
Booking — Lihat Semua         |      ✅     |  ✅   |   ❌    |    ❌
Booking — Lihat Own           |      ✅     |  ✅   |   ✏️    |    ✏️
Booking — Assign Teknisi      |      ✅     |  ✅   |   ❌    |    ❌
Booking — Update Status       |      ✅     |  ✅   |   ✏️    |    ❌
Booking — Input Diagnosa      |      ✅     |  ✅   |   ✏️    |    ❌
Konsultasi — Buat             |      ✅     |  ✅   |   ❌    |    ✅
Konsultasi — Jawab            |      ✅     |  ✅   |   ✏️    |    ❌
Remote Support                |      ✅     |  ✅   |   ✏️    |    📖
Produk — CRUD                 |      ✅     |  ✅   |   ❌    |    ❌
Produk — Lihat                |      ✅     |  ✅   |   ❌    |    ✅
Manajemen Stok                |      ✅     |  ✅   |   ❌    |    ❌
Order Sparepart               |      ✅     |  ✅   |   ❌    |    ✏️
Pembayaran — Konfirmasi       |      ✅     |  ✅   |   ❌    |    ❌
Pembayaran — Upload Bukti     |      ❌     |  ❌   |   ❌    |    ✅
Laporan & Analitik            |      ✅     |  ✅   |   ❌    |    ❌
Pengaturan Sistem             |      ✅     |  ❌   |   ❌    |    ❌
Audit Log                     |      ✅     |  📖   |   ❌    |    ❌
Notifikasi Template           |      ✅     |  ✅   |   ❌    |    ❌
Review & Rating               |      ✅     |  📖   |   📖    |    ✏️
```

---
---

# BAB 4 — USE CASE DIAGRAM

## 4.1 Daftar Use Case

### Actor: CUSTOMER

| Kode | Use Case | Deskripsi |
|------|----------|-----------|
| UC-C01 | Register Akun | Membuat akun baru dengan email/HP |
| UC-C02 | Login | Masuk ke sistem |
| UC-C03 | Kelola Profil | Update data pribadi dan password |
| UC-C04 | Lihat Layanan | Browse katalog layanan tersedia |
| UC-C05 | Buat Booking Service | Memesan layanan service |
| UC-C06 | Tracking Status Service | Memantau perkembangan pekerjaan |
| UC-C07 | Batalkan Booking | Membatalkan pesanan yang belum diproses |
| UC-C08 | Ajukan Konsultasi | Membuat tiket konsultasi kerusakan |
| UC-C09 | Chat Konsultasi | Dialog dengan teknisi di thread konsultasi |
| UC-C10 | Browse Produk/Sparepart | Menjelajahi katalog sparepart |
| UC-C11 | Tambah ke Keranjang | Memasukkan produk ke cart |
| UC-C12 | Checkout & Beli | Menyelesaikan pembelian produk |
| UC-C13 | Upload Bukti Bayar | Mengunggah bukti transfer pembayaran |
| UC-C14 | Lihat Riwayat Service | Melihat semua booking sebelumnya |
| UC-C15 | Lihat Riwayat Pembelian | Melihat semua order sparepart |
| UC-C16 | Beri Rating & Ulasan | Memberikan feedback setelah service selesai |
| UC-C17 | Lihat Notifikasi | Membaca notifikasi sistem |
| UC-C18 | Konversi Konsultasi ke Booking | Lanjutkan konsultasi menjadi booking resmi |

### Actor: TEKNISI

| Kode | Use Case | Deskripsi |
|------|----------|-----------|
| UC-T01 | Login | Masuk ke sistem (role teknisi) |
| UC-T02 | Lihat Dashboard Teknisi | Melihat ringkasan pekerjaan hari ini |
| UC-T03 | Lihat Daftar Penugasan | Melihat semua booking yang ditugaskan |
| UC-T04 | Update Status Pekerjaan | Mengubah status: In Progress, Completed |
| UC-T05 | Input Diagnosa & Solusi | Mengisi form hasil pemeriksaan perangkat |
| UC-T06 | Input Biaya Service | Memasukkan rincian biaya aktual |
| UC-T07 | Upload Foto Hasil Kerja | Melampirkan foto before/after |
| UC-T08 | Jawab Konsultasi | Merespons pertanyaan konsultasi pelanggan |
| UC-T09 | Atur Availability | Mengatur status ketersediaan harian |
| UC-T10 | Lihat Jadwal | Melihat kalender penugasan |
| UC-T11 | Lihat Riwayat Pekerjaan | Melihat pekerjaan yang sudah selesai |

### Actor: ADMIN

| Kode | Use Case | Deskripsi |
|------|----------|-----------|
| UC-A01 | Login Admin | Masuk ke panel admin |
| UC-A02 | Lihat Dashboard Bisnis | Akses KPI dan ringkasan operasional |
| UC-A03 | Kelola Layanan | CRUD kategori dan item layanan |
| UC-A04 | Kelola Booking | Terima, konfirmasi, assign, update booking |
| UC-A05 | Assign Teknisi | Menugaskan teknisi ke booking tertentu |
| UC-A06 | Kelola Pelanggan | View, edit, nonaktifkan akun pelanggan |
| UC-A07 | Kelola Teknisi | CRUD data teknisi, atur jadwal |
| UC-A08 | Monitor Workload Teknisi | Melihat beban kerja tiap teknisi |
| UC-A09 | Kelola Produk | CRUD produk/sparepart |
| UC-A10 | Kelola Stok | Adjustment, restock, lihat inventori |
| UC-A11 | Kelola Order | Proses, konfirmasi, kirim order sparepart |
| UC-A12 | Verifikasi Pembayaran | Konfirmasi atau tolak bukti bayar |
| UC-A13 | Manage Konsultasi | Routing, monitor, reply konsultasi |
| UC-A14 | Kelola Remote Support | Buat dan monitor sesi remote |
| UC-A15 | Lihat Laporan | Akses semua jenis laporan |
| UC-A16 | Ekspor Laporan | Unduh laporan PDF/Excel |
| UC-A17 | Kirim Notifikasi Manual | Broadcast notifikasi ke pelanggan |
| UC-A18 | Kelola Pengaturan Sistem | Konfigurasi notifikasi, template, SLA |

---

## 4.2 Hubungan Antar Use Case

```
«INCLUDE» — Use case wajib memanggil use case lain:
  UC-C05 (Buat Booking) «include» UC-C02 (Login)
  UC-C12 (Checkout) «include» UC-C11 (Tambah Keranjang)
  UC-C13 (Upload Bukti Bayar) «include» UC-C12 (Checkout)
  UC-T04 (Update Status) «include» UC-T01 (Login)

«EXTEND» — Use case opsional yang memperluas use case lain:
  UC-C18 (Konversi Konsultasi ke Booking) «extend» UC-C08 (Ajukan Konsultasi)
  UC-C16 (Rating & Ulasan) «extend» UC-C06 (Tracking Status) — hanya jika Completed
  UC-T07 (Upload Foto) «extend» UC-T05 (Input Diagnosa)
  UC-A05 (Assign Teknisi) «extend» UC-A04 (Kelola Booking)

«GENERALIZATION» — Spesialisasi dari use case umum:
  UC-A03, UC-A09 adalah generalisasi dari pola "Kelola Master Data"
  UC-C14, UC-C15 adalah generalisasi dari "Lihat Riwayat"
```

---
---

# BAB 5 — USER FLOW

## 5.1 Flow: Booking Service

```
┌─────────────────────────────────────────────────────────────────────┐
│                    ALUR BOOKING SERVICE                              │
└─────────────────────────────────────────────────────────────────────┘

CUSTOMER BELUM LOGIN:
[Halaman Beranda] ──> [Klik "Pesan Sekarang"] ──> [Halaman Login]
    │                                                      │
    └──── (Sudah Punya Akun?) ─── Ya ──────────────────────┘
                                  │
                                  Tidak
                                  │
                          [Halaman Register]
                          - Nama Lengkap
                          - Email
                          - No. HP
                          - Password
                          - Verifikasi Email
                                  │
                                  ▼
CUSTOMER SUDAH LOGIN:
[Halaman Login] ──> [Dashboard Customer] ──> [Klik "Pesan Layanan"]
                                                       │
                                                       ▼
                                          ┌────────────────────────┐
                                          │  STEP 1: PILIH LAYANAN  │
                                          │  - Service Laptop       │
                                          │  - Service PC           │
                                          │  - Service Printer      │
                                          │  - Instalasi Software   │
                                          │  - Remote Support       │
                                          │  - Teknisi ke Lokasi    │
                                          │  - Konsultasi           │
                                          └───────────┬────────────┘
                                                       │
                                                       ▼
                                          ┌────────────────────────┐
                                          │  STEP 2: DETAIL MASALAH │
                                          │  - Jenis Perangkat      │
                                          │  - Merk & Model         │
                                          │  - Deskripsi Kerusakan  │
                                          │  - Upload Foto (opt.)   │
                                          └───────────┬────────────┘
                                                       │
                                                       ▼
                                          ┌────────────────────────┐
                                          │  STEP 3: PILIH METODE   │
                                          │  ○ Antar ke Toko       │
                                          │  ○ Teknisi ke Lokasi   │
                                          │     └─ Input Alamat    │
                                          └───────────┬────────────┘
                                                       │
                                                       ▼
                                          ┌────────────────────────┐
                                          │  STEP 4: PILIH JADWAL   │
                                          │  - Kalender Tanggal     │
                                          │  - Slot Waktu Tersedia  │
                                          │    (berdasarkan teknisi │
                                          │     yang available)     │
                                          └───────────┬────────────┘
                                                       │
                                                       ▼
                                          ┌────────────────────────┐
                                          │  STEP 5: RINGKASAN &    │
                                          │  KONFIRMASI             │
                                          │  - Summary semua data   │
                                          │  - Estimasi biaya       │
                                          │  - [Submit Booking]     │
                                          └───────────┬────────────┘
                                                       │
                              ┌────────────────────────┼────────────────────────┐
                              ▼                        ▼                        ▼
                   [Email Konfirmasi         [Notif WA ke         [Notif ke Admin:
                    ke Customer]              Customer]             Booking Baru]
                              │
                              ▼
                   ADMIN MENERIMA BOOKING
                              │
                              ▼
                   [Admin Assign Teknisi] ──> [Notif ke Teknisi]
                              │                       │
                              ▼                       ▼
                   [Status: CONFIRMED]    [Teknisi Terima Tugas]
                              │                       │
                              ▼                       ▼
                   [Notif ke Customer]    [Teknisi Kerjakan Service]
                                                       │
                                                       ▼
                                          [Teknisi Update: IN PROGRESS]
                                                       │
                                                       ▼
                                          [Teknisi Input Diagnosa & Solusi]
                                                       │
                                                       ▼
                                          [Teknisi Input Biaya Aktual]
                                                       │
                                                       ▼
                                          [Teknisi Update: COMPLETED]
                                                       │
                              ┌────────────────────────┼────────────────────────┐
                              ▼                        ▼                        ▼
                   [Invoice Digenerate]    [Notif ke Customer]    [Notif ke Admin]
                              │
                              ▼
                   [Customer Bayar]
                   - Transfer Bank
                   - QRIS
                   - Cash di Toko
                              │
                              ▼
                   [Upload Bukti Bayar] ──> [Admin Verifikasi]
                              │                       │
                              ▼                       ▼
                   [Status: PAID]           [Status: CLOSED]
                              │
                              ▼
                   [Customer Beri Rating & Ulasan]
```

---

## 5.2 Flow: Konsultasi Kerusakan

```
┌─────────────────────────────────────────────────────────────────────┐
│                    ALUR KONSULTASI                                   │
└─────────────────────────────────────────────────────────────────────┘

[Customer Login] ──> [Dashboard] ──> [Menu Konsultasi] ──> [Buat Konsultasi Baru]
                                                                    │
                                             ┌──────────────────────┘
                                             ▼
                                   ┌─────────────────────────┐
                                   │  FORM KONSULTASI:        │
                                   │  - Judul Masalah         │
                                   │  - Kategori Perangkat   │
                                   │  - Deskripsi Detail      │
                                   │  - Upload Foto (maks 3) │
                                   │  - Prioritas (Normal/    │
                                   │    Urgent)               │
                                   └────────────┬────────────┘
                                                │ Submit
                                                ▼
                                   [Sistem auto-assign ke Teknisi]
                                   (berdasarkan: availability,
                                    spesialisasi, workload)
                                                │
                              ┌─────────────────┼─────────────────┐
                              ▼                 ▼                 ▼
                   [Status: OPEN]   [Notif ke Teknisi]  [Email ke Customer]
                              │
                              ▼
                   [Teknisi Baca & Balas]
                              │
                              ▼
                   [Customer Notifikasi & Baca Balasan]
                              │
                        ┌─────┴──────┐
                        ▼            ▼
               [Masalah Selesai]  [Perlu Service Lanjut]
                        │            │
                        ▼            ▼
               [Status: RESOLVED] [Konversi ke Booking]
                                     │
                                     ▼
                                  [UC-C05: Buat Booking Service]
                                  (Data dari konsultasi otomatis terisi)
```

---

## 5.3 Flow: Remote Support

```
┌─────────────────────────────────────────────────────────────────────┐
│                    ALUR REMOTE SUPPORT                               │
└─────────────────────────────────────────────────────────────────────┘

[Customer Hubungi Admin via Portal] ──> [Admin Buat Sesi Remote]
                                                    │
                                                    ▼
                                       [Sistem Generate Kode Sesi]
                                       contoh: RSP-240601-001
                                                    │
                                                    ▼
                                       [Admin Kirim Instruksi ke Customer]
                                       - Instruksi install AnyDesk/TeamViewer
                                       - Kode remote yang perlu dishare
                                                    │
                              ┌─────────────────────┼──────────────────────┐
                              ▼                     ▼                      ▼
                   [Teknisi Terhubung      [Sesi Dimulai:         [Timer Mulai
                    ke Perangkat]           Status = ACTIVE]       Berjalan]
                              │
                              ▼
                   [Teknisi Kerjakan Remote Support]
                              │
                              ▼
                   [Teknisi Input Catatan & Resolusi]
                              │
                              ▼
                   [Teknisi Tutup Sesi]
                   [Status = COMPLETED]
                              │
                              ▼
                   [Sistem Catat Durasi]
                              │
                              ▼
                   [Invoice Digenerate (jika berbayar)]
```

---

## 5.4 Flow: Pembelian Sparepart

```
┌─────────────────────────────────────────────────────────────────────┐
│                    ALUR PEMBELIAN SPAREPART                          │
└─────────────────────────────────────────────────────────────────────┘

[Customer Buka Toko] ──> [Browse/Search Produk]
        │
        ▼
┌─────────────────┐    ┌──────────────────────────────────────┐
│  Filter:         │    │  Halaman Produk:                      │
│  - Kategori      │    │  - Gambar produk                      │
│  - Harga         │    │  - Nama & deskripsi                   │
│  - Kompatibilitas│    │  - Harga jual                         │
│  - Ketersediaan  │    │  - Status stok (Tersedia/Habis)       │
└─────────────────┘    │  - Spesifikasi                        │
                        │  - [Tambah ke Keranjang]              │
                        └──────────────────┬───────────────────┘
                                           │
                                           ▼
                              [Keranjang Belanja]
                              - Review item & qty
                              - Hapus/ubah qty
                              - Subtotal
                                           │
                                           ▼
                              [CHECKOUT]
                              Step 1: Konfirmasi Alamat
                              - Gunakan alamat tersimpan
                              - Input alamat baru
                                           │
                              Step 2: Pilih Pengiriman
                              - Ambil di Toko (gratis)
                              - Pengiriman (JNE/J&T/GoSend)
                                           │
                              Step 3: Review & Bayar
                              - Ringkasan order
                              - Kode promo (opsional)
                              - Total akhir
                              - Pilih Metode Bayar
                                           │
                                           ▼
                              [Order Dibuat → No. Order Digenerate]
                                           │
                              [Customer Upload Bukti Bayar]
                                           │
                              [Admin Konfirmasi Pembayaran]
                                           │
                                     ┌─────┴──────┐
                                     ▼            ▼
                             [Admin Proses]  [Admin Tolak & Hubungi]
                             [Kirim Barang]
                                     │
                                     ▼
                             [Status: SHIPPED + No. Resi]
                                     │
                                     ▼
                             [Customer Konfirmasi Terima]
                                     │
                                     ▼
                             [Status: COMPLETED]
```

---

## 5.5 Flow: Tracking Service

```
[Customer Login] ──> [Dashboard] ──> [Riwayat Service]
                                              │
                                              ▼
                                    [Daftar Booking]
                                    (Bisa filter by status, tanggal)
                                              │
                                              ▼
                                    [Klik Detail Booking]
                                              │
                                    ┌─────────────────────────────────┐
                                    │  DETAIL BOOKING:                 │
                                    │  - No. Order                     │
                                    │  - Layanan yang dipesan          │
                                    │  - Nama Teknisi                  │
                                    │  - Status Saat Ini               │
                                    │                                  │
                                    │  PROGRESS TRACKER:               │
                                    │  ✅ Booking Diterima              │
                                    │  ✅ Konfirmasi Admin              │
                                    │  ✅ Teknisi Ditugaskan            │
                                    │  🔄 Sedang Dikerjakan            │
                                    │  ○ Selesai                       │
                                    │  ○ Pembayaran                    │
                                    │                                  │
                                    │  LOG AKTIVITAS:                  │
                                    │  [09:00] Booking diterima        │
                                    │  [09:15] Dikonfirmasi admin      │
                                    │  [09:20] Teknisi: Budi ditugaskan│
                                    │  [10:30] Teknisi tiba di lokasi  │
                                    │                                  │
                                    │  DIAGNOSA (jika sudah diisi):    │
                                    │  - Masalah: RAM rusak            │
                                    │  - Solusi: Ganti RAM 8GB        │
                                    │  - Estimasi Biaya: Rp 350.000   │
                                    └─────────────────────────────────┘
```

---

## 5.6 Flow: Manajemen Teknisi (Admin)

```
[Admin Login] ──> [Menu Teknisi] ──> [Daftar Teknisi]
                                              │
                                    ┌─────────┴──────────┐
                                    ▼                    ▼
                           [Tambah Teknisi]     [Klik Teknisi Ada]
                           - Data pribadi        │
                           - Spesialisasi        ▼
                           - Upload foto  [Detail Profil Teknisi]
                           - Set role     - Info personal
                                          - Workload hari ini
                                          - Rating rata-rata
                                          - Jumlah job selesai
                                          - Jadwal minggu ini
                                                 │
                                         ┌───────┴───────┐
                                         ▼               ▼
                                 [Assign ke Booking]  [Edit Jadwal]
                                         │               │
                                         ▼               ▼
                                 [Pilih booking   [Kalender view:
                                  unassigned]      Set available/
                                         │         off per hari]
                                         ▼
                                 [Konfirmasi Assign]
                                         │
                                         ▼
                                 [Notif otomatis ke Teknisi]
```

---
---

# BAB 6 — MODUL SISTEM

## 6.1 Peta Modul

```
ITSMS — IT Service Management System
│
├── [M01] Authentication & Authorization
├── [M02] User Management
│   ├── [M02-A] Admin Management
│   ├── [M02-B] Technician Management
│   └── [M02-C] Customer Management
├── [M03] Service Management
│   ├── [M03-A] Service Category
│   └── [M03-B] Service Catalog
├── [M04] Booking Management
│   ├── [M04-A] Booking Creation
│   ├── [M04-B] Booking Assignment
│   ├── [M04-C] Status Management
│   └── [M04-D] Diagnosis & Reporting
├── [M05] Consultation Module
├── [M06] Remote Support Module
├── [M07] Product & Inventory
│   ├── [M07-A] Product Catalog
│   ├── [M07-B] Category Management
│   └── [M07-C] Stock Management
├── [M08] Order Management (Sparepart)
├── [M09] Payment Management
├── [M10] Notification System
├── [M11] Review & Rating
├── [M12] Reporting & Analytics
├── [M13] Dashboard
│   ├── [M13-A] Admin Dashboard
│   ├── [M13-B] Technician Dashboard
│   └── [M13-C] Customer Dashboard
└── [M14] System Settings
```

---

## 6.2 Deskripsi Modul

### M01 — Authentication & Authorization
**Fungsi:** Mengelola identitas pengguna dan hak akses.
**Fitur utama:**
- Login, register, logout
- Email verification
- Password reset via email link
- Role-Based Access Control (RBAC)
- Session management & token rotation
- Rate limiting pada endpoint auth
- Audit log untuk setiap event autentikasi

---

### M02 — User Management

**M02-A: Admin Management**
Kelola akun admin dan super admin: tambah, edit, nonaktifkan, atur permission.

**M02-B: Technician Management**
CRUD data teknisi, upload foto profil, atur spesialisasi (hardware/software/printer), kelola jadwal kerja, lihat performa dan workload, set status availability.

**M02-C: Customer Management**
Lihat, edit, blokir akun pelanggan; lihat riwayat transaksi pelanggan; export daftar pelanggan; segmentasi berdasarkan aktivitas.

---

### M03 — Service Management

**M03-A: Service Category**
Kelola kategori layanan (Service Laptop, Service PC, dll) dengan ikon, deskripsi, dan estimasi harga.

**M03-B: Service Catalog**
Kelola item layanan spesifik di dalam kategori, misalnya dalam "Service Laptop": Ganti LCD, Ganti Keyboard, Ganti Baterai, dll — dengan harga spesifik, durasi estimasi, dan status aktif/nonaktif.

---

### M04 — Booking Management

**M04-A: Booking Creation**
Form booking multi-step untuk customer dan admin. Validasi slot waktu real-time berdasarkan jadwal teknisi.

**M04-B: Booking Assignment**
Panel assign teknisi ke booking: lihat availability teknisi, beban kerja, dan jarak lokasi (jika service ke lokasi). Auto-suggest teknisi paling sesuai.

**M04-C: Status Management**
State machine booking: Pending → Confirmed → Assigned → In Progress → Completed → Closed / Cancelled.
Setiap transisi status memicu notifikasi otomatis.

**M04-D: Diagnosis & Reporting**
Form input diagnosa oleh teknisi: masalah ditemukan, tindakan yang dilakukan, biaya part yang dipakai, biaya jasa, total biaya, foto dokumentasi.

---

### M05 — Consultation Module
**Fungsi:** Portal konsultasi asinkronus antara pelanggan dan teknisi.
**Fitur:**
- Buat tiket konsultasi dengan form + foto
- Thread percakapan (like forum thread)
- Auto-routing ke teknisi berdasarkan spesialisasi
- Tag konsultasi: Hardware, Software, Printer, Jaringan, dll
- Status: Open → In Progress → Resolved → Closed
- Tombol "Jadikan Booking" untuk konversi langsung
- Riwayat konsultasi tersimpan permanen

---

### M06 — Remote Support Module
**Fungsi:** Mencatat dan mengelola sesi dukungan jarak jauh.
**Fitur:**
- Buat sesi remote dengan generate kode unik
- Assign teknisi ke sesi
- Timer sesi (start/stop)
- Form catatan dan resolusi pasca sesi
- Integrasi instruksi AnyDesk/TeamViewer (menampilkan panduan)
- Billing berdasarkan durasi sesi
- Riwayat sesi per pelanggan

---

### M07 — Product & Inventory

**M07-A: Product Catalog**
CRUD produk sparepart: nama, deskripsi, foto (multiple), harga, berat, dimensi, SKU, kategori, status aktif.

**M07-B: Category Management**
Kelola kategori produk: RAM, Storage, LCD Panel, Keyboard, Charger, Processor, dll.

**M07-C: Stock Management**
Real-time stok tracking, threshold alert (low stock notification), log riwayat perubahan stok (restock, penjualan, adjustment), laporan nilai inventori.

---

### M08 — Order Management (Sparepart)
**Fungsi:** E-commerce untuk pembelian sparepart.
**Fitur:**
- Shopping cart dengan perhitungan real-time
- Checkout multi-step
- Pilih metode pengiriman: ambil di toko / kirim
- Kalkulasi ongkos kirim (manual zone-based untuk v1)
- Generate no. order otomatis (format: ORD-YYYYMMDD-XXXX)
- Order status lifecycle: Pending → Paid → Processing → Shipped → Completed / Cancelled
- Cetak invoice digital (PDF)

---

### M09 — Payment Management
**Fungsi:** Pencatatan dan verifikasi seluruh transaksi keuangan.
**Fitur:**
- Multi-reference: payment bisa untuk booking atau order sparepart
- Metode: Transfer Bank, QRIS, Cash
- Upload dan verifikasi bukti bayar
- History transaksi dengan filter
- Rekonsiliasi otomatis (v2: dengan payment gateway)
- Receipt digital otomatis setelah konfirmasi
- Laporan finansial terintegrasi

---

### M10 — Notification System
**Fungsi:** Pusat distribusi notifikasi multi-channel.
**Channel:** In-App, Email (Laravel Mail + SMTP), WhatsApp (Fonnte/WA Business API)
**Fitur:**
- Template notifikasi yang dapat dikonfigurasi
- Queue-based sending untuk performa
- Log pengiriman notifikasi
- Preferensi notifikasi per pengguna
- Retry mechanism untuk pengiriman gagal

**Event Pemicu Notifikasi:**
- Booking baru dibuat
- Booking dikonfirmasi
- Teknisi ditugaskan
- Status booking berubah
- Service selesai + invoice ready
- Pembayaran dikonfirmasi
- Order sparepart dikonfirmasi/dikirim
- Konsultasi mendapat balasan
- Stok produk di bawah threshold (ke admin)

---

### M11 — Review & Rating
**Fungsi:** Sistem feedback pelanggan setelah service selesai.
**Fitur:**
- Rating 1–5 bintang untuk booking yang sudah CLOSED
- Komentar teks (opsional)
- Rating per teknisi (teragregasi ke profil teknisi)
- Admin dapat merespons review
- Tampilan publik review (opsional di halaman layanan)

---

### M12 — Reporting & Analytics
**Fungsi:** Business intelligence untuk pengambilan keputusan.
**Laporan yang tersedia:**
- Revenue: total pendapatan per periode, breakdown service vs produk
- Layanan: booking per kategori, rata-rata waktu penyelesaian
- Teknisi: performance ranking, jumlah job, rating
- Produk: best-seller, slow-moving, nilai stok
- Pelanggan: pelanggan baru vs returning, LTV
- Dashboard KPI: live counter untuk metrik harian
**Format ekspor:** PDF (via DomPDF), Excel (via Maatwebsite/Excel)

---

### M13 — Dashboard (Lihat Bab 9)

---

### M14 — System Settings
**Fungsi:** Konfigurasi global sistem.
**Fitur:**
- Profil bisnis (nama toko, alamat, kontak, logo)
- Konfigurasi notifikasi: aktif/nonaktif per channel
- Template pesan (email & WA) per event
- Pengaturan pembayaran: rekening tujuan, kode QR
- SLA settings: target waktu respons per kategori
- Manajemen zona pengiriman dan ongkir
- Maintenance mode
- Backup & restore (Super Admin)

---
---

# BAB 7 — DATABASE DESIGN

## 7.1 Conceptual Database Design

Sistem ini memiliki domain utama yang saling berhubungan:

**Domain Pengguna** — Semua aktor dalam sistem (users, customers, technicians)
**Domain Layanan** — Definisi layanan yang ditawarkan
**Domain Transaksi Service** — Booking, konsultasi, remote support
**Domain Produk** — Catalog produk dan inventori
**Domain Transaksi Penjualan** — Order dan pembayaran sparepart
**Domain Keuangan** — Seluruh rekaman pembayaran
**Domain Komunikasi** — Notifikasi dan review

---

## 7.2 Logical Database Design — Daftar Entitas & Atribut

### TABEL: users
Tabel utama semua pengguna sistem (polymorphic base).

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | ID unik pengguna |
| name | VARCHAR(100) | NOT NULL | Nama lengkap |
| email | VARCHAR(150) | UNIQUE, NOT NULL | Email login |
| email_verified_at | TIMESTAMP | NULLABLE | Waktu verifikasi email |
| phone | VARCHAR(20) | NULLABLE | Nomor HP (WA) |
| password | VARCHAR(255) | NOT NULL | Hash bcrypt |
| role | ENUM | NOT NULL | 'super_admin','admin','technician','customer' |
| avatar | VARCHAR(255) | NULLABLE | Path foto profil |
| is_active | BOOLEAN | DEFAULT TRUE | Status aktif akun |
| remember_token | VARCHAR(100) | NULLABLE | Token remember me |
| created_at | TIMESTAMP | AUTO | Waktu registrasi |
| updated_at | TIMESTAMP | AUTO | Waktu update terakhir |

---

### TABEL: customer_profiles
Informasi tambahan spesifik pelanggan.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| user_id | BIGINT UNSIGNED | FK → users.id, UNIQUE | Relasi ke users |
| address | TEXT | NULLABLE | Alamat lengkap |
| city | VARCHAR(100) | NULLABLE | Kota |
| district | VARCHAR(100) | NULLABLE | Kecamatan |
| postal_code | VARCHAR(10) | NULLABLE | Kode pos |
| notes | TEXT | NULLABLE | Catatan internal admin |

---

### TABEL: technician_profiles
Informasi tambahan spesifik teknisi.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| user_id | BIGINT UNSIGNED | FK → users.id, UNIQUE | Relasi ke users |
| specializations | JSON | NULLABLE | Array: ['laptop','pc','printer'] |
| status | ENUM | DEFAULT 'available' | 'available','busy','off' |
| bio | TEXT | NULLABLE | Deskripsi singkat teknisi |
| rating_avg | DECIMAL(3,2) | DEFAULT 0 | Rata-rata rating (cache) |
| total_jobs_done | INT UNSIGNED | DEFAULT 0 | Cache jumlah pekerjaan |

---

### TABEL: service_categories
Kategori besar layanan.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| name | VARCHAR(100) | NOT NULL | Nama kategori |
| slug | VARCHAR(120) | UNIQUE, NOT NULL | URL-friendly name |
| description | TEXT | NULLABLE | Deskripsi layanan |
| icon | VARCHAR(100) | NULLABLE | CSS icon class / path |
| price_estimate_min | DECIMAL(12,2) | NULLABLE | Harga estimasi terendah |
| price_estimate_max | DECIMAL(12,2) | NULLABLE | Harga estimasi tertinggi |
| is_active | BOOLEAN | DEFAULT TRUE | Tampilkan ke customer |
| sort_order | SMALLINT | DEFAULT 0 | Urutan tampil |

---

### TABEL: services
Item layanan spesifik dalam suatu kategori.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| category_id | BIGINT UNSIGNED | FK → service_categories.id | Kategori induk |
| name | VARCHAR(150) | NOT NULL | Nama item layanan |
| description | TEXT | NULLABLE | Detail layanan |
| price | DECIMAL(12,2) | NOT NULL | Harga layanan |
| duration_estimate_minutes | SMALLINT | NULLABLE | Estimasi durasi pengerjaan |
| is_active | BOOLEAN | DEFAULT TRUE | |

---

### TABEL: bookings
Inti dari semua pemesanan service.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| booking_number | VARCHAR(30) | UNIQUE, NOT NULL | e.g. BK-20240601-0001 |
| customer_id | BIGINT UNSIGNED | FK → users.id | Pelanggan |
| technician_id | BIGINT UNSIGNED | FK → users.id, NULLABLE | Teknisi (setelah assign) |
| service_category_id | BIGINT UNSIGNED | FK → service_categories.id | |
| service_id | BIGINT UNSIGNED | FK → services.id, NULLABLE | Item layanan spesifik |
| status | ENUM | NOT NULL | pending/confirmed/assigned/in_progress/completed/closed/cancelled |
| device_type | VARCHAR(100) | NOT NULL | Jenis perangkat |
| device_brand | VARCHAR(100) | NULLABLE | Merk perangkat |
| device_model | VARCHAR(100) | NULLABLE | Model perangkat |
| problem_description | TEXT | NOT NULL | Deskripsi kerusakan |
| location_type | ENUM | NOT NULL | 'in_store' / 'on_site' |
| service_address | TEXT | NULLABLE | Alamat (jika on-site) |
| scheduled_date | DATE | NULLABLE | Tanggal yang dipilih |
| scheduled_time | TIME | NULLABLE | Slot waktu yang dipilih |
| actual_start_at | TIMESTAMP | NULLABLE | Waktu mulai aktual |
| actual_end_at | TIMESTAMP | NULLABLE | Waktu selesai aktual |
| diagnosis | TEXT | NULLABLE | Hasil diagnosa teknisi |
| solution_applied | TEXT | NULLABLE | Tindakan yang dilakukan |
| parts_cost | DECIMAL(12,2) | DEFAULT 0 | Biaya spare part |
| service_cost | DECIMAL(12,2) | DEFAULT 0 | Biaya jasa |
| total_cost | DECIMAL(12,2) | DEFAULT 0 | Total tagihan |
| payment_status | ENUM | DEFAULT 'unpaid' | unpaid/uploaded/confirmed/failed |
| admin_notes | TEXT | NULLABLE | Catatan internal admin |
| cancelled_reason | TEXT | NULLABLE | Alasan pembatalan |
| created_at | TIMESTAMP | AUTO | |
| updated_at | TIMESTAMP | AUTO | |

---

### TABEL: booking_photos
Foto yang dilampirkan pada booking (sebelum/sesudah).

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| booking_id | BIGINT UNSIGNED | FK → bookings.id | |
| photo_path | VARCHAR(255) | NOT NULL | Path file foto |
| type | ENUM | NOT NULL | 'before' / 'after' / 'evidence' |
| uploaded_by | BIGINT UNSIGNED | FK → users.id | |
| created_at | TIMESTAMP | AUTO | |

---

### TABEL: booking_status_logs
Log riwayat perubahan status booking.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| booking_id | BIGINT UNSIGNED | FK → bookings.id | |
| from_status | VARCHAR(50) | NULLABLE | Status sebelumnya |
| to_status | VARCHAR(50) | NOT NULL | Status baru |
| changed_by | BIGINT UNSIGNED | FK → users.id | Siapa yang mengubah |
| notes | TEXT | NULLABLE | Catatan perubahan |
| created_at | TIMESTAMP | AUTO | |

---

### TABEL: consultations
Tiket konsultasi masalah perangkat.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| consultation_number | VARCHAR(30) | UNIQUE, NOT NULL | |
| customer_id | BIGINT UNSIGNED | FK → users.id | |
| assigned_technician_id | BIGINT UNSIGNED | FK → users.id, NULLABLE | |
| title | VARCHAR(200) | NOT NULL | Judul masalah |
| description | TEXT | NOT NULL | Detail masalah |
| device_category | VARCHAR(100) | NULLABLE | |
| priority | ENUM | DEFAULT 'normal' | 'normal' / 'urgent' |
| status | ENUM | NOT NULL | open/in_progress/resolved/closed |
| converted_to_booking_id | BIGINT UNSIGNED | FK → bookings.id, NULLABLE | Jika dikonversi |
| created_at | TIMESTAMP | AUTO | |
| updated_at | TIMESTAMP | AUTO | |

---

### TABEL: consultation_messages
Thread percakapan dalam konsultasi.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| consultation_id | BIGINT UNSIGNED | FK → consultations.id | |
| sender_id | BIGINT UNSIGNED | FK → users.id | |
| message | TEXT | NOT NULL | Isi pesan |
| attachment_path | VARCHAR(255) | NULLABLE | File lampiran |
| created_at | TIMESTAMP | AUTO | |

---

### TABEL: remote_support_sessions
Sesi remote support.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| session_code | VARCHAR(30) | UNIQUE, NOT NULL | |
| customer_id | BIGINT UNSIGNED | FK → users.id | |
| technician_id | BIGINT UNSIGNED | FK → users.id, NULLABLE | |
| booking_id | BIGINT UNSIGNED | FK → bookings.id, NULLABLE | Jika dari booking |
| status | ENUM | NOT NULL | pending/active/completed/cancelled |
| issue_description | TEXT | NULLABLE | |
| resolution_notes | TEXT | NULLABLE | |
| started_at | TIMESTAMP | NULLABLE | |
| ended_at | TIMESTAMP | NULLABLE | |
| duration_minutes | SMALLINT | NULLABLE | Kalkulasi otomatis |
| cost | DECIMAL(12,2) | DEFAULT 0 | |
| created_at | TIMESTAMP | AUTO | |

---

### TABEL: product_categories
Kategori sparepart.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| name | VARCHAR(100) | NOT NULL | |
| slug | VARCHAR(120) | UNIQUE | |
| parent_id | BIGINT UNSIGNED | FK → product_categories.id, NULLABLE | Sub-kategori |
| description | TEXT | NULLABLE | |
| is_active | BOOLEAN | DEFAULT TRUE | |

---

### TABEL: products
Katalog produk/sparepart.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| product_category_id | BIGINT UNSIGNED | FK → product_categories.id | |
| sku | VARCHAR(100) | UNIQUE, NOT NULL | Kode produk |
| name | VARCHAR(200) | NOT NULL | |
| slug | VARCHAR(220) | UNIQUE | |
| description | TEXT | NULLABLE | |
| price | DECIMAL(12,2) | NOT NULL | Harga jual |
| cost_price | DECIMAL(12,2) | NULLABLE | Harga beli (internal) |
| stock | INT | DEFAULT 0 | Stok tersedia |
| stock_min_threshold | INT | DEFAULT 5 | Alert jika di bawah ini |
| weight_gram | INT | NULLABLE | Berat (untuk ongkir) |
| is_active | BOOLEAN | DEFAULT TRUE | |
| created_at | TIMESTAMP | AUTO | |
| updated_at | TIMESTAMP | AUTO | |

---

### TABEL: product_images
Gambar produk (multiple).

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| product_id | BIGINT UNSIGNED | FK → products.id | |
| image_path | VARCHAR(255) | NOT NULL | |
| is_primary | BOOLEAN | DEFAULT FALSE | |
| sort_order | SMALLINT | DEFAULT 0 | |

---

### TABEL: stock_logs
Log perubahan stok.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| product_id | BIGINT UNSIGNED | FK → products.id | |
| type | ENUM | NOT NULL | 'in' / 'out' / 'adjustment' |
| quantity | INT | NOT NULL | Jumlah perubahan |
| stock_before | INT | NOT NULL | Stok sebelum |
| stock_after | INT | NOT NULL | Stok sesudah |
| reference_type | VARCHAR(50) | NULLABLE | 'order' / 'manual' / 'booking' |
| reference_id | BIGINT UNSIGNED | NULLABLE | ID dari referensi |
| note | VARCHAR(255) | NULLABLE | Catatan |
| performed_by | BIGINT UNSIGNED | FK → users.id | |
| created_at | TIMESTAMP | AUTO | |

---

### TABEL: orders
Pesanan pembelian sparepart.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| order_number | VARCHAR(30) | UNIQUE, NOT NULL | ORD-YYYYMMDD-XXXX |
| customer_id | BIGINT UNSIGNED | FK → users.id | |
| status | ENUM | NOT NULL | pending/paid/processing/shipped/completed/cancelled |
| subtotal | DECIMAL(12,2) | NOT NULL | |
| shipping_cost | DECIMAL(12,2) | DEFAULT 0 | |
| discount | DECIMAL(12,2) | DEFAULT 0 | |
| total | DECIMAL(12,2) | NOT NULL | |
| payment_status | ENUM | DEFAULT 'unpaid' | unpaid/uploaded/confirmed/failed |
| shipping_method | ENUM | DEFAULT 'pickup' | 'pickup' / 'delivery' |
| shipping_name | VARCHAR(100) | NULLABLE | Nama penerima |
| shipping_phone | VARCHAR(20) | NULLABLE | |
| shipping_address | TEXT | NULLABLE | |
| shipping_city | VARCHAR(100) | NULLABLE | |
| tracking_number | VARCHAR(100) | NULLABLE | Nomor resi |
| notes | TEXT | NULLABLE | |
| cancelled_reason | TEXT | NULLABLE | |
| created_at | TIMESTAMP | AUTO | |
| updated_at | TIMESTAMP | AUTO | |

---

### TABEL: order_items
Detail item dalam order.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| order_id | BIGINT UNSIGNED | FK → orders.id | |
| product_id | BIGINT UNSIGNED | FK → products.id | |
| product_name | VARCHAR(200) | NOT NULL | Snapshot nama saat order |
| product_sku | VARCHAR(100) | NOT NULL | Snapshot SKU |
| quantity | INT | NOT NULL | |
| unit_price | DECIMAL(12,2) | NOT NULL | Harga saat order |
| subtotal | DECIMAL(12,2) | NOT NULL | |

---

### TABEL: payments
Rekaman semua transaksi pembayaran.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| payment_number | VARCHAR(30) | UNIQUE, NOT NULL | PAY-YYYYMMDD-XXXX |
| payable_type | VARCHAR(100) | NOT NULL | 'booking' / 'order' |
| payable_id | BIGINT UNSIGNED | NOT NULL | ID booking atau order |
| customer_id | BIGINT UNSIGNED | FK → users.id | |
| amount | DECIMAL(12,2) | NOT NULL | |
| payment_method | ENUM | NOT NULL | 'transfer_bank'/'qris'/'cash' |
| status | ENUM | DEFAULT 'pending' | pending/uploaded/confirmed/rejected/refunded |
| proof_path | VARCHAR(255) | NULLABLE | Bukti bayar |
| bank_name | VARCHAR(100) | NULLABLE | Nama bank pengirim |
| sender_name | VARCHAR(100) | NULLABLE | Nama pengirim transfer |
| transaction_ref | VARCHAR(100) | NULLABLE | No. referensi transaksi |
| confirmed_by | BIGINT UNSIGNED | FK → users.id, NULLABLE | Admin yang konfirmasi |
| confirmed_at | TIMESTAMP | NULLABLE | |
| reject_reason | TEXT | NULLABLE | |
| paid_at | TIMESTAMP | NULLABLE | |
| created_at | TIMESTAMP | AUTO | |
| updated_at | TIMESTAMP | AUTO | |

---

### TABEL: technician_schedules
Jadwal kerja harian teknisi.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| technician_id | BIGINT UNSIGNED | FK → users.id | |
| date | DATE | NOT NULL | Tanggal jadwal |
| start_time | TIME | NOT NULL | |
| end_time | TIME | NOT NULL | |
| is_available | BOOLEAN | DEFAULT TRUE | |
| notes | VARCHAR(255) | NULLABLE | |
| UNIQUE (technician_id, date) | | | Satu jadwal per hari |

---

### TABEL: reviews
Ulasan dan rating dari pelanggan.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| booking_id | BIGINT UNSIGNED | FK → bookings.id, UNIQUE | Satu review per booking |
| customer_id | BIGINT UNSIGNED | FK → users.id | |
| technician_id | BIGINT UNSIGNED | FK → users.id | |
| rating | TINYINT | NOT NULL | 1–5 |
| comment | TEXT | NULLABLE | |
| admin_reply | TEXT | NULLABLE | |
| created_at | TIMESTAMP | AUTO | |

---

### TABEL: notifications
Notifikasi in-app.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | CHAR(36) | PK (UUID) | |
| user_id | BIGINT UNSIGNED | FK → users.id | |
| type | VARCHAR(100) | NOT NULL | Class notification |
| notifiable_type | VARCHAR(100) | NULLABLE | Model terkait |
| notifiable_id | BIGINT UNSIGNED | NULLABLE | |
| data | JSON | NOT NULL | Payload notifikasi |
| read_at | TIMESTAMP | NULLABLE | |
| created_at | TIMESTAMP | AUTO | |

---

### TABEL: activity_logs
Audit trail semua aksi penting.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| user_id | BIGINT UNSIGNED | FK → users.id, NULLABLE | NULL jika system |
| action | VARCHAR(100) | NOT NULL | e.g. 'booking.status_changed' |
| subject_type | VARCHAR(100) | NULLABLE | Model terkait |
| subject_id | BIGINT UNSIGNED | NULLABLE | |
| old_values | JSON | NULLABLE | Nilai sebelum perubahan |
| new_values | JSON | NULLABLE | Nilai setelah perubahan |
| ip_address | VARCHAR(45) | NULLABLE | |
| user_agent | TEXT | NULLABLE | |
| created_at | TIMESTAMP | AUTO | |

---

### TABEL: settings
Konfigurasi sistem key-value.

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| id | BIGINT UNSIGNED | PK | |
| key | VARCHAR(100) | UNIQUE, NOT NULL | Kunci konfigurasi |
| value | TEXT | NULLABLE | Nilai |
| group | VARCHAR(50) | DEFAULT 'general' | Kelompok setting |
| type | VARCHAR(20) | DEFAULT 'string' | string/boolean/json/integer |
| description | VARCHAR(255) | NULLABLE | Penjelasan setting |

---

## 7.3 Relasi Antar Entitas

| Dari | Ke | Tipe | Keterangan |
|------|----|------|------------|
| users | customer_profiles | 1:1 | Satu user memiliki satu profil customer |
| users | technician_profiles | 1:1 | Satu user memiliki satu profil teknisi |
| users | bookings (customer) | 1:N | Satu customer bisa banyak booking |
| users | bookings (technician) | 1:N | Satu teknisi bisa handle banyak booking |
| service_categories | services | 1:N | Satu kategori memiliki banyak item layanan |
| service_categories | bookings | 1:N | Satu kategori direferensikan banyak booking |
| services | bookings | 1:N | Satu item layanan bisa di-booking berkali-kali |
| bookings | booking_photos | 1:N | Satu booking bisa punya banyak foto |
| bookings | booking_status_logs | 1:N | Satu booking punya history log status |
| bookings | payments | 1:1 | Satu booking punya satu payment record |
| bookings | reviews | 1:1 | Satu booking punya satu ulasan |
| users | consultations (customer) | 1:N | Satu customer bisa banyak konsultasi |
| users | consultations (technician) | 1:N | Satu teknisi bisa handle banyak konsultasi |
| consultations | consultation_messages | 1:N | Satu tiket punya banyak pesan |
| consultations | bookings | 1:1 | Konsultasi opsional dikonversi ke booking |
| users | remote_support_sessions | 1:N | |
| product_categories | products | 1:N | |
| product_categories | product_categories | 1:N (self) | Hierarki kategori |
| products | product_images | 1:N | |
| products | stock_logs | 1:N | |
| products | order_items | 1:N | |
| orders | order_items | 1:N | |
| orders | payments | 1:1 | |
| users | orders | 1:N | |
| users | technician_schedules | 1:N | |
| users | reviews | 1:N | |
| users | notifications | 1:N | |
| users | activity_logs | 1:N | |

---
---

# BAB 8 — ENTITY RELATIONSHIP DIAGRAM (ERD)

## 8.1 ERD — Core Domain (Service Booking)

```
┌──────────────────────────────────────────────────────────────────────────────┐
│                       CORE BOOKING ERD                                        │
└──────────────────────────────────────────────────────────────────────────────┘

┌─────────────────┐         ┌──────────────────────────┐
│    USERS        │         │   SERVICE_CATEGORIES     │
│─────────────────│         │──────────────────────────│
│ PK id           │         │ PK id                    │
│    name         │         │    name                  │
│    email        │         │    slug                  │
│    phone        │         │    price_estimate_min    │
│    password     │         │    price_estimate_max    │
│    role         │         │    is_active             │
│    is_active    │         └─────────────┬────────────┘
└──────┬──────────┘                       │ 1
       │                                  │
       │ 1                                │ N
       │                         ┌────────┴─────────────┐
       │                         │       SERVICES        │
       │                         │───────────────────────│
       │                         │ PK id                 │
       │                         │ FK category_id        │
       │                         │    name               │
       │                         │    price              │
       │                         │    duration_estimate  │
       │                         └────────┬──────────────┘
       │                                  │ 1
       │                                  │
       │                                  │ N
       │       N               ┌──────────┴───────────────────────────┐
       ├───────────────────────│            BOOKINGS                  │
       │  (as customer)        │──────────────────────────────────────│
       │                       │ PK  id                               │
       │  1                    │     booking_number (UNIQUE)          │
       ├───────────────────────│ FK  customer_id → users.id           │
       │  (as technician)  N   │ FK  technician_id → users.id (NULL)  │
       │                       │ FK  service_category_id              │
       │                       │ FK  service_id (NULL)                │
       │                       │     status (ENUM)                    │
       │                       │     device_type, device_brand        │
       │                       │     problem_description              │
       │                       │     location_type                    │
       │                       │     scheduled_date / time            │
       │                       │     diagnosis, solution_applied      │
       │                       │     parts_cost, service_cost         │
       │                       │     total_cost                       │
       │                       │     payment_status                   │
       │                       └──────────┬───────────────────────────┘
       │                                  │ 1
       │              ┌───────────────────┼───────────────────┐
       │              │ 1:N               │ 1:N               │ 1:1
       │              ▼                   ▼                   ▼
       │   ┌──────────────────┐ ┌─────────────────┐ ┌──────────────────┐
       │   │ BOOKING_PHOTOS   │ │BOOKING_STATUS   │ │     PAYMENTS     │
       │   │──────────────────│ │     _LOGS       │ │──────────────────│
       │   │ PK id            │ │─────────────────│ │ PK  id           │
       │   │ FK booking_id    │ │ PK id           │ │     payment_num  │
       │   │ FK uploaded_by   │ │ FK booking_id   │ │     payable_type │
       │   │    photo_path    │ │ FK changed_by   │ │     payable_id   │
       │   │    type          │ │    from_status  │ │ FK  customer_id  │
       │   └──────────────────┘ │    to_status    │ │     amount       │
       │                        │    notes        │ │     method       │
       │                        └─────────────────┘ │     status       │
       │                                             │     proof_path   │
       │                                             └──────────────────┘
       │
       │ 1:1  ┌──────────────────────┐    ┌──────────────────────────┐
       ├──────│  CUSTOMER_PROFILES   │    │   TECHNICIAN_PROFILES    │
       │      │──────────────────────│    │──────────────────────────│
       │      │ PK id                │    │ PK  id                   │
       │      │ FK user_id (UNIQUE)  │    │ FK  user_id (UNIQUE)     │
       │      │    address           │    │     specializations(JSON)│
       │      │    city              │    │     status (ENUM)        │
       │      │    district          │    │     rating_avg           │
       │      └──────────────────────┘    │     total_jobs_done      │
       │                                  └──────────────────────────┘
       │                                             │ 1
       │                                             │ N
       │                                  ┌──────────┴─────────────┐
       │                                  │ TECHNICIAN_SCHEDULES   │
       │                                  │────────────────────────│
       │                                  │ PK id                  │
       │                                  │ FK technician_id       │
       │                                  │    date (UNIQUE pair)  │
       │                                  │    start_time/end_time │
       │                                  │    is_available        │
       │                                  └────────────────────────┘
```

## 8.2 ERD — Product & Order Domain

```
┌──────────────────────────────────────────────────────────────────┐
│                    PRODUCT & ORDER ERD                            │
└──────────────────────────────────────────────────────────────────┘

┌─────────────────────────┐
│   PRODUCT_CATEGORIES    │◄──────────────────┐ self-ref (parent_id)
│─────────────────────────│
│ PK id                   │
│ FK parent_id (NULL)     │
│    name, slug           │
│    is_active            │
└──────────┬──────────────┘
           │ 1
           │ N
    ┌──────┴───────────────────────────────────────┐
    │               PRODUCTS                        │
    │───────────────────────────────────────────────│
    │ PK  id                                        │
    │ FK  product_category_id                       │
    │     sku (UNIQUE)                              │
    │     name, slug, description                   │
    │     price, cost_price                         │
    │     stock, stock_min_threshold                │
    │     is_active                                 │
    └──────────────────┬────────────────────────────┘
                       │ 1
         ┌─────────────┼────────────────┐
         │ 1:N         │ 1:N            │ 1:N
         ▼             ▼                ▼
┌──────────────┐ ┌──────────────┐ ┌────────────────────┐
│PRODUCT_IMAGES│ │  STOCK_LOGS  │ │    ORDER_ITEMS      │
│──────────────│ │──────────────│ │────────────────────│
│ PK id        │ │ PK id        │ │ PK  id             │
│ FK product_id│ │ FK product_id│ │ FK  order_id       │
│    image_path│ │    type      │ │ FK  product_id     │
│    is_primary│ │    quantity  │ │     product_name   │
│    sort_order│ │    stock_bef │ │     quantity       │
└──────────────┘ │    stock_aft │ │     unit_price     │
                 │    ref_type  │ │     subtotal       │
                 │    ref_id    │ └────────┬───────────┘
                 └──────────────┘          │ N
                                           │
                                           │ 1
                                    ┌──────┴──────────────────────┐
                                    │          ORDERS              │
                                    │─────────────────────────────│
                                    │ PK  id                      │
                                    │     order_number (UNIQUE)   │
                                    │ FK  customer_id → users.id  │
                                    │     status (ENUM)           │
                                    │     subtotal, shipping_cost │
                                    │     total                   │
                                    │     payment_status          │
                                    │     shipping_method         │
                                    │     shipping_address...     │
                                    │     tracking_number         │
                                    └──────────────────────────────┘
                                                │ 1
                                                │ 1
                                         ┌──────▼────────────────┐
                                         │      PAYMENTS          │
                                         │ (polymorphic via       │
                                         │  payable_type/id)      │
                                         └────────────────────────┘
```

## 8.3 ERD — Consultation & Support Domain

```
┌──────────────────────────────────────────────────────────────────┐
│                CONSULTATION & SUPPORT ERD                         │
└──────────────────────────────────────────────────────────────────┘

      USERS (customer)            USERS (technician)
           │ 1                           │ 1
           │ N                           │ N
           └──────────┬──────────────────┘
                      ▼
          ┌────────────────────────────────────┐
          │          CONSULTATIONS              │
          │────────────────────────────────────│
          │ PK  id                             │
          │     consultation_number (UNIQUE)   │
          │ FK  customer_id                    │
          │ FK  assigned_technician_id (NULL)  │
          │     title, description             │
          │     device_category                │
          │     priority (ENUM)                │
          │     status (ENUM)                  │
          │ FK  converted_to_booking_id (NULL) │──────► BOOKINGS
          └────────────────────────────────────┘
                      │ 1
                      │ N
           ┌──────────▼──────────────┐
           │  CONSULTATION_MESSAGES  │
           │─────────────────────────│
           │ PK  id                  │
           │ FK  consultation_id     │
           │ FK  sender_id → users   │
           │     message             │
           │     attachment_path     │
           │     created_at          │
           └─────────────────────────┘

      USERS (customer)            USERS (technician)
           │ 1                           │ 1
           │ N                           │ N
           └──────────┬──────────────────┘
                      ▼
       ┌──────────────────────────────────────┐
       │      REMOTE_SUPPORT_SESSIONS          │
       │──────────────────────────────────────│
       │ PK  id                               │
       │     session_code (UNIQUE)            │
       │ FK  customer_id                      │
       │ FK  technician_id (NULL)             │
       │ FK  booking_id (NULL)                │
       │     status, issue_description        │
       │     resolution_notes                 │
       │     started_at, ended_at             │
       │     duration_minutes, cost           │
       └──────────────────────────────────────┘
```

---

## 8.4 Alasan Desain Relasi

| Keputusan | Alasan |
|-----------|--------|
| `users` sebagai tabel terpusat dengan kolom `role` | Menghindari duplikasi data login, memudahkan manajemen autentikasi terpusat, satu user hanya punya satu akun meski punya dua peran |
| Profil customer & teknisi di tabel terpisah | Separation of concern; tidak semua kolom relevan untuk semua role. Mudah di-extend tanpa mengubah tabel `users` |
| `payments` menggunakan polymorphic (`payable_type/id`) | Satu tabel payment menangani pembayaran booking DAN order sparepart, mencegah redundansi tabel dan menyederhanakan laporan keuangan |
| `booking_status_logs` sebagai tabel terpisah | Audit trail lengkap; mengetahui siapa mengubah status kapan sangat krusial untuk dispute resolution |
| `order_items` snapshot `product_name` & `product_sku` | Jika produk dihapus atau harga berubah, data historis order tetap akurat — prinsip immutable order history |
| `stock_logs` sebagai tabel terpisah | Inventori audit yang lengkap; memungkinkan rekonstruksi stok di titik waktu manapun |
| `consultations` memiliki FK ke `bookings` (nullable) | Mendukung use case konversi konsultasi ke booking tanpa menghapus data konsultasi asli |
| `product_categories` self-referential | Memungkinkan hierarki kategori (misalnya: Sparepart Laptop → RAM Laptop → DDR4) tanpa batasan kedalaman level |

---
---

# BAB 9 — DASHBOARD DESIGN

## 9.1 Admin Dashboard

### Layout Utama Admin
```
╔══════════════════════════════════════════════════════════════════════════╗
║  [LOGO TOKO]   IT Service Pro            [🔔 3]  [Admin ▼]  [Logout]    ║
╠════════════╦═════════════════════════════════════════════════════════════╣
║            ║                                                             ║
║  SIDEBAR   ║              KONTEN AREA (MAIN)                            ║
║            ║                                                             ║
║ 📊 Dashboard║  ┌─────────┐ ┌─────────┐ ┌─────────┐ ┌─────────┐        ║
║ 📋 Booking  ║  │ Booking │ │Pendapat │ │Teknisi  │ │ Order   │        ║
║ 💬 Konsul   ║  │ Hari Ini│ │ an Bulan│ │ Aktif   │ │ Pending │        ║
║ 🖥️ Remote   ║  │   24    │ │ 8.4 Jt  │ │   5/7   │ │    8    │        ║
║ 👥 Pelanggan║  │ +12% ↑  │ │ +5% ↑   │ │         │ │         │        ║
║ 🔧 Teknisi  ║  └─────────┘ └─────────┘ └─────────┘ └─────────┘        ║
║ 📦 Produk   ║                                                             ║
║ 🏪 Stok     ║  ┌──────────────────────────────┐ ┌────────────────────┐  ║
║ 🛒 Order    ║  │   GRAFIK PENDAPATAN           │ │  BOOKING TERBARU  │  ║
║ 💳 Bayar    ║  │   (Line Chart 30 hari)        │ │  #BK-001 Pending  │  ║
║ 📊 Laporan  ║  │                               │ │  #BK-002 Progres  │  ║
║ ⚙️ Setting  ║  │   [grafik interaktif]         │ │  #BK-003 Selesai  │  ║
║             ║  │                               │ │  [Lihat Semua]    │  ║
║             ║  └──────────────────────────────┘ └────────────────────┘  ║
║             ║                                                             ║
║             ║  ┌──────────────────────┐ ┌─────────────────────────────┐ ║
║             ║  │  WORKLOAD TEKNISI    │ │   STOK MENIPIS (Alert!)     │ ║
║             ║  │  Budi    ████░ 4/5   │ │  ⚠ RAM DDR4 8GB: 2 pcs     │ ║
║             ║  │  Andi    ██░░░ 2/5   │ │  ⚠ Charger HP: 1 pcs       │ ║
║             ║  │  Sari    ███░░ 3/5   │ │  ⚠ LCD 14" FHD: 3 pcs      │ ║
║             ║  │  [Kelola Jadwal]     │ │  [Kelola Stok]              │ ║
║             ║  └──────────────────────┘ └─────────────────────────────┘ ║
╚════════════╩═════════════════════════════════════════════════════════════╝
```

### Halaman Manajemen Booking (Admin)
```
╔═══════════════════════════════════════════════════════════════════════════╗
║  Manajemen Booking                              [+ Tambah Booking Manual] ║
╠═══════════════════════════════════════════════════════════════════════════╣
║  Filter: [Status ▼] [Kategori ▼] [Teknisi ▼] [Tanggal: dd/mm - dd/mm]  ║
╠══════╦═══════════╦══════════╦══════════╦═══════════╦══════════╦══════════╣
║  No  ║  No.Order ║ Customer ║ Layanan  ║  Status   ║ Teknisi  ║  Aksi    ║
╠══════╬═══════════╬══════════╬══════════╬═══════════╬══════════╬══════════╣
║  1   ║ BK-0001   ║ Budi S.  ║ Srv Laptop║ 🟡 Pending║   -      ║[Assign] ║
║  2   ║ BK-0002   ║ Ani W.   ║ Srv PC   ║ 🔵 Progres║ Andi T.  ║[Detail] ║
║  3   ║ BK-0003   ║ Doni P.  ║ Instalasi║ ✅ Selesai║ Sari M.  ║[Invoice]║
╚══════╩═══════════╩══════════╩══════════╩═══════════╩══════════╩══════════╝
```

---

## 9.2 Teknisi Dashboard

```
╔══════════════════════════════════════════════════════════════════════════╗
║  [LOGO]  IT Service Pro — Teknisi Portal       [🔔] [Andi Prasetyo ▼]   ║
╠════════════╦═════════════════════════════════════════════════════════════╣
║            ║                                                             ║
║ 📋 Tugasku ║  Selamat Datang, Andi! 👋   Status: 🟢 Tersedia            ║
║ 📅 Jadwal  ║                                                             ║
║ 💬 Konsul  ║  ┌─────────┐ ┌─────────┐ ┌─────────┐                      ║
║ ⭐ Review  ║  │ Tugas   │ │Selesai  │ │Rating   │                      ║
║ 👤 Profil  ║  │Hari Ini │ │ Minggu  │ │  Avg    │                      ║
║            ║  │   3     │ │   12    │ │  4.8 ⭐  │                      ║
║            ║  └─────────┘ └─────────┘ └─────────┘                      ║
║            ║                                                             ║
║            ║  PENUGASAN HARI INI (Senin, 1 Juni 2026)                  ║
║            ║  ┌────────────────────────────────────────────────────┐   ║
║            ║  │ 09:00 │ BK-0045 │ Budi S. │ Srv Laptop │ 🏠 Toko  │   ║
║            ║  │        │ Problem: Laptop tidak menyala             │   ║
║            ║  │        │ Asus X415 — [🔄 Update Status] [📋 Detail]│   ║
║            ║  ├────────────────────────────────────────────────────┤   ║
║            ║  │ 11:00 │ BK-0047 │ Dini L. │ Srv Printer│ 📍 Lokasi│   ║
║            ║  │        │ Problem: Printer paper jam                │   ║
║            ║  │        │ Epson L3150 — [🔄 Update Status]         │   ║
║            ║  ├────────────────────────────────────────────────────┤   ║
║            ║  │ 14:00 │ BK-0050 │ Rudi W. │ Instalasi  │ 🏠 Toko  │   ║
║            ║  │        │ Install Windows 11 + Driver               │   ║
║            ║  │        │ [🔄 Update Status]                        │   ║
║            ║  └────────────────────────────────────────────────────┘   ║
║            ║                                                             ║
║            ║  KONSULTASI MENUNGGU JAWABAN (2)                          ║
║            ║  ┌────────────────────────────────────────────────────┐   ║
║            ║  │ 🔵 CS-001 │ Laptop overheat saat gaming │ [Jawab] │   ║
║            ║  │ 🔵 CS-002 │ PC tidak detect HDD         │ [Jawab] │   ║
║            ║  └────────────────────────────────────────────────────┘   ║
╚════════════╩═════════════════════════════════════════════════════════════╝
```

---

## 9.3 Customer Dashboard

```
╔══════════════════════════════════════════════════════════════════════════╗
║  [LOGO]  IT Service Pro                    [🔔 1]  [Budi S. ▼]          ║
╠══════════════════════════════════════════════════════════════════════════╣
║                                                                          ║
║  Hi, Budi Santoso! 👋   Perangkatmu butuh bantuan? Kami siap!           ║
║                                                                          ║
║  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  ┌─────────────┐  ║
║  │ 🔧 Pesan    │  │ 💬 Konsultasi│  │ 📦 Sparepart │  │ 🖥️ Remote   │  ║
║  │  Service    │  │  Gratis      │  │  Toko        │  │  Support    │  ║
║  └──────────────┘  └──────────────┘  └──────────────┘  └─────────────┘  ║
║                                                                          ║
║  SERVICE AKTIF SAYA                                                      ║
║  ┌──────────────────────────────────────────────────────────────────┐   ║
║  │ BK-0045 │ Service Laptop Asus X415 │ 🔵 Sedang Dikerjakan       │   ║
║  │  Teknisi: Andi P.  │  Estimasi selesai: Hari ini pkl 11.00       │   ║
║  │  [🔍 Tracking Detail]                                            │   ║
║  └──────────────────────────────────────────────────────────────────┘   ║
║                                                                          ║
║  RIWAYAT SERVICE TERBARU                    [Lihat Semua →]             ║
║  ┌──────────┬──────────────┬───────────┬──────────────┬──────────────┐  ║
║  │ BK-0038  │ Instalasi    │ 2 Jun 26  │ ✅ Selesai   │ ⭐ 5/5      │  ║
║  │ BK-0029  │ Service PC   │ 15 Mei 26 │ ✅ Selesai   │ ⭐ 4/5      │  ║
║  └──────────┴──────────────┴───────────┴──────────────┴──────────────┘  ║
║                                                                          ║
║  ORDER SPAREPART TERBARU                    [Lihat Semua →]             ║
║  ┌──────────┬──────────────────┬────────────┬──────────────────────┐    ║
║  │ ORD-001  │ RAM DDR4 8GB     │ Rp 250.000 │ 🚚 Dalam Pengiriman  │    ║
║  └──────────┴──────────────────┴────────────┴──────────────────────┘    ║
╚══════════════════════════════════════════════════════════════════════════╝
```

---
---

# BAB 10 — UI/UX DESIGN

## 10.1 Design System

### Palet Warna
```
PRIMARY       #1A73E8  — Biru profesional (CTA utama, link, aksen)
PRIMARY DARK  #1558B0  — Hover state primary
SECONDARY     #FF6B35  — Oranye energik (badge penting, harga)
SUCCESS       #28A745  — Hijau (status selesai, konfirmasi)
WARNING       #FFC107  — Kuning (status pending, perhatian)
DANGER        #DC3545  — Merah (error, cancel, alert)
INFO          #17A2B8  — Biru muda (info tambahan)
DARK          #1F2937  — Teks utama, sidebar background
GRAY-700      #374151  — Teks sekunder
GRAY-400      #9CA3AF  — Placeholder, disabled
GRAY-100      #F3F4F6  — Background tabel, card genap
WHITE         #FFFFFF  — Background utama
```

### Tipografi
```
FONT FAMILY:
  Display/Heading : "Plus Jakarta Sans" (Google Fonts) — Karakter modern, tegas
  Body/UI         : "Inter" (Google Fonts) — Sangat readable untuk UI
  Code/Mono       : "JetBrains Mono" — Untuk kode/nomor order

TYPE SCALE:
  h1  : 2.25rem (36px) | weight: 700
  h2  : 1.875rem (30px) | weight: 700
  h3  : 1.5rem (24px)   | weight: 600
  h4  : 1.25rem (20px)  | weight: 600
  body-lg : 1.125rem (18px) | weight: 400
  body    : 1rem (16px)     | weight: 400
  body-sm : 0.875rem (14px) | weight: 400
  caption : 0.75rem (12px)  | weight: 400

LINE HEIGHT: 1.6 untuk paragraf, 1.3 untuk judul
```

### Spacing & Layout
```
BASE UNIT: 4px
Spacing scale: 4 | 8 | 12 | 16 | 20 | 24 | 32 | 40 | 48 | 64 | 80 | 96

BORDER RADIUS:
  sm  : 4px  (badge, input kecil)
  md  : 8px  (card, tombol)
  lg  : 12px (modal, card besar)
  xl  : 16px (hero card)
  full: 9999px (pill badge, avatar)

SHADOW:
  sm  : 0 1px 2px rgba(0,0,0,0.05)
  md  : 0 4px 6px rgba(0,0,0,0.07)
  lg  : 0 10px 15px rgba(0,0,0,0.1)
  xl  : 0 20px 25px rgba(0,0,0,0.15)
```

---

## 10.2 Wireframe — Halaman Booking (Customer)

```
╔══════════════════════════════════════════════════════════════════════╗
║  [LOGO] IT Service Pro     [Layanan] [Toko] [Tracking] [Login]       ║
╠══════════════════════════════════════════════════════════════════════╣
║                                                                      ║
║    ── Pesan Layanan Service ──────────────────────────────────────   ║
║                                                                      ║
║    STEP INDICATOR:                                                   ║
║    ①─────────②─────────③─────────④─────────⑤                       ║
║    Layanan  Detail   Metode   Jadwal   Konfirm                       ║
║                                                                      ║
║    ┌──────────────────────────────────────────────────────────┐     ║
║    │  PILIH KATEGORI LAYANAN                                   │     ║
║    │                                                           │     ║
║    │  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐   │     ║
║    │  │  💻           │  │  🖥️           │  │  🖨️           │   │     ║
║    │  │  Service     │  │  Service PC  │  │  Service     │   │     ║
║    │  │  Laptop      │  │  Komputer    │  │  Printer     │   │     ║
║    │  │ Mulai 75rb   │  │ Mulai 85rb   │  │ Mulai 65rb   │   │     ║
║    │  └──────────────┘  └──────────────┘  └──────────────┘   │     ║
║    │  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐   │     ║
║    │  │  💾           │  │  🌐           │  │  🔧           │   │     ║
║    │  │  Instalasi   │  │  Remote      │  │  Teknisi ke  │   │     ║
║    │  │  Software    │  │  Support     │  │  Lokasi      │   │     ║
║    │  │ Mulai 50rb   │  │ Mulai 100rb  │  │ Mulai 150rb  │   │     ║
║    │  └──────────────┘  └──────────────┘  └──────────────┘   │     ║
║    └──────────────────────────────────────────────────────────┘     ║
║                                                                      ║
║                                    [Lanjut →]                        ║
╚══════════════════════════════════════════════════════════════════════╝
```

## 10.3 Wireframe — Halaman Tracking (Customer)

```
╔══════════════════════════════════════════════════════════════════════╗
║  STATUS BOOKING: BK-20260601-0045                                    ║
║  Layanan: Service Laptop Asus X415 • Teknisi: Andi Prasetyo          ║
╠══════════════════════════════════════════════════════════════════════╣
║                                                                      ║
║  TRACKER PROGRESS:                                                   ║
║  ●────────●────────●────────●────────○────────○                     ║
║  ✅Terima  ✅Konfirm ✅Assign  🔵Progres ○Selesai ○Bayar              ║
║                                                                      ║
║  LOG AKTIVITAS:                                                      ║
║  ┌────────────────────────────────────────────────────────────┐     ║
║  │ 🟢 09:00  Booking diterima sistem                          │     ║
║  │ 🟢 09:15  Dikonfirmasi oleh Admin                          │     ║
║  │ 🟢 09:20  Teknisi Andi Prasetyo ditugaskan                 │     ║
║  │ 🔵 10:30  Teknisi tiba dan mulai pengerjaan                │     ║
║  └────────────────────────────────────────────────────────────┘     ║
║                                                                      ║
║  DETAIL DIAGNOSA (Baru Diisi):                                       ║
║  ┌────────────────────────────────────────────────────────────┐     ║
║  │  Masalah    : RAM longgar, thermal paste kering            │     ║
║  │  Tindakan   : Reposisi RAM, clean + repaste heatsink       │     ║
║  │  Part       : Thermal paste Arctic MX-4 — Rp 45.000       │     ║
║  │  Biaya Jasa : Rp 80.000                                    │     ║
║  │  Total      : Rp 125.000                                   │     ║
║  └────────────────────────────────────────────────────────────┘     ║
╚══════════════════════════════════════════════════════════════════════╝
```

## 10.4 Komponen UI Library

```
TOMBOL (Button):
  Primary   : bg-blue-600, text-white, rounded-lg, px-5 py-2.5
  Secondary : bg-gray-100, text-gray-700, border border-gray-300
  Danger    : bg-red-600, text-white
  Ghost     : bg-transparent, text-blue-600, hover:bg-blue-50

STATUS BADGE:
  Pending    : bg-yellow-100 text-yellow-800
  Confirmed  : bg-blue-100 text-blue-800
  In Progress: bg-indigo-100 text-indigo-800
  Completed  : bg-green-100 text-green-800
  Cancelled  : bg-red-100 text-red-800
  Paid       : bg-emerald-100 text-emerald-800

CARD: bg-white rounded-xl shadow-md p-6 border border-gray-100

INPUT FIELD:
  Normal : border border-gray-300 rounded-lg px-4 py-3
  Focus  : ring-2 ring-blue-500 border-blue-500
  Error  : border-red-500 ring-red-200

TABEL: header bg-gray-50, row-hover bg-blue-50/30, zebra gray-50/50

NAVIGASI SIDEBAR:
  Width: 256px (collapsed: 72px)
  Active item: bg-blue-50 text-blue-700 border-l-4 border-blue-600
  Inactive: text-gray-600 hover:bg-gray-50

NOTIFIKASI TOAST:
  Success: bg-green-50 border-green-200 icon text-green-600
  Error  : bg-red-50 border-red-200
  Warning: bg-yellow-50 border-yellow-200
  Info   : bg-blue-50 border-blue-200
  Posisi : top-right, z-50, auto-dismiss 4 detik
```

## 10.5 Navigasi & Struktur Halaman

```
HALAMAN PUBLIK (Guest):
/ ──────────────────────── Landing Page (hero, layanan, harga, testimonial)
/services ──────────────── Halaman Layanan Lengkap
/products ──────────────── Toko Sparepart
/products/{slug} ───────── Detail Produk
/track ──────────────────── Quick Tracking (input no. order tanpa login)
/contact ────────────────── Kontak & Lokasi
/register ───────────────── Registrasi Customer
/login ──────────────────── Login Semua Role

CUSTOMER AREA (Auth: customer):
/dashboard ──────────────── Dashboard Customer
/bookings/create ────────── Form Booking Baru
/bookings ───────────────── Riwayat Booking
/bookings/{id} ──────────── Detail & Tracking Booking
/consultations ──────────── Daftar Konsultasi
/consultations/{id} ─────── Thread Konsultasi
/orders ─────────────────── Riwayat Order Sparepart
/cart ───────────────────── Keranjang Belanja
/checkout ───────────────── Halaman Checkout
/profile ────────────────── Profil Customer

ADMIN AREA (Auth: admin/super_admin):
/admin/dashboard ─────────── Admin Dashboard
/admin/bookings ──────────── Kelola Booking
/admin/bookings/{id} ──────── Detail + Assign Teknisi
/admin/customers ─────────── Kelola Customer
/admin/technicians ───────── Kelola Teknisi
/admin/schedules ─────────── Jadwal Teknisi
/admin/services ──────────── Kelola Layanan
/admin/consultations ──────── Kelola Konsultasi
/admin/remote-support ──────── Kelola Remote Support
/admin/products ──────────── Kelola Produk
/admin/inventory ─────────── Manajemen Stok
/admin/orders ────────────── Kelola Order Sparepart
/admin/payments ──────────── Verifikasi Pembayaran
/admin/reports ───────────── Laporan & Analitik
/admin/notifications ──────── Template Notifikasi
/admin/settings ──────────── Pengaturan Sistem
/admin/audit-logs ────────── Audit Log (Super Admin)

TEKNISI AREA (Auth: technician):
/technician/dashboard ──── Dashboard Teknisi
/technician/jobs ───────── Daftar Penugasan
/technician/jobs/{id} ──── Detail + Update Status
/technician/consultations ─ Konsultasi yang Di-assign
/technician/schedule ────── Jadwal Pribadi
/technician/history ────── Riwayat Pekerjaan Selesai
/technician/profile ────── Profil & Setting
```

---
---

# BAB 11 — SYSTEM ARCHITECTURE

## 11.1 Overview Arsitektur

```
┌─────────────────────────────────────────────────────────────────────┐
│                        SYSTEM ARCHITECTURE                           │
│                                                                     │
│  ┌─────────────┐    ┌─────────────┐    ┌─────────────────────────┐ │
│  │  Web Browser│    │ Mobile App  │    │  WhatsApp API (Webhook) │ │
│  │  (Customer) │    │  (Teknisi)  │    │                         │ │
│  └──────┬──────┘    └──────┬──────┘    └──────────────┬──────────┘ │
│         │                  │                           │            │
│         └──────────────────┴───────────────────────────┘           │
│                             │ HTTPS                                  │
│                      ┌──────▼──────┐                                │
│                      │    NGINX    │  (Reverse Proxy + SSL)         │
│                      └──────┬──────┘                                │
│                             │                                        │
│                      ┌──────▼──────────────────────────────┐        │
│                      │         LARAVEL APPLICATION          │        │
│                      │         (PHP 8.3, Laravel 11)        │        │
│                      │                                      │        │
│                      │  ┌──────────┐  ┌─────────────────┐  │        │
│                      │  │  Routes  │  │   Middleware     │  │        │
│                      │  │ (web/api)│  │ (Auth/Policy/    │  │        │
│                      │  └──────┬───┘  │  CSRF/Rate Limit)│  │        │
│                      │         │      └─────────────────┘  │        │
│                      │  ┌──────▼───┐                        │        │
│                      │  │Controller│                        │        │
│                      │  └──────┬───┘                        │        │
│                      │  ┌──────▼───┐                        │        │
│                      │  │ Service  │ (Business Logic)       │        │
│                      │  │  Layer   │                        │        │
│                      │  └──────┬───┘                        │        │
│                      │  ┌──────▼───┐                        │        │
│                      │  │Repository│ (Data Access)          │        │
│                      │  │  Layer   │                        │        │
│                      │  └──────┬───┘                        │        │
│                      │  ┌──────▼───┐                        │        │
│                      │  │  Model   │ (Eloquent ORM)         │        │
│                      │  └──────────┘                        │        │
│                      └──────────────────────────────────────┘        │
│                             │                                         │
│          ┌──────────────────┼───────────────────┐                   │
│          │                  │                   │                   │
│   ┌──────▼──────┐  ┌────────▼────────┐  ┌──────▼────────────────┐  │
│   │  MySQL 8.0  │  │  Redis Cache    │  │  File Storage          │  │
│   │  (Primary + │  │  (Session,      │  │  (MinIO / S3 /         │  │
│   │   Replica)  │  │   Cache, Queue) │  │   Cloudflare R2)       │  │
│   └─────────────┘  └─────────────────┘  └────────────────────────┘  │
│                                                                     │
│                     ┌───────────────────┐                           │
│                     │   QUEUE WORKERS   │                           │
│                     │  (Laravel Horizon) │                           │
│                     │  - Email dispatch  │                           │
│                     │  - WA notification │                           │
│                     │  - Report generate │                           │
│                     │  - Stock alerts    │                           │
│                     └───────────────────┘                           │
└─────────────────────────────────────────────────────────────────────┘
```

---

## 11.2 Folder Structure Laravel

```
laravel-project/
│
├── app/
│   ├── Console/
│   │   └── Commands/              ← Artisan commands (backup, cleanup, alert)
│   │
│   ├── Exceptions/
│   │   └── Handler.php            ← Custom exception handler
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/             ← Controllers khusus admin
│   │   │   │   ├── BookingController.php
│   │   │   │   ├── TechnicianController.php
│   │   │   │   ├── ProductController.php
│   │   │   │   ├── ReportController.php
│   │   │   │   └── SettingController.php
│   │   │   ├── Auth/              ← Login, register, verify email
│   │   │   ├── Customer/          ← Controllers customer portal
│   │   │   │   ├── BookingController.php
│   │   │   │   ├── ConsultationController.php
│   │   │   │   ├── OrderController.php
│   │   │   │   └── ProfileController.php
│   │   │   ├── Technician/        ← Controllers portal teknisi
│   │   │   │   ├── JobController.php
│   │   │   │   ├── ScheduleController.php
│   │   │   │   └── ConsultationController.php
│   │   │   └── Api/               ← API endpoints (mobile/webhook)
│   │   │
│   │   ├── Middleware/
│   │   │   ├── CheckRole.php       ← Verifikasi role user
│   │   │   ├── CheckActive.php     ← User aktif/nonaktif
│   │   │   └── ThrottleRequests.php
│   │   │
│   │   └── Requests/              ← Form Request Validation
│   │       ├── StoreBookingRequest.php
│   │       ├── StoreOrderRequest.php
│   │       └── ...
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Booking.php
│   │   ├── Consultation.php
│   │   ├── Product.php
│   │   ├── Order.php
│   │   ├── Payment.php
│   │   └── ...
│   │
│   ├── Services/                   ← Business Logic Layer
│   │   ├── BookingService.php      ← assign teknisi, update status, etc.
│   │   ├── ConsultationService.php
│   │   ├── OrderService.php        ← proses checkout, stok deduction
│   │   ├── PaymentService.php      ← konfirmasi, receipt
│   │   ├── NotificationService.php ← dispatch multi-channel
│   │   ├── ReportService.php       ← kalkulasi dan generate laporan
│   │   └── StockService.php        ← stock in/out, alert
│   │
│   ├── Repositories/               ← Data Access Layer
│   │   ├── Contracts/              ← Interface definitions
│   │   │   ├── BookingRepositoryInterface.php
│   │   │   └── ...
│   │   ├── BookingRepository.php
│   │   ├── TechnicianRepository.php
│   │   ├── ProductRepository.php
│   │   └── ...
│   │
│   ├── Policies/                   ← Authorization Policies
│   │   ├── BookingPolicy.php       ← Siapa boleh lihat/edit booking
│   │   ├── OrderPolicy.php
│   │   └── ConsultationPolicy.php
│   │
│   ├── Events/                     ← Domain Events
│   │   ├── BookingStatusChanged.php
│   │   ├── PaymentConfirmed.php
│   │   └── StockLow.php
│   │
│   ├── Listeners/                  ← Event Listeners
│   │   ├── SendBookingNotification.php
│   │   ├── UpdateTechnicianWorkload.php
│   │   └── SendStockAlertToAdmin.php
│   │
│   ├── Jobs/                       ← Queue Jobs
│   │   ├── SendEmailNotification.php
│   │   ├── SendWhatsAppMessage.php
│   │   ├── GenerateMonthlyReport.php
│   │   └── CheckLowStockProducts.php
│   │
│   ├── Notifications/              ← Laravel Notifications
│   │   ├── BookingConfirmed.php
│   │   ├── TechnicianAssigned.php
│   │   ├── ServiceCompleted.php
│   │   └── PaymentReceived.php
│   │
│   └── Observers/                  ← Model Observers
│       ├── BookingObserver.php     ← Auto-log status, update stats
│       └── OrderObserver.php
│
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── services.php               ← WA API, payment gateway config
│   └── itsms.php                  ← Custom config (SLA, business rules)
│
├── database/
│   ├── migrations/                ← Semua migrasi terurut
│   ├── seeders/                   ← Data awal & demo data
│   └── factories/                 ← Factory untuk testing
│
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── app.blade.php       ← Layout utama (public)
│   │   │   ├── admin.blade.php     ← Layout admin
│   │   │   ├── technician.blade.php
│   │   │   └── customer.blade.php
│   │   ├── admin/
│   │   ├── customer/
│   │   ├── technician/
│   │   ├── auth/
│   │   ├── emails/                ← Template email Markdown
│   │   └── components/            ← Blade components reusable
│   ├── js/
│   │   ├── app.js                 ← Alpine.js + Livewire entrypoint
│   │   └── ...
│   └── css/
│       └── app.css                ← Tailwind CSS
│
├── routes/
│   ├── web.php                    ← Route publik & customer
│   ├── admin.php                  ← Route admin (prefix: /admin)
│   ├── technician.php             ← Route teknisi
│   └── api.php                    ← API routes
│
└── tests/
    ├── Unit/                      ← Unit tests per service/repository
    ├── Feature/                   ← Integration/feature tests
    └── ...
```

---

## 11.3 Layer Architecture

```
REQUEST → MIDDLEWARE → CONTROLLER → SERVICE → REPOSITORY → MODEL → DB
          (Auth, CSRF,    (thin,    (business   (data query   (Eloquent)
           Rate Limit,   validate,  logic only) abstraction)
           Role Check)  delegate)
                           │
                           └──> FormRequest (validation)
                           └──> Policy (authorization)
                           └──> Resource (response transform)
```

### Prinsip per Layer

**Controller (Thin)**
Hanya bertanggung jawab: validasi input, panggil service, return response.
Tidak boleh ada business logic atau query database langsung.

**Service Layer (Fat)**
Tempat semua business logic: kalkulasi biaya, assignment algoritma, state machine transitions, event dispatching.
Tidak langsung ke DB — selalu via Repository.

**Repository Layer**
Abstraksi query database. Implementasi konkret menggunakan Eloquent.
Memudahkan testing (mock Repository) dan pergantian database di masa depan.

**Policy Layer**
Otorisasi fine-grained: "Apakah user X boleh melakukan aksi Y pada resource Z?"
Diregistrasi di AuthServiceProvider dan dipanggil dari Controller atau Blade.

---

## 11.4 Teknologi Stack

| Komponen | Teknologi | Versi | Alasan |
|----------|-----------|-------|--------|
| Backend Framework | Laravel | 11.x | Industry standard PHP framework |
| PHP | PHP | 8.3+ | Performance & type safety |
| Database | MySQL | 8.0 | Mature, reliable, JSON support |
| Cache / Session | Redis | 7.x | In-memory, pub/sub untuk real-time |
| Queue | Redis + Horizon | - | Visual queue monitoring |
| Frontend | Blade + Alpine.js | - | Lightweight, Laravel-native |
| CSS Framework | Tailwind CSS | 3.x | Utility-first, customizable |
| Reaktif Component | Livewire | 3.x | Real-time tanpa API kompleks |
| File Storage | MinIO / S3 | - | Object storage scalable |
| Email | Laravel Mail + SMTP | - | Mailtrap (dev), Mailgun (prod) |
| WA Notification | Fonnte API | - | WA Business API murah |
| PDF Export | DomPDF | - | Server-side PDF generation |
| Excel Export | Maatwebsite/Excel | 3.x | Excel export via PhpSpreadsheet |
| Authentication | Laravel Sanctum | - | API token + session auth |
| Server | Nginx + PHP-FPM | - | High performance |
| Container | Docker | - | Konsistensi dev-prod environment |

---
---

# BAB 12 — SECURITY DESIGN

## 12.1 Authentication Security

**Implementasi:**
- Password hashing: `bcrypt` dengan cost factor 12 via `Hash::make()`
- Session management: `SESSION_DRIVER=redis` untuk performa dan invalidasi terpusat
- Session token di-rotate setelah login berhasil (`session()->regenerate()`)
- "Remember Me" menggunakan secure HTTP-only cookie
- Email verification wajib untuk akun baru (`MustVerifyEmail` interface)
- Password reset menggunakan signed URL dengan TTL 60 menit
- Token reset di-hash di database (tidak disimpan plaintext)

---

## 12.2 Authorization — Role Based Access Control

**Implementasi di Laravel:**
```
1. Middleware Role Check:
   Route::middleware(['auth', 'role:admin'])
        ->prefix('admin')
        ->group(function() { ... });

2. Policy Authorization:
   Gate::authorize('update', $booking);
   // BookingPolicy::update() → cek apakah user adalah owner atau admin

3. Blade Directive:
   @can('assign-technician', $booking)
     <button>Assign Teknisi</button>
   @endcan
```

---

## 12.3 CSRF Protection
- Laravel otomatis menambahkan CSRF token pada semua form POST/PUT/DELETE
- Token diverifikasi via `VerifyCsrfToken` middleware
- API endpoints menggunakan token-based auth (Sanctum) — tidak memerlukan CSRF
- SPA dengan Livewire: CSRF token disematkan otomatis di setiap request

---

## 12.4 XSS Prevention
- Blade templating otomatis escape output: `{{ $var }}` selalu di-escape
- Raw output `{!! $var !!}` hanya digunakan untuk konten yang sudah terverifikasi
- Content Security Policy (CSP) header dikonfigurasi via middleware
- DOMPurify digunakan pada sisi client untuk sanitasi input rich text
- Input sanitasi tambahan menggunakan `strip_tags()` untuk field yang tidak perlu HTML

---

## 12.5 SQL Injection Prevention
- 100% query menggunakan Eloquent ORM atau Query Builder dengan parameter binding
- Tidak ada raw SQL query yang menerima input pengguna secara langsung
- Jika raw query diperlukan: `DB::select('SELECT * FROM users WHERE id = ?', [$id])`
- Database user aplikasi hanya memiliki hak: SELECT, INSERT, UPDATE, DELETE (tidak DROP, ALTER)

---

## 12.6 File Upload Security

**Validasi yang diterapkan:**
```
Aturan validasi:
- Tipe file: image/jpeg, image/png, image/webp, application/pdf (untuk bukti bayar)
- Ukuran maksimal: 5MB per file
- Extension whitelist: jpg, jpeg, png, webp, pdf
- MIME type verification (bukan hanya extension)

Penyimpanan:
- File TIDAK disimpan di public/ langsung
- Disimpan di storage/app/private/ atau S3 bucket private
- URL akses via signed temporary URL (expired after 1 jam)
- Nama file di-rename ke UUID (menghilangkan nama asli yang berpotensi exploit)
- Antivirus scan opsional (ClamAV untuk deployment enterprise)
```

---

## 12.7 Rate Limiting

| Endpoint | Limit | Window |
|----------|-------|--------|
| POST /login | 5 attempts | per menit per IP |
| POST /register | 3 attempts | per 10 menit per IP |
| POST /password/email | 3 attempts | per 10 menit per IP |
| POST /bookings (customer) | 10 requests | per menit per user |
| GET /api/* | 60 requests | per menit per token |
| POST /payments/confirm | 20 requests | per menit per admin |

Implementasi: Laravel's built-in `throttle` middleware + Redis backend.

---

## 12.8 Security Headers

```
X-Frame-Options: SAMEORIGIN                    ← Cegah clickjacking
X-XSS-Protection: 1; mode=block               ← Browser XSS filter
X-Content-Type-Options: nosniff               ← Cegah MIME sniffing
Referrer-Policy: strict-origin-when-cross-origin
Content-Security-Policy: default-src 'self';
  script-src 'self' 'nonce-{random}';
  style-src 'self' fonts.googleapis.com;
  font-src fonts.gstatic.com;
  img-src 'self' data: *.your-storage.com;
Strict-Transport-Security: max-age=31536000; includeSubDomains
Permissions-Policy: camera=(), microphone=(), geolocation=()
```

---

## 12.9 Audit & Monitoring
- Semua aksi tulis (CREATE/UPDATE/DELETE) dicatat di `activity_logs`
- Error logging terpusat menggunakan `Sentry` (atau `Bugsnag`) di production
- Unusual activity detection: > 10 gagal login → otomatis block IP 15 menit
- Admin mendapat email alert untuk: login dari IP baru, perubahan setting kritis

---
---

# BAB 13 — SCALABILITY PLAN

## 13.1 Arsitektur Saat Ini (Baseline — < 1.000 Customer)

```
TOPOLOGY: Single Server

[Nginx]
  └── [PHP-FPM Workers: 8 proses]
  └── [MySQL: Single Instance]
  └── [Redis: Single Instance]
  └── [Queue Worker: 2 proses]

Spesifikasi Server Minimum:
- CPU    : 4 vCPU
- RAM    : 8 GB
- Storage: 100 GB SSD
- OS     : Ubuntu 22.04 LTS

Estimasi kapasitas:
- Concurrent users : ~50
- Requests/detik   : ~30
- Booking/hari     : ~100
- Response time    : < 200ms (cached), < 800ms (uncached)
```

**Optimasi pada level ini:**
- Redis caching untuk: daftar layanan, produk populer, statistik dashboard
- Database indexing pada: bookings (customer_id, status, created_at), orders, payments
- Eager loading Eloquent untuk menghindari N+1 queries
- Query caching untuk laporan yang berat
- Aset statik (CSS, JS, gambar) di-serve via CDN (Cloudflare)

---

## 13.2 Skala Menengah (1.000 – 10.000 Customer)

```
TOPOLOGY: Separated Services

[Load Balancer / Nginx]
        │
        ├── [App Server 1: PHP-FPM] ──┐
        ├── [App Server 2: PHP-FPM] ──┤── [Redis Cluster]
        └── [App Server 3: PHP-FPM] ──┘
                                        └── [MySQL Primary]
                                                └── [MySQL Read Replica]
                                        └── [File Storage: MinIO Cluster / S3]
                                        └── [Queue Workers: 4–8 proses]
                                                └── [Laravel Horizon]

Spesifikasi per App Server:
- CPU: 2–4 vCPU | RAM: 4–8 GB

Estimasi kapasitas:
- Concurrent users  : ~500
- Requests/detik    : ~200
- Booking/hari      : ~1.000
- Response time     : < 300ms
```

**Perubahan yang diperlukan:**
- Session disimpan di Redis (bukan file system) untuk sharing antar server
- File upload langsung ke S3/MinIO (tidak ke local disk)
- Database reads di-route ke Read Replica (via `DB::connection('read')`)
- Queue jobs menggunakan dedicated workers server
- Database connection pooling menggunakan PgBouncer / ProxySQL
- Implementasi full-text search: MySQL FULLTEXT index atau Meilisearch

---

## 13.3 Skala Besar (10.000 – 100.000+ Customer)

```
TOPOLOGY: Microservices-Ready + Cloud Native

[CDN: Cloudflare]
        │
[API Gateway / Load Balancer]
        │
        ├── [App Cluster: Auto-Scaling Group]
        │   ├── App Server 1..N (container-based, Docker/K8s)
        │   └── [Cache Cluster: Redis Sentinel]
        │
        ├── [Database Layer]
        │   ├── MySQL Primary (Write operations)
        │   ├── MySQL Read Replicas ×3 (Read operations)
        │   └── Elasticsearch (Pencarian produk & booking)
        │
        ├── [Queue Layer]
        │   └── [Redis Queue + Horizon Cluster]
        │
        ├── [Storage]
        │   └── [AWS S3 / Cloudflare R2]
        │
        └── [Monitoring]
            ├── Prometheus + Grafana (metrics)
            ├── ELK Stack (logs)
            └── Sentry (error tracking)

Estimasi kapasitas:
- Concurrent users  : 5.000+
- Requests/detik    : 1.000+
- Booking/hari      : 10.000+
```

**Refactoring yang diperlukan:**
- Pisahkan modul berat ke service terpisah (Notification Service, Report Service)
- Event-driven architecture menggunakan message queue (RabbitMQ / AWS SQS)
- Database sharding berdasarkan customer region
- Implementasi caching lebih agresif: response caching di Nginx level
- Database read dioptimasi dengan materialized views untuk dashboard
- Implementasi GraphQL API untuk query fleksibel dari mobile app

---

## 13.4 Ringkasan Scaling Strategy

| Aspek | 1K Customer | 10K Customer | 100K Customer |
|-------|------------|--------------|---------------|
| Server | Single VPS | Multi-server | Kubernetes Cluster |
| Database | Single MySQL | Primary + Replica | Sharded + Read Replica |
| Cache | Redis single | Redis Cluster | Redis Sentinel |
| Search | MySQL LIKE | MySQL FULLTEXT | Elasticsearch |
| Storage | Local/MinIO | MinIO Cluster | AWS S3 |
| Queue | Single worker | Multi-worker | Distributed Queue |
| CDN | Cloudflare Free | Cloudflare Pro | Cloudflare Business |
| Cost Est. | ~Rp 300K/bln | ~Rp 1.5Jt/bln | ~Rp 10Jt+/bln |

---
---

# BAB 14 — FUTURE ROADMAP

## 14.1 Versi 1.0 — Foundation Release (Bulan 1–4)

**Fokus:** Operasional dasar berjalan stabil.

**Fitur yang dibangun:**
- Autentikasi lengkap (register, login, verify, reset password)
- Manajemen user: admin, teknisi, customer
- CRUD layanan dan kategori service
- Booking service (multi-step form)
- Assign teknisi ke booking (manual oleh admin)
- Tracking status booking (customer)
- Input diagnosa dan biaya (teknisi)
- Sistem notifikasi: email + in-app
- Konsultasi asinkronus (tiket + thread)
- Katalog produk sparepart (browse + filter)
- Pembelian sparepart (cart + checkout + upload bukti bayar)
- Verifikasi pembayaran manual
- Dashboard admin (KPI dasar)
- Dashboard teknisi (daftar pekerjaan hari ini)
- Dashboard customer (riwayat)
- Laporan dasar: pendapatan dan booking per periode
- Ekspor laporan PDF dan Excel

**Tech Stack v1.0:** Laravel 11, MySQL, Redis, Tailwind CSS, Alpine.js, Livewire

---

## 14.2 Versi 2.0 — Enhancement Release (Bulan 5–8)

**Fokus:** Otomasi, integrasi, dan pengalaman pengguna yang lebih baik.

**Fitur baru:**
- **Auto-assign teknisi:** Sistem otomatis menyarankan/assign teknisi berdasarkan availability + spesialisasi + beban kerja
- **Payment Gateway Integration:** Midtrans atau Xendit (QRIS, Virtual Account, GoPay, OVO)
- **WhatsApp Notification:** Notifikasi WA otomatis untuk semua event via Fonnte/WA Business API
- **Google OAuth:** Login dengan akun Google
- **Review & Rating System:** Rating bintang + komentar + balasan admin
- **Remote Support Module:** Manajemen sesi remote support dengan timer dan billing
- **Laporan Lanjutan:** Grafik interaktif, perbandingan periode, laporan teknisi
- **Customer Loyalty:** Poin reward sederhana untuk pelanggan setia
- **Promo & Diskon:** Kode promo untuk order sparepart
- **Mobile-First PWA:** Progressive Web App agar bisa "install" di HP
- **Stock Alert Automation:** Notifikasi otomatis ke admin ketika stok di bawah threshold
- **Invoice Digital:** Invoice PDF profesional dikirim via email

---

## 14.3 Versi 3.0 — Scale & Innovation Release (Bulan 9–18)

**Fokus:** Pertumbuhan bisnis dan fitur kompetitif.

**Fitur baru:**
- **Mobile App Native:** Android (React Native atau Flutter) untuk customer dan teknisi
- **AI-Powered Diagnosis Assistant:** Customer mengisi gejala kerusakan, AI memberikan estimasi masalah dan perkiraan biaya sebelum booking
- **Technician GPS Tracking:** Pelanggan bisa track lokasi teknisi saat on-site service (seperti Go-Jek)
- **Multi-Cabang Support:** Satu platform untuk beberapa lokasi cabang dengan manajemen terpusat
- **Marketplace Sparepart:** Vendor eksternal bisa listing produk di platform (komisi model)
- **Video Consultation:** Konsultasi video real-time via WebRTC antara pelanggan dan teknisi
- **Subscription Service:** Paket maintenance bulanan/tahunan untuk pelanggan bisnis
- **API Publik:** API terdokumentasi untuk integrasi dengan sistem pihak ketiga (ERP pelanggan korporat)
- **Business Analytics BI:** Dashboard business intelligence dengan prediksi pendapatan, analisa tren
- **Customer Segmentation:** Marketing tools: blast promo ke segmen pelanggan tertentu
- **Spare Part Purchasing Module:** Sistem pembelian sparepart dari supplier (inventory management lengkap)
- **Multi-Currency & Multi-Language:** Untuk ekspansi regional

---

## 14.4 Fitur Unggulan yang Layak Dikembangkan

| Fitur | Nilai Bisnis | Estimasi Effort | Prioritas |
|-------|-------------|-----------------|-----------|
| WA Notifikasi Otomatis | ⭐⭐⭐⭐⭐ | Medium | Sangat Tinggi |
| Payment Gateway | ⭐⭐⭐⭐⭐ | Medium | Sangat Tinggi |
| Auto-Assign Teknisi | ⭐⭐⭐⭐ | Medium | Tinggi |
| Review & Rating | ⭐⭐⭐⭐ | Low | Tinggi |
| Mobile App | ⭐⭐⭐⭐⭐ | High | Tinggi (v3) |
| AI Diagnosis Assistant | ⭐⭐⭐⭐ | High | Menengah (v3) |
| GPS Tracking Teknisi | ⭐⭐⭐⭐ | High | Menengah (v3) |
| Subscription Service | ⭐⭐⭐⭐⭐ | Medium | Tinggi (v3) |
| Multi-Cabang | ⭐⭐⭐⭐ | High | Menengah (v3) |
| Video Consultation | ⭐⭐⭐ | High | Rendah (v3) |

---

## 14.5 Ringkasan Timeline

```
BULAN   1     2     3     4     5     6     7     8     9    10    11    12+
        ├─────────────────────┤─────────────────────┤─────────────────────►
        │     VERSION 1.0     │     VERSION 2.0     │    VERSION 3.0+
        │   Foundation Build  │    Enhancement      │   Scale & Innovate
        │                     │                     │
        │  ■ Core booking     │  ■ Payment GW       │  ■ Mobile App
        │  ■ Teknisi mgmt     │  ■ WA Notification  │  ■ AI Diagnosis
        │  ■ Konsultasi       │  ■ Auto-assign       │  ■ GPS Tracking
        │  ■ Sparepart store  │  ■ Rating system    │  ■ Multi-branch
        │  ■ Manual payment   │  ■ Advanced reports │  ■ Subscription
        │  ■ Basic reports    │  ■ Remote support   │  ■ Public API
        │  ■ Notif email      │  ■ PWA              │  ■ BI Dashboard
```

---
---

# PENUTUP

## Ringkasan Dokumen

Dokumen Software Design Document (SDD) ini telah merinci seluruh aspek desain sistem **IT Service Management System (ITSMS)** sebelum tahap coding dimulai. Dokumen ini mencakup:

| Bagian | Konten |
|--------|--------|
| Analisis Bisnis | 10 pain point teridentifikasi, 3 target user, proses as-is vs to-be |
| Requirement Analysis | 70+ Functional Requirements, 30+ Non-Functional Requirements |
| User Role Design | 4 role dengan matriks permission 30+ modul |
| Use Case Diagram | 47 use case terklasifikasi, hubungan include/extend |
| User Flow | 6 alur bisnis lengkap dengan diagram |
| Modul Sistem | 14 modul dengan fungsi detail |
| Database Design | 20+ entitas, 50+ relasi dengan justifikasi |
| ERD | 3 domain diagram lengkap dengan PK/FK |
| Dashboard Design | 3 tipe dashboard dengan wireframe ASCII |
| UI/UX Design | Design system, typography, wireframe, komponen |
| System Architecture | Layered architecture, folder structure, tech stack |
| Security Design | 9 aspek keamanan dengan implementasi konkret |
| Scalability Plan | 3 skenario pertumbuhan dengan topology dan cost |
| Future Roadmap | 3 versi release dengan estimasi timeline |

## Rekomendasi Langkah Selanjutnya

1. **Review Dokumen** — Lakukan review bersama stakeholder untuk validasi requirement
2. **Finalisasi Tech Stack** — Konfirmasi framework, database, dan layanan third-party
3. **Setup Environment** — Konfigurasi development, staging, dan production environment
4. **Sprint Planning** — Bagi fitur v1.0 ke dalam sprint 2-mingguan
5. **Database Migration** — Mulai dengan membuat migrasi database sesuai desain di Bab 7
6. **Coding Phase** — Mulai dari modul Authentication → User Management → Booking → dst.

---

*Dokumen ini adalah living document yang dapat diperbarui seiring berkembangnya kebutuhan bisnis.*

**Dibuat dengan pendekatan:** Software House Professional Grade
**Framework Target:** Laravel 11 (PHP 8.3+)
**Database Target:** MySQL 8.0
**Estimasi Durasi Pengembangan v1.0:** 12–16 minggu (3–4 developer)

---
*© 2026 — IT Service Management System — Software Design Document v1.0*
