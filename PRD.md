# Product Requirements Document (PRD): Aplikasi Toko Jam Tangan

**Versi Dokumen:** 1.0  
**Tanggal:** 30 Desember 2026  
**Disusun oleh:** Senior Product Manager & Tech Lead  
**Target Platform:** Web Application (Laravel 13 + Laravel Nicedash)  

---

## 1. Ringkasan Eksekutif & Latar Belakang Masalah

### 1.1 Latar Belakang
**Toko Jam Tangan** adalah usaha ritel dan layanan purna jual yang melayani penjualan jam tangan berbagai merek serta jasa perbaikan/servis jam tangan. Saat ini, operasional toko masih dilakukan secara manual (pencatatan buku/spreadsheet terpisah), sehingga menimbulkan beberapa kendala utama:
- **Ketidakakuratan Stok:** Pencatatan stok masuk dari pemasok dan stok keluar dari penjualan sering tidak sinkron, menyebabkan selisih stok atau kehabisan barang tanpa terdeteksi.
- **Kesulitan Pengelolaan Produk:** Data merek, kategori, harga, dan spesifikasi jam tangan tersebar dan sulit dicari dengan cepat.
- **Proses Penjualan & Pembayaran Lambat:** Pelanggan tidak dapat melihat katalog dan ketersediaan stok secara mandiri, serta verifikasi pembayaran transfer masih memakan waktu.
- **Pelacakan Servis Tidak Terstruktur:** Pengajuan servis jam tangan (ganti baterai, servis mesin, ganti kaca/tali, dll.) dan pembaruan status pengerjaannya sulit dipantau oleh staf maupun pelanggan.
- **Pelaporan Manual:** Rekapitulasi laporan penjualan dan pembelian dari pemasok membutuhkan waktu lama dan rawan kesalahan hitung.

### 1.2 Tujuan Produk
Membangun aplikasi web **Toko Jam Tangan** yang sederhana, terintegrasi, dan mudah digunakan untuk mendigitalisasi alur bisnis utama toko: katalog & penjualan online sederhana, pembelian stok dari pemasok, verifikasi pembayaran transfer, manajemen pengajuan servis, serta laporan penjualan dan pembelian.

### 1.3 Batasan & Ruang Lingkup (Scope Tugas Kuliah)
Agar tetap fokus, realistis, dan mudah dipelihara, aplikasi ini dirancang dengan pendekatan pragmatis:
- **Termasuk dalam ruang lingkup:** Autentikasi & manajemen user (bawaan template), katalog publik/pelanggan, keranjang belanja berbasis **Session**, checkout & unggah bukti transfer, konfirmasi pembayaran oleh admin/staf, manajemen pembelian pemasok (menambah stok otomatis), manajemen pengajuan & status servis, serta laporan penjualan & pembelian (filter periode + cetak/ekspor sederhana).
- **Di luar ruang lingkup (Out of Scope):** Integrasi payment gateway otomatis (Midtrans/Xendit), integrasi kurir/ongkir API (RajaOngkir), multi-gudang/multi-cabang, akuntansi/jurnal umum, dan notifikasi WhatsApp/Email gateway berbayar.

---

## 2. Pengguna & Hak Akses (Role & Permissions)

Aplikasi mengadaptasi sistem autentikasi dan role bawaan **Laravel Nicedash** (`users.role`), dengan penyesuaian role untuk kebutuhan Toko Jam Tangan:

