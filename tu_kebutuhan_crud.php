<?php
require 'auth_check.php';
require 'db.php';
require_role('tata_usaha');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $tanggal = $_POST['tanggal'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah = (int)$_POST['jumlah'];
    $harga = (float)$_POST['harga'];
    $keterangan = $_POST['keterangan'];
    $stmt = $pdo->prepare("INSERT INTO data_kebutuhan (tanggal,nama_barang,jumlah,harga,keterangan) VALUES (?,?,?,?,?)");
    $stmt->execute([$tanggal,$nama_barang,$jumlah,$harga,$keterangan]);
    header("Location: tu_kebutuhan_crud.php");
    exit;
}

$rows = $pdo->query("SELECT * FROM data_kebutuhan ORDER BY tanggal DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Data Kebutuhan</title></head><body>
<h2>Input Kebutuhan Sekolah</h2>
<p><a href="dashboard_tu.php">Kembali</a></p>
<form method="post">
  <label>Tanggal: <input type="date" name="tanggal" required></label><br>
  <label>Nama Barang: <input name="nama_barang" required></label><br>
  <label>Jumlah: <input name="jumlah" type="number" required></label><br>
  <label>Harga: <input name="harga" type="number" step="0.01" required></label><br>
  <label>Keterangan: <input name="keterangan"></label><br>
  <button type="submit" name="add">Simpan</button>
</form>

<h3>Daftar Kebutuhan</h3>
<table border="1" cellpadding="4">
<tr><th>Tanggal</th><th>Barang</th><th>Jumlah</th><th>Harga</th><th>Keterangan</th></tr>
<?php foreach($rows as $r): ?>
<tr>
  <td><?= $r['tanggal'] ?></td>
  <td><?= htmlspecialchars($r['nama_barang']) ?></td>
  <td><?= $r['jumlah'] ?></td>
  <td><?= number_format($r['harga'],2,',','.') ?></td>
  <td><?= htmlspecialchars($r['keterangan']) ?></td>
</tr>
<?php endforeach; ?>
</table>
</body></html>
