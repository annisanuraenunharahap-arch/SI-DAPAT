<?php
// Pengaturan koneksi database
$host     = "localhost";
$username = "root";
$password = "";
$database = "db_kependudukan";

$koneksi = mysqli_connect($host, $username, $password, $database);

// Periksa koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>