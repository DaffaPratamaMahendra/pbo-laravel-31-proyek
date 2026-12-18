# Sistem Manajemen Proyek

Aplikasi berbasis web untuk membantu pengelolaan proyek, anggota tim, tugas, prioritas, tenggat waktu, dan perkembangan pekerjaan. Aplikasi ini dikembangkan menggunakan framework Laravel dengan menerapkan konsep Pemrograman Berorientasi Objek (PBO).

## Identitas Mahasiswa

| Keterangan | Informasi |
|---|---|
| Nama Mahasiswa | Daffa Pratama Mahendra |
| NPM | 2025606601038 |
| Mata Kuliah | Pemrograman Berorientasi Objek (PBO) |
| Dosen Pengampu | Baskoro, M.T.I. |
| Jenis Proyek | Tugas Besar Praktikum |
| Nama Aplikasi | Sistem Manajemen Proyek |

## Teknologi yang Digunakan

- PHP 8.2.12
- Laravel 12.77.0
- MySQL
- Bootstrap
- HTML, CSS, dan JavaScript
- PHPUnit untuk pengujian otomatis
- Git dan GitHub untuk version control

## Deskripsi Aplikasi

Sistem Manajemen Proyek merupakan aplikasi yang dirancang untuk membantu pengelolaan aktivitas proyek secara terstruktur.

Aplikasi ini memiliki dua jenis pengguna, yaitu Admin dan User. Admin berperan sebagai pengelola proyek, tugas, dan anggota tim. User berperan sebagai anggota tim yang dapat melihat proyek yang diikuti, mengakses tugas yang diberikan kepadanya, memperbarui progres tugas, dan memberikan komentar.

Aplikasi juga menyediakan pemantauan progres, riwayat perubahan pekerjaan, serta laporan kondisi proyek berdasarkan perkembangan dan tenggat waktu.

## Fitur Aplikasi

### 1. Autentikasi
- Login pengguna.
- Logout pengguna.
- Pengelolaan sesi autentikasi.

### 2. Hak Akses Pengguna
- Admin dapat mengelola proyek dan tugas.
- User hanya dapat melihat proyek yang diikuti.
- User hanya dapat mengakses tugas yang diberikan kepadanya.
- Pembatasan akses berdasarkan peran pengguna.

### 3. Dashboard
- Menampilkan ringkasan proyek dan tugas.
- Menampilkan informasi perkembangan proyek.
- Menampilkan daftar proyek terbaru sesuai hak akses pengguna.

### 4. Manajemen Proyek
- Menambah proyek.
- Melihat daftar dan detail proyek.
- Mengubah informasi proyek.
- Menghapus proyek.
- Mengatur informasi jadwal proyek.

### 5. Manajemen Anggota Tim
- Menambahkan anggota ke proyek.
- Menghapus anggota dari proyek.
- Melihat daftar anggota proyek.
- Mencegah penambahan anggota yang sama secara berulang.

### 6. Manajemen Tugas
- Menambah tugas.
- Melihat detail tugas.
- Mengubah informasi tugas.
- Menghapus tugas.
- Mengatur jenis dan prioritas tugas.
- Mengatur tanggal mulai dan tenggat waktu.
- Mencari serta memfilter tugas berdasarkan informasi tertentu.

### 7. Pemantauan Progres
- Memperbarui progres tugas dalam rentang 0–100%.
- Memperbarui status tugas berdasarkan progres.
- Menyimpan riwayat perubahan progres.
- Mencatat pengguna yang melakukan perubahan progres.

### 8. Komentar Tugas
- Menambahkan komentar pada tugas.
- Mengubah komentar milik sendiri.
- Menghapus komentar milik sendiri.
- Admin dapat mengelola komentar seluruh pengguna.

### 9. Laporan Proyek
- Menghitung progres aktual proyek.
- Menghitung progres yang diharapkan berdasarkan jadwal.
- Menampilkan perbedaan progres aktual dan progres yang diharapkan.
- Menghitung jumlah tugas yang terlambat.
- Menentukan kondisi kesehatan proyek.
- Menyediakan tampilan laporan yang dapat dicetak.

