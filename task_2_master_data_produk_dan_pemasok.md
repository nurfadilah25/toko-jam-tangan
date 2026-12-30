# Task 2: Master Data Merek, Kategori, Produk, dan Pemasok

## Kepatuhan Standar & Konvensi Proyek
> **WAJIB DIPATUHI:** Seluruh pengerjaan pada task ini — meliputi struktur menu sidebar (`layouts/app.blade.php`), fitur, alur UI/UX (Bootstrap 5, DataTables, Parsley.js, Select2, SweetAlert2, `#detailModal`, `#deleteModal`), arsitektur MVC, standar penulisan kode (`#[Fillable([...])]`, validasi Bahasa Indonesia, `try-catch` dengan `report($e)`), serta data dummy dengan Seeder — **wajib mematuhi `rule.MD`** dan konsisten dengan konvensi kode existing tanpa membuat pola baru.

---

## Tabel yang Dicakup
1. `brands`
2. `categories`
3. `products`
4. `suppliers`

---

## Ruang Lingkup Pekerjaan

### 1. Migration & Model
- **`brands`**: `id`, `name` (unik), `slug` (unik), `description` (nullable), `is_active` (boolean, default `true`), `timestamps`.
- **`categories`**: `id`, `name` (unik), `slug` (unik), `description` (nullable), `timestamps`.
- **`products`**: `id`, `brand_id` (FK -> `brands.id`), `category_id` (FK -> `categories.id`), `sku` (unik), `name`, `slug` (unik), `description` (nullable), `purchase_price`, `selling_price`, `stock` (default `0`), `min_stock` (default `5`), `image` (nullable), `is_active` (boolean, default `true`), `timestamps`.
- **`suppliers`**: `id`, `name`, `contact_person` (nullable), `phone`, `email` (nullable), `address` (nullable), `timestamps`.
- Buat model `Brand`, `Category`, `Product`, dan `Supplier` dengan `#[Fillable([...])]`, `casts()`, dan seluruh relasi Eloquent (`hasMany` / `belongsTo`).

### 2. Seeder Realistis
- Buat `BrandSeeder` (contoh: Casio, Seiko, Alexandre Christie, Fossil, Citizen), `CategorySeeder` (Analog, Digital, Chronograph, Smartwatch, Klasik), `ProductSeeder` (minimal 8–10 produk jam tangan dengan harga beli/jual Rupiah dan stok awal), dan `SupplierSeeder` (3–5 pemasok Indonesia).
- Daftarkan semuanya di `DatabaseSeeder`.

### 3. Controller, Views, & Aturan Bisnis (Mengikuti `rule.MD`)
- Buat `BrandController`, `CategoryController`, `ProductController`, dan `SupplierController` (7 method resource standar) beserta views `index`, `create`, `edit`, dan `show` (partial modal `#detailModal`).
- Pada `ProductController`:
  - Sediakan filter berdasarkan merek (`brand_id`), kategori (`category_id`), dan pencarian kata kunci di halaman `index`.
  - Gunakan Select2 untuk pilihan merek dan kategori, preview gambar `#upload` & `#preview` ke `Storage::disk('public')` (`products/...`), validasi `stock >= 0` (tidak boleh minus), format harga Rupiah, dan badge peringatan **Stok Menipis** saat `stock <= min_stock`.
- **Aturan Penghapusan Master Data:** `brands`, `categories`, `products`, dan `suppliers` yang sudah dipakai oleh data lain (produk, item pembelian, item pesanan, atau pembelian) **tidak boleh dihapus** — tolak di `destroy()` dan tampilkan pesan error yang jelas.
- Daftarkan route `/brand`, `/category`, `/product`, `/supplier` di dalam middleware `auth` (dapat diakses `Superadmin` & `Admin`) serta tambahkan menu ke sidebar `layouts/app.blade.php`.

---

## Kriteria Penerimaan (Dapat Diuji Manual)
- [ ] `php artisan migrate:fresh --seed` berhasil membuat ke-4 tabel beserta data dummy realistis.
- [ ] `Superadmin` dan `Admin` dapat melakukan CRUD penuh untuk Merek, Kategori, Produk (termasuk filter & upload gambar), dan Pemasok sesuai `rule.MD`.
- [ ] Input stok minus pada produk ditolak validasi, dan badge stok menipis tampil saat `stock <= min_stock`.
- [ ] Merek, kategori, produk, atau pemasok yang sudah dipakai data lain tidak bisa dihapus dan menampilkan notifikasi error.
