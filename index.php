<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Informasi Sekolah</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="logo">🏫 <b>SMK Negeri 1 Data School</b></div>
    <nav>
        <a href="#guru">Guru</a>
        <a href="#siswa">Siswa</a>
        <a href="#fasilitas">Fasilitas</a>
        <a href="#ekstra">Ekstrakurikuler</a>
        <a href="logout.php" class="logout">Logout</a>
    </nav>
</header>

<section class="hero">
    <h1>Selamat Datang, <?= $_SESSION['nama']; ?>!</h1>
    <p>
        Anda login sebagai <b><?= $_SESSION['role']; ?></b>.
        <?php if ($_SESSION['role'] == 'kepsek') echo "Anda dapat melihat semua data sekolah dan laporan keuangan.";
        elseif ($_SESSION['role'] == 'guru') echo "Anda dapat mengelola nilai dan absensi siswa.";
        elseif ($_SESSION['role'] == 'bendahara') echo "Anda dapat mencatat dan memantau arus keuangan sekolah.";
        elseif ($_SESSION['role'] == 'tu') echo "Anda dapat mengelola data siswa dan arsip administrasi.";
        elseif ($_SESSION['role'] == 'bk') echo "Anda dapat memantau perkembangan dan konseling siswa.";
        else echo "Silakan eksplor informasi sekolah.";
        ?>
    </p>
    <a href="dashboard_<?=$_SESSION['role'];?>.php" class="btn">Masuk ke Dashboard Anda</a>
</section>

<section id="guru" class="info">
    <h2>👩‍🏫 Data Guru</h2>
    <p>Guru di sekolah kami berkompeten dan berpengalaman dalam bidangnya masing-masing.</p>
    <img src="img/guru.png" alt="Guru">
</section>

<section id="siswa" class="info">
    <h2>👨‍🎓 Data Siswa</h2>
    <p>Menampilkan data siswa berprestasi dan perkembangan akademiknya.</p>
    <img src="img/siswa.png" alt="Siswa">
</section>

<section id="fasilitas" class="info">
    <h2>🏢 Fasilitas Sekolah</h2>
    <p>Kami memiliki laboratorium komputer, perpustakaan digital, dan ruang multimedia.</p>
    <img src="img/sekolah.jpg" alt="Fasilitas Sekolah">
</section>

<section id="ekstra" class="info">
    <h2>🎨 Ekstrakurikuler</h2>
    <p>Berbagai kegiatan ekstrakurikuler seperti futsal, tari, musik, dan pramuka.</p>
    <img src="img/ekstrakurikuler.jpg" alt="Ekstrakurikuler">
</section>

<footer>
    <p>© 2025 SMK Negeri 1 Data School — Sistem Informasi Sekolah Terpadu</p>
</footer>

</body>
</html>
