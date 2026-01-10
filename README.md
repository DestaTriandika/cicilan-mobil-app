# Aplikasi Cicilan Mobil

## Tentang

Proyek ini adalah proyek UKK (Uji Kompetensi Keahlian) yang dibuat sebagai bagian dari persyaratan sebelum melaksanakan PKL (Praktek Kerja Lapangan) di SMK.

Proyek ini dibuat menggunakan framework Laravel dengan MySQL sebagai database. Selain untuk keperluan UKK, aplikasi ini juga ditujukan sebagai referensi proyek **dasar** bagi siswa SMK jurusan RPL (Rekayasa Perangkat Lunak) dalam mempelajari pengembangan aplikasi web berbasis PHP.

## Fitur Utama

- **Authentication** 
  - Untuk login sebagai **admin** dan **petugas**
- **CRUD** 
  - Mengelola data dari database
- **Template Admin** 
  - Menggunakan Mantis Bootstrap sebagai template desain dan beberapa fitur aplikasi
- **Pencarian & Tabel Data** 
  - Menggunakan DataTables Bootstrap untuk fitur search dan pagination

## Teknologi yang Digunakan

- PHP
- Framework Laravel
- MySQL
- Bootstrap (Mantis Template)
- Composer

---

## Instalasi dan Konfigurasi

### Inisialisasi

Pastikan sudah terinstal 
- **Git**
- **PHP**
- **Composer**
- **DBMS MySQL** (saya menggunakan XAMPP)

Cek Instalasi PHP dan Composer:
```bash
php -v
composer -v
```

### Instalasi Proyek

1. **Clone Repository**
    ```bash
    git clone https://github.com/TriziLah/cicilan-mobil-app.git
    ```

2. **Masuk ke Dalam Folder Proyek**
    ```bash
    cd cicilan-mobil-app
    ```

3. **Install Dependencies**
    ```bash
    composer install
    ```

### Konfigurasi Proyek

**Konfigurasi env** 

Ubah nama file `.env.example` menjadi `.env`, atau buat file `.env` baru dan salin semua yang ada di `env.example` ke dalam file `.env`

**Generate App Key**
```bash
php artisan key:generate
```

**Setup Database**

Sesuaikan konfigurasi database pada file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cicilan_kendaraan_db
DB_USERNAME=root
DB_PASSWORD=
```

### Jalankan Aplikasi

Pastikan MySQL sudah berjalan di XAMPP

1. **Migrasi Database**
   ```bash
   php artisan migrate
   ```
   Pilih Yes jika muncul sebuah pilihan untuk membuat database baru.

   Jika Laravel tidak memunculkan untuk membuat database secara otomatis, maka buat dulu database dengan nama `cicilan_kendaraan_db`

2. **Jalankan Seeder**
   ```bash
   php artisan db:seed DatabaseSeeder
   ```

3. **Jalankan Server Laravel**
   ```bash
   php artisan serve
   ```

Aplikasi akan berjalan di:
```
http://127.0.0.1:8000
```

## Login
Gunakan kredensial ini untuk melakukan demo dan pengembangan lokal:

**Admin**

- Username: `admin`
- Password: `admin123_`

**Petugas**

- Username: `petugas`
- Password: `petugas1_`

Untuk mematikan aplikasi, gunakan `Ctrl+C` pada terminal yang menjalankan `php artisan serve`

---

## Penutup

Proyek ini dibuat sebagai media pembelajaran dan referensi proyek dasar pengembangan aplikasi web menggunakan **PHP** dan **Laravel**. Saya menyadari masih banyak kekurangan pada aplikasi ini, dan mungkin saya akan melakukan update kedepannya.