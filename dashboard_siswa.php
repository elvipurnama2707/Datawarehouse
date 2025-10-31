<?php
require_once 'middleware.php';
require_role(['siswa']);
require_once 'koneksi.php';

$id_siswa = $_SESSION['user_id'];

$res_nilai = mysqli_query($conn, "SELECT mata_pelajaran, nilai FROM nilai WHERE id_siswa='$id_siswa'");
$total = 0; $jumlah = 0;
while($row = mysqli_fetch_assoc($res_nilai)){
  $total += $row['nilai'];
  $jumlah++;
}
$rata = $jumlah ? number_format($total/$jumlah, 2, ',', '.') : '0.00';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Dashboard Siswa</title>
<style>
  body {font-family: "Segoe UI"; background: #f4f6f9; margin: 0;}
  header {background: #2c3e50; color: #fff; padding: 15px 30px; display: flex; justify-content: space-between;}
  .container {padding: 30px;}
  .stats {display: grid; grid-template-columns: repeat(auto-fit, minmax(220px,1fr)); gap: 15px;}
  .card {background:#fff; border-radius:12px; padding:20px; box-shadow:0 2px 5px rgba(0,0,0,0.1); text-align:center;}
  .card h3 {margin-bottom:8px; color:#555;}
  .card p {font-size:22px; color:#2c3e50; font-weight:bold;}
  .menu {margin-top:30px; background:#fff; border-radius:10px; padding:20px; box-shadow:0 2px 5px rgba(0,0,0,0.1);}
  .menu a {text-decoration:none; color:#2980b9; font-weight:500;}
  .menu a:hover {color:#e67e22;}
  table {width:100%; border-collapse:collapse; margin-top:15px;}
  th,td {padding:10px; border:1px solid #ddd; text-align:center;}
  th {background:#f9f9f9;}
  footer {margin-top:40px; text-align:center; color:#777; padding:15px;}
</style>
</head>
<body>

<header>
  <h1>Dashboard Siswa</h1>
  <div>Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?> | <a href="logout.php" style="color:#f1c40f;text-decoration:none;">Logout</a></div>
</header>

<div class="container">
  <div class="stats">
    <div class="card" style="border-top:5px solid #3498db;"><h3>Nama Siswa</h3><p><?= htmlspecialchars($_SESSION['nama']) ?></p></div>
    <div class="card" style="border-top:5px solid #9b59b6;"><h3>Rata-rata Nilai</h3><p><?= $rata ?></p></div>
  </div>

  <div class="menu">
    <h2>Daftar Nilai Saya</h2>
    <table>
      <tr><th>Mata Pelajaran</th><th>Nilai</th></tr>
      <?php
      mysqli_data_seek($res_nilai, 0);
      while($n = mysqli_fetch_assoc($res_nilai)): ?>
        <tr>
          <td><?= htmlspecialchars($n['mata_pelajaran']) ?></td>
          <td><?= $n['nilai'] ?></td>
        </tr>
      <?php endwhile; ?>
    </table>

    <br><h2>Menu Siswa</h2>
    <ul>
      <li><a href="profil_siswa.php">Lihat Profil</a></li>
      <li><a href="riwayat_nilai.php">Riwayat Nilai</a></li>
      <li><a href="pengumuman.php">Lihat Pengumuman</a>
