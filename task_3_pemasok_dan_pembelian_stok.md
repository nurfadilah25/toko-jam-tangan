# Task 3: Manajemen Pemasok dan Pembelian Stok

## Kepatuhan Standar & Konvensi Proyek
> **WAJIB DIPATUHI:** Seluruh pengerjaan pada task ini — meliputi struktur menu sidebar (`layouts/app.blade.php`), fitur, alur UI/UX (Bootstrap 5, DataTables, Parsley.js, Select2, SweetAlert2, `#detailModal`, `#deleteModal`), arsitektur MVC, standar penulisan kode (`#[Fillable([...])]`, validasi Bahasa Indonesia, `try-catch` dengan `report($e)`), serta data dummy dengan Seeder — **wajib mematuhi `rule.MD`** dan konsisten dengan konvensi kode existing di proyek tanpa membuat pola baru.

---

## Tujuan Task
Membangun modul **Pemasok (`suppliers`)** dan pencatatan **Pembelian Stok (`purchases` & `purchase_items`)** agar penambahan stok jam tangan dari pemasok tercatat rapi dan otomatis memperbarui stok produk.

---

## Ruang Lingkup Pekerjaan

### 1. Migration & Model
- Buat 3 migration baru sesuai skema di `PRD.md`:
  - `suppliers`: `id`, `name`, `contact_person` (nullable), `phone`, `email` (nullable), `address` (nullable), `timestamps`.
  - `purchases`: `id`, `purchase_code` (unik), `supplier_id` (FK -> `suppliers.id`), `user_id` (FK -> `users.id`), `purchase_date` (date), `total_amount`, `status` (`draft`, `selesai`, `dibatalkan`), `notes` (nullable), `timestamps`.
  - `purchase_items`: `id`, `purchase_id` (FK -> `purchases.id` cascade), `product_id` (FK -> `products.id`), `qty`, `unit_price`, `subtotal`, `timestamps`.
- Buat model `Supplier`, `Purchase`, dan `PurchaseItem` dengan `#[Fillable([...])]`, `casts()`, dan relasi Eloquent.

### 2. Seeder Data Realistis
- Buat `SupplierSeeder` berisi minimal 3–4 distributor/pemasok jam tangan realistis di Indonesia.
- Buat `PurchaseSeeder` (beserta `purchase_items`) berisi minimal 2–3 contoh transaksi pembelian berstatus `selesai`.
- Daftarkan seeder ke `DatabaseSeeder`.

### 3. CRUD Pemasok & Transaksi Pembelian
- Buat `SupplierController` beserta views (`index`, `create`, `edit`, `show`) sesuai `rule.MD`.
- Buat `PurchaseController` beserta views (`index`, `create`, `show`, dan perubahan status bila `draft`):
  - Generate kode pembelian otomatis (contoh: `PO-YYYYMMDD-XXX`).
  - Form input pembelian memungkinkan pemilihan pemasok, tanggal, status, dan multi-item produk (`product_id`, `qty`, `unit_price`) secara sederhana.
  - Gunakan `DB::transaction()` saat menyimpan pembelian dan detail item.
  - Hitung `subtotal` per item (`qty * unit_price`) dan `total_amount` di server-side.
  - **Aturan Stok:** Jika pembelian disimpan dengan status `selesai` (atau diubah dari `draft` menjadi `selesai`), tambahkan `products.stock` sejumlah `qty` masing-masing item. Jika pembelian `selesai` dibatalkan/dihapus (bila diizinkan), pastikan konsistensi stok terjaga.

### 4. Routing & Sidebar Menu
- Daftarkan route `/supplier` dan `/purchase` di bawah middleware `auth` dan `role:Superadmin,Admin,Staf Toko`.
- Tambahkan menu Pemasok dan Pembelian Stok ke sidebar `layouts/app.blade.php`.

---

## Kriteria Penerimaan (Acceptance Criteria)
- [ ] Tabel `suppliers`, `purchases`, dan `purchase_items` berhasil dibuat dan di-seed dengan data realistis.
- [ ] CRUD Pemasok berjalan lancar sesuai `rule.MD`.
- [ ] Transaksi pembelian baru dengan beberapa item berhasil disimpan menggunakan `DB::transaction()` dan menghitung total dengan akurat.
- [ ] Stok produk di tabel `products` bertambah otomatis saat pembelian berstatus `selesai`.
- [ ] Detail pembelian dan daftar item dapat dilihat melalui `#detailModal` atau halaman detail.