| Role | Deskripsi | Hak Akses Utama |
| :--- | :--- | :--- |
| **Admin** *(termasuk `Superadmin` bawaan template)* | Pemilik atau pengelola utama toko yang memiliki akses penuh terhadap seluruh data dan konfigurasi sistem. | - Manajemen User & Pengaturan Aplikasi (`users`, `settings`)<br>- CRUD Master Data (`brands`, `categories`, `products`, `suppliers`)<br>- Manajemen Pembelian Pemasok (`purchases`)<br>- Verifikasi Pembayaran & Manajemen Pesanan (`orders`, `payments`)<br>- Manajemen Pengajuan Servis (`service_requests`)<br>- Melihat & mencetak Laporan Penjualan dan Pembelian |
| **Staf Toko** | Karyawan toko yang bertugas menangani operasional harian penjualan, stok masuk, dan servis jam tangan. | - Melihat Katalog & CRUD Produk/Stok (`products`, `brands`, `categories`)<br>- Mencatat Pembelian dari Pemasok (`purchases`, `suppliers`)<br>- Memproses Pesanan & Verifikasi Pembayaran (`orders`, `payments`)<br>- Mengelola & memperbarui status Pengajuan Servis (`service_requests`)<br>- Melihat Laporan Penjualan dan Pembelian |
| **Pelanggan** | Pembeli dan pengguna jasa servis jam tangan yang telah mendaftar/login ke aplikasi. | - Menjelajahi Katalog Jam berdasarkan merek & kategori<br>- Mengelola Keranjang Belanja (disimpan di Session) & melakukan Checkout (`orders`)<br>- Mengunggah bukti transfer pembayaran (`payments`)<br>- Memantau riwayat & status pesanan pribadi<br>- Mengajukan permohonan servis & memantau status servis pribadi (`service_requests`) |

> **Catatan Teknis Role:** Pada template awal Laravel Nicedash, kolom `users.role` bertipe `enum('Superadmin', 'Admin')`. Untuk mendukung kebutuhan ini, kolom `role` pada tabel `users` diperluas (menggunakan `string` atau `enum`) untuk menampung nilai `Superadmin`, `Admin`, `Staf Toko`, dan `Pelanggan`, serta ditambahkan rute registrasi akun untuk `Pelanggan`.

---

## 3. Spesifikasi Fungsional (Fitur Utama)

### Fitur 1: Katalog Jam Berdasarkan Merek dan Kategori
- **Tujuan:** Memudahkan pelanggan dan staf menemukan jam tangan berdasarkan merek (*brand*) dan kategori (*category*).
- **Kebutuhan Fungsional:**
  - Menampilkan daftar produk aktif dengan informasi: foto jam, nama produk, merek, kategori, harga (format Rupiah `Rp`), dan status ketersediaan stok.
  - Filter produk berdasarkan **Merek** (`brands`), **Kategori** (`categories`), dan pencarian kata kunci (nama/SKU).
  - Halaman detail produk menampilkan deskripsi lengkap, spesifikasi singkat (misal: tipe mesin, diameter, ketahanan air), stok tersedia, dan tombol *Tambah ke Keranjang*.

### Fitur 2: Manajemen Produk dan Stok
- **Tujuan:** Mengelola data master jam tangan, merek, kategori, serta memantau perubahan jumlah stok secara akurat.
- **Kebutuhan Fungsional:**
  - CRUD **Merek (`brands`)**: nama merek, slug, deskripsi/negara asal opsional, status aktif.
  - CRUD **Kategori (`categories`)**: nama kategori (misal: Analog, Digital, Chronograph, Smartwatch, Klasik), slug, deskripsi.
  - CRUD **Produk (`products`)**: relasi ke `brand_id` dan `category_id`, SKU/kode produk unik, nama jam, deskripsi, harga beli (modal), harga jual, stok saat ini, stok minimum (indikator stok menipis), gambar produk, dan status aktif.
  - **Aturan Stok:** Stok bertambah otomatis saat transaksi pembelian pemasok (`purchases`) berstatus *Selesai/Diterima*, dan berkurang otomatis saat pesanan pelanggan (`orders`) dibuat/dikonfirmasi (atau dikembalikan jika pesanan dibatalkan).

### Fitur 3: Pembelian Stok dari Pemasok
- **Tujuan:** Mencatat pengadaan stok jam tangan baru dari pemasok agar riwayat kulakan dan penambahan stok terdokumentasi.
- **Kebutuhan Fungsional:**
  - CRUD **Pemasok (`suppliers`)**: nama pemasok/distributor, nama kontak, nomor telepon, email, alamat.
  - Pencatatan transaksi **Pembelian (`purchases`)**: nomor faktur/pembelian otomatis (misal `PO-YYYYMMDD-XXX`), memilih pemasok, tanggal pembelian, catatan, dan daftar item (`purchase_items`) berisi produk, jumlah (`qty`), dan harga beli satuan.
  - Perhitungan subtotal per item dan total pembelian otomatis.
  - Saat pembelian disimpan dengan status `selesai` (diterima), stok masing-masing produk di tabel `products` bertambah sejumlah `qty` yang dibeli.

