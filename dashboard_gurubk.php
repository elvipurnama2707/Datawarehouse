<?php
require_once 'middleware.php';
require_role(['gurubk','admin']);
require_once 'koneksi.php';

$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM konseling"))['jml'];
$selesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM konseling WHERE status='Selesai'"))['jml'];
$proses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM konseling WHERE status='Dalam Proses'"))['jml'];
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Dashboard Guru BK</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  background: #f4f6f9;
  font-family: 'Poppins', sans-serif;
}
.card {
  border-radius: 12px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
</style>
</head>
<body>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Dashboard Guru BK</h2>
    <a href="tambah_konseling.php" class="btn btn-primary">+ Tambah Konseling</a>
  </div>

  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card text-bg-primary text-center p-4">
        <h4>Total Konseling</h4>
        <h2><?= $total ?></h2>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-bg-success text-center p-4">
        <h4>Selesai</h4>
        <h2><?= $selesai ?></h2>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-bg-warning text-center p-4">
        <h4>Dalam Proses</h4>
        <h2><?= $proses ?></h2>
      </div>
    </div>
  </div>

  <div>
    <h4>Daftar Konseling</h4>
    <table class="table table-striped mt-3 align-middle">
      <thead class="table-dark">
        <tr>
          <th>Nama Siswa</th>
          <th>Kelas</th>
          <th>Tanggal</th>
          <th>Jenis Masalah</th>
          <th>Status</th>
          <th>Guru BK</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $data = mysqli_query($conn, "SELECT * FROM konseling ORDER BY tanggal DESC");
        if (mysqli_num_rows($data) > 0) {
          while ($row = mysqli_fetch_assoc($data)) {
            echo "<tr>
                    <td>{$row['nama_siswa']}</td>
                    <td>{$row['kelas']}</td>
                    <td>{$row['tanggal']}</td>
                    <td>{$row['jenis_masalah']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['guru_bk']}</td>
                    <td>
                      <a href='hapus_konseling.php?id={$row['id_konseling']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin ingin menghapus data ini?')\">Hapus</a>
                    </td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='7' class='text-center text-muted'>Belum ada data konseling.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
