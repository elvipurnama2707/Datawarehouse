<?php
require 'auth_check.php';
require 'db.php';
require_role('guru');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $id_siswa = $_POST['id_siswa'];
    $mapel = $_POST['mata_pelajaran'];
    $nilai = (float)$_POST['nilai'];
    $stmt = $pdo->prepare("INSERT INTO nilai_siswa (id_siswa,mata_pelajaran,nilai) VALUES (?,?,?)");
    $stmt->execute([$id_siswa,$mapel,$nilai]);
    header("Location: guru_nilai.php");
    exit;
}

$students = $pdo->query("SELECT id, nama FROM data_siswa ORDER BY nama")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Input Nilai</title></head><body>
<h2>Input Nilai Siswa</h2>
<p><a href="dashboard_guru.php">Kembali</a></p>
<form method="post">
  <label>Siswa:
    <select name="id_siswa">
      <?php foreach($students as $s): ?>
        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nama']) ?></option>
      <?php endforeach; ?>
    </select>
  </label><br>
  <label>Mata Pelajaran: <input name="mata_pelajaran" required></label><br>
  <label>Nilai: <input name="nilai" type="number" step="0.01" required></label><br>
  <button type="submit" name="add">Simpan Nilai</button>
</form>
</body></html>
