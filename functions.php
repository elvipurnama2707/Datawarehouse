<?php
// functions.php
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit();
    }
}

function require_role($roles = []) {
    require_login();
    if (!in_array($_SESSION['role'], (array)$roles)) {
        echo "<h3>Akses ditolak.</h3><a href='index.php'>Kembali</a>";
        exit();
    }
}

/**
 * Hitung bonus guru: aturan demo
 * Jika guru mengajar lebih dari 1 mata pelajaran (mapel_utama + mapel_tambahan),
 * maka bonus = (jumlah_mapel - 1) * nominal_bonus_per_mapel
 */
function hitung_bonus_guru($conn, $nominal_per_mapel = 500000) {
    $out = [];
    $sql = "SELECT id, nama, mapel_utama, mapel_tambahan FROM guru";
    $res = mysqli_query($conn, $sql);
    while ($g = mysqli_fetch_assoc($res)) {
        $count = 0;
        if (!empty(trim($g['mapel_utama']))) $count++;
        if (!empty(trim($g['mapel_tambahan']))) {
            $extras = explode(',', $g['mapel_tambahan']);
            foreach ($extras as $e) {
                if (trim($e) != '') $count++;
            }
        }
        $bonus = 0;
        if ($count > 1) $bonus = ($count - 1) * $nominal_per_mapel;
        $out[] = ['id'=>$g['id'],'nama'=>$g['nama'],'mapel_count'=>$count,'bonus'=>$bonus];
    }
    return $out;
}
?>
