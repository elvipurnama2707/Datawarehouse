<?php
require 'auth_check.php';
require 'db.php';
require_role('tata_usaha');

$nama = $_SESSION['user']['nama'];
?>
<!doctype html><html><head><meta charset="utf-8"><title>Dashboard TU</title></head><body>
<h2>Dashboard Tata Usaha</h2>
<p>Selamat datang, <?=htmlspecialchars($nama)?> | <a href="logout.php">Logout</a></p>
<ul>
  <li><a href="tu_siswa_crud.php">Kelola Data Siswa</a></li>
  <li><a href="tu_transaksi_crud.php">Transaksi Pengeluaran</a></li>
  <li><a href="tu_kebutuhan_crud.php">Input Kebutuhan Sekolah</a></li>
</ul>
</body></html>
