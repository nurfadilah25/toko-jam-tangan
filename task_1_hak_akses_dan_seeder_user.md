# Task 1: Hak Akses User dan Seeder Role Superadmin & Admin

## Kepatuhan Standar & Konvensi Proyek
> **WAJIB DIPATUHI:** Seluruh pengerjaan pada task ini — meliputi struktur menu sidebar (`layouts/app.blade.php`), fitur, alur UI/UX (Bootstrap 5, DataTables, Parsley.js, Select2, SweetAlert2, `#detailModal`, `#deleteModal`), arsitektur MVC, standar penulisan kode (`#[Fillable([...])]`, validasi Bahasa Indonesia, `try-catch` dengan `report($e)`), serta data dummy dengan Seeder — **wajib mematuhi `rule.MD`** dan konsisten dengan konvensi kode existing tanpa membuat pola baru.

---

## Tujuan Task
Menyesuaikan hak akses manajemen user dan pengaturan aplikasi bawaan template **Laravel Nicedash** agar khusus untuk role `Superadmin`, menyediakan seeder realistis untuk kedua role (`Superadmin` dan `Admin`), serta memverifikasi data user di dashboard tanpa membuat ulang fitur yang sudah ada.

---

## Tabel yang Dicakup
- `users`, `settings` *(tabel bawaan template)*

---

## Ruang Lingkup Pekerjaan

### 1. Hak Akses Manajemen User & Pengaturan (`routes/web.php` & `layouts/app.blade.php`)
- Pastikan manajemen user (`/user`, `UserController`) tetap berada di dalam middleware `role:Superadmin`.
- Bungkus route pengaturan (`/setting`, `SettingController`) ke dalam middleware `role:Superadmin` agar hanya `Superadmin` yang dapat mengakses dan mengubah pengaturan aplikasi.
- Pada `resources/views/layouts/app.blade.php`, bungkus menu **Setting** dengan `@if (auth()->user()?->role === 'Superadmin') ... @endif` (konsisten dengan menu **User**), sehingga `Admin` hanya melihat menu operasional toko dan laporan.

### 2. Seeder Role Superadmin & Admin (`UserSeeder`)
- Sesuaikan `database/seeders/UserSeeder.php` agar menghasilkan akun dummy yang realistis untuk role `Superadmin` dan `Admin` (misalnya 1 akun `Superadmin` dan 1–2 akun `Admin` dengan nama petugas toko yang realistis).
- Jangan mengubah struktur tabel `users` karena sudah menggunakan `enum('role', ['Superadmin', 'Admin'])`.

### 3. Verifikasi Data User di Dashboard (`DashboardController` & `dashboard/index.blade.php`)
- Pastikan `DashboardController@index` dan `resources/views/dashboard/index.blade.php` menampilkan total user, jumlah `Superadmin`, dan jumlah `Admin` sesuai data seeder.
- Tidak perlu membuat ulang fitur login, profil, maupun CRUD user yang sudah ada di template.

---

## Kriteria Penerimaan (Dapat Diuji Manual)
- [ ] Login sebagai `Superadmin` berhasil, menu **User** dan **Setting** tampil di sidebar dan dapat diakses.
- [ ] Login sebagai `Admin` berhasil, menu **User** dan **Setting** tidak tampil di sidebar, dan akses langsung ke `/user` atau `/setting` ditolak (`403`).
- [ ] `php artisan migrate:fresh --seed` berhasil membuat akun `Superadmin` dan `Admin`.
- [ ] Dashboard menampilkan jumlah `Superadmin`, `Admin`, dan total user sesuai database.
