# Sistem Manajemen Proyek

Aplikasi berbasis web untuk membantu pengelolaan proyek, anggota tim,
tugas, prioritas, tenggat waktu, dan perkembangan pekerjaan. Aplikasi
ini dikembangkan menggunakan Laravel dengan menerapkan konsep
Pemrograman Berorientasi Objek (PBO).

## Identitas Mahasiswa

| Keterangan     | Informasi                            |
|----------------|--------------------------------------|
| Nama Mahasiswa | Daffa Pratama Mahendra               |
| NPM            | 2025606601038                        |
| Kelas          | A                                    |
| Mata Kuliah    | Pemrograman Berorientasi Objek (PBO) |
| Dosen Pengampu | Baskoro, M.T.I.                      |
| Jenis Proyek   | Tugas Besar Praktikum                |
| Nama Aplikasi  | Sistem Manajemen Proyek              |

## Teknologi yang Digunakan

| Teknologi       | Versi / Keterangan               |
|-----------------|----------------------------------|
| PHP             | 8.2.12                           |
| Laravel         | 12.77.0                          |
| Database        | MariaDB 10.4.32 (melalui XAMPP)  |
| Frontend        | HTML, CSS, JavaScript, Bootstrap |
| Pengujian       | PHPUnit                          |
| Version Control | Git dan GitHub                   |

> Catatan: Server database pada lingkungan pengembangan ini adalah
> MariaDB 10.4.32 yang disediakan oleh XAMPP. MariaDB kompatibel dengan
> protokol dan penggunaan SQL MySQL yang digunakan aplikasi Laravel ini.

## Deskripsi Aplikasi

Sistem Manajemen Proyek merupakan aplikasi yang dirancang untuk membantu
pengelolaan aktivitas proyek secara terstruktur.

Aplikasi memiliki dua jenis pengguna, yaitu Admin dan User. Admin
berperan sebagai pengelola proyek, tugas, dan anggota tim. User berperan
sebagai anggota tim yang dapat melihat proyek yang diikuti, mengakses
tugas yang diberikan kepadanya, memperbarui progres tugas, dan
memberikan komentar.

Aplikasi juga menyediakan pemantauan progres, riwayat perubahan
pekerjaan, serta laporan kondisi proyek berdasarkan perkembangan dan
tenggat waktu.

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
- Mencari serta memfilter tugas.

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

| No. | Nama Tabel        | Fungsi                                    |
|-----|-------------------|-------------------------------------------|
| 1   | `users`           | Menyimpan data pengguna dan peran         |
| 2   | `projects`        | Menyimpan data proyek                     |
| 3   | `project_members` | Menyimpan hubungan anggota dengan proyek  |
| 4   | `tasks`           | Menyimpan data tugas                      |
| 5   | `task_updates`    | Menyimpan riwayat perubahan progres tugas |
| 6   | `comments`        | Menyimpan komentar pada tugas             |

### Relasi Database

Relasi Eloquent digunakan untuk menghubungkan data antarmodel, antara
lain:

- User memiliki banyak proyek melalui relasi anggota proyek
  (`belongsToMany`).
- Project memiliki banyak anggota melalui tabel pivot `project_members`.
- Project memiliki banyak tugas (`hasMany`).
- Task dimiliki oleh sebuah Project (`belongsTo`).
- Task memiliki banyak riwayat perubahan progres (`hasMany`).
- Task memiliki banyak komentar (`hasMany`).
- Comment berhubungan dengan User sebagai penulis komentar
  (`belongsTo`).

## Pemetaan 14 Pertemuan / Materi Praktikum PBO

Bagian ini menunjukkan hubungan antara materi praktikum, penerapannya
pada aplikasi, dan lokasi kode yang dapat diperiksa.

