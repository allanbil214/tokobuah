<?php
require_once '../auth.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $cek = mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id = $id");
    $data = mysqli_fetch_assoc($cek);

    if ($data && !empty($data['gambar'])) {
        $file = '../../assets/uploads/' . $data['gambar'];
        if (file_exists($file)) {
            unlink($file);
        }
    }

    $sql = "DELETE FROM produk WHERE id = $id";

    if (mysqli_query($koneksi, $sql)) {
        header('Location: ../dashboard.php?pesan=Produk berhasil dihapus');
    } else {
        header('Location: ../dashboard.php?pesan=Gagal menghapus produk');
    }
    exit;
}

header('Location: ../dashboard.php');
exit;
