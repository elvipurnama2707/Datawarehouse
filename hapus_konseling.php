<?php
require_once 'middleware.php';
require_role(['gurubk','admin']);
require_once 'koneksi.php';

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  mysqli_query($conn, "DELETE FROM konseling WHERE id_konseling=$id");
}

header("Location: dashboard_gurubk.php");
exit();
?>
