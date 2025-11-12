<?php
$koneksi = new mysqli("localhost", "root", "", "nabilaa");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>