### Fitur 4: Pemesanan Jam oleh Pelanggan (Keranjang di Session)
- **Tujuan:** Memberikan alur belanja yang sederhana dan cepat tanpa perlu tabel keranjang permanen di database.
- **Kebutuhan Fungsional:**
  - Pelanggan dapat menambahkan produk ke keranjang yang disimpan pada **Laravel Session** (`session('cart')`).
  - Di halaman keranjang, pelanggan dapat melihat daftar item, mengubah jumlah (`qty`) dengan validasi tidak melebihi stok tersedia, atau menghapus item.
  - Pada tahap **Checkout**, pelanggan mengisi/memverifikasi alamat pengiriman, nomor telepon penerima, dan catatan pesanan.
  - Sistem membuat record baru di tabel `orders` (kode pesanan unik misal `ORD-YYYYMMDD-XXX`, status awal `menunggu_pembayaran`) dan `order_items`, mengurangi stok produk (atau mengunci stok), serta mengosongkan session keranjang.

### Fitur 5: Pembayaran Pesanan (Unggah Bukti Transfer)
- **Tujuan:** Memfasilitasi pembayaran manual via transfer bank dengan bukti transfer yang dapat diverifikasi oleh Admin/Staf Toko.
- **Kebutuhan Fungsional:**
  - Pada detail pesanan berstatus `menunggu_pembayaran`, pelanggan melihat instruksi transfer (nomor rekening toko & total tagihan) dan form unggah bukti pembayaran (`payments`).
  - Pelanggan mengisi metode/bank pengirim, nominal transfer, tanggal transfer, dan mengunggah file gambar bukti transfer (`jpg`, `jpeg`, `png`, `webp`, maks. 2MB).
  - Status pesanan berubah menjadi `menunggu_verifikasi` (atau status pembayaran `menunggu_verifikasi`).
  - **Admin / Staf Toko** memeriksa bukti transfer melalui modal detail/halaman verifikasi, lalu memilih **Setujui (Valid)** atau **Tolak** (disertai catatan alasan).
  - Jika disetujui: status pembayaran menjadi `diterima` dan status pesanan berlanjut ke `diproses` → `dikirim` → `selesai`. Jika ditolak: status pembayaran menjadi `ditolak`, status pesanan kembali ke `menunggu_pembayaran` agar pelanggan dapat mengunggah ulang bukti transfer.

### Fitur 6: Pengajuan dan Status Servis Jam
- **Tujuan:** Mencatat permohonan servis jam tangan dari pelanggan dan memantau progres pengerjaannya secara transparan.
- **Kebutuhan Fungsional:**
  - Pelanggan dapat mengajukan servis baru melalui form pengajuan (`service_requests`), berisi: merek/tipe jam tangan, keluhan/kerusakan, foto kondisi jam (opsional), dan nomor telepon yang dapat dihubungi.
  - Sistem menghasilkan nomor tiket servis unik (misal `SRV-YYYYMMDD-XXX`) dengan status awal `diajukan`.
  - **Admin / Staf Toko** dapat meninjau pengajuan, menentukan estimasi biaya (`estimated_cost`), estimasi selesai, catatan teknisi, serta memperbarui status servis secara bertahap:
    1. `diajukan` (baru masuk dari pelanggan)
    2. `diperiksa` (pengecekan kondisi jam & penentuan estimasi biaya)
    3. `dikerjakan` (sedang dalam proses perbaikan)
    4. `selesai` (jam siap diambil / telah selesai diperbaiki)
    5. `diambil` (sudah diserahkan ke pelanggan)
    6. `dibatalkan` (dibatalkan oleh pelanggan atau toko)
  - Pelanggan dapat melihat daftar dan status terkini dari seluruh pengajuan servis miliknya.

