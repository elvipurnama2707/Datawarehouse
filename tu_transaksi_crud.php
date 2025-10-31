<?php
require 'auth_check.php';
require 'db.php';
require_role('tata_usaha');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $jumlah = $_POST['jumlah'];
    $kategori = $_POST['kategori'];
    $stmt = $pdo->prepare("INSERT INTO transaksi_pengeluaran (tanggal,keterangan,jumlah,kategori) VALUES (?,?,?,?)");
    $stmt->execute([$tanggal,$keterangan,$jumlah,$kategori]);
    header("Location: tu_transaksi_crud.php");
    exit;
}

$rows = $pdo->query("SELECT * FROM transaksi_pengeluaran ORDER BY tanggal DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Transaksi Pengeluaran</title></head><body>
<h2>Transaksi Pengeluaran</h2>
<p><a href="dashboard_tu.php">Kembali</a></p>
<form method="post">
  <label>Tanggal: <input type="date" name="tanggal" required></label><br>
  <label>Keterangan: <input name="keterangan" required></label><br>
  <label>Jumlah: <input name="jumlah" type="number" step="0.01" required></label><br>
  <label>Kategori: <input name="kategori" required></label><br>
  <button type="submit" name="add">Tambah</button>
</form>
<h3>Daftar Transaksi</h3>
<table border="1" cellpadding="4">
<tr><th>Tanggal</th><th>Keterangan</th><th>Jumlah</th><th>Kategori</th></tr>
<?php foreach($rows as $r): ?>
<tr>
  <td><?= $r['tanggal'] ?></td>
  <td><?= htmlspecialchars($r['keterangan']) ?></td>
  <td><?= number_format($r['jumlah'],2,',','.') ?></td>
  <td><?= htmlspecialchars($r['kategori']) ?></td>
</tr>
<?php endforeach; ?>
</table>
</body></html>
