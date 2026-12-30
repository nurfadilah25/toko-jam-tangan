# Task 1: Penyesuaian Autentikasi, Role User, dan Visualisasi Dashboard

## Kepatuhan Standar & Konvensi Proyek
> **WAJIB DIPATUHI:** Seluruh pengerjaan pada task ini — meliputi struktur menu sidebar (`layouts/app.blade.php`), fitur, alur UI/UX (Bootstrap 5, DataTables, Parsley.js, Select2, SweetAlert2, `#detailModal`, `#deleteModal`), arsitektur MVC, standar penulisan kode (`#[Fillable([...])]`, validasi Bahasa Indonesia, `try-catch` dengan `report($e)`), serta data dummy dengan Seeder — **wajib mematuhi `rule.MD`** dan konsisten dengan konvensi kode existing di proyek tanpa membuat pola baru.

---

## Tujuan Task
Menyesuaikan sistem autentikasi, manajemen user, dan visualisasi dashboard bawaan template **Laravel Nicedash** agar mendukung role pengguna pada **Toko Jam Tangan** sesuai `PRD.md`, yaitu **Admin** (serta menjaga kompatibilitas `Superadmin` bawaan template), **Staf Toko**, dan **Pelanggan**.

---

## Ruang Lingkup Pekerjaan

### 1. Struktur Tabel `users` dan Role
- Perbarui definisi kolom `role` pada tabel `users` (melalui migration penyesuaian atau pembaruan skema yang aman di SQLite) agar dapat menerima nilai: `Superadmin`, `Admin`, `Staf Toko`, dan `Pelanggan`.
- Pastikan nilai default atau validasi role konsisten antara database, `User` model, `RoleMiddleware`, dan controller.

### 2. Penyesuaian CRUD User (`UserController` & `resources/views/user/*`)
- Perbarui aturan validasi `role` pada `UserController@store` dan `UserController@update` agar menerima `Superadmin`, `Admin`, `Staf Toko`, dan `Pelanggan`.
- Perbarui dropdown pilihan role pada `resources/views/user/create.blade.php` dan `resources/views/user/edit.blade.php` sesuai daftar role baru.
- Perbarui tampilan badge/label role pada `resources/views/user/index.blade.php` dan `resources/views/user/show.blade.php` agar setiap role tampil rapi dan mudah dibedakan.
- Atur hak akses manajemen user di `routes/web.php` dan sidebar `layouts/app.blade.php` agar dapat diakses oleh `Superadmin` dan `Admin`.

### 3. Registrasi & Autentikasi Pelanggan (`AuthController`)
- Tambahkan halaman dan proses registrasi mandiri untuk role `Pelanggan` (route `register` di grup middleware `guest`, menggunakan `layouts/guest.blade.php` yang seragam dengan `auth/login.blade.php`).
- Pastikan user yang mendaftar melalui form registrasi otomatis diberi role `Pelanggan` (tidak dapat memilih role `Admin`/`Staf Toko`).
- Pastikan alur redirect setelah login dan logout tetap berjalan normal untuk semua role.

### 4. Seeder Tiap Role (`UserSeeder`)
- Perbarui `database/seeders/UserSeeder.php` agar menghasilkan akun dummy yang realistis untuk masing-masing role:
  - `Superadmin` (`superadmin@gmail.com`)
  - `Admin` (`admin@gmail.com`)
  - `Staf Toko` (minimal 1–2 akun staf realistis)
  - `Pelanggan` (minimal 2–3 akun pelanggan realistis)
- Gunakan `User::factory()` atau `Hash::make()` sesuai pola existing.

### 5. Visualisasi Data User di Dashboard (`DashboardController` & `dashboard/index.blade.php`)
- Perbarui `DashboardController@index` untuk menghitung jumlah user per role: total user, `Admin` (dan `Superadmin`), `Staf Toko`, serta `Pelanggan`.
- Tampilkan kartu statistik jumlah user per role dan grafik distribusi role user (menggunakan `Chart.js` yang sudah tersedia di `public/vendor/chartjs/`) pada `resources/views/dashboard/index.blade.php` mengikuti gaya `.dash-card` bawaan template.

---

## Kriteria Penerimaan (Acceptance Criteria)
- [ ] Tabel `users` mendukung role `Superadmin`, `Admin`, `Staf Toko`, dan `Pelanggan` di SQLite.
- [ ] CRUD User (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) berjalan lancar untuk seluruh role baru sesuai `rule.MD`.
- [ ] Pelanggan dapat melakukan registrasi akun baru melalui halaman register dan langsung bisa login.
- [ ] `php artisan migrate:fresh --seed` berhasil membuat data user untuk setiap role.
- [ ] Halaman Dashboard menampilkan statistik dan visualisasi Chart.js jumlah user berdasarkan role tanpa error.
- [ ] Tidak ada error pada `php artisan view:cache` dan pengecekan sintaks PHP.
