<?php
require_once 'middleware.php';
require_role(['kepsek','tu','admin']);
require_once 'koneksi.php';

// handle delete jika ada
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = mysqli_prepare($conn, "DELETE FROM guru WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    header("Location: daftar_guru.php");
    exit();
}

// handle add
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_guru'])) {
    $nama = $_POST['nama']; $mapel_utama = $_POST['mapel_utama']; $mapel_tambahan = $_POST['mapel_tambahan']; $no_hp = $_POST['no_hp'];
    $ins = mysqli_prepare($conn, "INSERT INTO guru (nama,mapel_utama,mapel_tambahan,no_hp) VALUES (?,?,?,?)");
    mysqli_stmt_bind_param($ins, 'ssss', $nama,$mapel_utama,$mapel_tambahan,$no_hp);
    mysqli_stmt_execute($ins);
    header("Location: daftar_guru.php");
    exit();
}

$res = mysqli_query($conn, "SELECT * FROM guru ORDER BY nama");
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Daftar Guru</title></head>
<body>
<h2>Daftar Guru</h2>
<p><a href="dashboard_kepsek.php">Kembali</a> | <a href="logout.php">Logout</a></p>

<form method="post">
  <h3>Tambah Guru</h3>
  <input name="nama" placeholder="Nama" required>
  <input name="mapel_utama" placeholder="Mapel Utama" required>
  <input name="mapel_tambahan" placeholder="Mapel Tambahan (pisah koma)">
  <input name="no_hp" placeholder="No HP">
  <button name="add_guru">Tambah</button>
</form>

<table border="1" cellpadding="6">
<tr><th>No</th><th>Nama</th><th>Mapel Utama</th><th>Mapel Tambahan</th><th>No HP</th><th>Aksi</th></tr>
<?php $i=1; while($g=mysqli_fetch_assoc($res)): ?>
<tr>
  <td><?= $i++ ?></td>
  <td><?= htmlspecialchars($g['nama']) ?></td>
  <td><?= htmlspecialchars($g['mapel_utama']) ?></td>
  <td><?= htmlspecialchars($g['mapel_tambahan']) ?></td>
  <td><?= htmlspecialchars($g['no_hp']) ?></td>
  <td><a href="guru_edit.php?id=<?= $g['id'] ?>">Edit</a> | <a href="?delete=<?= $g['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a></td>
</tr>
<?php endwhile; ?>
</table>
</body></html>
