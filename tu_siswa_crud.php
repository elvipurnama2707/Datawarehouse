<?php
require 'auth_check.php';
require 'db.php';
require_role('tata_usaha');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action']=='add') {
    $nis = $_POST['nis']; $nama = $_POST['nama']; $kelas = $_POST['kelas']; $tahun = $_POST['tahun'];
    $stmt = $pdo->prepare("INSERT INTO data_siswa (nis,nama,kelas,tahun_masuk) VALUES (?,?,?,?)");
    $stmt->execute([$nis,$nama,$kelas,$tahun]);
    header("Location: tu_siswa_crud.php");
    exit;
}

// fetch
$rows = $pdo->query("SELECT * FROM data_siswa ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Kelola Data Siswa</title></head><body>
<h2>Kelola Data Siswa</h2>
<p><a href="dashboard_tu.php">Kembali</a> | <a href="logout.php">Logout</a></p>

<h3>Tambah Siswa</h3>
<form method="post">
  <input type="hidden" name="action" value="add">
  <label>NIS: <input name="nis" required></label><br>
  <label>Nama: <input name="nama" required></label><br>
  <label>Kelas: <input name="kelas"></label><br>
  <label>Tahun Masuk: <input name="tahun" type="number"></label><br>
  <button type="submit">Tambah</button>
</form>

<h3>Daftar Siswa</h3>
<table border="1" cellpadding="4">
  <tr><th>ID</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>Status</th></tr>
  <?php foreach($rows as $r): ?>
    <tr>
      <td><?= $r['id'] ?></td>
      <td><?= htmlspecialchars($r['nis']) ?></td>
      <td><?= htmlspecialchars($r['nama']) ?></td>
      <td><?= htmlspecialchars($r['kelas']) ?></td>
      <td><?= htmlspecialchars($r['status']) ?></td>
    </tr>
  <?php endforeach; ?>
</table>
</body></html>
