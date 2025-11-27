<?php
include 'koneksi.php';

// Jika form disubmit (metode POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_hewan']);
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis_hewan']);
    $umur = mysqli_real_escape_string($koneksi, $_POST['umur']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    // Query INSERT
    $query = "INSERT INTO hewan (nama_hewan, jenis_hewan, umur, keterangan) 
              VALUES ('$nama', '$jenis', '$umur', '$keterangan')";
    
    if (mysqli_query($koneksi, $query)) {
        // Redirect ke index.php dengan status sukses
        header("Location: index.php?status=tambah_sukses"); 
        exit();
    } else {
        $error = "Gagal menambahkan data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Hewan Baru</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">➕ Tambah Data Hewan Baru</h2>
        
        <?php if (isset($error)) : ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="tambah.php">
            <div class="form-group">
                <label for="nama_hewan">Nama Hewan</label>
                <input type="text" class="form-control" id="nama_hewan" name="nama_hewan" required>
            </div>
            <div class="form-group">
                <label for="jenis_hewan">Jenis Hewan</label>
                <input type="text" class="form-control" id="jenis_hewan" name="jenis_hewan" required>
            </div>
            <div class="form-group">
                <label for="umur">Umur (Contoh: 2 tahun)</label>
                <input type="text" class="form-control" id="umur" name="umur">
            </div>
            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
            </div>
            
            <button type="submit" class="btn btn-success">Simpan Data</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>