### 10. Validasi dan Keamanan
- Validasi data masukan.
- Pembatasan akses berdasarkan peran.
- Perlindungan terhadap akses proyek dan tugas yang tidak diizinkan.
- Validasi progres tugas.
- Pencatatan riwayat perubahan progres.

## Struktur Database

Aplikasi menggunakan enam tabel utama:

| No. | Nama Tabel | Fungsi |
|---|---|---|
| 1 | users | Menyimpan data pengguna dan peran |
| 2 | projects | Menyimpan data proyek |
| 3 | project_members | Menyimpan hubungan anggota dengan proyek |
| 4 | tasks | Menyimpan data tugas |
| 5 | task_updates | Menyimpan riwayat perubahan progres tugas |
| 6 | comments | Menyimpan komentar pada tugas |

### Relasi Database

Relasi Eloquent digunakan untuk menghubungkan data antarmodel, antara lain:

- User memiliki banyak proyek melalui relasi anggota proyek.
- Project memiliki banyak anggota.
- Project memiliki banyak tugas.
- Task dimiliki oleh sebuah Project.
- Task memiliki banyak riwayat perubahan progres.
- Task memiliki banyak komentar.
- Comment berhubungan dengan User sebagai penulis komentar.

## Penerapan 14 Konsep PBO

Berikut pemetaan penerapan konsep Pemrograman Berorientasi Objek dalam aplikasi:

| No. | Konsep | Implementasi |
|---|---|---|
| 1 | Class dan Object | Kelas domain seperti ProjectTask, DevelopmentTask, DesignTask, TaskDeadline, dan TaskPriority |
| 2 | Properties dan Methods | Properti dan method pada kelas-kelas domain |
| 3 | Constructor | Constructor pada ProjectTask dan TaskDeadline |
| 4 | Encapsulation | Penggunaan properti protected/private serta getter dan setter |
| 5 | Inheritance | DevelopmentTask dan DesignTask mewarisi ProjectTask |
| 6 | Polymorphism | Implementasi method abstrak yang berbeda pada DevelopmentTask dan DesignTask |
| 7 | Abstract Class | ProjectTask sebagai kelas abstrak |
| 8 | Interface | ProgressTracker sebagai kontrak perilaku pemantauan progres |
| 9 | Trait dan Static | TracksProgress sebagai trait dan method static pada TaskPriority |
| 10 | Exception Handling | InvalidProgressException dan penanganan try-catch pada TaskController |
| 11 | Object dan Database Relationship | Relasi antarmodel menggunakan Eloquent ORM |
| 12 | MVC dan Service Layer | Pemisahan tanggung jawab Model, View, Controller, dan Service |
| 13 | Testing | Unit Test dan Feature Test menggunakan PHPUnit |
| 14 | Git dan Publikasi | Penggunaan Git, commit, push, repository GitHub, dan dokumentasi proyek |

### Kelas Domain

Lima kelas domain yang digunakan dalam aplikasi:

1. **ProjectTask**
   - Lokasi: `app/Domain/Tasks/ProjectTask.php`
   - Berfungsi sebagai abstract class untuk mendefinisikan struktur dasar tugas proyek.
   - Menyediakan constructor, properti, getter, setter, dan validasi progres.

2. **DevelopmentTask**
   - Lokasi: `app/Domain/Tasks/DevelopmentTask.php`
   - Turunan dari ProjectTask.
   - Merepresentasikan tugas pengembangan.

3. **DesignTask**
   - Lokasi: `app/Domain/Tasks/DesignTask.php`
   - Turunan dari ProjectTask.
   - Merepresentasikan tugas perancangan UI/UX.

4. **TaskDeadline**
   - Lokasi: `app/Domain/Tasks/TaskDeadline.php`
   - Mengelola aturan bisnis tenggat waktu tugas.
   - Memeriksa keterlambatan dan menghitung sisa hari menuju deadline.

5. **TaskPriority**
   - Lokasi: `app/Domain/Support/TaskPriority.php`
   - Mengelola pilihan prioritas dan label prioritas tugas menggunakan method static.

### Interface, Trait, dan Exception

- Interface: `app/Contracts/ProgressTracker.php`
- Trait: `app/Traits/TracksProgress.php`
- Custom Exception: `app/Exceptions/InvalidProgressException.php`

### Service Layer

