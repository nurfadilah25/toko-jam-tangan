# Product Requirements Document (PRD): Aplikasi Toko Jam Tangan

**Versi Dokumen:** 2.0  
**Tanggal:** 30 Desember 2026  
**Disusun oleh:** Senior Product Manager & Tech Lead  
**Target Platform:** Web Application (Laravel 13 + Laravel Nicedash)  

---

## 1. Ringkasan Eksekutif & Latar Belakang Masalah

### 1.1 Latar Belakang
**Toko Jam Tangan** adalah usaha ritel dan layanan purna jual yang melayani penjualan jam tangan berbagai merek serta jasa perbaikan/servis jam tangan secara langsung di toko (*in-store*). Saat ini, operasional toko masih dilakukan secara manual (pencatatan buku/spreadsheet terpisah), sehingga menimbulkan beberapa kendala utama:
- **Ketidakakuratan Stok:** Pencatatan stok masuk dari pemasok dan stok keluar dari penjualan sering tidak sinkron, menyebabkan selisih stok atau stok minus tanpa terdeteksi.
- **Kesulitan Pengelolaan Produk:** Data merek, kategori, harga, dan spesifikasi jam tangan tersebar dan sulit dicari dengan cepat oleh petugas toko.
- **Pencatatan Penjualan & Pembayaran Lambat:** Pencatatan pesanan pelanggan di toko dan pelacakan status pembayaran (tunai maupun transfer) masih manual sehingga rawan tercecer.
- **Pelacakan Servis Tidak Terstruktur:** Pencatatan pengajuan servis jam tangan (ganti baterai, servis mesin, ganti kaca/tali, dll.) dan pembaruan status pengerjaannya sulit dipantau.
- **Pelaporan Manual:** Rekapitulasi laporan penjualan dan pembelian dari pemasok membutuhkan waktu lama dan rawan kesalahan hitung.

### 1.2 Tujuan Produk
Membangun aplikasi web internal **Toko Jam Tangan** yang sederhana, terintegrasi, dan mudah digunakan oleh pengelola toko untuk mendigitalisasi operasional utama: pengelolaan produk & stok, pembelian stok dari pemasok, pencatatan pesanan di toko, pencatatan pembayaran, pencatatan & pelacakan servis jam tangan, serta laporan penjualan dan pembelian.

### 1.3 Batasan & Ruang Lingkup (Scope Tugas Kuliah)
Agar tetap fokus, realistis, dan mudah dipelihara, aplikasi ini dirancang sebagai sistem manajemen internal toko dengan pendekatan pragmatis:
- **Termasuk dalam ruang lingkup:** Autentikasi & manajemen user bawaan template (`Superadmin` dan `Admin`), master data merek/kategori/produk/pemasok, pencatatan pembelian pemasok (menambah stok otomatis), pencatatan pesanan di toko (mengurangi stok otomatis), pencatatan pembayaran (`tunai`/`transfer`), pencatatan & pembaruan status servis, serta laporan penjualan & pembelian (filter periode + cetak sederhana).
- **Di luar ruang lingkup (Out of Scope):** Portal/registrasi pelanggan, katalog publik online, keranjang belanja berbasis session, checkout mandiri, alamat pengiriman/kurir, unggah bukti transfer & verifikasi pembayaran, payment gateway otomatis, multi-gudang/multi-cabang, dan akuntansi/jurnal umum.

---

## 2. Pengguna & Hak Akses (Role & Permissions)

Aplikasi menggunakan **2 role bawaan template Laravel Nicedash** (`users.role` dengan nilai `Superadmin` dan `Admin`):

