# Task 4: Pencatatan Pesanan di Toko dan Pembayaran (`orders`, `order_items`, & `payments`)

## Kepatuhan Standar & Konvensi Proyek
> **WAJIB DIPATUHI:** Seluruh pengerjaan pada task ini — meliputi struktur menu sidebar (`layouts/app.blade.php`), fitur, alur UI/UX (Bootstrap 5, DataTables, Parsley.js, Select2, SweetAlert2, `#detailModal`, `#deleteModal`), arsitektur MVC, standar penulisan kode (`#[Fillable([...])]`, validasi Bahasa Indonesia, `try-catch` dengan `report($e)`, dan `DB::transaction`), serta data dummy dengan Seeder — **wajib mematuhi `rule.MD`** dan konsisten dengan konvensi kode existing tanpa membuat pola baru.

---

## Tabel yang Dicakup
1. `orders`
2. `order_items`
3. `payments`

---

## Ruang Lingkup Pekerjaan

### 1. Migration & Model
- **`orders`**: `id`, `order_code` (unik), `user_id` (FK -> `users.id`, petugas yang mencatat), `customer_name`, `phone`, `order_date` (datetime), `total_amount` (unsignedBigInteger), `status` (`menunggu_pembayaran`, `selesai`, `dibatalkan`), `notes` (nullable), `timestamps`.
- **`order_items`**: `id`, `order_id` (FK -> `orders.id` cascade), `product_id` (FK -> `products.id`), `qty` (unsignedInteger), `unit_price` (unsignedBigInteger), `subtotal` (unsignedBigInteger), `timestamps`.
- **`payments`**: `id`, `order_id` (FK -> `orders.id` cascade), `user_id` (FK -> `users.id`, petugas yang mencatat), `payment_method` (`tunai`, `transfer`), `amount` (unsignedBigInteger), `payment_date` (datetime), `notes` (nullable), `timestamps`.
- Buat model `Order`, `OrderItem`, dan `Payment` dengan `#[Fillable([...])]`, `casts()`, serta relasi Eloquent.

### 2. Seeder Realistis
- Buat `OrderSeeder` (beserta `order_items`) berisi 3–4 contoh pesanan dengan variasi status (`menunggu_pembayaran`, `selesai`, `dibatalkan`).
- Buat `PaymentSeeder` berisi contoh pembayaran (`tunai` dan `transfer`) untuk pesanan berstatus `selesai`.
- Daftarkan keduanya di `DatabaseSeeder`.

### 3. Controller, Views, & Aturan Bisnis Pesanan (`OrderController`)
- Buat `OrderController` (`index`, `create`, `store`, `show`, serta aksi `cancel` untuk pembatalan) dengan kode otomatis `ORD-YYYYMMDD-XXX` dan `user_id = auth()->id()`.
- **Aturan Pesanan & Stok (`DB::transaction`):**
  - **Status awal pesanan selalu `menunggu_pembayaran`.**
  - Saat disimpan dalam `DB::transaction()`, kunci produk dengan `lockForUpdate()`, validasi `stock >= qty` (**stok tidak boleh minus**), lalu kurangi `products.stock` sejumlah `qty`.
  - Pesanan **tidak bisa diubah atau dihapus**, hanya bisa **dibatalkan** (`dibatalkan`) selama **belum ada pembayaran** yang tercatat dan statusnya masih `menunggu_pembayaran`.
  - Saat dibatalkan dalam `DB::transaction()`, kembalikan `products.stock` **satu kali** sejumlah `qty` di `order_items`.

### 4. Controller, Views, & Aturan Bisnis Pembayaran (`PaymentController`)
- Buat `PaymentController` (`index`, `create`, `store`, `show`) dengan `user_id = auth()->id()`.
- **Aturan Pembayaran (`DB::transaction`):**
  - Pembayaran **hanya** dapat dicatat untuk pesanan berstatus **`menunggu_pembayaran`**.
  - Validasi `amount > 0` dan **tidak boleh melebihi sisa tagihan** (`orders.total_amount - total_paid`).
  - Data pembayaran **tidak bisa diubah atau dihapus**.
  - Hitung total pembayaran pesanan; jika **lunas** (`total_paid >= orders.total_amount`), ubah status pesanan di `orders` menjadi **`selesai`**.
- Daftarkan route `/order` dan `/payment` di dalam middleware `auth` serta tambahkan menu Pesanan dan Pembayaran ke sidebar `layouts/app.blade.php`.

---

## Kriteria Penerimaan (Dapat Diuji Manual)
- [ ] `php artisan migrate:fresh --seed` berhasil membuat tabel `orders`, `order_items`, dan `payments` beserta data dummy.
- [ ] Pesanan baru selalu berstatus `menunggu_pembayaran`, mengurangi stok produk, dan menolak transaksi jika stok tidak mencukupi (tidak boleh minus).
- [ ] Pesanan tidak dapat diubah/dihapus; pembatalan pesanan yang belum memiliki pembayaran mengembalikan stok tepat satu kali.
- [ ] Pembayaran hanya bisa diinput untuk pesanan `menunggu_pembayaran`, nominal melebihi sisa tagihan ditolak, dan jika lunas status pesanan otomatis menjadi `selesai`.
- [ ] Pembayaran tidak dapat diubah maupun dihapus, dan pesanan yang sudah dibayar tidak dapat dibatalkan.
