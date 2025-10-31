<?php
require_once 'middleware.php';
require_role(['kepsek','bendahara','admin','tu','guru']);
require_once 'koneksi.php';

$bulan = isset($_GET['bulan']) ? intval($_GET['bulan']) : date('n');
$tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');
$start = "$tahun-" . str_pad($bulan, 2, '0', STR_PAD_LEFT) . "-01";
$end = date("Y-m-t", strtotime($start));

$stmt = mysqli_prepare($conn, "SELECT * FROM laporan_keuangan WHERE tanggal BETWEEN ? AND ? ORDER BY tanggal DESC");
mysqli_stmt_bind_param($stmt, 'ss', $start, $end);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$total_masuk = 0; 
$total_keluar = 0;
$rows = [];

while ($r = mysqli_fetch_assoc($res)) {
    if ($r['jenis'] == 'pemasukan') $total_masuk += $r['nominal']; 
    else $total_keluar += $r['nominal'];
    $rows[] = $r;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Keuangan Sekolah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f7f9fc;
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
      background: #004aad;
    }
    .navbar-brand, .nav-link, .navbar-text {
      color: #fff !important;
    }
    .card {
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }
    table {
      border-radius: 10px;
      overflow: hidden;
    }
    .table thead {
      background-color: #004aad;
      color: white;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg mb-4">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">💰 Laporan Keuangan</a>
    <div class="d-flex">
      <a href="dashboard_kepsek.php" class="btn btn-outline-light btn-sm me-2">🏠 Dashboard</a>
      <a href="keuangan_add.php" class="btn btn-light btn-sm me-2">➕ Tambah Transaksi</a>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container">

  <div class="card mb-4">
    <div class="card-header bg-primary text-white fw-bold">
      Filter Laporan Keuangan
    </div>
    <div class="card-body">
      <form class="row g-3" method="get">
        <div class="col-md-4">
          <label class="form-label">Bulan</label>
          <input type="number" name="bulan" class="form-control" value="<?= $bulan ?>" min="1" max="12">
        </div>
        <div class="col-md-4">
          <label class="form-label">Tahun</label>
          <input type="number" name="tahun" class="form-control" value="<?= $tahun ?>">
        </div>
        <div class="col-md-4 d-flex align-items-end">
          <button class="btn btn-success w-100">🔍 Tampilkan</button>
        </div>
      </form>
    </div>
  </div>

  <div class="card mb-4">
    <div class="card-header bg-secondary text-white">
      <strong>Laporan Keuangan Bulan <?= $bulan ?> Tahun <?= $tahun ?></strong>
    </div>
    <div class="card-body p-0">
      <table class="table table-striped table-bordered mb-0">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Sumber</th>
            <th>Keterangan</th>
            <th class="text-end">Nominal</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($rows)): ?>
            <tr><td colspan="5" class="text-center text-muted">Tidak ada data keuangan bulan ini.</td></tr>
          <?php else: ?>
            <?php foreach($rows as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r['tanggal']) ?></td>
              <td>
                <?php if($r['jenis'] == 'pemasukan'): ?>
                  <span class="badge bg-success">Pemasukan</span>
                <?php else: ?>
                  <span class="badge bg-danger">Pengeluaran</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($r['sumber']) ?></td>
              <td><?= htmlspecialchars($r['keterangan']) ?></td>
              <td class="text-end">Rp <?= number_format($r['nominal'],0,',','.') ?></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
        <tfoot class="table-light fw-bold">
          <tr>
            <td colspan="4">Total Pemasukan</td>
            <td class="text-end text-success">Rp <?= number_format($total_masuk,0,',','.') ?></td>
          </tr>
          <tr>
            <td colspan="4">Total Pengeluaran</td>
            <td class="text-end text-danger">Rp <?= number_format($total_keluar,0,',','.') ?></td>
          </tr>
          <tr>
            <td colspan="4">Saldo Bulan Ini</td>
            <td class="text-end text-primary">Rp <?= number_format($total_masuk - $total_keluar,0,',','.') ?></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

</div>

<footer class="text-center text-muted py-3 mt-4">
  <small>© <?= date('Y') ?> Sistem Informasi Sekolah — Laporan Keuangan</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
