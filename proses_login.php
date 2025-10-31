<?php
session_start();
include 'includes/config.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['role'] = $data['role'];

    switch ($data['role']) {
        case 'admin':
            header("Location: dashboard_admin.php");
            break;
        case 'kepsek':
            header("Location: dashboard_kepsek.php");
            break;
        case 'bendahara':
            header("Location: dashboard_bendahara.php");
            break;
        case 'guru':
            header("Location: dashboard_guru.php");
            break;
        case 'bk':
            header("Location: dashboard_bk.php");
            break;
        case 'siswa':
            header("Location: dashboard_siswa.php");
            break;
        default:
            header("Location: login.php?error=role_invalid");
    }
} else {
    header("Location: login.php?error=invalid");
}
?>
