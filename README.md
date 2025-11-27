# CRUD Data Hewan - Padalarang Pet House

Aplikasi ini dibuat sebagai bagian dari tugas Bootcamp Coding untuk mengelola data hewan di "Padalarang Pet House".

---

###  Nama Siswa

[Asyza Ash Shiddqi]

---

### 💻 Bahasa Pemrograman + Framework

| Keterangan | Detail |
| :--- | :--- |
| **Bahasa Pemrograman** | PHP (Hypertext Preprocessor) |
| **Framework** | PHP Native (Tanpa Framework) |
| **Database** | MySQL |

---

###  Cara Menjalankan Aplikasi

Aplikasi ini memerlukan lingkungan server lokal (seperti XAMPP atau Laragon).

1.  **Pastikan Server Aktif:** Buka XAMPP Control Panel, pastikan modul **Apache** dan **MySQL** sudah berjalan (Running).
2.  **Pindahkan Proyek:** Pindahkan seluruh folder proyek **`crud_hewan_php`** ke dalam direktori `htdocs` XAMPP.
3.  **Akses Aplikasi:** Buka browser dan akses URL utama aplikasi:
    ```
    http://localhost/crud_hewan_php/index.php
    ```

---

### Cara Mengimpor Database

Database harus dibuat di MySQL (melalui phpMyAdmin) agar aplikasi dapat terhubung dan menyimpan data.

1.  **Akses phpMyAdmin:** Buka browser dan kunjungi `http://localhost/phpmyadmin`.
2.  **Buat Database:** Buat database baru dengan nama **`db_petshop`**.
3.  **Jalankan Query (SQL):** Pilih database **`db_petshop`**, lalu buka tab **SQL** dan jalankan perintah berikut untuk membuat tabel `hewan` dengan minimal 5 atribut yang diperlukan:

    ```sql
    CREATE TABLE hewan (
        id INT(11) PRIMARY KEY AUTO_INCREMENT,
        nama_hewan VARCHAR(100) NOT NULL,
        jenis_hewan VARCHAR(100) NOT NULL,
        umur VARCHAR(50),
        keterangan TEXT
    );
    ```

***

Setelah ini, pastikan semua file kode (`koneksi.php`, `index.php`, `tambah.php`, `edit.php`, `hapus.php`) dan file `README.md` ini sudah terorganisir dalam folder ZIP untuk dikumpulkan.