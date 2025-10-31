<?php
require_once 'middleware.php';
require_role(['admin']); // hanya admin yang bisa akses
require_once 'koneksi.php';

// Tambah user baru
if (isset($_POST['tambah'])) {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']); // langsung simpan tanpa hash
    $role = $_POST['role'];

    // Pastikan hanya angka di password
    if (!ctype_digit($password)) {
        echo "<script>alert('Password hanya boleh berupa angka!');</script>";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO users (nama, username, password, role) VALUES (?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "ssss", $nama, $username, $password, $role);
        mysqli_stmt_execute($stmt);
        header("Location: kelola_user.php");
        exit;
    }
}

// Hapus user
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    header("Location: kelola_user.php");
    exit;
}

// Ambil data user
$res = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola User</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f4f6f8;
    margin: 0;
    padding: 20px;
}
.container {
    max-width: 900px;
    margin: auto;
    background: #fff;
    padding: 20px 30px;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    color: #333;
}
form {
    margin-bottom: 25px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}
form input, form select {
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
form button {
    grid-column: span 2;
    padding: 10px;
    background: #007bff;
    border: none;
    color: white;
    border-radius: 6px;
    cursor: pointer;
}
form button:hover {
    background: #0056b3;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
table th, table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}
table th {
    background: #007bff;
    color: white;
}
a.btn {
    padding: 5px 10px;
    border-radius: 5px;
    text-decoration: none;
    color: white;
}
.btn-delete { background: #dc3545; }
.btn-edit { background: #28a745; }
.top-nav {
    text-align: right;
    margin-bottom: 15px;
}
.top-nav a {
    margin-left: 10px;
    color: #007bff;
    text-decoration: none;
}
.top-nav a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
<div class="top-nav">
  <a href="dashboard_admin.php">Dashboard</a> |
  <a href="logout.php">Logout</a>
</div>

<h2>Kelola Pengguna Sistem</h2>

<form method="post">
  <input type="text" name="nama" placeholder="Nama Lengkap" required>
  <input type="text" name="username" placeholder="Username" required>
  <input type="password" name="password" placeholder="Password (Angka saja)" required>
  <select name="role" required>
      <option value="">-- Pilih Role --</option>
      <option value="admin">Admin</option>
      <option value="kepsek">Kepala Sekolah</option>
      <option value="bendahara">Bendahara</option>
      <option value="guru">Guru</option>
      <option value="gurubk">Guru BK</option>
      <option value="siswa">Siswa</option>
      <option value="tu">Tata Usaha</option>
  </select>
  <button type="submit" name="tambah">Tambah Pengguna</button>
</form>

<table>
<tr><th>ID</th><th>Nama</th><th>Username</th><th>Password</th><th>Role</th><th>Aksi</th></tr>
<?php while($u = mysqli_fetch_assoc($res)): ?>
<tr>
  <td><?= $u['id'] ?></td>
  <td><?= htmlspecialchars($u['nama']) ?></td>
  <td><?= htmlspecialchars($u['username']) ?></td>
  <td><?= htmlspecialchars($u['password']) ?></td>
  <td><?= htmlspecialchars($u['role']) ?></td>
  <td>
      <a href="?hapus=<?= $u['id'] ?>" class="btn btn-delete" onclick="return confirm('Yakin hapus user ini?')">Hapus</a>
  </td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
