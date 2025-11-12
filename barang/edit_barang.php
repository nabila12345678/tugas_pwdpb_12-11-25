<?php
include "koneksi.php";

if (!isset($_GET['kode'])) {
    echo "<script>alert('Kode barang tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$kode = $_GET['kode'];
$result = $koneksi->query("SELECT * FROM barang WHERE kode_brg='$kode'");
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Barang</title>
<style>
body { font-family: Arial, sans-serif; background-color: #eef2f7; }
.container {
  width: 400px;
  margin: 50px auto;
  background: #fff;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}
h2 { text-align: center; color: #007bff; }
input[type=text], input[type=number] {
  width: 100%;
  padding: 8px;
  margin-top: 5px;
  border: 1px solid #ccc;
  border-radius: 6px;
}
button {
  margin-top: 15px;
  width: 100%;
  padding: 10px;
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}
button:hover { background-color: #0056b3; }
</style>
</head>
<body>
<div class="container">
  <h2>Edit Barang</h2>
  <form method="post" action="update_barang.php">
    <input type="hidden" name="kode_brg" value="<?= htmlspecialchars($data['kode_brg']) ?>">

    <label>Nama Barang</label>
    <input type="text" name="nama_brg" value="<?= htmlspecialchars($data['nama_brg']) ?>" required>

    <label>Harga Barang</label>
    <input type="number" name="harga_brg" value="<?= htmlspecialchars($data['harga_brg']) ?>" required>

    <button type="submit">Simpan Perubahan</button>
  </form>
</div>
</body>
</html>