| Role | Deskripsi | Hak Akses Utama |
| :--- | :--- | :--- |
| **Superadmin** | Pemilik atau pengelola utama sistem yang memiliki akses penuh terhadap konfigurasi aplikasi, user, dan seluruh operasional toko. | - Manajemen User (`users`) & Pengaturan Aplikasi (`settings`)<br>- CRUD Master Data (`brands`, `categories`, `products`, `suppliers`)<br>- Pencatatan Pembelian Pemasok (`purchases`)<br>- Pencatatan Pesanan di Toko (`orders`) & Pembayaran (`payments`)<br>- Pencatatan & Manajemen Servis (`service_requests`)<br>- Melihat & mencetak Laporan Penjualan dan Pembelian |
| **Admin** | Petugas/pengelola operasional harian toko yang menangani transaksi penjualan, pembelian stok, servis, dan pelaporan. | - CRUD Master Data (`brands`, `categories`, `products`, `suppliers`)<br>- Pencatatan Pembelian Pemasok (`purchases`)<br>- Pencatatan Pesanan di Toko (`orders`) & Pembayaran (`payments`)<br>- Pencatatan & Manajemen Servis (`service_requests`)<br>- Melihat & mencetak Laporan Penjualan dan Pembelian |

---

## 3. Spesifikasi Fungsional (Fitur Utama)

### Fitur 1: Daftar & Filter Produk Berdasarkan Merek dan Kategori
- **Tujuan:** Memudahkan `Superadmin` dan `Admin` mencari dan memeriksa daftar jam tangan beserta ketersediaan stoknya berdasarkan merek (*brand*) dan kategori (*category*).
- **Kebutuhan Fungsional:**
  - Menampilkan daftar produk dengan informasi: foto jam, SKU, nama produk, merek, kategori, harga jual (format Rupiah `Rp`), dan jumlah stok tersedia.
  - Filter produk berdasarkan **Merek** (`brands`), **Kategori** (`categories`), dan pencarian kata kunci (nama/SKU).
  - Halaman/modal detail produk menampilkan deskripsi lengkap, harga beli, harga jual, stok saat ini, dan stok minimum.

### Fitur 2: Manajemen Produk dan Stok
- **Tujuan:** Mengelola data master jam tangan, merek, kategori, serta menjaga keakuratan jumlah stok.
- **Kebutuhan Fungsional:**
  - CRUD **Merek (`brands`)**: nama merek, slug, deskripsi opsional, status aktif.
  - CRUD **Kategori (`categories`)**: nama kategori (misal: Analog, Digital, Chronograph, Smartwatch, Klasik), slug, deskripsi.
  - CRUD **Produk (`products`)**: relasi ke `brand_id` dan `category_id`, SKU unik, nama jam, deskripsi, harga beli, harga jual, stok saat ini, stok minimum (indikator stok menipis), gambar produk, dan status aktif.
  - **Aturan Stok:** Stok tidak boleh bernilai minus (`>= 0`), bertambah otomatis saat pembelian pemasok berstatus `selesai`, berkurang saat pesanan disimpan, dan kembali satu kali jika pesanan dibatalkan.
  - **Aturan Penghapusan Master Data:** Merek (`brands`), kategori (`categories`), dan produk (`products`) yang sudah dipakai pada data lain (misalnya produk, item pembelian, atau item pesanan) **tidak boleh dihapus**.

### Fitur 3: Pembelian Stok dari Pemasok
- **Tujuan:** Mencatat pengadaan stok jam tangan baru dari pemasok agar riwayat kulakan dan penambahan stok terdokumentasi dengan aman.
- **Kebutuhan Fungsional:**
  - CRUD **Pemasok (`suppliers`)**: nama pemasok/distributor, nama kontak, nomor telepon, email, alamat.
  - Pencatatan transaksi **Pembelian (`purchases`)**: nomor pembelian otomatis (misal `PO-YYYYMMDD-XXX`), memilih pemasok, tanggal pembelian, status (`draft`, `selesai`, `dibatalkan`), catatan, dan daftar item (`purchase_items`) berisi produk, jumlah (`qty`), dan harga beli satuan.
  - Perhitungan subtotal per item dan total pembelian otomatis di server-side.
  - **Aturan Stok & Kunci Data:** Saat pembelian berstatus `selesai`, stok masing-masing produk bertambah sejumlah `qty` yang dibeli. Pembelian yang sudah berstatus **`selesai` tidak boleh diubah atau dihapus**.
  - **Aturan Penghapusan Pemasok:** Pemasok (`suppliers`) yang sudah dipakai pada data pembelian (`purchases`) **tidak boleh dihapus**.

