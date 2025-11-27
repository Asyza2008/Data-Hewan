<?php
include 'koneksi.php';

// Pastikan ada ID di URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Query DELETE
$query = "DELETE FROM hewan WHERE id='$id'";

if (mysqli_query($koneksi, $query)) {
    // Redirect ke index.php dengan status sukses
    header("Location: index.php?status=hapus_sukses");
    exit();
} else {
    // Jika gagal
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>