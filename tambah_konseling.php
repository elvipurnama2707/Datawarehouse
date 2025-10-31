<?php
require_once 'middleware.php';
require_role(['gurubk','admin']);
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama_siswa = $_POST['nama_siswa'];
  $kelas = $_POST['kelas'];
  $tanggal = $_POST['tanggal'];
  $jenis_masalah = $_POST['jenis_masalah'];
  $deskripsi = $_POST['deskripsi'];
  $status = $_POST['status'];
  $guru_bk = $_POST['guru_bk'];

  $stmt = mysqli_prepare($conn, "INSERT INTO konseling (nama_siswa, kelas, tanggal, jenis_masalah, deskripsi, status, guru_bk) VALUES (?,?,?,?,?,?,?)");
  mysqli_stmt_bind_param($stmt, 'sssssss', $nama_siswa, $kelas, $tanggal, $jenis_masalah, $deskripsi, $status, $guru_bk);
  mysqli_stmt_execute($stmt);

  header("Location: dashboard_gurubk.php");
  exit();
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Tambah Konseling</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <h3 class="mb-4">Tambah Data Konseling</h3>
  <form method="post" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label>Nama Siswa</label>
      <input type="text" name="nama_siswa" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Kelas</label>
      <input type="text" name="kelas" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Tanggal</label>
      <input type="date" name="tanggal" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Jenis Masalah</label>
      <input type="text" name="jenis_masalah" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Deskripsi</label>
      <textarea name="deskripsi" class="form-control" rows="3"></textarea>
    </div>
    <div class="mb-3">
      <label>Status</label>
      <select name="status" class="form-select">
        <option value="Belum Ditangani">Belum Ditangani</option>
        <option value="Dalam Proses">Dalam Proses</option>
        <option value="Selesai">Selesai</option>
      </select>
    </div>
    <div class="mb-3">
      <label>Guru BK</label>
      <input type="text" name="guru_bk" class="form-control" required>
    </div>
    <div class="d-flex justify-content-between">
      <a href="dashboard_gurubk.php" class="btn btn-secondary">Kembali</a>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
  </form>
</div>
</body>
</html>
