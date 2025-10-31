<?php
include 'koneksi.php';

// Tambah data
if (isset($_POST['tambah'])) {
    $nama_mapel = $_POST['nama_mapel'];
    $guru_pengampu = $_POST['guru_pengampu'];

    mysqli_query($koneksi, "INSERT INTO mata_pelajaran (nama_mapel, guru_pengampu) VALUES ('$nama_mapel', '$guru_pengampu')");
    header("Location: mata_pelajaran.php");
    exit;
}

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM mata_pelajaran WHERE id_mapel='$id'");
    header("Location: mata_pelajaran.php");
    exit;
}

// Ambil data
$data = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Mata Pelajaran</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-3 text-center">Kelola Mata Pelajaran</h3>

    <!-- Form Tambah -->
    <form method="POST" class="card p-3 mb-4">
        <div class="row">
            <div class="col-md-5">
                <input type="text" name="nama_mapel" class="form-control" placeholder="Nama Mata Pelajaran" required>
            </div>
            <div class="col-md-5">
                <input type="text" name="guru_pengampu" class="form-control" placeholder="Guru Pengampu" required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="tambah" class="btn btn-primary w-100">Tambah</button>
            </div>
        </div>
    </form>

    <!-- Tabel Data -->
    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama Mata Pelajaran</th>
                <th>Guru Pengampu</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; while ($row = mysqli_fetch_assoc($data)) { ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['nama_mapel']; ?></td>
                <td><?= $row['guru_pengampu']; ?></td>
                <td>
                    <a href="?hapus=<?= $row['id_mapel']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>