### Fitur 7: Laporan Penjualan dan Pembelian
- **Tujuan:** Memberikan ringkasan performa transaksi toko untuk pengambilan keputusan dan rekap tugas/administrasi.
- **Kebutuhan Fungsional:**
  - **Laporan Penjualan:** Menampilkan daftar transaksi `orders` (yang telah dibayar/diproses/selesai) dengan filter rentang tanggal (`start_date` – `end_date`) dan status pesanan, serta ringkasan total transaksi dan total omzet penjualan.
  - **Laporan Pembelian:** Menampilkan daftar transaksi `purchases` dari pemasok dengan filter rentang tanggal dan pemasok, serta ringkasan total transaksi dan total pengeluaran pembelian stok.
  - **Ringkasan Dashboard:** Menampilkan kartu statistik sederhana (Total Produk, Stok Menipis, Pesanan Perlu Verifikasi, Servis Aktif, Total Penjualan Bulan Ini) menggunakan komponen UI Laravel Nicedash.
  - Tersedia tombol **Cetak / Print View** berbasis halaman web yang rapi untuk keperluan dokumentasi.

---

## 4. Ketentuan Teknis & Non-Fungsional

- **Framework:** Laravel 13 (mengikuti struktur dan standar `rule.MD` pada template **Laravel Nicedash**).
- **Frontend UI:** Blade Templates, Bootstrap 5, DataTables, Parsley.js, Select2, SweetAlert2, FontAwesome, dan Vite (`@tailwindcss/vite` / CSS bawaan template).
- **Database:** SQLite (`database/database.sqlite`).
- **Lokalisasi & Waktu:**
  - `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`
  - `APP_TIMEZONE=Asia/Makassar` (WITA)
  - Format mata uang Rupiah (`Rp 1.500.000`) dan tanggal Indonesia (`d F Y, H:i`).
- **Keamanan:**
  - Proteksi route dengan middleware `auth` dan `role:...`.
  - Validasi input server-side dengan pesan Bahasa Indonesia serta proteksi mass-assignment (`#[Fillable([...])]`).
  - Unggahan gambar (foto produk, bukti transfer, foto servis) disimpan di `storage/app/public/...` dan divalidasi tipe serta ukurannya.
- **Seeder Data:** Setiap dari 10 tabel baru wajib memiliki seeder dengan data berbahasa Indonesia yang realistis (merek jam populer seperti Casio, Seiko, Alexandre Christie, Fossil, Citizen; kategori; produk jam beserta harga & stok; pemasok; contoh pembelian; contoh pesanan & item; contoh pembayaran; dan contoh pengajuan servis) agar aplikasi langsung siap diuji setelah `migrate --seed`.

---

## 5. Skema Data & Arsitektur

### 5.1 Penjelasan Naratif Skema Data & Arsitektur

#### A. Arsitektur Aplikasi
Aplikasi dibangun di atas arsitektur **Monolitik MVC (Model-View-Controller)** khas **Laravel 13** dan mengikuti konvensi template **Laravel Nicedash**:
1. **Lapisan Routing (`routes/web.php`):**
   - Rute publik/tamu (`guest`): halaman login, registrasi pelanggan, serta halaman katalog depan (opsional dapat diakses sebelum login atau setelah login).
   - Rute terautentikasi (`auth`): dashboard, keranjang (session), checkout, riwayat pesanan, pengajuan servis, dan manajemen profil.
   - Rute khusus operasional toko (`role:Superadmin,Admin,Staf Toko`): manajemen master data (merek, kategori, produk, pemasok), pembelian pemasok, pengelolaan pesanan & verifikasi pembayaran, manajemen servis, dan laporan.
   - Rute khusus manajemen sistem (`role:Superadmin,Admin`): manajemen user (`users`) dan pengaturan aplikasi (`settings`).
2. **Lapisan Controller & Request Validation:**
   - Menggunakan Resource Controller (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) dengan Route Model Binding, validasi eksplisit `$request->validate()` berbahasa Indonesia, dan penanganan transaksi database (`DB::transaction`) pada proses checkout, pembelian stok, dan verifikasi pembayaran agar perubahan data dan stok selalu konsisten (atomik).
3. **Lapisan Penyimpanan Session & File:**
   - Keranjang belanja (`cart`) disimpan di driver session (`SESSION_DRIVER=database` pada tabel `sessions` bawaan Laravel), menyimpan array `[product_id => ['name', 'price', 'qty', 'image']]` sehingga ringan dan tidak menambah tabel baru.
   - File gambar (produk, bukti transfer, foto servis) disimpan pada disk `public` dan diakses melalui symlink `public/storage`.

