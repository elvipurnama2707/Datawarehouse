<?php
require 'auth_check.php';
require 'db.php';
require_role('guru');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $id_siswa = $_POST['id_siswa'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];
    $id_guru = null;
    // pilih id_guru by session username? sederhana: ambil guru pertama
    $g = $pdo->query("SELECT id FROM guru LIMIT 1")->fetchColumn();
    if ($g) $id_guru = $g;
    $stmt = $pdo->prepare("INSERT INTO daftar_hadir_siswa (id_siswa,tanggal,status,id_guru) VALUES (?,?,?,?)");
    $stmt->execute([$id_siswa,$tanggal,$status,$id_guru]);
    header("Location: guru_absensi.php");
    exit;
}

$students = $pdo->query("SELECT id, nama FROM data_siswa ORDER BY nama")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Input Absensi</title></head><body>
<h2>Input Absensi</h2>
<p><a href="dashboard_guru.php">Kembali</a></p>
<form method="post">
  <label>Siswa:
    <select name="id_siswa">
      <?php foreach($students as $s): ?>
        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nama']) ?></option>
      <?php endforeach; ?>
    </select>
  </label><br>
  <label>Tanggal: <input type="date" name="tanggal" required></label><br>
  <label>Status:
    <select name="status">
      <option>Hadir</option><option>Izin</option><option>Sakit</option><option>Alpha</option>
    </select>
  </label><br>
  <button type="submit" name="add">Simpan</button>
</form>
</body></html>
