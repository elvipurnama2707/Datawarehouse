<?php
session_start();
if ($_SESSION['level'] != 'kepsek') {
    header("Location: login.html");
    exit();
}
echo "<h1>Selamat Datang Kepala Sekolah!</h1>";
echo "<p>Anda dapat mengelola seluruh data sekolah di sini.</p>";
echo "<a href='logout.php'>Logout</a>";
?>