| No. | Materi Praktikum           | Implementasi pada Aplikasi                                                                                                      | Bukti / Lokasi File                                                                                                                                   |
|----:|----------------------------|---------------------------------------------------------------------------------------------------------------------------------|-------------------------------------------------------------------------------------------------------------------------------------------------------|
|   1 | Pengenalan PBO dan Laravel | Menyiapkan proyek Laravel, konfigurasi lingkungan, koneksi database, dan repository GitHub.                                     | Struktur proyek Laravel, `.env.example`, `routes/web.php`, repository GitHub                                                                          |
|   2 | Class dan Object           | Membuat class domain dan menginstansiasi objek jenis tugas di service.                                                          | `app/Domain/Tasks/ProjectTask.php`; `app/Domain/Tasks/DevelopmentTask.php`; `app/Domain/Tasks/DesignTask.php`; `app/Services/TaskProgressService.php` |
|   3 | Property dan Method        | Menggunakan properti seperti `title` dan `progress`, serta method getter, setter, validasi, dan perilaku tugas.                 | `app/Domain/Tasks/ProjectTask.php`                                                                                                                    |
|   4 | Constructor dan Destructor | Menggunakan `__construct()` untuk inisialisasi objek domain.                                                                    | `app/Domain/Tasks/ProjectTask.php`; `app/Domain/Tasks/TaskDeadline.php`                                                                               |
|   5 | Encapsulation              | Mengatur akses properti menggunakan modifier `protected` atau `private`, disertai getter dan setter yang sesuai.                | `app/Domain/Tasks/ProjectTask.php`                                                                                                                    |
|   6 | Inheritance                | `DevelopmentTask` dan `DesignTask` mewarisi class dasar `ProjectTask` menggunakan `extends`.                                    | `app/Domain/Tasks/ProjectTask.php`; `app/Domain/Tasks/DevelopmentTask.php`; `app/Domain/Tasks/DesignTask.php`                                         |
|   7 | Polymorphism               | Class turunan memberikan perilaku berbeda melalui implementasi/override method kategori dan deskripsi tugas.                    | `app/Domain/Tasks/DevelopmentTask.php`; `app/Domain/Tasks/DesignTask.php`                                                                             |
|   8 | Abstraction                | `ProjectTask` merupakan abstract class yang menyediakan kerangka dasar dan method abstrak untuk jenis tugas.                    | `app/Domain/Tasks/ProjectTask.php`                                                                                                                    |
|   9 | Interface                  | `ProgressTracker` mendefinisikan kontrak perilaku progres yang diterapkan oleh class tugas menggunakan `implements`.            | `app/Contracts/ProgressTracker.php`; `app/Domain/Tasks/DevelopmentTask.php`; `app/Domain/Tasks/DesignTask.php`                                        |
|  10 | Static, Final, dan Trait   | Trait `TracksProgress` menyediakan perilaku yang dapat digunakan kembali, sedangkan `TaskPriority` memiliki method static.      | `app/Traits/TracksProgress.php`; `app/Domain/Support/TaskPriority.php`                                                                                |
|  11 | Exception Handling         | Custom exception digunakan untuk nilai progres tidak valid dan ditangani menggunakan `try-catch`.                               | `app/Exceptions/InvalidProgressException.php`; `app/Services/TaskProgressService.php`; `app/Http/Controllers/TaskController.php`                      |
|  12 | Relasi Objek dan Database  | Model aplikasi menggunakan relasi Eloquent seperti `hasMany`, `belongsTo`, dan `belongsToMany`.                                 | `app/Models/User.php`; `app/Models/Project.php`; `app/Models/Task.php`; `app/Models/Comment.php`                                                      |
|  13 | MVC dan Service Layer      | Routing, Controller, Service, Model, dan View dipisahkan berdasarkan tanggung jawabnya.                                         | `routes/web.php`; `app/Http/Controllers/`; `app/Services/`; `app/Models/`; `resources/views/`                                                         |
|  14 | Testing dan Publikasi      | Pengujian otomatis dilakukan dengan PHPUnit; proyek didokumentasikan dan dipublikasikan melalui GitHub serta video demonstrasi. | `tests/Unit/`; `tests/Feature/`; `README.md`; repository GitHub; video YouTube                                                                        |

**Catatan penting:** Materi nomor 4 pada standar minimal dosen secara
eksplisit meminta penerapan `__construct()` untuk inisialisasi objek.
Dokumentasi ini mencatat constructor yang digunakan dan tidak mengklaim
adanya implementasi `__destruct()` apabila memang tidak terdapat pada
source code. Materi nomor 10 dipenuhi melalui Trait dan implementasi
`static`; dokumentasi ini tidak mengklaim penggunaan `final`.

### Lima Class Domain Buatan Sendiri

1.  **ProjectTask**
    - Lokasi: `app/Domain/Tasks/ProjectTask.php`
    - Abstract class sebagai dasar jenis tugas proyek.
    - Memiliki properti, constructor, getter, setter, validasi progres,
      dan method abstrak.
2.  **DevelopmentTask**
    - Lokasi: `app/Domain/Tasks/DevelopmentTask.php`
    - Turunan `ProjectTask` untuk merepresentasikan tugas pengembangan.
    - Mengimplementasikan perilaku kategori dan deskripsi tugas.
3.  **DesignTask**
    - Lokasi: `app/Domain/Tasks/DesignTask.php`
    - Turunan `ProjectTask` untuk merepresentasikan tugas perancangan
      UI/UX.
    - Mengimplementasikan perilaku kategori dan deskripsi tugas.
4.  **TaskDeadline**
    - Lokasi: `app/Domain/Tasks/TaskDeadline.php`
    - Mengelola aturan bisnis tenggat waktu, pemeriksaan keterlambatan,
      dan sisa hari menuju deadline.
5.  **TaskPriority**
    - Lokasi: `app/Domain/Support/TaskPriority.php`
    - Mengelola pilihan dan label prioritas tugas menggunakan method
      static.

### Interface, Trait, dan Custom Exception

- **Interface:** `app/Contracts/ProgressTracker.php`
  - Menetapkan kontrak method untuk pembaruan dan pemeriksaan status
    progres.
- **Trait:** `app/Traits/TracksProgress.php`
  - Menyediakan perilaku pemantauan dan pembaruan progres yang dapat
    digunakan kembali.
- **Custom Exception:** `app/Exceptions/InvalidProgressException.php`
  - Menangani kesalahan ketika nilai progres berada di luar rentang yang
    diperbolehkan.

