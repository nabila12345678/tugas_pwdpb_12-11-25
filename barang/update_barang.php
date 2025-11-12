<?php
include "koneksi.php";

$kode = $_POST['kode_brg'];
$nama = $_POST['nama_brg'];
$harga = $_POST['harga_brg'];

$stmt = $koneksi->prepare("UPDATE barang SET nama_brg=?, harga_brg=? WHERE kode_brg=?");
$stmt->bind_param("sis", $nama, $harga, $kode);

if ($stmt->execute()) {
    echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php';</script>";
} else {
    echo "Gagal update data: " . $stmt->error;
}

$stmt->close();
?>
