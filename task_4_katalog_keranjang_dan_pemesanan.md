# Task 4: Katalog Jam, Keranjang Session, dan Pemesanan Pelanggan

## Kepatuhan Standar & Konvensi Proyek
> **WAJIB DIPATUHI:** Seluruh pengerjaan pada task ini — meliputi struktur menu sidebar (`layouts/app.blade.php`), fitur, alur UI/UX (Bootstrap 5, DataTables, Parsley.js, Select2, SweetAlert2, `#detailModal`, `#deleteModal`), arsitektur MVC, standar penulisan kode (`#[Fillable([...])]`, validasi Bahasa Indonesia, `try-catch` dengan `report($e)`), serta data dummy dengan Seeder — **wajib mematuhi `rule.MD`** dan konsisten dengan konvensi kode existing di proyek tanpa membuat pola baru.

---

## Tujuan Task
Menyediakan fitur **Katalog Jam** berdasarkan merek dan kategori, **Keranjang Belanja berbasis Session**, proses **Checkout** menjadi pesanan (`orders` & `order_items`), serta pengelolaan status pesanan oleh **Admin / Staf Toko**.

---

## Ruang Lingkup Pekerjaan

### 1. Migration & Model (`orders` & `order_items`)
- Buat 2 migration baru sesuai skema di `PRD.md`:
  - `orders`: `id`, `order_code` (unik), `user_id` (FK -> `users.id`), `order_date` (datetime), `total_amount`, `status` (`menunggu_pembayaran`, `menunggu_verifikasi`, `diproses`, `dikirim`, `selesai`, `dibatalkan`), `shipping_address`, `phone`, `notes` (nullable), `timestamps`.
  - `order_items`: `id`, `order_id` (FK -> `orders.id` cascade), `product_id` (FK -> `products.id`), `qty`, `unit_price`, `subtotal`, `timestamps`.
- Buat model `Order` dan `OrderItem` dengan `#[Fillable([...])]`, `casts()`, dan relasi Eloquent.

### 2. Seeder Data Realistis
- Buat `OrderSeeder` (beserta `order_items`) berisi beberapa contoh pesanan pelanggan dengan variasi status (`menunggu_pembayaran`, `diproses`, `selesai`) yang konsisten dengan data produk & user pelanggan.
- Daftarkan ke `DatabaseSeeder`.

### 3. Katalog Jam & Keranjang Belanja (Session)
- Buat `CatalogController` (halaman katalog `index` dan detail produk `show`):
  - Menampilkan produk aktif dengan filter **Merek** (`brand_id`), **Kategori** (`category_id`), dan pencarian nama/SKU.
  - Menggunakan tampilan card Bootstrap 5 di dalam layout `<x-app>` yang bersih dan responsif.
- Buat `CartController` menggunakan **Laravel Session** (`session('cart')`):
  - Tambah produk ke keranjang (`add`), ubah jumlah (`update`), hapus item (`remove`), dan kosongkan (`clear`).
  - Validasi agar jumlah (`qty`) tidak melebihi stok produk yang tersedia (`products.stock`).

### 4. Checkout & Manajemen Pesanan (`OrderController`)
- **Alur Pelanggan:**
  - Form Checkout: isi `shipping_address`, `phone`, dan `notes` opsional.
  - Proses Checkout di dalam `DB::transaction()`: validasi ulang stok tiap item, buat `orders` (kode `ORD-YYYYMMDD-XXX`, status `menunggu_pembayaran`), buat `order_items`, kurangi `products.stock`, lalu hapus `session('cart')`.
  - Halaman daftar & detail pesanan milik pelanggan sendiri (`user_id = auth()->id()`).
- **Alur Admin / Staf Toko:**
  - Melihat seluruh daftar pesanan dengan DataTables, melihat detail item, dan memperbarui status pesanan (`diproses` -> `dikirim` -> `selesai` atau `dibatalkan`).
  - Jika pesanan dibatalkan (`dibatalkan`), kembalikan stok produk sesuai `qty` di `order_items` di dalam `DB::transaction()`.

### 5. Routing & Sidebar Menu
- Daftarkan route katalog, keranjang, checkout, dan pesanan sesuai hak akses role masing-masing.
- Tambahkan menu Katalog Jam, Keranjang, dan Pesanan ke sidebar `layouts/app.blade.php`.

---

## Kriteria Penerimaan (Acceptance Criteria)
- [ ] Tabel `orders` dan `order_items` berhasil dibuat dan di-seed.
- [ ] Pelanggan dapat memfilter katalog berdasarkan merek, kategori, dan kata kunci.
- [ ] Keranjang belanja tersimpan di Session, mendukung tambah/ubah/hapus item, serta memvalidasi batas stok.
- [ ] Checkout berhasil membuat `orders` dan `order_items`, mengurangi stok produk, dan mengosongkan session keranjang.
- [ ] Admin/Staf Toko dapat memperbarui status pesanan, dan pembatalan pesanan mengembalikan stok produk.
