# Task 3: Pembelian Stok dari Pemasok (`purchases` & `purchase_items`)

## Kepatuhan Standar & Konvensi Proyek
> **WAJIB DIPATUHI:** Seluruh pengerjaan pada task ini — meliputi struktur menu sidebar (`layouts/app.blade.php`), fitur, alur UI/UX (Bootstrap 5, DataTables, Parsley.js, Select2, SweetAlert2, `#detailModal`, `#deleteModal`), arsitektur MVC, standar penulisan kode (`#[Fillable([...])]`, validasi Bahasa Indonesia, `try-catch` dengan `report($e)`, dan `DB::transaction`), serta data dummy dengan Seeder — **wajib mematuhi `rule.MD`** dan konsisten dengan konvensi kode existing tanpa membuat pola baru.

---

## Tabel yang Dicakup
1. `purchases`
2. `purchase_items`

---

## Ruang Lingkup Pekerjaan

### 1. Migration & Model
- **`purchases`**: `id`, `purchase_code` (unik), `supplier_id` (FK -> `suppliers.id`), `user_id` (FK -> `users.id`), `purchase_date` (date), `total_amount` (unsignedBigInteger), `status` (`draft`, `selesai`, `dibatalkan`), `notes` (nullable), `timestamps`.
- **`purchase_items`**: `id`, `purchase_id` (FK -> `purchases.id` cascade), `product_id` (FK -> `products.id`), `qty` (unsignedInteger), `unit_price` (unsignedBigInteger), `subtotal` (unsignedBigInteger), `timestamps`.
- Buat model `Purchase` dan `PurchaseItem` dengan `#[Fillable([...])]`, `casts()`, dan relasi (`Supplier`, `User`, `Product`).

### 2. Seeder Realistis
- Buat `PurchaseSeeder` (beserta `purchase_items`) berisi 2–3 contoh transaksi pembelian berstatus `selesai` dengan `total_amount` sesuai jumlah subtotal item.
- Daftarkan di `DatabaseSeeder`.

### 3. Controller, Views, & Aturan Bisnis (`PurchaseController`)
- Buat `PurchaseController` beserta views `index.blade.php`, `create.blade.php`, `edit.blade.php`, dan `show.blade.php`.
- Generate `purchase_code` otomatis (contoh: `PO-YYYYMMDD-XXX`) dan catat `user_id = auth()->id()`.
- Form input mendukung pemilihan pemasok, tanggal, status, dan daftar item produk (`product_id`, `qty`, `unit_price`); hitung `subtotal` dan `total_amount` di server-side.
- **Aturan `DB::transaction` & Stok:**
  - Bungkus proses simpan/ubah/hapus dengan `DB::transaction()` dan gunakan `lockForUpdate()` saat memperbarui `products.stock`.
  - Saat pembelian disimpan dengan status `selesai` (atau diubah dari `draft` menjadi `selesai`), tambah `products.stock` sejumlah `qty`.
- **Aturan Kunci Data:** Pembelian yang sudah berstatus **`selesai` tidak boleh diubah atau dihapus** (tolak di controller dan sembunyikan/nonaktifkan tombol edit & hapus di view).
- Daftarkan route `/purchase` di dalam middleware `auth` dan tambahkan menu Pembelian di sidebar `layouts/app.blade.php`.

---

## Kriteria Penerimaan (Dapat Diuji Manual)
- [ ] `php artisan migrate:fresh --seed` berhasil membuat tabel `purchases` dan `purchase_items` beserta data dummy.
- [ ] Pembelian berstatus `draft` dapat disimpan dan diubah tanpa mengubah stok produk.
- [ ] Pembelian berstatus `selesai` (atau transisi `draft` -> `selesai`) menambah stok produk sesuai `qty` tiap item.
- [ ] Pembelian yang sudah berstatus `selesai` tidak dapat diubah maupun dihapus.
