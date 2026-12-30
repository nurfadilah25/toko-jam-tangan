# Task 2: Master Data Merek, Kategori, dan Manajemen Produk & Stok

## Kepatuhan Standar & Konvensi Proyek
> **WAJIB DIPATUHI:** Seluruh pengerjaan pada task ini — meliputi struktur menu sidebar (`layouts/app.blade.php`), fitur, alur UI/UX (Bootstrap 5, DataTables, Parsley.js, Select2, SweetAlert2, `#detailModal`, `#deleteModal`), arsitektur MVC, standar penulisan kode (`#[Fillable([...])]`, validasi Bahasa Indonesia, `try-catch` dengan `report($e)`), serta data dummy dengan Seeder — **wajib mematuhi `rule.MD`** dan konsisten dengan konvensi kode existing di proyek tanpa membuat pola baru.

---

## Tujuan Task
Membangun modul master data untuk **Merek (`brands`)**, **Kategori (`categories`)**, dan **Produk Jam Tangan (`products`)** beserta pengelolaan stok dan indikator stok menipis oleh **Admin** dan **Staf Toko**.

---

## Ruang Lingkup Pekerjaan

### 1. Migration & Model
- Buat 3 migration baru sesuai skema di `PRD.md`:
  - `brands`: `id`, `name` (unik), `slug` (unik), `description` (nullable), `is_active` (boolean, default `true`), `timestamps`.
  - `categories`: `id`, `name` (unik), `slug` (unik), `description` (nullable), `timestamps`.
  - `products`: `id`, `brand_id` (FK -> `brands.id`), `category_id` (FK -> `categories.id`), `sku` (unik), `name`, `slug` (unik), `description` (nullable), `purchase_price`, `selling_price`, `stock`, `min_stock`, `image` (nullable), `is_active` (boolean, default `true`), `timestamps`.
- Buat model `Brand`, `Category`, dan `Product` dengan atribut `#[Fillable([...])]`, `casts()`, serta relasi Eloquent (`hasMany` / `belongsTo`).

### 2. Seeder Data Realistis
- Buat `BrandSeeder` (contoh: Casio, Seiko, Alexandre Christie, Fossil, Citizen).
- Buat `CategorySeeder` (contoh: Analog, Digital, Chronograph, Smartwatch, Klasik).
- Buat `ProductSeeder` berisi minimal 8–10 produk jam tangan realistis dengan harga beli, harga jual (Rupiah), SKU, stok awal, dan `min_stock`.
- Daftarkan seluruh seeder ke `DatabaseSeeder`.

### 3. CRUD Controller & Views (Mengikuti `rule.MD`)
- Buat `BrandController`, `CategoryController`, dan `ProductController` dengan 7 method resource standar (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`).
- Pada `ProductController`:
  - Gunakan Select2 untuk memilih `brand_id` dan `category_id`.
  - Terapkan upload & hapus gambar produk di `Storage::disk('public')` (`products/...`) dengan preview `#upload` dan `#preview`.
  - Format tampilan harga dalam Rupiah (`Rp ...`) dan tampilkan badge peringatan jika `stock <= min_stock`.
- Buat view `index.blade.php`, `create.blade.php`, `edit.blade.php`, dan `show.blade.php` (partial modal) untuk masing-masing modul.

### 4. Routing & Sidebar Menu
- Daftarkan `Route::resource` untuk `/brand`, `/category`, dan `/product` di dalam middleware `auth` dan `role:Superadmin,Admin,Staf Toko`.
- Tambahkan menu navigasi Merek, Kategori, dan Produk di `resources/views/layouts/app.blade.php` khusus untuk role `Superadmin`, `Admin`, dan `Staf Toko`.

---

## Kriteria Penerimaan (Acceptance Criteria)
- [ ] Tabel `brands`, `categories`, dan `products` berhasil dibuat melalui migration SQLite.
- [ ] Seeder menghasilkan data merek, kategori, dan produk jam tangan yang realistis dan terhubung relasinya.
- [ ] CRUD Merek, Kategori, dan Produk berjalan penuh sesuai standar `rule.MD` (validasi Bahasa Indonesia, upload gambar aman, modal `#detailModal` & `#deleteModal`).
- [ ] Indikator stok menipis tampil ketika `stock <= min_stock`.
- [ ] Akses route dan menu sidebar hanya terbuka untuk `Superadmin`, `Admin`, dan `Staf Toko`.
