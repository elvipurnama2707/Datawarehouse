<?php
require_once 'middleware.php';
require_role(['kepsek','tu','admin','guru','gurubk']);
require_once 'koneksi.php';

// delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = mysqli_prepare($conn, "DELETE FROM siswa WHERE id=?");
    mysqli_stmt_bind_param($stmt,'i',$id);
    mysqli_stmt_execute($stmt);
    header("Location: daftar_siswa.php");
    exit();
}

// add
if ($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['add_siswa'])) {
    $nama = $_POST['nama']; $nis = $_POST['nis']; $kelas = $_POST['kelas']; $status = $_POST['status'];
    $ins = mysqli_prepare($conn, "INSERT INTO siswa (nama,nis,kelas,status) VALUES (?,?,?,?)");
    mysqli_stmt_bind_param($ins,'ssss',$nama,$nis,$kelas,$status);
    mysqli_stmt_execute($ins);
    header("Location: daftar_siswa.php");
    exit();
}

$res = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nama");
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Daftar Siswa</title></head>
<body>
<h2>Daftar Siswa</h2>
<p><a href="dashboard_kepsek.php">Kembali</a> | <a href="logout.php">Logout</a></p>

<form method="post">
  <h3>Tambah Siswa</h3>
  <input name="nama" placeholder="Nama" required>
  <input name="nis" placeholder="NIS">
  <input name="kelas" placeholder="Kelas">
  <select name="status">
    <option value="aktif">Aktif</option>
    <option value="baru">Baru</option>
    <option value="naik">Naik</option>
    <option value="tinggal">Tinggal</option>
    <option value="pindah">Pindah</option>
    <option value="keluar">Keluar</option>
    <option value="tamat">Tamat</option>
  </select>
  <button name="add_siswa">Tambah</button>
</form>

<table border="1" cellpadding="6">
<tr><th>No</th><th>Nama</th><th>NIS</th><th>Kelas</th><th>Status</th><th>Aksi</th></tr>
<?php $i=1; while($s = mysqli_fetch_assoc($res)): ?>
<tr>
  <td><?= $i++ ?></td>
  <td><?= htmlspecialchars($s['nama']) ?></td>
  <td><?= htmlspecialchars($s['nis']) ?></td>
  <td><?= htmlspecialchars($s['kelas']) ?></td>
  <td><?= htmlspecialchars($s['status']) ?></td>
  <td><a href="siswa_edit.php?id=<?= $s['id'] ?>">Edit</a> | <a href="?delete=<?= $s['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a></td>
</tr>
<?php endwhile; ?>
</table>
</body></html>