### Service Layer

Logika bisnis aplikasi dipisahkan ke dalam beberapa service:

- **TaskProgressService** — `app/Services/TaskProgressService.php`
  - Mengelola perubahan progres tugas, penggunaan objek domain, dan
    pencatatan riwayat progres.
- **ProjectProgressService** — `app/Services/ProjectProgressService.php`
  - Menghitung progres keseluruhan proyek.
- **ProjectHealthService** — `app/Services/ProjectHealthService.php`
  - Menganalisis kondisi kesehatan proyek berdasarkan progres, jadwal,
    dan keterlambatan tugas.

## Persyaratan Sistem

Untuk menjalankan aplikasi, perangkat perlu memiliki:

- PHP 8.2 atau lebih baru.
- Composer.
- MySQL atau MariaDB.
- Web browser.
- Git.

XAMPP dapat digunakan untuk menjalankan Apache dan MariaDB pada
lingkungan pengembangan lokal.

## Cara Instalasi dan Menjalankan Aplikasi

### 1. Clone Repository

``` bash
git clone https://github.com/DaffaPratamaMahendra/pbo-laravel-31-proyek.git
```

### 2. Masuk ke Folder Proyek

``` bash
cd pbo-laravel-31-proyek
```

### 3. Install Dependency

``` bash
composer install
```

### 4. Membuat File Environment

Pada Windows PowerShell:

``` powershell
Copy-Item .env.example .env
```

### 5. Membuat Application Key

``` bash
php artisan key:generate
```

### 6. Membuat Database

Jalankan XAMPP, pastikan MySQL/MariaDB aktif, lalu buat database dengan
nama:

``` text
db_manajemen_proyek
```

Database dapat dibuat melalui phpMyAdmin.

### 7. Konfigurasi Database

Sesuaikan konfigurasi pada file `.env`:

``` env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_manajemen_proyek
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi database pada
perangkat masing-masing.

### 8. Menjalankan Migration

``` bash
php artisan migrate
```

### 9. Menyiapkan Akun Pengguna

Siapkan akun Admin dan User melalui mekanisme pengelolaan pengguna
aplikasi atau database. Pastikan akun Admin memiliki role `admin` dan
akun anggota memiliki role `user`.

### 10. Menjalankan Aplikasi

``` bash
php artisan serve
```

### 11. Membuka Aplikasi

Buka browser dan kunjungi:

``` text
http://127.0.0.1:8000
```

## Pengujian Otomatis

Pengujian aplikasi dilakukan menggunakan PHPUnit melalui perintah:

``` bash
php artisan test
```

### Hasil Pengujian Terakhir

| Jenis Pengujian | Jumlah Pengujian | Hasil  |
|-----------------|-----------------:|--------|
| Unit Test       |               10 | Passed |
| Feature Test    |               18 | Passed |
| Total           |               28 | Passed |

Jumlah assertions berhasil: **52**.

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

> Hasil di atas merupakan hasil pengujian terakhir yang tercatat selama
> pengerjaan proyek. Jalankan kembali `php artisan test` apabila ingin
> memastikan hasil pada versi source code terbaru.

## Repository GitHub

Source code aplikasi dapat diakses melalui repository berikut:

[Repository GitHub –
pbo-laravel-31-proyek](https://github.com/DaffaPratamaMahendra/pbo-laravel-31-proyek)

## Screenshot Tampilan Aplikasi

### 1. Halaman Login

<figure>
<img src="screenshots/login.png" alt="Halaman Login" />
<figcaption aria-hidden="true">Halaman Login</figcaption>
</figure>

### 2. Manajemen Proyek

<figure>
<img src="screenshots/ManajemenProyek.png" alt="Manajemen Proyek" />
<figcaption aria-hidden="true">Manajemen Proyek</figcaption>
</figure>

### 3. Manajemen Anggota Tim

<figure>
<img src="screenshots/ManajemenAnggotaTim.png"
alt="Manajemen Anggota Tim" />
<figcaption aria-hidden="true">Manajemen Anggota Tim</figcaption>
</figure>

### 4. Manajemen Tugas

<figure>
<img src="screenshots/ManajemenTugas.png" alt="Manajemen Tugas" />
<figcaption aria-hidden="true">Manajemen Tugas</figcaption>
</figure>

### 5. Laporan Proyek

<figure>
<img src="screenshots/LaporanProyek.png" alt="Laporan Proyek" />
<figcaption aria-hidden="true">Laporan Proyek</figcaption>
</figure>

## Video Demonstrasi

Video demonstrasi dibuat sebagai dokumentasi Tugas Besar Praktikum
Pemrograman Berorientasi Objek (PBO) menggunakan Laravel.

**Link Video YouTube:**

[Video Demonstrasi Sistem Manajemen
Proyek](https://youtu.be/jtFK4V_5QZ8)

**Visibilitas:** Unlisted (Tidak Publik). Video dapat ditonton oleh
orang yang memiliki tautannya.

------------------------------------------------------------------------

**Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO)**

Dikembangkan oleh **Daffa Pratama Mahendra**.
