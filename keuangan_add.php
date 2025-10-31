<?php
require_once 'middleware.php';
require_role(['bendahara','admin']);
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $tanggal = $_POST['tanggal'];
    $jenis = $_POST['jenis'];
    $sumber = $_POST['sumber'];
    $keterangan = $_POST['keterangan'];
    $nominal = floatval($_POST['nominal']);
    
    $ins = mysqli_prepare($conn, "INSERT INTO laporan_keuangan (tanggal,jenis,sumber,keterangan,nominal) VALUES (?,?,?,?,?)");
    mysqli_stmt_bind_param($ins,'ssssd',$tanggal,$jenis,$sumber,$keterangan,$nominal);
    mysqli_stmt_execute($ins);
    header("Location: laporan_keuangan.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Transaksi Keuangan</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #74ABE2, #5563DE);
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
      color: #333;
    }

    .container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      width: 400px;
      animation: fadeIn 0.8s ease;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #4B56D2;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input, select, textarea {
      padding: 10px 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
      outline: none;
      transition: all 0.3s;
    }

    input:focus, select:focus, textarea:focus {
      border-color: #4B56D2;
      box-shadow: 0 0 5px rgba(75,86,210,0.3);
    }

    button {
      background-color: #4B56D2;
      color: white;
      border: none;
      border-radius: 8px;
      padding: 12px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #2F3AC7;
    }

    .back {
      display: block;
      text-align: center;
      margin-top: 10px;
      font-size: 14px;
      color: #4B56D2;
      text-decoration: none;
    }

    .back:hover {
      text-decoration: underline;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Tambah Transaksi</h2>
    <form method="post">
      <label>Tanggal</label>
      <input type="date" name="tanggal" required>

      <label>Jenis Transaksi</label>
      <select name="jenis">
        <option value="pemasukan">Pemasukan</option>
        <option value="pengeluaran">Pengeluaran</option>
      </select>

      <label>Sumber Dana</label>
      <input type="text" name="sumber" placeholder="Mis. BOS, Kas Sekolah">

      <label>Keterangan</label>
      <textarea name="keterangan" placeholder="Keterangan transaksi..." rows="3"></textarea>

      <label>Nominal</label>
      <input type="number" name="nominal" placeholder="Masukkan nominal (Rp)" required>

      <button type="submit">💾 Simpan Transaksi</button>
    </form>
    <a href="laporan_keuangan.php" class="back">⬅ Kembali ke Laporan</a>
  </div>
</body>
</html>
