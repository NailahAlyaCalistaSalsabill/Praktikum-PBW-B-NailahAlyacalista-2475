## Latihan 1: Menjalankan Contoh MVC (`akademik-mvc`)

### 1. Tujuan & Ringkasan Arsitektur MVC
Latihan ini bertujuan menjalankan aplikasi `akademik-mvc` berbasis arsitektur **MVC (Model–View–Controller)** menggunakan PHP, MySQL (`akademik`), dan Apache melalui XAMPP.

- **Model (`models/mahasiswaModel.php`)**: Mengelola akses data ke database `akademik` melalui method `getAllMahasiswa()` (`SELECT * FROM mahasiswa`)
- **View (`views/mahasiswa/index.php`)**: Menyajikan data mahasiswa ke browser dalam bentuk tabel HTML (`NIM`, `Nama`, `Email`, `Prodi`, `Angkatan`, `IPK`)
- **Controller (`controllers/mahasiswaController.php`)**: Menghubungkan `mahasiswaModel` dengan `views/mahasiswa/index.php` melalui method `index()`
- **Koneksi (`koneksi.php`)**: Menghubungkan aplikasi PHP ke server MySQL (`127.0.0.1`, port `3306`, database `akademik`)
- **Router (`index.php`)**: Menangkap parameter `controller` dan `action` dari URL (`$_GET`), memvalidasi method dengan `method_exists()`, dan mengembalikan status HTTP `404` jika `action` tidak ditemukan

### 2. Langkah Pengerjaan & Penyelesaian Kendala
1. Menjalankan layanan **Apache** dan **MySQL** di XAMPP serta menyiapkan proyek pada `Praktikum-PBW-B/p7/akademik-mvc/`
2. Menambahkan kolom `email` (`VARCHAR(100)`) dan `angkatan` (`VARCHAR(10)`) pada tabel `mahasiswa` di database `akademik` melalui `phpMyAdmin` agar sesuai dengan field di `views/mahasiswa/index.php` dan menghilangkan *warning* `Undefined array key`
3. Mengakses `http://localhost/Praktikum-PBW-B/p7/akademik-mvc/` dan memastikan tabel data mahasiswa tampil bersih tanpa *warning*
4. Menguji akses parameter valid `http://localhost/Praktikum-PBW-B/p7/akademik-mvc/?controller=mahasiswa&action=index`
5. Menambahkan pengecekan `method_exists($mhsController, $action)` serta `http_response_code(404)` di `index.php` sehingga akses `action` yang tidak valid (`?controller=mahasiswa&action=ngasal`) mengembalikan respons `404`

### 3. Bukti Tangkapan Layar (Latihan 1)
1. **Struktur Kode `mahasiswaController.php`**  
   ![ss1](foto/ss1.png)
2. **Struktur Kode `mahasiswaModel.php`**  
   ![ss2](foto/ss2.png)
3. **Struktur Kode Tampilan `views/mahasiswa/index.php`**  
   ![ss3](foto/ss3.png)
4. **Struktur Kode Router & Penanganan 404 pada `index.php`**  
   ![ss4](foto/ss4.png)
5. **Struktur Kode Koneksi Database `koneksi.php`**  
   ![ss5](foto/ss5.png)
6. **Tampilan Halaman Awal (`http://localhost/Praktikum-PBW-B/p7/akademik-mvc/`)**  
   ![ss6](foto/ss6.png)
7. **Tampilan Akses `?controller=mahasiswa&action=index`**  
   ![ss7](foto/ss7.png)
8. **Tampilan Respons 404 pada `?controller=mahasiswa&action=ngasal`**  
   ![ss8](foto/ss8.png)

## Latihan 2: Menelusuri dan Mengubah Kode

### 1. Baris Query `SELECT` dan Alasannya Berada di Model
Baris query `SELECT` terdapat pada file `models/mahasiswaModel.php` di dalam method `getAllMahasiswa()`:

```php
$query = mysqli_query($this->koneksi,
    "SELECT * FROM mahasiswa"
);
```
2. Mengubah Judul Tabel pada View (Daftar Mahasiswa Aktif)
Pada file views/mahasiswa/index.php baris pertama, judul tabel diubah dari Data Mahasiswa menjadi Daftar Mahasiswa Aktif:

<h2>Daftar Mahasiswa Aktif</h2>

3. Menambahkan ORDER BY nama ASC pada Model & Analisis Perubahan di Browser
Pada file models/mahasiswaModel.php, query di dalam method getAllMahasiswa() diperbarui dengan menambahkan klausa ORDER BY nama ASC:

$query = mysqli_query($this->koneksi,
    "SELECT * FROM mahasiswa ORDER BY nama ASC"
);

4. Bukti Tangkapan Layar (Latihan 2)

9. **Perubahan Judul Tabel menjadi `Daftar Mahasiswa Aktif` pada `views/mahasiswa/index.php`**  
   ![ss9](foto/ss9.png)
10. **Penambahan Klausa `ORDER BY nama ASC` pada `models/mahasiswaModel.php`**  
    ![ss10](foto/ss10.png)
11. **Hasil Tampilan Browser Setelah Perubahan (`Daftar Mahasiswa Aktif` & Urut Nama ASC)**  
    ![ss11](foto/ss11.png)
