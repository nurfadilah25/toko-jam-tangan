# Task 6: Pengajuan Servis Jam dan Laporan Penjualan & Pembelian

## Kepatuhan Standar & Konvensi Proyek
> **WAJIB DIPATUHI:** Seluruh pengerjaan pada task ini — meliputi struktur menu sidebar (`layouts/app.blade.php`), fitur, alur UI/UX (Bootstrap 5, DataTables, Parsley.js, Select2, SweetAlert2, `#detailModal`, `#deleteModal`), arsitektur MVC, standar penulisan kode (`#[Fillable([...])]`, validasi Bahasa Indonesia, `try-catch` dengan `report($e)`), serta data dummy dengan Seeder — **wajib mematuhi `rule.MD`** dan konsisten dengan konvensi kode existing di proyek tanpa membuat pola baru.

---

## Tujuan Task
Membangun modul **Pengajuan dan Status Servis Jam (`service_requests`)**, modul **Laporan Penjualan dan Pembelian**, serta melengkapi ringkasan statistik operasional pada **Dashboard**.

---

## Ruang Lingkup Pekerjaan

### 1. Migration, Model, & Seeder (`service_requests`)
- Buat migration `service_requests` sesuai skema di `PRD.md`:
  - `id`, `service_code` (unik), `user_id` (FK -> `users.id`), `handled_by` (FK -> `users.id`, nullable), `watch_brand`, `complaint`, `phone`, `photo` (nullable), `estimated_cost` (nullable), `estimated_completion_date` (date, nullable), `status` (`diajukan`, `diperiksa`, `dikerjakan`, `selesai`, `diambil`, `dibatalkan`), `technician_notes` (nullable), `timestamps`.
- Buat model `ServiceRequest` dengan `#[Fillable([...])]`, `casts()`, dan relasi ke `User` (pelanggan & teknisi/staf).
- Buat `ServiceRequestSeeder` berisi 4–5 contoh pengajuan servis dengan status bervariasi, lalu daftarkan ke `DatabaseSeeder`.

### 2. Pengajuan & Manajemen Status Servis (`ServiceRequestController`)
- **Alur Pelanggan:**
  - Mengajukan permohonan servis baru (merek/tipe jam, keluhan, nomor telepon, foto opsional dengan preview `#upload` & `#preview`).
  - Sistem membuat `service_code` otomatis (misal `SRV-YYYYMMDD-XXX`) dengan status awal `diajukan`.
  - Melihat daftar dan detail progres servis miliknya sendiri.
- **Alur Admin / Staf Toko:**
  - Melihat seluruh daftar pengajuan servis dengan DataTables.
  - Memperbarui estimasi biaya (`estimated_cost`), estimasi tanggal selesai (`estimated_completion_date`), catatan teknisi (`technician_notes`), `handled_by`, dan status servis (`diajukan` -> `diperiksa` -> `dikerjakan` -> `selesai` -> `diambil` / `dibatalkan`).

### 3. Laporan Penjualan & Pembelian (`ReportController`)
- **Laporan Penjualan:**
  - Menampilkan daftar transaksi `orders` (filter berdasarkan rentang tanggal `start_date` – `end_date` dan status pesanan, default bulan berjalan).
  - Menampilkan ringkasan total jumlah transaksi dan total nominal penjualan (Rp).
- **Laporan Pembelian:**
  - Menampilkan daftar transaksi `purchases` (filter berdasarkan rentang tanggal dan pemasok `supplier_id`).
  - Menampilkan ringkasan total jumlah transaksi dan total nominal pembelian (Rp).
- **Cetak Laporan (Print View):**
  - Sediakan tampilan cetak sederhana berbasis halaman web (`window.print()`) yang rapi untuk kedua laporan.

### 4. Pembaruan Ringkasan Dashboard (`DashboardController`)
- Tambahkan ringkasan statistik operasional pada `dashboard/index.blade.php`: Total Produk, Produk Stok Menipis, Pesanan Menunggu Verifikasi, Servis Aktif, serta Total Penjualan Bulan Ini (untuk `Admin` & `Staf Toko`), dan ringkasan Pesanan & Servis Pribadi (untuk `Pelanggan`).

### 5. Routing & Sidebar Menu
- Daftarkan route `/service-request` dan `/report` sesuai hak akses role masing-masing di `routes/web.php`.
- Tambahkan menu Pengajuan Servis dan Laporan (Penjualan & Pembelian) di sidebar `layouts/app.blade.php`.

---

## Kriteria Penerimaan (Acceptance Criteria)
- [ ] Tabel `service_requests` berhasil dibuat dan di-seed dengan data realistis.
- [ ] Pelanggan dapat mengajukan servis baru dan memantau perubahan statusnya.
- [ ] Admin/Staf Toko dapat memperbarui estimasi biaya, catatan teknisi, dan status pengerjaan servis.
- [ ] Laporan Penjualan dan Laporan Pembelian dapat difilter per periode tanggal, menampilkan total nominal dengan akurat, dan memiliki tampilan cetak yang rapi.
- [ ] Dashboard menampilkan ringkasan operasional sesuai role pengguna yang login.
