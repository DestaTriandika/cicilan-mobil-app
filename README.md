## Tentang

Proyek cicilan mobil ini merupakan salah satu proyek UKK (Uji Kompetensi Keahlian) dari SMK saya. Proyek ini dibuat menggunakan framework Laravel dengan MySQL sebagai database. Tujuan utamanya tentu saja untuk menyelesaikan UKK sebagai persyaratan untuk melaksanakan PKL (Praktek Kerja Lapangan) dan sebagai referensi proyek dasar untuk SMK jurusan RPL (Rekayasa Perangkat Lunak). 

## Fitur Utama

- **Authentication** untuk login sebagai admin dan petugas
- **CRUD** untuk menampillkan, menambahkan, edit, dan menghapus data dari database
- **Mantis Bootstrap** sebagai template desain dan beberapa fitur aplikasi
- **Search** dengan menggunakan datatables dari bootstrap

---

# Instalasi dan Configurasi

## Penginstalan

1. **Inisialisasi** pastikan sudah terinstall composer dan php. Cek dengan
    ```bash
    composer -v
    ```
    ```bash
    PHP -v
    ```
    Jika versi composer dan php muncul, maka sudah tersintal

2. **Clone Repository** menggunakan terminal bawaan OS (pastikan sudah terinstall git)
    ```bash
    git clone https://github.com/TriziLah/cicilan-mobil-app.git
    ```

3. **Masuk ke Dalam Folder Proyek**
    ```bash
    cd cicilan-mobil-app
    ```

4. **Install Depedencies** dengan menggunakan composer
    ```bash
    composer install
    ```

5. **Generate App Key**
    ```bash
    php artisan key:generate
    ```

## Confirugasi Database

Pastikan sudah *DBMS* sudah terinstall, disini saya menggunakan *MySQL* sebagai *DBMS* nya. Untuk penginstalan, saya menggunakan XAMPP, bisa install disini https://www.apachefriends.org/download.html. Jika sudah terinstall, nyalakan Apache (untuk web server lokal) dan MySQL.


**Configurasi env** 

Ubah nama file `.env.example` menjadi `.env`, atau buat file `.env` baru dan salin semua yang ada di `env.example`

**Setup Database**

Ganti configurasi database sesuai dengan yang digunakan, contoh:
```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cicilan_kendaraan_db
DB_USERNAME=admin
DB_PASSWORD=123
```
Gunakan `DB_USERNAME=root` dan kosongkan `DB_PASSWORD=` untuk user *root*.

# Jalankan
Jika sudah selesai melakukan Instalasi dan Configurasi, maka sekarang tinggal jalankan beberapa perintah ini agar aplikasi dapat berjalan dengan benar.

- Migrasi untuk tables pada database:
  ```bash
  php artisan migrate
  ```

- Jalankan DatabseSeeder untuk mengisi data akun petugas dan admin
  ```bash
  php artisan db:seed DatabaseSeeder
  ``` 

- Jalankan aplikasi Laravel
  ```bash
  php artisan serve
  ```

Aplikasi sudah berjalan dan selamat eksplorasi

## Login
Gunakan kredensial ini untuk melakukan login:

**Admin**

- Username: `admin`
- Password: `admin123_`

**Petugas**

- Username: `petugas`
- Password: `petugas1_`

Untuk mematikan aplikasi, gunakan shortcut `Ctrl+C` pada terminal yang menjalankan `php artisan serve`

---

# Akhir Kata

Proyek ini ditujukan sebagai sebuah pelajaran dan referensi proyek dasar bahasa pemrograman *PHP* dengan framework *Laravel*. Saya menyadari masih banyak kekurangan pada proyek ini, saat ini saya masih memeliharanya dan mungkin akan melakukan update kedepannya.
