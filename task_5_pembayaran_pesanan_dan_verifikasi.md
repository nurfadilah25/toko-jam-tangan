# Task 5: Pembayaran Pesanan (Unggah Bukti Transfer) dan Verifikasi

## Kepatuhan Standar & Konvensi Proyek
> **WAJIB DIPATUHI:** Seluruh pengerjaan pada task ini — meliputi struktur menu sidebar (`layouts/app.blade.php`), fitur, alur UI/UX (Bootstrap 5, DataTables, Parsley.js, Select2, SweetAlert2, `#detailModal`, `#deleteModal`), arsitektur MVC, standar penulisan kode (`#[Fillable([...])]`, validasi Bahasa Indonesia, `try-catch` dengan `report($e)`), serta data dummy dengan Seeder — **wajib mematuhi `rule.MD`** dan konsisten dengan konvensi kode existing di proyek tanpa membuat pola baru.

---

## Tujuan Task
Membangun modul **Pembayaran Pesanan (`payments`)** agar pelanggan dapat mengunggah bukti transfer pembayaran dan **Admin / Staf Toko** dapat memverifikasi (menyetujui atau menolak) pembayaran tersebut.

---

## Ruang Lingkup Pekerjaan

### 1. Migration & Model (`payments`)
- Buat migration `payments` sesuai skema di `PRD.md`:
  - `id`, `order_id` (FK -> `orders.id` cascade), `bank_name`, `account_name`, `amount`, `payment_date` (datetime), `proof_image`, `status` (`menunggu_verifikasi`, `diterima`, `ditolak`), `verified_by` (FK -> `users.id`, nullable), `verified_at` (datetime, nullable), `notes` (nullable), `timestamps`.
- Buat model `Payment` dengan `#[Fillable([...])]`, `casts()`, dan relasi `belongsTo` ke `Order` serta `User` (`verifier`).

### 2. Seeder Data Realistis
- Buat `PaymentSeeder` berisi contoh data pembayaran yang terhubung dengan pesanan di `OrderSeeder` (status `menunggu_verifikasi` dan `diterima`).
- Daftarkan ke `DatabaseSeeder`.

### 3. Unggah Bukti Transfer oleh Pelanggan
- Pada detail pesanan berstatus `menunggu_pembayaran`, tampilkan informasi rekening bank tujuan toko dan form unggah bukti transfer (`bank_name`, `account_name`, `amount`, `payment_date`, `proof_image`).
- Pastikan pelanggan hanya dapat mengunggah pembayaran untuk pesanan miliknya sendiri (`order->user_id === auth()->id()`).
- Simpan file gambar bukti transfer ke `Storage::disk('public')` (`payments/...`) dengan validasi tipe gambar (`jpg, jpeg, png, webp`) dan ukuran maksimal (misal 2MB), serta penanganan penghapusan file jika terjadi error (`catch (Throwable $e)`).
- Setelah unggah berhasil (dalam `DB::transaction()`), simpan record `payments` dengan status `menunggu_verifikasi` dan ubah status `orders` menjadi `menunggu_verifikasi`.

### 4. Verifikasi Pembayaran oleh Admin / Staf Toko
- Buat `PaymentController` untuk menampilkan daftar pembayaran (dengan DataTables), melihat bukti transfer pada `#detailModal`, serta aksi verifikasi (`approve` / `reject`).
- Aturan verifikasi dalam `DB::transaction()`:
  - **Disetujui (`diterima`):** Isi `verified_by` dan `verified_at`, ubah status `payments` menjadi `diterima`, dan ubah status `orders` menjadi `diproses`.
  - **Ditolak (`ditolak`):** Isi `verified_by`, `verified_at`, dan `notes` (alasan penolakan wajib diisi), ubah status `payments` menjadi `ditolak`, dan kembalikan status `orders` ke `menunggu_pembayaran` agar pelanggan dapat mengunggah ulang bukti transfer.

### 5. Routing & Sidebar Menu
- Daftarkan route pembayaran pelanggan dan verifikasi pembayaran (`role:Superadmin,Admin,Staf Toko`) di `routes/web.php`.
- Tambahkan menu Pembayaran di sidebar `layouts/app.blade.php` untuk `Superadmin`, `Admin`, dan `Staf Toko`.

---

## Kriteria Penerimaan (Acceptance Criteria)
- [ ] Tabel `payments` berhasil dibuat dan di-seed dengan data realistis.
- [ ] Pelanggan dapat mengunggah bukti transfer pada pesanan miliknya yang berstatus `menunggu_pembayaran`.
- [ ] Bukti transfer tersimpan aman di `storage/app/public/payments` dan dapat dilihat di modal detail.
- [ ] Admin/Staf Toko dapat menyetujui atau menolak pembayaran; status pesanan ikut berubah secara otomatis dan konsisten.
