<?php
include "koneksi.php";

$kode = $_POST['kode_brg'];
$nama = $_POST['nama_brg'];
$harga = $_POST['harga_brg'];

$stmt = $koneksi->prepare("INSERT INTO barang (kode_brg, nama_brg, harga_brg) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $kode, $nama, $harga);

if ($stmt->execute()) {
    echo "<script>alert('Data berhasil disimpan!'); window.location='index.php';</script>";
} else {
    echo "Gagal menyimpan data: " . $stmt->error;
}

$stmt->close();
?>
