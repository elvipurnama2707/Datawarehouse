<?php
require_once 'middleware.php';
require_role(['kepsek','tu','admin']);
require_once 'koneksi.php';
$id = isset($_GET['id'])?intval($_GET['id']):0;
$stmt = mysqli_prepare($conn, "SELECT * FROM siswa WHERE id=? LIMIT 1");
mysqli_stmt_bind_param($stmt,'i',$id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$s = mysqli_fetch_assoc($res);
if (!$s) { echo "Siswa tidak ditemukan"; exit(); }

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $nama = $_POST['nama']; $nis = $_POST['nis']; $kelas = $_POST['kelas']; $status = $_POST['status'];
    $upd = mysqli_prepare($conn, "UPDATE siswa SET nama=?, nis=?, kelas=?, status=? WHERE id=?");
    mysqli_stmt_bind_param($upd,'ssssi',$nama,$nis,$kelas,$status,$id);
    mysqli_stmt_execute($upd);
    header("Location: daftar_siswa.php");
    exit();
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Edit Siswa</title></head>
<body>
<h2>Edit Siswa</h2>
<form method="post">
  <input name="nama" value="<?= htmlspecialchars($s['nama']) ?>" required><br>
  <input name="nis" value="<?= htmlspecialchars($s['nis']) ?>"><br>
  <input name="kelas" value="<?= htmlspecialchars($s['kelas']) ?>"><br>
  <select name="status">
    <?php $st = ['aktif','baru','naik','tinggal','pindah','keluar','tamat']; foreach($st as $stt): ?>
      <option value="<?= $stt ?>" <?= $s['status']==$stt?'selected':'' ?>><?= ucfirst($stt) ?></option>
    <?php endforeach; ?>
  </select><br>
  <button>Simpan</button>
</form>
</body></html>
