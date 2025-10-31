<?php
require_once 'middleware.php';
require_role(['kepsek','tu','admin']);
require_once 'koneksi.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = mysqli_prepare($conn, "SELECT * FROM guru WHERE id=? LIMIT 1");
mysqli_stmt_bind_param($stmt,'i',$id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$g = mysqli_fetch_assoc($res);
if (!$g) { echo "Guru tidak ditemukan"; exit(); }

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $nama = $_POST['nama']; $mapel_utama = $_POST['mapel_utama']; $mapel_tambahan = $_POST['mapel_tambahan']; $no_hp = $_POST['no_hp'];
    $upd = mysqli_prepare($conn, "UPDATE guru SET nama=?, mapel_utama=?, mapel_tambahan=?, no_hp=? WHERE id=?");
    mysqli_stmt_bind_param($upd,'ssssi', $nama,$mapel_utama,$mapel_tambahan,$no_hp,$id);
    mysqli_stmt_execute($upd);
    header("Location: daftar_guru.php");
    exit();
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Edit Guru</title></head>
<body>
<h2>Edit Guru</h2>
<form method="post">
  <input name="nama" value="<?= htmlspecialchars($g['nama']) ?>" required><br>
  <input name="mapel_utama" value="<?= htmlspecialchars($g['mapel_utama']) ?>" required><br>
  <input name="mapel_tambahan" value="<?= htmlspecialchars($g['mapel_tambahan']) ?>"><br>
  <input name="no_hp" value="<?= htmlspecialchars($g['no_hp']) ?>"><br>
  <button>Simpan</button>
</form>
</body></html>
