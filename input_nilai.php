<?php
require_once 'middleware.php';
require_role(['guru','kepsek','tu','admin']);
require_once 'koneksi.php';

// add nilai
if ($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['add_nilai'])) {
    $id_siswa = intval($_POST['id_siswa']);
    $id_guru = isset($_POST['id_guru'])?intval($_POST['id_guru']):NULL;
    $mapel = trim($_POST['mata_pelajaran']);
    $nilai = floatval($_POST['nilai']);
    $ins = mysqli_prepare($conn, "INSERT INTO nilai (id_siswa, id_guru, mata_pelajaran, nilai) VALUES (?,?,?,?)");
    mysqli_stmt_bind_param($ins,'iisd', $id_siswa,$id_guru,$mapel,$nilai);
    mysqli_stmt_execute($ins);
    header("Location: input_nilai.php");
    exit();
}

// ambil data siswa & guru
$siswa = mysqli_query($conn, "SELECT id,nama,kelas FROM siswa ORDER BY nama");
$guru = mysqli_query($conn, "SELECT id,nama FROM guru ORDER BY nama");

// lihat daftar nilai (semua)
$nilai_q = mysqli_query($conn, "SELECT n.*, s.nama as nama_siswa, g.nama as nama_guru FROM nilai n LEFT JOIN siswa s ON n.id_siswa=s.id LEFT JOIN guru g ON n.id_guru=g.id ORDER BY n.created_at DESC");
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Input Nilai</title></head>
<body>
<h2>Input Nilai</h2>
<p><a href="dashboard_guru.php">Kembali</a> | <a href="logout.php">Logout</a></p>

<form method="post">
  <select name="id_siswa" required>
    <option value="">--Pilih Siswa--</option>
    <?php while($s = mysqli_fetch_assoc($siswa)): ?>
      <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nama'])." (".$s['kelas'].")" ?></option>
    <?php endwhile; ?>
  </select><br>
  <select name="id_guru">
    <option value="">--Pilih Guru (opsional)--</option>
    <?php mysqli_data_seek($guru,0); while($g = mysqli_fetch_assoc($guru)): ?>
      <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['nama']) ?></option>
    <?php endwhile; ?>
  </select><br>
  <input name="mata_pelajaran" placeholder="Mata Pelajaran" required><br>
  <input name="nilai" placeholder="Nilai (0-100)" required><br>
  <button name="add_nilai">Simpan Nilai</button>
</form>

<hr>
<h3>Daftar Nilai Terakhir</h3>
<table border="1" cellpadding="6"><tr><th>No</th><th>Siswa</th><th>Mapel</th><th>Nilai</th><th>Guru</th><th>Tgl</th></tr>
<?php $i=1; while($n = mysqli_fetch_assoc($nilai_q)): ?>
<tr>
  <td><?= $i++ ?></td>
  <td><?= htmlspecialchars($n['nama_siswa']) ?></td>
  <td><?= htmlspecialchars($n['mata_pelajaran']) ?></td>
  <td><?= $n['nilai'] ?></td>
  <td><?= htmlspecialchars($n['nama_guru']) ?></td>
  <td><?= $n['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</body></html>
