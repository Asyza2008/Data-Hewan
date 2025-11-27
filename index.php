<?php
// Pastikan file koneksi.php sudah ada dan berisi detail koneksi database yang benar
include 'koneksi.php';

// READ - Mengambil semua data hewan dari tabel 'hewan'. 
// Diurutkan berdasarkan ID terkecil (ASC) untuk urutan data yang konsisten.
$query = "SELECT * FROM hewan ORDER BY id ASC"; 
$result = mysqli_query($koneksi, $query);

// Inisialisasi nomor urut manual untuk tampilan tabel (kolom 'No.').
// Ini akan memastikan nomor selalu berurutan 1, 2, 3, dst., terlepas dari ID database yang terlewat.
$no = 1;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Hewan - Padalarang Pet House</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .container { max-width: 900px; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">🐾 Daftar Data Hewan</h2>
        
        <?php
        // Logika untuk menampilkan Notifikasi Sukses/Hapus (sesuai status di URL)
        if (isset($_GET['status'])) {
            $status = $_GET['status'];
            $message = '';
            $alert_class = '';

            if ($status == 'tambah_sukses') {
                $message = 'Data hewan berhasil ditambahkan!';
                $alert_class = 'alert-success';
            } elseif ($status == 'edit_sukses') {
                $message = 'Data hewan berhasil diubah!';
                $alert_class = 'alert-warning';
            } elseif ($status == 'hapus_sukses') {
                $message = 'Data hewan berhasil dihapus!';
                $alert_class = 'alert-danger';
            }
            
            if ($message) {
                // Tampilkan notifikasi
                echo '<div class="alert ' . $alert_class . ' alert-dismissible fade show" role="alert">
                      ' . $message . '
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
            }
        }
        ?>

        <a href="tambah.php" class="btn btn-primary mb-3">➕ Tambah Hewan Baru</a>

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th style="width: 5%;">No.</th> 
                        <th>Nama Hewan</th>
                        <th>Jenis Hewan</th>
                        <th>Umur</th>
                        <th>Keterangan</th>
                        <th style="width: 15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Looping untuk menampilkan setiap baris data hewan
                    while ($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?php echo $no++; ?></td> 
                        <td><?php echo htmlspecialchars($row['nama_hewan']); ?></td>
                        <td><?php echo htmlspecialchars($row['jenis_hewan']); ?></td>
                        <td><?php echo htmlspecialchars($row['umur']); ?></td>
                        <td><?php echo htmlspecialchars($row['keterangan']); ?></td>
                        <td style="white-space: nowrap;">
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="hapus.php?id=<?php echo $row['id']; ?>" 
                               onclick="return confirm('Yakin ingin menghapus data <?php echo $row['nama_hewan']; ?>?')" 
                               class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <?php if (mysqli_num_rows($result) == 0) : ?>
            <div class="alert alert-info text-center">Belum ada data hewan yang tercatat.</div>
        <?php endif; ?>

    </div>
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>