### Fitur 4: Pencatatan Pesanan di Toko
- **Tujuan:** Memungkinkan `Superadmin` / `Admin` mencatat transaksi pemesanan jam tangan pelanggan langsung di toko.
- **Kebutuhan Fungsional:**
  - Petugas mencatat pesanan baru pada tabel `orders` dengan mengisi: nama pelanggan (`customer_name`), nomor telepon (`phone`), tanggal pesanan (`order_date`), catatan opsional (`notes`), serta daftar produk yang dibeli (`order_items`).
  - Sistem menghasilkan kode pesanan unik otomatis (misal `ORD-YYYYMMDD-XXX`), mencatat `user_id` sebagai petugas yang menginput, dan menetapkan **status awal selalu `menunggu_pembayaran`**.
  - Status pesanan yang tersedia: `menunggu_pembayaran`, `selesai`, dan `dibatalkan`.
  - **Aturan Pengubahan & Pembatalan Pesanan:** Pesanan **tidak bisa diubah atau dihapus**, hanya bisa dibatalkan (`dibatalkan`) selama **belum ada pembayaran** yang tercatat untuk pesanan tersebut.
  - **Aturan Stok Pesanan:**
    - Saat pesanan disimpan (`DB::transaction`), sistem memvalidasi stok mencukupi (`stock >= qty`, **stok tidak boleh minus**) lalu mengurangi `products.stock` sejumlah `qty`.
    - Jika pesanan diubah statusnya menjadi `dibatalkan`, stok produk dikembalikan **satu kali** (hanya jika status sebelumnya bukan `dibatalkan`; pesanan yang sudah `dibatalkan` tidak dapat memicu pengembalian stok ulang).

### Fitur 5: Pencatatan Pembayaran Pesanan
- **Tujuan:** Mencatat pembayaran pesanan pelanggan yang dilakukan di toko secara tunai maupun transfer.
- **Kebutuhan Fungsional:**
  - `Superadmin` / `Admin` mencatat pembayaran untuk pesanan (`orders`) ke tabel `payments` dengan data: metode pembayaran (`tunai` atau `transfer`), nominal (`amount`), tanggal pembayaran (`payment_date`), catatan opsional, dan `user_id` petugas yang mencatat.
  - Sistem menghitung total pembayaran yang masuk untuk pesanan terkait.
  - **Aturan Pembayaran & Pelunasan:**
    - Pembayaran hanya dapat dicatat untuk pesanan yang berstatus **`menunggu_pembayaran`**.
    - Nominal pembayaran (`amount`) **tidak boleh melebihi sisa tagihan** pesanan (`orders.total_amount - total_paid`).
    - Data pembayaran yang sudah dicatat **tidak bisa diubah atau dihapus**.
    - Jika total nominal pembayaran sudah **lunas** (`total_paid >= orders.total_amount`), status pesanan pada tabel `orders` otomatis berubah menjadi **`selesai`**.

