<?php
require_once 'middleware.php';
require_role(['admin']);
require_once 'koneksi.php';
require_once 'functions.php';

// Statistik ringkas
$res = mysqli_query($conn, "SELECT COUNT(*) as tot_user FROM users");
$tot_user = mysqli_fetch_assoc($res)['tot_user'];

$res = mysqli_query($conn, "SELECT COUNT(*) as tot_siswa FROM siswa");
$tot_siswa = mysqli_fetch_assoc($res)['tot_siswa'];

$res = mysqli_query($conn, "SELECT COUNT(*) as tot_guru FROM guru");
$tot_guru = mysqli_fetch_assoc($res)['tot_guru'];

$res = mysqli_query($conn, "SELECT COUNT(DISTINCT mata_pelajaran) as tot_mapel FROM nilai");
$tot_mapel = mysqli_fetch_assoc($res)['tot_mapel'];

$res = mysqli_query($conn, "SELECT SUM(CASE WHEN jenis='pemasukan' THEN nominal ELSE -nominal END) as saldo FROM laporan_keuangan");
$saldo = mysqli_fetch_assoc($res)['saldo'] ?? 0;
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Dashboard Administrator</title>
<style>
  body {
    font-family: "Segoe UI", sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
  }
  header {
    background: #34495e;
    color: white;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  h1 {
    margin: 0;
    font-size: 22px;
  }
  .logout a {
    color: #f1c40f;
    text-decoration: none;
    font-weight: bold;
  }
  .container {
    padding: 30px;
  }
  .stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 15px;
  }
  .card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    padding: 20px;
    text-align: center;
    transition: 0.3s;
  }
  .card:hover {
    transform: translateY(-5px);
  }
  .card h3 {
    margin-bottom: 8px;
    color: #555;
    font-size: 16px;
  }
  .card p {
    font-size: 22px;
    color: #2c3e50;
    font-weight: bold;
  }
  .menu {
    margin-top: 30px;
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }
  .menu h2 {
    color: #2c3e50;
    border-bottom: 2px solid #f1c40f;
    padding-bottom: 8px;
    margin-bottom: 15px;
  }
  .menu ul {
    list-style: none;
    padding: 0;
  }
  .menu li {
    margin: 8px 0;
  }
  .menu a {
    text-decoration: none;
    color: #2980b9;
    font-weight: 500;
    transition: 0.3s;
  }
  .menu a:hover {
    color: #e67e22;
  }
  footer {
    margin-top: 40px;
    text-align: center;
    color: #777;
    padding: 15px 0;
    font-size: 14px;
  }
</style>
</head>
<body>

<header>
  <h1>Dashboard Administrator</h1>
  <div class="logout">
    Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?> |
    <a href="logout.php">Logout</a>
  </div>
</header>

<div class="container">
  <div class="stats">
    <div class="card" style="border-top: 5px solid #3498db;">
      <h3>Total Pengguna</h3>
      <p><?= $tot_user ?></p>
    </div>
    <div class="card" style="border-top: 5px solid #2ecc71;">
      <h3>Total Siswa</h3>
      <p><?= $tot_siswa ?></p>
    </div>
    <div class="card" style="border-top: 5px solid #e67e22;">
      <h3>Total Guru</h3>
      <p><?= $tot_guru ?></p>
    </div>
    <div class="card" style="border-top: 5px solid #9b59b6;">
      <h3>Jumlah Mata Pelajaran</h3>
      <p><?= $tot_mapel ?></p>
    </div>
    <div class="card" style="border-top: 5px solid #1abc9c;">
      <h3>Total Saldo</h3>
      <p>Rp <?= number_format($saldo, 0, ',', '.') ?></p>
    </div>
  </div>

  <div class="menu">
    <h2>Menu Utama Administrator</h2>
    <ul>
      <li><a href="kelola_user.php">Kelola Pengguna (Admin, Guru, Kepsek, Bendahara)</a></li>
      <li><a href="daftar_siswa.php">Kelola Data Siswa</a></li>
      <li><a href="daftar_guru.php">Kelola Data Guru</a></li>
      <li><a href="mata_pelajaran.php">Kelola Mata Pelajaran</a></li>
      <li><a href="laporan_keuangan.php">Lihat Laporan Keuangan</a></li>
      <li><a href="backup_database.php">Backup Database</a></li>
    </ul>
  </div>
</div>

<footer>
  &copy; <?= date('Y') ?> Sistem Data Warehouse Sekolah - Administrator Panel
</footer>

</body>
</html>
