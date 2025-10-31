<?php
// backup_guru.php
// Fitur: Guru bisa mencatat jika menggantikan guru lain yang tidak masuk + mendapatkan bonus

session_start();
require_once 'koneksi.php';

// Normalisasi nama koneksi (karena bisa $conn atau $koneksi)
if (!isset($conn) && isset($koneksi)) {
    $conn = $koneksi;
}
if (!isset($conn)) {
    die("❌ Error: koneksi database tidak ditemukan. Pastikan file koneksi.php mendefinisikan \$conn atau \$koneksi.");
}

// Ambil nama guru dari session login (jika sudah login)
$nama_guru_login = $_SESSION['nama'] ?? ''; // nanti bisa disesuaikan jika login pakai variabel lain

// Handle submit form backup
if (isset($_POST['backup'])) {
    $guru_digantikan = mysqli_real_escape_string($conn, trim($_POST['guru_digantikan'] ?? ''));
    $guru_backup     = mysqli_real_escape_string($conn, trim($_POST['guru_backup'] ?? ''));
    $tanggal         = mysqli_real_escape_string($conn, trim($_POST['tanggal'] ?? ''));

    if ($guru_digantikan === '' || $guru_backup === '' || $tanggal === '') {
        $error = "⚠️ Semua field wajib diisi.";
    } else {
        $bonus = 50000; // bisa kamu ubah jadi dinamis nanti

        $sql = "INSERT INTO backup_guru (guru_digantikan, guru_backup, tanggal, bonus)
                VALUES ('$guru_digantikan', '$guru_backup', '$tanggal', '$bonus')";
        if (!mysqli_query($conn, $sql)) {
            $error = "Gagal menyimpan data: " . mysqli_error($conn);
        } else {
            header("Location: backup_guru.php");
            exit;
        }
    }
}

// Ambil data guru untuk dropdown
$guru_result = mysqli_query($conn, "SELECT id, nama, mapel_utama FROM guru ORDER BY nama ASC");
if (!$guru_result) {
    die("❌ Error mengambil data guru: " . mysqli_error($conn));
}

// Ambil data backup guru
$backup_result = mysqli_query($conn, "SELECT * FROM backup_guru ORDER BY tanggal DESC, id_backup DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backup Guru Tidak Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="text-success fw-bold">📚 Backup Guru Tidak Masuk</h3>
        <a href="dashboard_guru.php" class="btn btn-outline-secondary">⬅️ Kembali ke Dashboard</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Form input backup guru -->
    <form method="POST" class="card p-4 shadow-sm mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Guru yang Tidak Masuk</label>
                <select name="guru_digantikan" class="form-control" required>
                    <option value="">-- Pilih Guru --</option>
                    <?php while ($g = mysqli_fetch_assoc($guru_result)): ?>
                        <option value="<?= htmlspecialchars($g['nama']) ?>">
                            <?= htmlspecialchars($g['nama']) ?> (<?= htmlspecialchars($g['mapel_utama']) ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Guru Pengganti</label>
                <input type="text" name="guru_backup" class="form-control"
                       value="<?= htmlspecialchars($nama_guru_login) ?>" placeholder="Nama Guru Pengganti" required>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>

            <div class="col-md-1 mt-4">
                <button type="submit" name="backup" class="btn btn-success w-100">OK</button>
            </div>
        </div>
    </form>

    <!-- Tabel daftar backup guru -->
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white fw-bold">📋 Daftar Guru yang Melakukan Backup</div>
        <div class="card-body p-0">
            <table class="table table-striped table-bordered mb-0">
                <thead class="table-light">
                <tr class="text-center">
                    <th>No</th>
                    <th>Guru Tidak Masuk</th>
                    <th>Guru Pengganti</th>
                    <th>Tanggal</th>
                    <th>Bonus</th>
                </tr>
                </thead>
                <tbody>
                <?php
                if ($backup_result && mysqli_num_rows($backup_result) > 0) {
                    $no = 1;
                    $total_bonus = 0;
                    while ($b = mysqli_fetch_assoc($backup_result)) {
                        $total_bonus += (int)$b['bonus'];
                        echo "<tr>";
                        echo "<td class='text-center'>{$no}</td>";
                        echo "<td>" . htmlspecialchars($b['guru_digantikan']) . "</td>";
                        echo "<td>" . htmlspecialchars($b['guru_backup']) . "</td>";
                        echo "<td class='text-center'>" . date('d-m-Y', strtotime($b['tanggal'])) . "</td>";
                        echo "<td class='text-end'>Rp " . number_format($b['bonus'], 0, ',', '.') . "</td>";
                        echo "</tr>";
                        $no++;
                    }
                    echo "<tr class='fw-bold bg-light'>
                            <td colspan='4' class='text-end'>Total Bonus:</td>
                            <td class='text-end text-success'>Rp " . number_format($total_bonus, 0, ',', '.') . "</td>
                          </tr>";
                } else {
                    echo "<tr><td colspan='5' class='text-center text-muted'>Belum ada data backup guru.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
