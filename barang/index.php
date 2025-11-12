<?php
include "koneksi.php";

$cari = isset($_GET['q']) ? $_GET['q'] : "";
$sql = $cari ?
    "SELECT * FROM barang WHERE nama_brg LIKE '%$cari%'" :
    "SELECT * FROM barang ORDER BY kode_brg ASC";
$result = $koneksi->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Barang - Nabilaa</title>
<style>
body {
  font-family: Arial, sans-serif;
  background-color: #f2f4f8;
}
.container {
  width: 90%;
  margin: 30px auto;
}
h1 {
  text-align: center;
  color: #007bff;
}
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
  background: #fff;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}
th, td {
  border: 1px solid #ddd;
  padding: 10px;
  text-align: center;
}
th {
  background-color: #007bff;
  color: white;
}
a {
  text-decoration: none;
  color: white;
  border-radius: 6px;
  padding: 6px 10px;
}
.edit {
  background-color: #28a745;
}
.delete {
  background-color: #dc3545;
}
.add-btn {
  display: inline-block;
  background-color: #007bff;
  color: white;
  padding: 8px 14px;
  border-radius: 6px;
  text-decoration: none;
}
.search-box {
  text-align: right;
  margin-bottom: 10px;
}
input[type=text] {
  padding: 8px;
  width: 200px;
  border: 1px solid #ccc;
  border-radius: 6px;
}
button {
  padding: 8px 12px;
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}
button:hover {
  background-color: #0056b3;
}
</style>
</head>
<body>
<div class="container">
  <h1>Data Barang (Database: nabilaa)</h1>

  <div class="search-box">
    <form method="get" action="">
      <input type="text" name="q" placeholder="Cari barang..." value="<?= htmlspecialchars($cari) ?>">
      <button type="submit">Cari</button>
    </form>
  </div>

  <a class="add-btn" href="form_input.php">+ Tambah Barang</a>

  <table>
    <tr>
      <th>Kode</th>
      <th>Nama Barang</th>
      <th>Harga</th>
      <th>Aksi</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['kode_brg']) ?></td>
          <td><?= htmlspecialchars($row['nama_brg']) ?></td>
          <td>Rp <?= number_format($row['harga_brg'], 0, ',', '.') ?></td>
          <td>
            <a class="edit" href="edit_barang.php?kode=<?= urlencode($row['kode_brg']) ?>">Edit</a>
            <a class="delete" href="hapus_barang.php?kode=<?= urlencode($row['kode_brg']) ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="4">Belum ada data barang.</td></tr>
    <?php endif; ?>
  </table>
</div>
</body>
</html>
