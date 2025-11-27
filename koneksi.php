<?php
// Pengaturan koneksi database MySQL
$host = 'localhost'; 
$user = 'root'; // User default XAMPP
$pass = ''; // Password default XAMPP (kosong)
$db = 'db_petshop'; // Nama database yang sudah Anda buat

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>