### Fitur 6: Pencatatan dan Status Servis Jam
- **Tujuan:** Mencatat permohonan servis jam tangan pelanggan yang datang ke toko dan memantau progres pengerjaannya.
- **Kebutuhan Fungsional:**
  - `Superadmin` / `Admin` mencatat pengajuan servis baru (`service_requests`) berisi: `user_id` (petugas yang mencatat), nama pelanggan (`customer_name`), nomor telepon (`phone`), merek/tipe jam (`watch_brand`), keluhan/kerusakan (`complaint`), foto kondisi jam opsional (`photo`), estimasi biaya (`estimated_cost`), estimasi tanggal selesai (`estimated_completion_date`), dan catatan teknisi (`technician_notes`).
  - Sistem menghasilkan nomor tiket servis unik otomatis (misal `SRV-YYYYMMDD-XXX`) dengan status awal `diajukan`.
  - Petugas dapat memperbarui status servis secara bertahap:
    1. `diajukan`
    2. `diperiksa`
    3. `dikerjakan`
    4. `selesai`
    5. `diambil`
    6. `dibatalkan`

### Fitur 7: Laporan Penjualan dan Pembelian
- **Tujuan:** Menyediakan rekapitulasi transaksi penjualan dan pembelian untuk kebutuhan evaluasi toko dan dokumentasi tugas kuliah.
- **Kebutuhan Fungsional:**
  - **Laporan Penjualan:** Menampilkan daftar transaksi `orders` (khususnya berstatus `selesai`) dengan filter rentang tanggal (`start_date` – `end_date`) dan status pesanan, beserta ringkasan total transaksi dan total omzet penjualan.
  - **Laporan Pembelian:** Menampilkan daftar transaksi `purchases` dari pemasok dengan filter rentang tanggal dan pemasok, beserta ringkasan total transaksi dan total pengeluaran pembelian stok.
  - **Ringkasan Dashboard:** Menampilkan kartu statistik sederhana (Total Produk, Stok Menipis, Pesanan Menunggu Pembayaran, Servis Aktif, Total Penjualan Bulan Ini) menggunakan komponen UI Laravel Nicedash.
  - Tersedia tombol **Cetak / Print View** berbasis halaman web yang rapi.

---

## 4. Ketentuan Teknis & Non-Fungsional

- **Framework:** Laravel 13 (mengikuti struktur dan standar `rule.MD` pada template **Laravel Nicedash**).
- **Frontend UI:** Blade Templates, Bootstrap 5, DataTables, Parsley.js, Select2, SweetAlert2, FontAwesome, dan Vite.
- **Database:** SQLite (`database/database.sqlite`).
- **Lokalisasi & Waktu:**
  - `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`
  - `APP_TIMEZONE=Asia/Makassar` (WITA)
  - Format mata uang Rupiah (`Rp 1.500.000`) dan tanggal Indonesia (`d F Y, H:i`).
- **Keamanan:**
  - Proteksi seluruh route operasional dengan middleware `auth`, serta `role:Superadmin` khusus untuk manajemen user (`users`) dan pengaturan (`settings`) atau sesuai matriks hak akses.
  - Validasi input server-side dengan pesan Bahasa Indonesia serta proteksi mass-assignment (`#[Fillable([...])]`).
  - Unggahan gambar (foto produk, foto servis) disimpan di `storage/app/public/...` dan divalidasi tipe serta ukurannya.
- **Seeder Data:** Setiap dari 10 tabel baru wajib memiliki seeder dengan data berbahasa Indonesia yang realistis (merek jam populer seperti Casio, Seiko, Alexandre Christie, Fossil, Citizen; kategori; produk jam beserta harga & stok; pemasok; contoh pembelian; contoh pesanan & item; contoh pembayaran; dan contoh pengajuan servis) agar aplikasi langsung siap diuji setelah `migrate --seed`.

---

## 5. Skema Data & Arsitektur

### 5.1 Penjelasan Naratif Skema Data & Arsitektur

