<?php
include 'koneksi.php';

// Pastikan ada ID di URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Ambil data lama berdasarkan ID
$query_lama = "SELECT * FROM hewan WHERE id='$id'";
$result_lama = mysqli_query($koneksi, $query_lama);
$data = mysqli_fetch_assoc($result_lama);

// Jika ID tidak ditemukan
if (!$data) {
    echo "Data tidak ditemukan!";
    exit();
}

// UPDATE - Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_hewan']);
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis_hewan']);
    $umur = mysqli_real_escape_string($koneksi, $_POST['umur']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    // Query UPDATE
    $query = "UPDATE hewan SET 
              nama_hewan='$nama', 
              jenis_hewan='$jenis', 
              umur='$umur', 
              keterangan='$keterangan' 
              WHERE id='$id'";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php?status=edit_sukses");
        exit();
    } else {
        $error = "Gagal mengedit data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Hewan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">✏️ Edit Data Hewan: <?php echo htmlspecialchars($data['nama_hewan']); ?></h2>
        
        <?php if (isset($error)) : ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="edit.php?id=<?php echo $id; ?>">
            <div class="form-group">
                <label for="nama_hewan">Nama Hewan</label>
                <input type="text" class="form-control" id="nama_hewan" name="nama_hewan" 
                       value="<?php echo htmlspecialchars($data['nama_hewan']); ?>" required>
            </div>
            <div class="form-group">
                <label for="jenis_hewan">Jenis Hewan</label>
                <input type="text" class="form-control" id="jenis_hewan" name="jenis_hewan" 
                       value="<?php echo htmlspecialchars($data['jenis_hewan']); ?>" required>
            </div>
            <div class="form-group">
                <label for="umur">Umur</label>
                <input type="text" class="form-control" id="umur" name="umur" 
                       value="<?php echo htmlspecialchars($data['umur']); ?>">
            </div>
            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <textarea class="form-control" id="keterangan" name="keterangan" rows="3"><?php echo htmlspecialchars($data['keterangan']); ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>