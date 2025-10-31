<?php
require_once 'middleware.php';
require_role(['bendahara','admin']);
require_once 'koneksi.php';
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Dashboard Bendahara</title></head>
<body>
<h2>Dashboard Bendahara</h2>
<p>Halo, <?= $_SESSION['nama'] ?> | <a href="logout.php">Logout</a></p>
<ul>
  <li><a href="laporan_keuangan.php">Kelola Laporan Keuangan</a></li>
  <li><a href="keuangan_add.php">Tambah Transaksi</a></li>
</ul>
</body></html>