#### A. Arsitektur Aplikasi
Aplikasi dibangun di atas arsitektur **Monolitik MVC (Model-View-Controller)** khas **Laravel 13** dan mengikuti konvensi template **Laravel Nicedash**:
1. **Lapisan Routing (`routes/web.php`):**
   - Rute tamu (`guest`): halaman login (`AuthController`).
   - Rute terautentikasi (`auth` — dapat diakses `Superadmin` dan `Admin`): dashboard, profil pribadi, daftar/filter produk, CRUD master data (`brands`, `categories`, `products`, `suppliers`), pembelian (`purchases`), pesanan (`orders`), pembayaran (`payments`), servis (`service_requests`), dan laporan (`reports`).
   - Rute khusus `Superadmin` (`role:Superadmin`): manajemen user (`UserController`) dan pengaturan aplikasi (`SettingController`).
2. **Lapisan Controller & Integritas Transaksi:**
   - Menggunakan Resource Controller (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) dengan Route Model Binding, validasi eksplisit `$request->validate()` berbahasa Indonesia, dan penanganan transaksi database (`DB::transaction`) pada proses pembelian stok, pencatatan/pembatalan pesanan, serta pencatatan pembayaran agar data dan stok selalu konsisten.
3. **Lapisan Penyimpanan File:**
   - File gambar (foto produk dan foto jam servis) disimpan pada disk `public` (`storage/app/public/...`) dan diakses melalui symlink `public/storage`.

#### B. Struktur Tabel Database
Aplikasi menggunakan **2 tabel bawaan** (`users` dan `settings`, di luar tabel sistem `sessions`, `cache`, `jobs`) serta **tepat 10 tabel baru** berikut:

1. **`brands` (Merek Jam)**
   - Menyimpan daftar merek jam tangan.
   - Kolom utama: `id`, `name` (unik), `slug` (unik), `description` (nullable), `is_active` (boolean, default `true`), `timestamps`.
   - Relasi: memiliki banyak `products` (`hasMany`).

2. **`categories` (Kategori Jam)**
   - Menyimpan pengelompokan jenis jam tangan (Analog, Digital, Chronograph, Smartwatch, Klasik).
   - Kolom utama: `id`, `name` (unik), `slug` (unik), `description` (nullable), `timestamps`.
   - Relasi: memiliki banyak `products` (`hasMany`).

3. **`products` (Produk Jam Tangan)**
   - Menyimpan informasi detail jam tangan dan stok tersedia.
   - Kolom utama: `id`, `brand_id` (FK -> `brands.id`), `category_id` (FK -> `categories.id`), `sku` (unik), `name`, `slug` (unik), `description` (text, nullable), `purchase_price` (unsignedBigInteger), `selling_price` (unsignedBigInteger), `stock` (unsignedInteger, default `0`), `min_stock` (unsignedInteger, default `5`), `image` (nullable), `is_active` (boolean, default `true`), `timestamps`.
   - Relasi: `belongsTo` `Brand` dan `Category`; `hasMany` `PurchaseItem` dan `OrderItem`.

4. **`suppliers` (Pemasok)**
   - Menyimpan data distributor atau pemasok jam tangan.
   - Kolom utama: `id`, `name`, `contact_person` (nullable), `phone`, `email` (nullable), `address` (text, nullable), `timestamps`.
   - Relasi: memiliki banyak `purchases` (`hasMany`).

5. **`purchases` (Pembelian Stok dari Pemasok)**
   - Menyimpan header transaksi pembelian stok dari pemasok. Pembelian berstatus `selesai` tidak boleh diubah atau dihapus.
   - Kolom utama: `id`, `purchase_code` (unik, misal `PO-20261230-001`), `supplier_id` (FK -> `suppliers.id`), `user_id` (FK -> `users.id`, petugas yang mencatat), `purchase_date` (date), `total_amount` (unsignedBigInteger), `status` (string/enum: `draft`, `selesai`, `dibatalkan`), `notes` (text, nullable), `timestamps`.
   - Relasi: `belongsTo` `Supplier` dan `User`; `hasMany` `PurchaseItem`.

