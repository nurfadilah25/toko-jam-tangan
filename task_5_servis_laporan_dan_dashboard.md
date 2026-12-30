# Task 5: Servis Jam, Laporan Penjualan & Pembelian, dan Dashboard

## Kepatuhan Standar & Konvensi Proyek
> **WAJIB DIPATUHI:** Seluruh pengerjaan pada task ini — meliputi struktur menu sidebar (`layouts/app.blade.php`), fitur, alur UI/UX (Bootstrap 5, DataTables, Parsley.js, Select2, SweetAlert2, `#detailModal`, `#deleteModal`), arsitektur MVC, standar penulisan kode (`#[Fillable([...])]`, validasi Bahasa Indonesia, `try-catch` dengan `report($e)`), serta data dummy dengan Seeder — **wajib mematuhi `rule.MD`** dan konsisten dengan konvensi kode existing tanpa membuat pola baru.

---

## Tabel yang Dicakup
1. `service_requests`
2. *Rekap lintas tabel untuk Laporan & Dashboard:* `products`, `suppliers`, `purchases`, `orders`, `payments`, `service_requests`

---

## Ruang Lingkup Pekerjaan

### 1. Servis Jam (`ServiceRequestController`)
- **Migration & Model:** Buat `create_service_requests_table` (`id`, `service_code` unik, `user_id` FK -> `users.id` petugas yang mencatat, `customer_name`, `phone`, `watch_brand`, `complaint`, `photo` nullable, `estimated_cost` nullable, `estimated_completion_date` nullable, `status` [`diajukan`, `diperiksa`, `dikerjakan`, `selesai`, `diambil`, `dibatalkan`], `technician_notes` nullable, `timestamps`) dan model `ServiceRequest` dengan `#[Fillable([...])]`, `casts()`, dan relasi `User`.
- **Seeder:** Buat `ServiceRequestSeeder` berisi 4–5 data servis jam tangan realistis dengan variasi status dan daftarkan di `DatabaseSeeder`.
- **Controller & Views:** Buat `ServiceRequestController` (7 method resource standar) beserta views `index`, `create`, `edit`, dan `show` (partial modal `#detailModal`), kode otomatis `SRV-YYYYMMDD-XXX`, `user_id = auth()->id()`, serta upload foto opsional ke `Storage::disk('public')` (`services/...`) dengan preview `#upload` & `#preview`.

### 2. Laporan Penjualan & Pembelian (`ReportController`)
- **Laporan Penjualan:** Tampilkan daftar `orders` dengan filter rentang tanggal (`start_date` – `end_date`) dan status pesanan, beserta ringkasan total transaksi dan total omzet (Rp).
- **Laporan Pembelian:** Tampilkan daftar `purchases` dengan filter rentang tanggal dan pemasok (`supplier_id`), beserta ringkasan total transaksi dan total pengeluaran pembelian (Rp).
- **Cetak Laporan:** Sediakan tombol **Cetak / Print View** (`window.print()`) dengan CSS `@media print` yang menyembunyikan sidebar dan tombol navigasi.

### 3. Pembaruan Ringkasan Dashboard (`DashboardController` & `dashboard/index.blade.php`)
- Tambahkan kartu statistik operasional toko pada Dashboard: Total Produk, Produk Stok Menipis (`stock <= min_stock`), Pesanan Menunggu Pembayaran, Servis Aktif (selain `selesai`, `diambil`, `dibatalkan`), dan Total Penjualan Bulan Ini (`orders` berstatus `selesai`).

### 4. Routing & Sidebar Menu
- Daftarkan route `/service-request` dan `/report` di dalam middleware `auth` serta tambahkan menu Servis Jam, Laporan Penjualan, dan Laporan Pembelian ke sidebar `layouts/app.blade.php`.

---

## Kriteria Penerimaan (Dapat Diuji Manual)
- [ ] `php artisan migrate:fresh --seed` berhasil membuat tabel `service_requests` beserta data dummy realistis.
- [ ] `Superadmin` dan `Admin` dapat mencatat servis baru (termasuk foto opsional), melihat detail di `#detailModal`, serta memperbarui estimasi biaya, catatan teknisi, dan status servis.
- [ ] Laporan Penjualan dan Laporan Pembelian dapat difilter per rentang tanggal/status/pemasok, menampilkan total nominal dengan akurat, dan dapat dicetak dengan tampilan rapi.
- [ ] Dashboard menampilkan seluruh kartu ringkasan operasional toko sesuai data real di SQLite.
- [ ] `php artisan view:cache` dan pengecekan sintaks PHP seluruh file berjalan tanpa error.
