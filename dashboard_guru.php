<?php
require_once 'middleware.php';
require_role(['guru']);
require_once 'koneksi.php';

// Ambil ID guru login dari session
$id_guru = $_SESSION['user_id'];

// ====== Statistik Guru ====== //
$mapel_q = mysqli_query($conn, "SELECT COUNT(DISTINCT mata_pelajaran) AS jml_mapel FROM nilai WHERE id_guru='$id_guru'");
$jml_mapel = mysqli_fetch_assoc($mapel_q)['jml_mapel'] ?? 0;

$siswa_q = mysqli_query($conn, "SELECT COUNT(DISTINCT id_siswa) AS jml_siswa FROM nilai WHERE id_guru='$id_guru'");
$jml_siswa = mysqli_fetch_assoc($siswa_q)['jml_siswa'] ?? 0;

$rata_q = mysqli_query($conn, "SELECT AVG(nilai) AS rata FROM nilai WHERE id_guru='$id_guru'");
$rata_nilai = number_format(mysqli_fetch_assoc($rata_q)['rata'] ?? 0, 2, ',', '.');

// ====== Statistik Backup ====== //
$nama_guru = $_SESSION['nama']; 
$backup_q = mysqli_query($conn, "SELECT COUNT(*) AS total_backup, SUM(bonus) AS total_bonus FROM backup_guru WHERE guru_backup='$nama_guru'");
$backup_data = mysqli_fetch_assoc($backup_q);
$total_backup = $backup_data['total_backup'] ?? 0;
$total_bonus = $backup_data['total_bonus'] ?? 0;
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Dashboard Guru</title>
<style>
  body {
    font-family: "Segoe UI", sans-serif;
    background: #f4f6f9;
    margin: 0;
  }
  header {
    background: #2c3e50;
    color: #fff;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  header h1 {
    margin: 0;
    font-size: 22px;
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
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    text-align: center;
  }
  .card h3 {
    margin-bottom: 8px;
    color: #555;
  }
  .card p {
    font-size: 22px;
    color: #2c3e50;
    font-weight: bold;
  }
  .menu {
    margin-top: 30px;
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }
  .menu h2 {
    margin-top: 0;
    color: #2c3e50;
  }
  .menu ul {
    list-style: none;
    padding-left: 15px;
  }
  .menu li {
    margin: 10px 0;
  }
  .menu a {
    text-decoration: none;
    color: #2980b9;
    font-weight: 500;
  }
  .menu a:hover {
    color: #e67e22;
  }
  footer {
    margin-top: 40px;
    text-align: center;
    color: #777;
    padding: 15px;
  }
  .highlight {
    color: #27ae60;
    font-weight: bold;
  }
</style>
</head>
<body>

<header>
  <h1>Dashboard Guru</h1>
  <div>
    Selamat datang, <span class="highlight"><?= htmlspecialchars($_SESSION['nama']) ?></span> |
    <a href="logout.php" style="color:#f1c40f;text-decoration:none;">Logout</a>
  </div>
</header>

<div class="container">
  <!-- Statistik Guru -->
  <div class="stats">
    <div class="card" style="border-top:5px solid #3498db;">
      <h3>Total Mapel Diampu</h3>
      <p><?= $jml_mapel ?></p>
    </div>
    <div class="card" style="border-top:5px solid #2ecc71;">
      <h3>Total Siswa Dibimbing</h3>
      <p><?= $jml_siswa ?></p>
    </div>
    <div class="card" style="border-top:5px solid #e67e22;">
      <h3>Rata-rata Nilai</h3>
      <p><?= $rata_nilai ?></p>
    </div>
    <div class="card" style="border-top:5px solid #9b59b6;">
      <h3>Total Backup Guru</h3>
      <p><?= $total_backup ?></p>
      <small style="color:#666;">Bonus: Rp <?= number_format($total_bonus, 0, ',', '.') ?></small>
    </div>
  </div>

  <!-- Menu Guru -->
  <div class="menu">
    <h2>Menu Guru</h2>
    <ul>
      <li><a href="input_nilai.php">Input Nilai Siswa</a></li>
      <li><a href="lihat_nilai.php">Lihat dan Edit Nilai</a></li>
      <li><a href="daftar_siswa.php">Daftar Siswa Kelas</a></li>
      <li><a href="laporan_nilai.php">Cetak Laporan Nilai</a></li>
      <li><a href="backup_guru.php" class="highlight">📋 Backup Guru Tidak Masuk</a></li>
    </ul>
  </div>
</div>

<footer>&copy; <?= date('Y') ?> Sistem Sekolah - Dashboard Guru</footer>
</body>
</html>