6. **`purchase_items` (Detail Item Pembelian)**
   - Menyimpan rincian produk yang dibeli pada setiap transaksi pembelian.
   - Kolom utama: `id`, `purchase_id` (FK -> `purchases.id`, cascade on delete), `product_id` (FK -> `products.id`), `qty` (unsignedInteger), `unit_price` (unsignedBigInteger), `subtotal` (unsignedBigInteger), `timestamps`.
   - Relasi: `belongsTo` `Purchase` dan `Product`.

7. **`orders` (Pesanan di Toko)**
   - Menyimpan header transaksi pesanan pelanggan yang dicatat oleh petugas di toko.
   - Kolom utama: `id`, `order_code` (unik, misal `ORD-20261230-001`), `user_id` (FK -> `users.id`, petugas yang mencatat), `customer_name` (string), `phone` (string), `order_date` (datetime), `total_amount` (unsignedBigInteger), `status` (string/enum: `menunggu_pembayaran`, `selesai`, `dibatalkan`), `notes` (text, nullable), `timestamps`.
   - Relasi: `belongsTo` `User` (petugas); `hasMany` `OrderItem` dan `Payment`.

8. **`order_items` (Detail Item Pesanan)**
   - Menyimpan rincian produk jam yang dipesan dalam satu order (menyimpan snapshot `unit_price` saat transaksi).
   - Kolom utama: `id`, `order_id` (FK -> `orders.id`, cascade on delete), `product_id` (FK -> `products.id`), `qty` (unsignedInteger), `unit_price` (unsignedBigInteger), `subtotal` (unsignedBigInteger), `timestamps`.
   - Relasi: `belongsTo` `Order` dan `Product`.

9. **`payments` (Pembayaran Pesanan)**
   - Menyimpan catatan pembayaran pesanan (tunai atau transfer) yang diinput oleh petugas. Jika total pembayaran lunas, status `orders` otomatis menjadi `selesai`.
   - Kolom utama: `id`, `order_id` (FK -> `orders.id`, cascade on delete), `user_id` (FK -> `users.id`, petugas yang mencatat), `payment_method` (string/enum: `tunai`, `transfer`), `amount` (unsignedBigInteger), `payment_date` (datetime), `notes` (text, nullable), `timestamps`.
   - Relasi: `belongsTo` `Order` dan `User` (petugas).

10. **`service_requests` (Pengajuan Servis Jam)**
    - Menyimpan data servis jam tangan pelanggan yang dicatat oleh petugas di toko beserta estimasi dan status pengerjaannya.
    - Kolom utama: `id`, `service_code` (unik, misal `SRV-20261230-001`), `user_id` (FK -> `users.id`, petugas yang mencatat), `customer_name` (string), `phone` (string), `watch_brand` (string, merek/tipe jam), `complaint` (text, keluhan kerusakan), `photo` (nullable, foto jam), `estimated_cost` (unsignedBigInteger, nullable), `estimated_completion_date` (date, nullable), `status` (string/enum: `diajukan`, `diperiksa`, `dikerjakan`, `selesai`, `diambil`, `dibatalkan`), `technician_notes` (text, nullable), `timestamps`.
    - Relasi: `belongsTo` `User` (petugas yang mencatat).

---

### 5.2 Entity Relationship Diagram (ERD)

Diagram berikut menggambarkan hubungan antara tabel bawaan (`users`, `settings`) dan **10 tabel baru** dalam sistem **Toko Jam Tangan**:

