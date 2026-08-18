<?php
$koneksi = mysqli_connect("localhost", "root", "", "sa_qgis");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$connect = $koneksi;
?>