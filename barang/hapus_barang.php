<?php
include "koneksi.php";

if (isset($_GET['kode'])) {
    $kode = $_GET['kode'];
    $stmt = $koneksi->prepare("DELETE FROM barang WHERE kode_brg=?");
    $stmt->bind_param("s", $kode);
    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
    } else {
        echo "Gagal hapus data: " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "<script>alert('Kode barang tidak ditemukan'); window.location='index.php';</script>";
}
?>