```mermaid
erDiagram
    users ||--o{ purchases : "mencatat"
    users ||--o{ orders : "mencatat"
    users ||--o{ payments : "mencatat"
    users ||--o{ service_requests : "mencatat"

    brands ||--o{ products : "memiliki"
    categories ||--o{ products : "mengelompokkan"

    suppliers ||--o{ purchases : "memasok"
    purchases ||--o{ purchase_items : "berisi"
    products ||--o{ purchase_items : "dibeli_dalam"

    orders ||--o{ order_items : "berisi"
    products ||--o{ order_items : "dipesan_dalam"
    orders ||--o{ payments : "dibayar_dengan"

    users {
        bigint id PK
        string name
        string email UK
        string password
        string avatar
        enum role
        timestamps created_at_updated_at
    }

    settings {
        bigint id PK
        string app_name
        string copyright
        string keywords
        text description
        string logo
        timestamps created_at_updated_at
    }

    brands {
        bigint id PK
        string name UK
        string slug UK
        text description
        boolean is_active
        timestamps created_at_updated_at
    }

    categories {
        bigint id PK
        string name UK
        string slug UK
        text description
        timestamps created_at_updated_at
    }

    products {
        bigint id PK
        bigint brand_id FK
        bigint category_id FK
        string sku UK
        string name
        string slug UK
        text description
        bigint purchase_price
        bigint selling_price
        integer stock
        integer min_stock
        string image
        boolean is_active
        timestamps created_at_updated_at
    }

    suppliers {
        bigint id PK
        string name
        string contact_person
        string phone
        string email
        text address
        timestamps created_at_updated_at
    }

    purchases {
        bigint id PK
        string purchase_code UK
        bigint supplier_id FK
        bigint user_id FK
        date purchase_date
        bigint total_amount
        string status
        text notes
        timestamps created_at_updated_at
    }

    purchase_items {
        bigint id PK
        bigint purchase_id FK
        bigint product_id FK
        integer qty
        bigint unit_price
        bigint subtotal
        timestamps created_at_updated_at
    }

    orders {
        bigint id PK
        string order_code UK
        bigint user_id FK
        string customer_name
        string phone
        datetime order_date
        bigint total_amount
        string status
        text notes
        timestamps created_at_updated_at
    }

    order_items {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        integer qty
        bigint unit_price
        bigint subtotal
        timestamps created_at_updated_at
    }

    payments {
        bigint id PK
        bigint order_id FK
        bigint user_id FK
        string payment_method
        bigint amount
        datetime payment_date
        text notes
        timestamps created_at_updated_at
    }

    service_requests {
        bigint id PK
        string service_code UK
        bigint user_id FK
        string customer_name
        string phone
        string watch_brand
        text complaint
        string photo
        bigint estimated_cost
        date estimated_completion_date
        string status
        text technician_notes
        timestamps created_at_updated_at
    }
```

---

## 6. Rencana Implementasi Bertahap (Roadmap Singkat)

1. **Tahap 1 — Penyesuaian Akses Role & Fondasi Data:**
   - Memastikan pembagian hak akses `Superadmin` dan `Admin` pada `routes/web.php` dan menu sidebar sesuai role bawaan template.
   - Pembuatan 10 migration, 10 model (`#[Fillable([...])]` + relasi), serta seeder realistis untuk seluruh tabel.
2. **Tahap 2 — Master Data & Pembelian Pemasok:**
   - Modul CRUD `brands`, `categories`, `products` (termasuk filter merek/kategori dan indikator stok menipis), dan `suppliers` sesuai standar `rule.MD`.
   - Modul `purchases` (`purchase_items`) beserta penambahan stok otomatis dan penguncian data berstatus `selesai`.
3. **Tahap 3 — Pencatatan Pesanan & Pembayaran di Toko:**
   - Modul pencatatan `orders` & `order_items` (validasi stok tidak minus, pengurangan stok saat simpan, pengembalian stok satu kali saat dibatalkan).
   - Modul pencatatan `payments` (`tunai`/`transfer`) yang otomatis mengubah status pesanan menjadi `selesai` jika sudah lunas.
4. **Tahap 4 — Pencatatan Servis, Laporan, & Dashboard:**
   - Modul `service_requests` untuk mencatat pengajuan servis dan memperbarui status pengerjaan.
   - Modul Laporan Penjualan dan Laporan Pembelian dengan filter periode + tampilan cetak, serta pembaruan ringkasan statistik pada Dashboard.