#### B. Struktur Tabel Database
Aplikasi menggunakan **2 tabel bawaan** (`users` dan `settings`, di luar tabel sistem `sessions`, `cache`, `jobs`) serta **tepat 10 tabel baru** berikut:

1. **`brands` (Merek Jam)**
   - Menyimpan daftar merek jam tangan.
   - Kolom utama: `id`, `name` (unik), `slug` (unik), `description` (nullable), `is_active` (boolean, default `true`), `timestamps`.
   - Relasi: memiliki banyak `products` (`hasMany`).

2. **`categories` (Kategori Jam)**
   - Menyimpan pengelompokan jenis jam tangan (misal: Analog, Digital, Chronograph, Smartwatch).
   - Kolom utama: `id`, `name` (unik), `slug` (unik), `description` (nullable), `timestamps`.
   - Relasi: memiliki banyak `products` (`hasMany`).

3. **`products` (Produk Jam Tangan)**
   - Menyimpan informasi detail jam tangan dan stok tersedia.
   - Kolom utama: `id`, `brand_id` (FK -> `brands.id`), `category_id` (FK -> `categories.id`), `sku` (unik), `name`, `slug` (unik), `description` (text, nullable), `purchase_price` (integer/unsignedBigInteger, harga beli/modal), `selling_price` (integer/unsignedBigInteger, harga jual), `stock` (integer, default `0`), `min_stock` (integer, default `5`), `image` (nullable), `is_active` (boolean, default `true`), `timestamps`.
   - Relasi: `belongsTo` `Brand` dan `Category`; `hasMany` `PurchaseItem` dan `OrderItem`.

4. **`suppliers` (Pemasok)**
   - Menyimpan data distributor atau pemasok jam tangan.
   - Kolom utama: `id`, `name`, `contact_person` (nullable), `phone`, `email` (nullable), `address` (text, nullable), `timestamps`.
   - Relasi: memiliki banyak `purchases` (`hasMany`).

5. **`purchases` (Pembelian Stok dari Pemasok)**
   - Menyimpan header transaksi pembelian/kulakan stok dari pemasok.
   - Kolom utama: `id`, `purchase_code` (unik, misal `PO-20261230-001`), `supplier_id` (FK -> `suppliers.id`), `user_id` (FK -> `users.id`, staf/admin yang mencatat), `purchase_date` (date), `total_amount` (unsignedBigInteger), `status` (string/enum: `draft`, `selesai`, `dibatalkan`), `notes` (text, nullable), `timestamps`.
   - Relasi: `belongsTo` `Supplier` dan `User`; `hasMany` `PurchaseItem`.

6. **`purchase_items` (Detail Item Pembelian)**
   - Menyimpan rincian produk yang dibeli pada setiap transaksi pembelian.
   - Kolom utama: `id`, `purchase_id` (FK -> `purchases.id`, cascade on delete), `product_id` (FK -> `products.id`), `qty` (integer), `unit_price` (unsignedBigInteger), `subtotal` (unsignedBigInteger), `timestamps`.
   - Relasi: `belongsTo` `Purchase` dan `Product`.

7. **`orders` (Pesanan Pelanggan)**
   - Menyimpan header transaksi pemesanan jam oleh pelanggan.
   - Kolom utama: `id`, `order_code` (unik, misal `ORD-20261230-001`), `user_id` (FK -> `users.id`, pelanggan), `order_date` (datetime), `total_amount` (unsignedBigInteger), `status` (string/enum: `menunggu_pembayaran`, `menunggu_verifikasi`, `diproses`, `dikirim`, `selesai`, `dibatalkan`), `shipping_address` (text), `phone`, `notes` (text, nullable), `timestamps`.
   - Relasi: `belongsTo` `User`; `hasMany` `OrderItem`; `hasOne` / `hasMany` `Payment`.

8. **`order_items` (Detail Item Pesanan)**
   - Menyimpan rincian produk jam yang dipesan dalam satu order (menyimpan snapshot harga saat beli agar perubahan harga produk di masa depan tidak mengubah histori transaksi).
   - Kolom utama: `id`, `order_id` (FK -> `orders.id`, cascade on delete), `product_id` (FK -> `products.id`), `qty` (integer), `unit_price` (unsignedBigInteger), `subtotal` (unsignedBigInteger), `timestamps`.
   - Relasi: `belongsTo` `Order` dan `Product`.

