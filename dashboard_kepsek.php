<?php
require_once 'middleware.php';
require_role(['kepsek']);
require_once 'koneksi.php';
require_once 'functions.php';

// Statistik ringkas
$res = mysqli_query($conn, "SELECT COUNT(*) as tot_siswa FROM siswa");
$tot_siswa = mysqli_fetch_assoc($res)['tot_siswa'];

$res = mysqli_query($conn, "SELECT COUNT(*) as tot_guru FROM guru");
$tot_guru = mysqli_fetch_assoc($res)['tot_guru'];

$res = mysqli_query($conn, "SELECT SUM(CASE WHEN jenis='pemasukan' THEN nominal ELSE -nominal END) as saldo FROM laporan_keuangan");
$saldo = mysqli_fetch_assoc($res)['saldo']; 
if ($saldo === null) $saldo = 0;

// Rata-rata nilai per mapel
$mapel_q = mysqli_query($conn, "SELECT mata_pelajaran, AVG(nilai) as rata FROM nilai GROUP BY mata_pelajaran");

// Bonus guru
$bonus_arr = hitung_bonus_guru($conn, 500000);
$total_bonus = 0; 
foreach ($bonus_arr as $b) $total_bonus += $b['bonus'];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard Kepala Sekolah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f7f8fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .navbar {
      background: #0056b3;
    }
    .navbar-brand, .nav-link, .navbar-text {
      color: #fff !important;
    }
    table {
      background: white;
      border-radius: 10px;
      overflow: hidden;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">Dashboard Kepsek</a>
    <div class="d-flex">
      <span class="navbar-text me-3">Halo, <?= htmlspecialchars($_SESSION['nama']) ?></span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">

  <!-- Statistik Ringkas -->
  <div class="row text-center mb-4">
    <div class="col-md-3 mb-3">
      <div class="card border-0 bg-primary text-white">
        <div class="card-body">
          <h6>Total Siswa</h6>
          <h3><?= $tot_siswa ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card border-0 bg-success text-white">
        <div class="card-body">
          <h6>Total Guru</h6>
          <h3><?= $tot_guru ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card border-0 bg-warning text-dark">
        <div class="card-body">
          <h6>Saldo Keuangan</h6>
          <h3>Rp <?= number_format($saldo,0,',','.') ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card border-0 bg-info text-white">
        <div class="card-body">
          <h6>Total Bonus Guru</h6>
          <h3>Rp <?= number_format($total_bonus,0,',','.') ?></h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabel Rata-rata Nilai -->
  <div class="card mb-4">
    <div class="card-header bg-secondary text-white">
      <strong>📘 Rata-rata Nilai per Mata Pelajaran</strong>
    </div>
    <div class="card-body p-0">
      <table class="table table-striped table-bordered mb-0">
        <thead class="table-light">
          <tr>
            <th>Mata Pelajaran</th>
            <th>Rata-rata</th>
          </tr>
        </thead>
        <tbody>
          <?php while($m = mysqli_fetch_assoc($mapel_q)): ?>
            <tr>
              <td><?= htmlspecialchars($m['mata_pelajaran']) ?></td>
              <td><?= number_format($m['rata'],2,',','.') ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Tabel Bonus Guru -->
  <div class="card mb-4">
    <div class="card-header bg-secondary text-white">
      <strong>🎓 Detail Bonus Guru</strong>
    </div>
    <div class="card-body p-0">
      <table class="table table-striped table-bordered mb-0">
        <thead class="table-light">
          <tr>
            <th>Nama Guru</th>
            <th>Jumlah Mapel</th>
            <th>Bonus (Rp)</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($bonus_arr as $b): ?>
          <tr>
            <td><?= htmlspecialchars($b['nama']) ?></td>
            <td><?= $b['mapel_count'] ?></td>
            <td>Rp <?= number_format($b['bonus'],0,',','.') ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Navigasi -->
  <div class="card mb-5">
    <div class="card-header bg-dark text-white"><strong>🔗 Navigasi Cepat</strong></div>
    <div class="card-body">
      <div class="d-flex flex-wrap gap-3">
        <a href="daftar_siswa.php" class="btn btn-outline-primary">Kelola Siswa</a>
        <a href="daftar_guru.php" class="btn btn-outline-success">Kelola Guru</a>
        <a href="laporan_keuangan.php" class="btn btn-outline-warning">Laporan Keuangan</a>
        <a href="input_nilai.php" class="btn btn-outline-info">Input Nilai</a>
      </div>
    </div>
  </div>
</div>

<footer class="text-center text-muted py-3">
  <small>© <?= date('Y') ?> Sistem Informasi Sekolah - Dashboard Kepala Sekolah</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