Logika bisnis aplikasi dipisahkan ke dalam beberapa service:

- `app/Services/TaskProgressService.php`
  - Mengelola perubahan progres tugas dan pencatatan riwayatnya.

- `app/Services/ProjectProgressService.php`
  - Menghitung progres keseluruhan proyek.

- `app/Services/ProjectHealthService.php`
  - Menganalisis kondisi kesehatan proyek berdasarkan progres, jadwal, dan tugas yang terlambat.
  - Menggunakan TaskDeadline untuk memeriksa keterlambatan tugas.

## Persyaratan Sistem

Untuk menjalankan aplikasi, perangkat perlu memiliki:

- PHP minimal 8.2.
- Composer.
- MySQL.
- Web browser.
- Git.

XAMPP dapat digunakan untuk menjalankan Apache dan MySQL pada lingkungan pengembangan lokal.

## Cara Instalasi dan Menjalankan Aplikasi

### 1. Clone Repository

```bash
git clone https://github.com/DaffaPratamaMahendra/pbo-laravel-31-proyek.git
```

### 2. Masuk ke Folder Proyek

```bash
cd pbo-laravel-31-proyek
```

### 3. Install Dependency

```bash
composer install
```

### 4. Membuat File Environment

Pada Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 5. Membuat Application Key

```bash
php artisan key:generate
```

### 6. Membuat Database

Buat database MySQL dengan nama:

```text
db_manajemen_proyek
```

### 7. Konfigurasi Database

Sesuaikan konfigurasi pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_manajemen_proyek
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL pada perangkat masing-masing.

### 8. Menjalankan Migration

```bash
php artisan migrate
```

### 9. Membuat Akun Pengguna

Buat akun Admin dan User melalui mekanisme pengelolaan pengguna aplikasi atau database.

Pastikan akun Admin menggunakan role `admin` dan akun anggota menggunakan role `user`.

### 10. Menjalankan Aplikasi

```bash
php artisan serve
```

### 11. Membuka Aplikasi

Buka browser dan kunjungi:

```text
http://127.0.0.1:8000
```

## Pengujian Otomatis

Pengujian aplikasi dilakukan menggunakan PHPUnit melalui perintah:

```bash
php artisan test
```

### Hasil Pengujian Terakhir

| Jenis Pengujian | Jumlah Pengujian | Hasil |
|---|---:|---|
| Unit Test | 10 | Passed |
| Feature Test | 18 | Passed |
| Total | 28 | Passed |

Jumlah assertions berhasil: **52**

Pengujian mencakup:

- Kategori tugas Development dan Design.
- Perubahan dan validasi progres.
- Status tugas selesai.
- Label prioritas tugas.
- Pemeriksaan tenggat waktu.
- Autentikasi dan logout.
- Pembatasan hak akses Admin dan User.
- Akses proyek dan laporan.
- Pembatasan akses tugas.
- Keamanan perubahan progres tugas.

Seluruh 28 pengujian berhasil dijalankan tanpa kegagalan pada pengujian terakhir.

## Repository GitHub

Source code aplikasi dapat diakses melalui repository berikut:

[https://github.com/DaffaPratamaMahendra/pbo-laravel-31-proyek](https://github.com/DaffaPratamaMahendra/pbo-laravel-31-proyek)


## Screenshot Tampilan Aplikasi

### 1. Halaman Login
![Halaman Login](screenshots/login.png)

### 2. Manajemen Proyek
![Manajemen Proyek](screenshots/ManajemenProyek.png)

### 3. Manajemen Anggota Tim
![Manajemen Anggota Tim](screenshots/ManajemenAnggotaTim.png)

### 4. Manajemen Tugas
![Manajemen Tugas](screenshots/ManajemenTugas.png)

### 5. Laporan Proyek
![Laporan Proyek](screenshots/LaporanProyek.png)

## Video Demonstrasi

Video demonstrasi ini dibuat sebagai dokumentasi Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO) menggunakan Laravel.

**Link Video YouTube:**

[Video Demonstrasi Sistem Manajemen Proyek](https://youtu.be/jtFK4V_5QZ8)

**Visibilitas:** Unlisted (Tidak Publik).

**Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO)**

Dikembangkan oleh Daffa Pratama Mahendra.