<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Dapatkan nama berkas terlebih dahulu untuk dihapus dari media penyimpanan
    $query_select = "SELECT files FROM pengajuan WHERE id = $id";
    $result_select = mysqli_query($koneksi, $query_select);
    $data = mysqli_fetch_assoc($result_select);

    if ($data) {
        $files = json_decode($data['files'], true);
        if (!empty($files)) {
            foreach ($files as $file) {
                $file_path = 'img/' . $file;
                if (file_exists($file_path)) {
                    unlink($file_path); // Hapus berkas fisik dari server
                }
            }
        }
    }

    // Hapus data dari database
    $query_delete = "DELETE FROM pengajuan WHERE id = $id";
    if (mysqli_query($koneksi, $query_delete)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data dari sistem!'); window.location='index.php';</script>";
    }
} else {
    header("Location: index.php");
    exit;
}
?>