9. **`payments` (Pembayaran Pesanan)**
   - Menyimpan data pembayaran transfer bank dan bukti unggahan pelanggan serta status verifikasinya.
   - Kolom utama: `id`, `order_id` (FK -> `orders.id`, cascade on delete), `bank_name` (bank pengirim/tujuan), `account_name` (nama pemilik rekening pengirim), `amount` (unsignedBigInteger), `payment_date` (datetime), `proof_image` (path file bukti transfer), `status` (string/enum: `menunggu_verifikasi`, `diterima`, `ditolak`), `verified_by` (FK -> `users.id`, nullable), `verified_at` (datetime, nullable), `notes` (text, nullable, alasan penolakan/catatan verifikasi), `timestamps`.
   - Relasi: `belongsTo` `Order` dan `User` (verifier).

10. **`service_requests` (Pengajuan Servis Jam)**
    - Menyimpan data permohonan servis jam tangan dari pelanggan beserta estimasi dan status pengerjaannya.
    - Kolom utama: `id`, `service_code` (unik, misal `SRV-20261230-001`), `user_id` (FK -> `users.id`, pelanggan), `handled_by` (FK -> `users.id`, nullable, staf/admin yang menangani), `watch_brand` (string, merek/tipe jam), `complaint` (text, keluhan kerusakan), `phone`, `photo` (nullable, foto jam), `estimated_cost` (unsignedBigInteger, nullable), `estimated_completion_date` (date, nullable), `status` (string/enum: `diajukan`, `diperiksa`, `dikerjakan`, `selesai`, `diambil`, `dibatalkan`), `technician_notes` (text, nullable), `timestamps`.
    - Relasi: `belongsTo` `User` (pelanggan) dan `User` (handler/teknisi).

---

### 5.2 Entity Relationship Diagram (ERD)

Diagram berikut menggambarkan hubungan antara tabel bawaan (`users`, `settings`) dan **10 tabel baru** dalam sistem **Toko Jam Tangan**:

```mermaid
erDiagram
    users ||--o{ purchases : "mencatat"
    users ||--o{ orders : "membuat"
    users ||--o{ payments : "memverifikasi"
    users ||--o{ service_requests : "mengajukan"
    users ||--o{ service_requests : "menangani"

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
        string role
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
        datetime order_date
        bigint total_amount
        string status
        text shipping_address
        string phone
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
        string bank_name
        string account_name
        bigint amount
        datetime payment_date
        string proof_image
        string status
        bigint verified_by FK
        datetime verified_at
        text notes
        timestamps created_at_updated_at
    }

    service_requests {
        bigint id PK
        string service_code UK
        bigint user_id FK
        bigint handled_by FK
        string watch_brand
        text complaint
        string phone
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

1. **Tahap 1 — Fondasi Data & Role:**
   - Penyesuaian role `users` (`Admin`, `Staf Toko`, `Pelanggan`, `Superadmin`) dan form registrasi pelanggan.
   - Pembuatan 10 migration, 10 model (`#[Fillable([...])]` + relasi), serta seeder realistis untuk seluruh tabel.
2. **Tahap 2 — Master Data & Pembelian Pemasok:**
   - Modul CRUD `brands`, `categories`, `products`, dan `suppliers` sesuai standar `rule.MD`.
   - Modul `purchases` beserta penambahan stok otomatis pada `products`.
3. **Tahap 3 — Katalog, Keranjang Session, & Pemesanan:**
   - Halaman katalog jam (filter merek, kategori, pencarian) dan detail jam.
   - Keranjang belanja berbasis Session, proses Checkout (`orders` + `order_items`), dan pengurangan stok.
4. **Tahap 4 — Pembayaran & Pengajuan Servis:**
   - Unggah bukti transfer (`payments`) oleh pelanggan dan verifikasi oleh Admin/Staf Toko.
   - Modul pengajuan dan pembaruan status servis (`service_requests`).
5. **Tahap 5 — Laporan & Pengujian Akhir:**
   - Halaman laporan penjualan & pembelian dengan filter tanggal + tampilan cetak.
   - Pembaruan widget ringkasan pada Dashboard dan verifikasi akhir seluruh alur pengguna.
