<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Data Barang</title>
<style>
body {
  font-family: Arial, sans-serif;
  background-color: #eef2f7;
}
.container {
  width: 400px;
  margin: 60px auto;
  background: white;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
h2 {
  text-align: center;
  color: #007bff;
}
label {
  display: block;
  margin-top: 10px;
  font-weight: bold;
}
input[type=text], input[type=number] {
  width: 100%;
  padding: 8px;
  margin-top: 5px;
  border-radius: 6px;
  border: 1px solid #ccc;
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
button:hover {
  background-color: #0056b3;
}
a {
  display: block;
  text-align: center;
  margin-top: 10px;
  text-decoration: none;
  color: #007bff;
}
a:hover {
  text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
  <h2>Tambah Barang</h2>
  <form action="simpan_barang.php" method="post">
    <label>Kode Barang</label>
    <input type="text" name="kode_brg" required>

    <label>Nama Barang</label>
    <input type="text" name="nama_brg" required>

    <label>Harga Barang</label>
    <input type="number" name="harga_brg" required>

    <button type="submit">Simpan</button>
  </form>
  <a href="index.php">Kembali ke Daftar Barang</a>
</div>
</body>
</html>
